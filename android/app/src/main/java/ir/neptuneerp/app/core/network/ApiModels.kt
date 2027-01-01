package ir.neptuneerp.app.core.network

import com.google.gson.annotations.SerializedName

data class ApiEnvelope<T>(
    val data: T,
    val meta: ApiMeta? = null
)

data class ApiMeta(
    @SerializedName("current_page") val currentPage: Int? = null,
    @SerializedName("last_page") val lastPage: Int? = null,
    val total: Int? = null,
    val count: Int? = null
)

data class LoginRequest(
    val email: String,
    val password: String,
    @SerializedName("device_name") val deviceName: String = "neptune-android-app"
)

data class LoginResponse(
    val token: String,
    @SerializedName("token_type") val tokenType: String,
    val user: UserDto
)

data class UserDto(
    val id: Int,
    val name: String,
    val email: String,
    val username: String? = null,
    @SerializedName("ui_mode") val uiMode: String? = null
)

data class CompanyDto(
    val id: Int,
    val name: String,
    @SerializedName("fiscal_year") val fiscalYear: Int? = null,
    val currency: String? = "ریال",
    val edition: String? = "free",
    @SerializedName("enabled_modules") val enabledModules: List<String> = emptyList(),
    @SerializedName("tax_moadian_enabled") val taxMoadianEnabled: Boolean = false
)

data class MeResponse(
    val user: UserDto,
    val roles: List<String> = emptyList(),
    val permissions: List<String> = emptyList(),
    val companies: List<CompanyDto> = emptyList()
)

data class ReportSummaryDto(
    @SerializedName("company_id") val companyId: Int,
    val currency: String? = "ریال",
    @SerializedName("sales_today_amount") val salesTodayAmount: Double = 0.0,
    @SerializedName("sales_month_amount") val salesMonthAmount: Double = 0.0,
    @SerializedName("purchases_month_amount") val purchasesMonthAmount: Double = 0.0,
    @SerializedName("customers_count") val customersCount: Int = 0,
    @SerializedName("products_count") val productsCount: Int = 0,
    @SerializedName("upcoming_cheques_7d") val upcomingCheques7d: Int = 0
)

data class MobileDashboardDto(
    @SerializedName("company_id") val companyId: Int,
    @SerializedName("sales_today_count") val salesTodayCount: Int = 0,
    @SerializedName("sales_month_count") val salesMonthCount: Int = 0,
    @SerializedName("total_products") val totalProducts: Int = 0,
    @SerializedName("low_stock_count") val lowStockCount: Int = 0,
    @SerializedName("upcoming_cheques_7d_count") val upcomingCheques7dCount: Int = 0,
    val warehouses: List<WarehouseDto> = emptyList()
)

data class WarehouseDto(val id: Int, val name: String)

data class CustomerDto(
    val id: Int,
    val name: String,
    val mobile: String? = null,
    val phone: String? = null,
    val address: String? = null,
    val balance: Double = 0.0,
    val credit: Double = 0.0
)

data class CreateCustomerRequest(
    val name: String,
    val mobile: String? = null,
    val address: String? = null
)

data class ProductDto(
    val id: Int,
    val code: String? = null,
    val barcode: String? = null,
    val name: String,
    @SerializedName("selling_price") val sellingPrice: Double = 0.0,
    @SerializedName(value = "quantity", alternate = ["total_quantity"]) val quantity: Double = 0.0,
    @SerializedName("quantity_warning") val quantityWarning: Double = 0.0
)

data class BatchStocktakeRequest(
    val items: List<BatchStocktakeItemDto>
)

data class BatchStocktakeItemDto(
    @SerializedName("product_id") val productId: Int,
    @SerializedName("warehouse_id") val warehouseId: Int,
    @SerializedName("counted_quantity") val countedQuantity: Double
)

data class BatchStocktakeResponse(
    val count: Int
)

