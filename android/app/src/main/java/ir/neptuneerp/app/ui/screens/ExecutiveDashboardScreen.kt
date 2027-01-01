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
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedButton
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
import ir.neptuneerp.app.core.network.ApprovalDecisionRequest
import ir.neptuneerp.app.core.network.ApprovalItemDto
import ir.neptuneerp.app.core.network.ChequeDto
import ir.neptuneerp.app.core.network.MarketQuoteDto
import ir.neptuneerp.app.core.network.NeptuneApiService
import ir.neptuneerp.app.core.network.ReportSummaryDto
import ir.neptuneerp.app.core.network.SessionState
import ir.neptuneerp.app.ui.theme.formatMoney
import kotlinx.coroutines.launch

@Composable
fun ExecutiveDashboardScreen(
    session: SessionState,
    api: NeptuneApiService?
) {
    val scope = rememberCoroutineScope()
    var summary by remember { mutableStateOf<ReportSummaryDto?>(null) }
    var approvals by remember { mutableStateOf<List<ApprovalItemDto>>(emptyList()) }
    var cheques by remember { mutableStateOf<List<ChequeDto>>(emptyList()) }
    var quotes by remember { mutableStateOf<List<MarketQuoteDto>>(emptyList()) }
    var moadianLicensed by remember { mutableStateOf(session.taxMoadianEnabled) }
    var statusMsg by remember { mutableStateOf<String?>(null) }

    fun refresh() {
        if (api == null || session.offlineMode) return
        scope.launch {
            runCatching { api.reportSummary(session.activeCompanyId) }.getOrNull()?.body()?.data?.let { summary = it }
            runCatching { api.approvals(session.activeCompanyId) }.getOrNull()?.body()?.data?.let { approvals = it }
            runCatching { api.cheques(session.activeCompanyId) }.getOrNull()?.body()?.data?.let { cheques = it }
            runCatching { api.marketQuotes(session.activeCompanyId) }.getOrNull()?.body()?.data?.let { quotes = it }
            val mRes = runCatching { api.moadianStatus(session.activeCompanyId) }.getOrNull()
            moadianLicensed = mRes?.isSuccessful == true
        }
    }

    LaunchedEffect(session.activeCompanyId, session.token) { refresh() }

    LazyColumn(
        modifier = Modifier.fillMaxSize().padding(12.dp),
        verticalArrangement = Arrangement.spacedBy(10.dp)
    ) {
        item {
            Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                Text("داشبورد مدیریتی و شرکتی", style = MaterialTheme.typography.titleLarge)
                OutlinedButton(onClick = { refresh() }) { Text("بروزرسانی") }
            }
        }

        statusMsg?.let { item { Text(it, color = MaterialTheme.colorScheme.tertiary, fontWeight = FontWeight.Bold) } }

        item {
            Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                KpiCard("فروش امروز", "${formatMoney(summary?.salesTodayAmount ?: 0.0)} ${session.currency}", Modifier.weight(1f))
                KpiCard("فروش ماه", "${formatMoney(summary?.salesMonthAmount ?: 0.0)} ${session.currency}", Modifier.weight(1f))
            }
        }
        item {
            Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                KpiCard("مشتریان", "${summary?.customersCount ?: 0}", Modifier.weight(1f))
                KpiCard("چک‌های ۷ روز آینده", "${summary?.upcomingCheques7d ?: 0}", Modifier.weight(1f))
            }
        }

        // Paid-only Moadian Card
        item {
            Card(
                modifier = Modifier.fillMaxWidth(),
                shape = RoundedCornerShape(16.dp),
                colors = CardDefaults.cardColors(
                    containerColor = if (moadianLicensed) MaterialTheme.colorScheme.tertiary.copy(alpha = 0.12f)
                    else MaterialTheme.colorScheme.primary.copy(alpha = 0.10f)
                )
            ) {
                Column(modifier = Modifier.padding(14.dp), verticalArrangement = Arrangement.spacedBy(4.dp)) {
                    Text(
                        if (moadianLicensed) "🏛️ سامانه مودیان: فعال" else "🔒 سامانه مودیان (ماژول پولی)",
                        fontWeight = FontWeight.Bold
                    )
                    Text(
                        if (moadianLicensed) "ارسال مستقیم صورت‌حساب الکترونیکی برای این شرکت فعال است."
                        else "این ماژول صرفاً در پلن‌های پولی (پایه به بالا) ارائه می‌شود و شامل بروزرسانی مداوم مالیاتی است."
                    )
                }
            }
        }

        if (quotes.isNotEmpty()) {
            item { Text("مظنه زنده بازار", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold) }
            item {
                Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                    quotes.take(3).forEach { q ->
                        KpiCard(q.titleFa ?: q.symbol.orEmpty(), formatMoney(q.price), Modifier.weight(1f))
                    }
                }
            }
        }

        item { Text("کارتابل تاییدات مدیر (${approvals.size})", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold) }
        if (approvals.isEmpty()) {
            item { Text("موردی در انتظار تایید نیست.", color = MaterialTheme.colorScheme.onSurfaceVariant) }
        } else {
            items(approvals, key = { "${it.type}-${it.id}" }) { item ->
                Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(14.dp)) {
                    Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(6.dp)) {
                        Text(item.title, fontWeight = FontWeight.Bold)
                        Text("${item.subtitle} ${item.amount?.let { "• ${formatMoney(it)} ${session.currency}" } ?: ""}")
                        Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                            Button(onClick = {
                                scope.launch {
                                    val res = runCatching {
                                        api?.decideApproval(session.activeCompanyId, item.type, item.id, ApprovalDecisionRequest("approve"))
                                    }.getOrNull()
                                    if (res?.isSuccessful == true) {
                                        statusMsg = "«${item.title}» تایید شد."
                                        refresh()
                                    }
                                }
                            }, modifier = Modifier.weight(1f)) { Text("✓ تایید") }
                            OutlinedButton(onClick = {
                                scope.launch {
                                    val res = runCatching {
                                        api?.decideApproval(session.activeCompanyId, item.type, item.id, ApprovalDecisionRequest("reject"))
                                    }.getOrNull()
                                    if (res?.isSuccessful == true) {
                                        statusMsg = "«${item.title}» رد شد."
                                        refresh()
                                    }
                                }
                            }, modifier = Modifier.weight(1f)) { Text("✕ رد") }
                        }
                    }
                }
            }
        }

        if (cheques.isNotEmpty()) {
            item { Text("چک‌های صیادی نزدیک سررسید", style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold) }
            items(cheques.take(5), key = { it.id }) { ch ->
                Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(12.dp)) {
                    Row(modifier = Modifier.fillMaxWidth().padding(12.dp), horizontalArrangement = Arrangement.SpaceBetween) {
                        Column {
                            Text(ch.title ?: "چک صیادی", fontWeight = FontWeight.Bold)
                            Text("سررسید: ${ch.dueDate ?: "---"} | صیاد: ${ch.sayadNumber ?: "---"}")
                        }
                        Text("${formatMoney(ch.amount)} ${session.currency}", fontWeight = FontWeight.Bold)
                    }
                }
            }
        }
    }
}

@Composable
private fun KpiCard(title: String, value: String, modifier: Modifier = Modifier) {
    Card(modifier = modifier, shape = RoundedCornerShape(16.dp)) {
        Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(4.dp)) {
            Text(title, style = MaterialTheme.typography.labelSmall, color = MaterialTheme.colorScheme.onSurfaceVariant)
            Text(value, style = MaterialTheme.typography.titleMedium, fontWeight = FontWeight.Bold)
        }
    }
}
