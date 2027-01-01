package ir.neptuneerp.app.core.db

import androidx.room.Dao
import androidx.room.Insert
import androidx.room.OnConflictStrategy
import androidx.room.Query
import kotlinx.coroutines.flow.Flow

@Dao
interface NeptuneDao {
    // Cached Products
    @Query("SELECT * FROM cached_products ORDER BY name")
    fun observeProducts(): Flow<List<CachedProductEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun upsertProducts(items: List<CachedProductEntity>)

    // Cached Customers
    @Query("SELECT * FROM cached_customers ORDER BY name")
    fun observeCustomers(): Flow<List<CachedCustomerEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun upsertCustomers(items: List<CachedCustomerEntity>)

    // Outbox
    @Query("SELECT COUNT(*) FROM outbox_operations WHERE syncStatus = 'PENDING'")
    fun observePendingOutboxCount(): Flow<Int>

    @Query("SELECT * FROM outbox_operations WHERE syncStatus = 'PENDING' ORDER BY createdAt ASC")
    suspend fun pendingOutbox(): List<OutboxOperationEntity>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertOutbox(op: OutboxOperationEntity)

    @Query("UPDATE outbox_operations SET syncStatus = :status, attempts = attempts + 1, lastError = :err WHERE operationId = :id")
    suspend fun updateOutboxStatus(id: String, status: String, err: String?)

    // Local Orders (Retail/Van Sales)
    @Query("SELECT * FROM local_orders ORDER BY createdAt DESC")
    fun observeOrders(): Flow<List<LocalOrderEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertOrder(order: LocalOrderEntity)

    // Stocktake Batch Queue
    @Query("SELECT * FROM stock_count_items ORDER BY createdAt DESC")
    fun observeStockCounts(): Flow<List<StockCountItemEntity>>

    @Query("SELECT * FROM stock_count_items WHERE syncStatus = 'PENDING'")
    suspend fun pendingStockCounts(): List<StockCountItemEntity>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertStockCount(item: StockCountItemEntity)

    @Query("UPDATE stock_count_items SET syncStatus = 'SYNCED' WHERE id IN (:ids)")
    suspend fun markStockCountsSynced(ids: List<String>)

    @Query("DELETE FROM stock_count_items")
    suspend fun clearStockCounts()

    // Personal Finance (Phase 3 — Offline-First Private Vault)
    @Query("SELECT * FROM personal_transactions ORDER BY dateMillis DESC")
    fun observePersonalTransactions(): Flow<List<PersonalTransactionEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertPersonalTransaction(tx: PersonalTransactionEntity)

    @Query("DELETE FROM personal_transactions WHERE id = :id")
    suspend fun deletePersonalTransaction(id: String)

    @Query("SELECT * FROM personal_budgets ORDER BY category")
    fun observeBudgets(): Flow<List<PersonalBudgetEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun upsertBudget(budget: PersonalBudgetEntity)

    @Query("SELECT * FROM split_expenses ORDER BY createdAt DESC")
    fun observeSplitExpenses(): Flow<List<SplitExpenseEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertSplitExpense(expense: SplitExpenseEntity)

    @Query("DELETE FROM split_expenses WHERE id = :id")
    suspend fun deleteSplitExpense(id: String)

    // Print Queue
    @Query("SELECT * FROM print_queue ORDER BY createdAt DESC")
    fun observePrintQueue(): Flow<List<PrintQueueEntity>>

    @Insert(onConflict = OnConflictStrategy.REPLACE)
    suspend fun insertPrintJob(job: PrintQueueEntity)
}
