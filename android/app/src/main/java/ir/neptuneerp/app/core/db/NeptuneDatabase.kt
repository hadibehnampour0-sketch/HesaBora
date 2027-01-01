package ir.neptuneerp.app.core.db

import android.content.Context
import androidx.room.Database
import androidx.room.Room
import androidx.room.RoomDatabase

@Database(
    entities = [
        CachedProductEntity::class,
        CachedCustomerEntity::class,
        OutboxOperationEntity::class,
        LocalOrderEntity::class,
        StockCountItemEntity::class,
        PersonalTransactionEntity::class,
        PersonalBudgetEntity::class,
        SplitExpenseEntity::class,
        PrintQueueEntity::class
    ],
    version = 1,
    exportSchema = false
)
abstract class NeptuneDatabase : RoomDatabase() {
    abstract fun dao(): NeptuneDao

    companion object {
        @Volatile
        private var INSTANCE: NeptuneDatabase? = null

        fun getInstance(context: Context): NeptuneDatabase {
            return INSTANCE ?: synchronized(this) {
                INSTANCE ?: Room.databaseBuilder(
                    context.applicationContext,
                    NeptuneDatabase::class.java,
                    "neptune_erp_offline.db"
                ).fallbackToDestructiveMigration().build().also { INSTANCE = it }
            }
        }
    }
}