data class ApprovalItemDto(
    val type: String,
    val id: Int,
    val title: String,
    val subtitle: String = "",
    val amount: Double? = null,
    val date: String? = null,
    val status: String = ""
)

data class ApprovalDecisionRequest(val action: String)

data class SalesRouteDto(
    val id: Int,
    val title: String,
    val code: String? = null,
    val customers: List<CustomerDto> = emptyList()
)

data class VisitPlanDto(
    val id: Int,
    @SerializedName("plan_date") val planDate: String? = null,
    val status: String? = null,
    val route: SalesRouteDto? = null
)

data class PromotionDto(
    val id: Int,
    val title: String,
    val type: String? = null
)

data class VisitCheckinRequest(
    @SerializedName("customer_id") val customerId: Int,
    @SerializedName("visit_plan_id") val visitPlanId: Int? = null,
    val status: String = "checked_in",
    val reason: String? = null,
    val notes: String? = null,
    val latitude: Double? = null,
    val longitude: Double? = null
)

data class VisitCheckinDto(
    val id: Int,
    @SerializedName("customer_id") val customerId: Int,
    val status: String,
    val reason: String? = null,
    @SerializedName("checked_in_at") val checkedInAt: String? = null
)

data class DailySettlementRequest(
    @SerializedName("settlement_date") val settlementDate: String,
    @SerializedName("total_invoiced_amount") val totalInvoicedAmount: Double,
    @SerializedName("cash_collected") val cashCollected: Double,
    @SerializedName("pos_collected") val posCollected: Double,
    @SerializedName("cheque_collected") val chequeCollected: Double,
    val submit: Boolean = true
)

data class DailySettlementDto(
    val id: Int,
    @SerializedName("settlement_date") val settlementDate: String? = null,
    @SerializedName("total_invoiced_amount") val totalInvoicedAmount: Double = 0.0,
    @SerializedName("cash_collected") val cashCollected: Double = 0.0,
    @SerializedName("pos_collected") val posCollected: Double = 0.0,
    @SerializedName("cheque_collected") val chequeCollected: Double = 0.0,
    val status: String? = null
)

data class DeliveryProofRequest(
    @SerializedName("invoice_id") val invoiceId: Int,
    @SerializedName("customer_id") val customerId: Int? = null,
    @SerializedName("recipient_name") val recipientName: String,
    val notes: String? = null,
    val latitude: Double? = null,
    val longitude: Double? = null
)

data class ChequeDto(
    val id: Int,
    val title: String? = null,
    val amount: Double = 0.0,
    @SerializedName("due_date") val dueDate: String? = null,
    @SerializedName("sayad_number") val sayadNumber: String? = null,
    val status: Any? = null,
    val customer: CustomerDto? = null
)

data class MarketQuoteDto(
    val symbol: String? = null,
    @SerializedName("title_fa") val titleFa: String? = null,
    val price: Double = 0.0,
    @SerializedName("change_percent") val changePercent: Double = 0.0
)

data class MoadianStatusDto(
    val licensed: Boolean = false,
    @SerializedName("total_recent") val totalRecent: Int = 0
)

data class InstallmentContractDto(
    val id: Int,
    @SerializedName("contract_number") val contractNumber: String? = null,
    @SerializedName("total_amount") val totalAmount: Double = 0.0,
    @SerializedName("tenor_months") val tenorMonths: Int = 0,
    val status: String? = null,
    val customer: CustomerDto? = null
)

data class TradeExchangeDto(
    val id: Int,
    val title: String? = null,
    val status: String? = null,
    val customer: CustomerDto? = null
)

data class CopilotChatRequest(
    val message: String,
    @SerializedName("conversation_id") val conversationId: Int? = null
)

data class CopilotChatResponse(
    @SerializedName("conversation_id") val conversationId: Int? = null,
    @SerializedName("assistant_message") val assistantMessage: CopilotMessageDto? = null
)

data class CopilotMessageDto(
    val content: String? = null
)
