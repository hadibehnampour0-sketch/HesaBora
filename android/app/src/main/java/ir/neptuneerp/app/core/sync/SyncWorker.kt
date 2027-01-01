package ir.neptuneerp.app.core.sync

import android.content.Context
import androidx.work.Constraints
import androidx.work.CoroutineWorker
import androidx.work.ExistingPeriodicWorkPolicy
import androidx.work.NetworkType
import androidx.work.PeriodicWorkRequestBuilder
import androidx.work.WorkerParameters
import ir.neptuneerp.app.NeptuneApp
import ir.neptuneerp.app.core.network.ApiClientFactory
import ir.neptuneerp.app.core.network.BatchStocktakeItemDto
import ir.neptuneerp.app.core.network.BatchStocktakeRequest
import java.util.concurrent.TimeUnit

class SyncWorker(
    appContext: Context,
    params: WorkerParameters
) : CoroutineWorker(appContext, params) {

    override suspend fun doWork(): Result {
        val app = applicationContext as? NeptuneApp ?: return Result.failure()
        val session = app.tokenStore.current()
        if (session.token.isNullOrBlank() || session.offlineMode) {
            return Result.success()
        }

        val api = ApiClientFactory.create(session.serverUrl) { session.token }
        val dao = app.database.dao()

        // 1. Replay pending batch stocktake counts
        val pendingCounts = dao.pendingStockCounts()
        if (pendingCounts.isNotEmpty()) {
            try {
                val res = api.batchStocktake(
                    session.activeCompanyId,
                    BatchStocktakeRequest(
                        items = pendingCounts.map {
                            BatchStocktakeItemDto(
                                productId = it.productId,
                                warehouseId = it.warehouseId,
                                countedQuantity = it.countedQty
                            )
                        }
                    )
                )
                if (res.isSuccessful) {
                    dao.markStockCountsSynced(pendingCounts.map { it.id })
                }
            } catch (_: Exception) {
                return Result.retry()
            }
        }

        return Result.success()
    }

    companion object {
        private const val WORK_NAME = "neptune_periodic_sync"

        fun schedulePeriodic(context: Context) {
            val constraints = Constraints.Builder()
                .setRequiredNetworkType(NetworkType.CONNECTED)
                .build()
            val req = PeriodicWorkRequestBuilder<SyncWorker>(15, TimeUnit.MINUTES)
                .setConstraints(constraints)
                .build()
            androidx.work.WorkManager.getInstance(context).enqueueUniquePeriodicWork(
                WORK_NAME,
                ExistingPeriodicWorkPolicy.KEEP,
                req
            )
        }
    }
}
