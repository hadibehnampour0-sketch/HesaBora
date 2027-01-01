package ir.neptuneerp.app.core.db

import androidx.room.Entity
import androidx.room.PrimaryKey
import java.util.UUID

@Entity(tableName = "cached_products")
data class CachedProductEntity(
    @PrimaryKey val id: Int,
    val code: String?,
    val barcode: String?,
    val name: String,
    val sellingPrice: Double,
    val quantity: Double,
    val updatedAt: Long = System.currentTimeMillis()
)

@Entity(tableName = "cached_customers")
data class CachedCustomerEntity(
    @PrimaryKey val id: Int,
    val name: String,
    val mobile: String?,
    val address: String?,
    val balance: Double,
    val credit: Double,
    val updatedAt: Long = System.currentTimeMillis()
)

@Entity(tableName = "outbox_operations")
data class OutboxOperationEntity(
    @PrimaryKey val operationId: String = UUID.randomUUID().toString(),
    val entityType: String,
    val payloadJson: String,
    val syncStatus: String = "PENDING", // PENDING | SYNCED | CONFLICT | REJECTED
    val attempts: Int = 0,
    val lastError: String? = null,
    val createdAt: Long = System.currentTimeMillis()
)

@Entity(tableName = "local_orders")
data class LocalOrderEntity(
    @PrimaryKey val localId: String = UUID.randomUUID().toString(),
    val customerId: Int?,
    val customerName: String,
    val totalAmount: Double,
    val discount: Double,
    val paymentMethod: String, // CASH | POS | CREDIT | SPLIT
    val itemsJson: String,
    val syncStatus: String = "PENDING",
    val createdAt: Long = System.currentTimeMillis()
)

@Entity(tableName = "stock_count_items")
data class StockCountItemEntity(
    @PrimaryKey val id: String = UUID.randomUUID().toString(),
    val productId: Int,
    val productName: String,
    val barcode: String?,
    val warehouseId: Int,
    val systemQty: Double,
    val countedQty: Double,
    val syncStatus: String = "PENDING",
    val createdAt: Long = System.currentTimeMillis()
)

@Entity(tableName = "personal_transactions")
data class PersonalTransactionEntity(
    @PrimaryKey val id: String = UUID.randomUUID().toString(),
    val kind: String, // EXPENSE | INCOME | TRANSFER
    val amount: Double,
    val category: String,
    val wallet: String,
    val title: String,
    val source: String = "MANUAL", // MANUAL | SMS_DRAFT
    val dateMillis: Long = System.currentTimeMillis()
)

@Entity(tableName = "personal_budgets")
data class PersonalBudgetEntity(
    @PrimaryKey val category: String,
    val monthlyLimit: Double
)

@Entity(tableName = "split_expenses")
data class SplitExpenseEntity(
    @PrimaryKey val id: String = UUID.randomUUID().toString(),
    val title: String,
    val paidBy: String,
    val participantsCsv: String,
    val totalAmount: Double,
    val createdAt: Long = System.currentTimeMillis()
)

@Entity(tableName = "print_queue")
data class PrintQueueEntity(
    @PrimaryKey val id: String = UUID.randomUUID().toString(),
    val title: String,
    val paperWidthMm: Int = 58,
    val payloadJson: String,
    val attempts: Int = 0,
    val status: String = "QUEUED",
    val createdAt: Long = System.currentTimeMillis()
)
