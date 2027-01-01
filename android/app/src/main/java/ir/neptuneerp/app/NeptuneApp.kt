package ir.neptuneerp.app

import android.app.Application
import ir.neptuneerp.app.core.db.NeptuneDatabase
import ir.neptuneerp.app.core.network.TokenStore
import ir.neptuneerp.app.core.sync.SyncWorker

class NeptuneApp : Application() {
    lateinit var database: NeptuneDatabase
        private set
    lateinit var tokenStore: TokenStore
        private set

    override fun onCreate() {
        super.onCreate()
        database = NeptuneDatabase.getInstance(this)
        tokenStore = TokenStore(this)
        SyncWorker.schedulePeriodic(this)
    }
}
