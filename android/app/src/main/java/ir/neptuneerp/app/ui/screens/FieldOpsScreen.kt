package ir.neptuneerp.app.ui.screens

import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.Button
import androidx.compose.material3.Card
import androidx.compose.material3.FilterChip
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedButton
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import ir.neptuneerp.app.core.network.DailySettlementRequest
import ir.neptuneerp.app.core.network.DeliveryProofRequest
import ir.neptuneerp.app.core.network.NeptuneApiService
import ir.neptuneerp.app.core.network.PromotionDto
import ir.neptuneerp.app.core.network.SalesRouteDto
import ir.neptuneerp.app.core.network.SessionState
import ir.neptuneerp.app.core.network.VisitCheckinRequest
import ir.neptuneerp.app.core.network.VisitPlanDto
import ir.neptuneerp.app.ui.theme.formatMoney
import kotlinx.coroutines.launch
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale

@Composable
fun FieldOpsScreen(
    session: SessionState,
    api: NeptuneApiService?
) {
    val scope = rememberCoroutineScope()
    var routes by remember { mutableStateOf<List<SalesRouteDto>>(emptyList()) }
    var plans by remember { mutableStateOf<List<VisitPlanDto>>(emptyList()) }
    var promotions by remember { mutableStateOf<List<PromotionDto>>(emptyList()) }
    var statusMsg by remember { mutableStateOf<String?>(null) }

    // Daily Settlement form
    var invoicedInput by remember { mutableStateOf("") }
    var cashInput by remember { mutableStateOf("") }
    var posInput by remember { mutableStateOf("") }
    var chequeInput by remember { mutableStateOf("") }

    // Failed visit / checkin form
    var failReason by remember { mutableStateOf("عدم نیاز فعلی فروشگاه") }
    var podInvoiceId by remember { mutableStateOf("") }
    var podRecipient by remember { mutableStateOf("") }

    LaunchedEffect(session.activeCompanyId, session.token) {
        if (api != null && !session.offlineMode) {
            runCatching { api.salesRoutes(session.activeCompanyId) }.getOrNull()?.body()?.data?.let { routes = it }
            runCatching { api.visitPlans(session.activeCompanyId, 1) }.getOrNull()?.body()?.data?.let { plans = it }
            runCatching { api.promotions(session.activeCompanyId) }.getOrNull()?.body()?.data?.let { promotions = it }
        }
    }

    val variance = (cashInput.toDoubleOrNull() ?: 0.0) +
        (posInput.toDoubleOrNull() ?: 0.0) +
        (chequeInput.toDoubleOrNull() ?: 0.0) -
        (invoicedInput.toDoubleOrNull() ?: 0.0)

    LazyColumn(
        modifier = Modifier.fillMaxSize().padding(12.dp),
        verticalArrangement = Arrangement.spacedBy(10.dp)
    ) {
        item { Text("پخش مویرگی، ویزیتوری و تحویل (SFA / Van Sales)", style = MaterialTheme.typography.titleLarge) }
        statusMsg?.let { item { Text(it, color = MaterialTheme.colorScheme.tertiary, fontWeight = FontWeight.Bold) } }

        // Promotions / Bonus Goods
        if (promotions.isNotEmpty()) {
            item { Text("🎁 طرح‌های تشویقی و اشانتیون فعال", style = MaterialTheme.typography.titleMedium) }
            items(promotions, key = { it.id }) { p ->
                Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(12.dp)) {
                    Text(p.title, modifier = Modifier.padding(12.dp), fontWeight = FontWeight.Bold)
                }
            }
        }

        // Routes & GPS Check-in
        item { Text("📍 مسیرها و برنامه ویزیت امروز", style = MaterialTheme.typography.titleMedium) }
        if (routes.isEmpty() && plans.isEmpty()) {
            item { Text("مسیر یا برنامه ویزیتی برای امروز تعریف نشده است.", color = MaterialTheme.colorScheme.onSurfaceVariant) }
        } else {
            items(routes, key = { it.id }) { route ->
                Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(14.dp)) {
                    Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(6.dp)) {
                        Text(route.title, fontWeight = FontWeight.Bold)
                        route.customers.forEach { cust ->
                            Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                                Text(cust.name)
                                Row(horizontalArrangement = Arrangement.spacedBy(6.dp)) {
                                    OutlinedButton(onClick = {
                                        scope.launch {
                                            val res = runCatching {
                                                api?.checkinVisit(
                                                    session.activeCompanyId,
                                                    VisitCheckinRequest(customerId = cust.id, status = "checked_in")
                                                )
                                            }.getOrNull()
                                            statusMsg = if (res?.isSuccessful == true) "چک‌این ${cust.name} ثبت شد." else "خطا در ثبت چک‌این."
                                        }
                                    }) { Text("چک‌این") }
                                    OutlinedButton(onClick = {
                                        scope.launch {
                                            val res = runCatching {
                                                api?.checkinVisit(
                                                    session.activeCompanyId,
                                                    VisitCheckinRequest(customerId = cust.id, status = "no_order", reason = failReason)
                                                )
                                            }.getOrNull()
                                            statusMsg = if (res?.isSuccessful == true) "ویزیت ناموفق (${cust.name}) ثبت شد." else "خطا در ثبت."
                                        }
                                    }) { Text("عدم سفارش") }
                                }
                            }
                        }
                    }
                }
            }
        }

        item {
            Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(14.dp)) {
                Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(6.dp)) {
                    Text("دلیل پیش‌فرض عدم سفارش", fontWeight = FontWeight.Bold)
                    Row(horizontalArrangement = Arrangement.spacedBy(6.dp)) {
                        listOf("عدم نیاز فعلی فروشگاه", "بسته بودن", "اختلاف قیمت", "بدهی معوق").forEach { reason ->
                            FilterChip(selected = failReason == reason, onClick = { failReason = reason }, label = { Text(reason) })
                        }
                    }
                }
            }
        }

        // Delivery Proof (POD)
        item {
            Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(14.dp)) {
                Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("✍️ تایید تحویل سفارش (Proof of Delivery)", fontWeight = FontWeight.Bold)
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(value = podInvoiceId, onValueChange = { podInvoiceId = it }, label = { Text("شناسه فاکتور") }, modifier = Modifier.weight(1f), singleLine = true)
                        OutlinedTextField(value = podRecipient, onValueChange = { podRecipient = it }, label = { Text("نام تحویل‌گیرنده") }, modifier = Modifier.weight(1.5f), singleLine = true)
                    }
                    Button(
                        onClick = {
                            val invId = podInvoiceId.toIntOrNull() ?: return@Button
                            scope.launch {
                                val res = runCatching {
                                    api?.submitDeliveryProof(
                                        session.activeCompanyId,
                                        DeliveryProofRequest(invoiceId = invId, recipientName = podRecipient.ifBlank { "تحویل‌گیرنده" })
                                    )
                                }.getOrNull()
                                statusMsg = if (res?.isSuccessful == true) "رسید تحویل فاکتور #$invId ثبت شد." else "خطا در ثبت رسید تحویل."
                            }
                        },
                        modifier = Modifier.fillMaxWidth()
                    ) { Text("ثبت تایید تحویل") }
                }
            }
        }

        // Daily Settlement
        item {
            Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(16.dp)) {
                Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("🧾 تسویه روزانه با صندوق‌دار", fontWeight = FontWeight.Bold)
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(value = invoicedInput, onValueChange = { invoicedInput = it }, label = { Text("جمع فاکتورها") }, modifier = Modifier.weight(1f), singleLine = true)
                        OutlinedTextField(value = cashInput, onValueChange = { cashInput = it }, label = { Text("نقد وصولی") }, modifier = Modifier.weight(1f), singleLine = true)
                    }
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(value = posInput, onValueChange = { posInput = it }, label = { Text("کارتخوان") }, modifier = Modifier.weight(1f), singleLine = true)
                        OutlinedTextField(value = chequeInput, onValueChange = { chequeInput = it }, label = { Text("چک صیادی") }, modifier = Modifier.weight(1f), singleLine = true)
                    }
                    Text(
                        "اختلاف تسویه: ${formatMoney(variance)} ${session.currency}",
                        color = if (variance == 0.0) MaterialTheme.colorScheme.tertiary else MaterialTheme.colorScheme.error,
                        fontWeight = FontWeight.Bold
                    )
                    Button(
                        onClick = {
                            val today = SimpleDateFormat("yyyy-MM-dd", Locale.US).format(Date())
                            scope.launch {
                                val res = runCatching {
                                    api?.submitSettlement(
                                        session.activeCompanyId,
                                        DailySettlementRequest(
                                            settlementDate = today,
                                            totalInvoicedAmount = invoicedInput.toDoubleOrNull() ?: 0.0,
                                            cashCollected = cashInput.toDoubleOrNull() ?: 0.0,
                                            posCollected = posInput.toDoubleOrNull() ?: 0.0,
                                            chequeCollected = chequeInput.toDoubleOrNull() ?: 0.0,
                                            submit = true
                                        )
                                    )
                                }.getOrNull()
                                statusMsg = if (res?.isSuccessful == true) "تسویه روزانه برای تایید صندوق‌دار ارسال شد." else "خطا در ارسال تسویه."
                            }
                        },
                        modifier = Modifier.fillMaxWidth()
                    ) { Text("ارسال تسویه روزانه") }
                }
            }
        }
    }
}
