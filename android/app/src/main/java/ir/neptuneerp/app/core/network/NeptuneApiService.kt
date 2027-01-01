package ir.neptuneerp.app.core.network

import retrofit2.Response
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.POST
import retrofit2.http.Path
import retrofit2.http.Query

interface NeptuneApiService {
    @POST("api/v1/auth/login")
    suspend fun login(@Body request: LoginRequest): Response<ApiEnvelope<LoginResponse>>

    @GET("api/v1/auth/me")
    suspend fun me(): Response<ApiEnvelope<MeResponse>>

    @POST("api/v1/auth/logout")
    suspend fun logout(): Response<ApiEnvelope<Map<String, Any>>>

    @GET("api/v1/companies/{company}/reports/summary")
    suspend fun reportSummary(@Path("company") companyId: Int): Response<ApiEnvelope<ReportSummaryDto>>

    @GET("api/v1/companies/{company}/mobile/dashboard")
    suspend fun mobileDashboard(@Path("company") companyId: Int): Response<ApiEnvelope<MobileDashboardDto>>

    @GET("api/v1/companies/{company}/mobile/products/barcode/{barcode}")
    suspend fun lookupBarcode(
        @Path("company") companyId: Int,
        @Path("barcode") barcode: String
    ): Response<ApiEnvelope<ProductDto>>

    @POST("api/v1/companies/{company}/mobile/stocktake/batch")
    suspend fun batchStocktake(
        @Path("company") companyId: Int,
        @Body request: BatchStocktakeRequest
    ): Response<ApiEnvelope<BatchStocktakeResponse>>

    @GET("api/v1/companies/{company}/customers")
    suspend fun customers(
        @Path("company") companyId: Int,
        @Query("q") query: String = ""
    ): Response<ApiEnvelope<List<CustomerDto>>>

    @POST("api/v1/companies/{company}/customers")
    suspend fun createCustomer(
        @Path("company") companyId: Int,
        @Body request: CreateCustomerRequest
    ): Response<ApiEnvelope<CustomerDto>>

    @GET("api/v1/companies/{company}/products")
    suspend fun products(
        @Path("company") companyId: Int,
        @Query("q") query: String = ""
    ): Response<ApiEnvelope<List<ProductDto>>>

    @GET("api/v1/companies/{company}/approvals")
    suspend fun approvals(@Path("company") companyId: Int): Response<ApiEnvelope<List<ApprovalItemDto>>>

    @POST("api/v1/companies/{company}/approvals/{type}/{id}/decide")
    suspend fun decideApproval(
        @Path("company") companyId: Int,
        @Path("type") type: String,
        @Path("id") id: Int,
        @Body request: ApprovalDecisionRequest
    ): Response<ApiEnvelope<Map<String, Any>>>

    @GET("api/v1/companies/{company}/field-ops/sales-routes")
    suspend fun salesRoutes(@Path("company") companyId: Int): Response<ApiEnvelope<List<SalesRouteDto>>>

    @GET("api/v1/companies/{company}/field-ops/visit-plans")
    suspend fun visitPlans(
        @Path("company") companyId: Int,
        @Query("mine") mine: Int = 1
    ): Response<ApiEnvelope<List<VisitPlanDto>>>

    @GET("api/v1/companies/{company}/field-ops/promotions")
    suspend fun promotions(@Path("company") companyId: Int): Response<ApiEnvelope<List<PromotionDto>>>

    @POST("api/v1/companies/{company}/field-ops/visit-checkins")
    suspend fun checkinVisit(
        @Path("company") companyId: Int,
        @Body request: VisitCheckinRequest
    ): Response<ApiEnvelope<VisitCheckinDto>>

    @GET("api/v1/companies/{company}/field-ops/daily-settlements")
    suspend fun dailySettlements(@Path("company") companyId: Int): Response<ApiEnvelope<List<DailySettlementDto>>>

    @POST("api/v1/companies/{company}/field-ops/daily-settlements")
    suspend fun submitSettlement(
        @Path("company") companyId: Int,
        @Body request: DailySettlementRequest
    ): Response<ApiEnvelope<DailySettlementDto>>

    @POST("api/v1/companies/{company}/field-ops/delivery-proofs")
    suspend fun submitDeliveryProof(
        @Path("company") companyId: Int,
        @Body request: DeliveryProofRequest
    ): Response<ApiEnvelope<Map<String, Any>>>

    @GET("api/v1/companies/{company}/cheques")
    suspend fun cheques(@Path("company") companyId: Int): Response<ApiEnvelope<List<ChequeDto>>>

    @GET("api/v1/companies/{company}/market-quotes")
    suspend fun marketQuotes(@Path("company") companyId: Int): Response<ApiEnvelope<List<MarketQuoteDto>>>

    @GET("api/v1/companies/{company}/moadian/status")
    suspend fun moadianStatus(@Path("company") companyId: Int): Response<ApiEnvelope<MoadianStatusDto>>

    @GET("api/v1/companies/{company}/financing/contracts")
    suspend fun financingContracts(@Path("company") companyId: Int): Response<ApiEnvelope<List<InstallmentContractDto>>>

    @GET("api/v1/companies/{company}/trades")
    suspend fun trades(@Path("company") companyId: Int): Response<ApiEnvelope<List<TradeExchangeDto>>>

    @POST("api/v1/companies/{company}/copilot/chat")
    suspend fun copilotChat(
        @Path("company") companyId: Int,
        @Body request: CopilotChatRequest
    ): Response<ApiEnvelope<CopilotChatResponse>>
}
