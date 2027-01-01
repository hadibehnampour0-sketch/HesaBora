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
import androidx.compose.material3.Card
import androidx.compose.material3.FilterChip
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import ir.neptuneerp.app.core.network.InstallmentContractDto
import ir.neptuneerp.app.core.network.NeptuneApiService
import ir.neptuneerp.app.core.network.SessionState
import ir.neptuneerp.app.core.network.TradeExchangeDto
import ir.neptuneerp.app.ui.theme.formatMoney
import kotlin.math.pow

@Composable
fun FinancingAndTradesScreen(session: SessionState, api: NeptuneApiService?) {
    var totalPrice by remember { mutableStateOf("100000000") }
    var downPayment by remember { mutableStateOf("20000000") }
    var months by remember { mutableStateOf("12") }
    var rate by remember { mutableStateOf("3.5") }
    var method by remember { mutableStateOf("MARKET") }

    var contracts by remember { mutableStateOf<List<InstallmentContractDto>>(emptyList()) }
    var trades by remember { mutableStateOf<List<TradeExchangeDto>>(emptyList()) }

    LaunchedEffect(session.activeCompanyId, session.token) {
        if (api != null && !session.offlineMode) {
            runCatching { api.financingContracts(session.activeCompanyId) }.getOrNull()?.body()?.data?.let { contracts = it }
            runCatching { api.trades(session.activeCompanyId) }.getOrNull()?.body()?.data?.let { trades = it }
        }
    }

    val principal = ((totalPrice.toDoubleOrNull() ?: 0.0) - (downPayment.toDoubleOrNull() ?: 0.0)).coerceAtLeast(0.0)
    val n = (months.toIntOrNull() ?: 1).coerceAtLeast(1)
    val r = rate.toDoubleOrNull() ?: 0.0
    val monthlyPayment = if (method == "BANK") {
        val mRate = (r / 100.0) / 12.0
        if (mRate <= 0) principal / n else {
            val f = (1 + mRate).pow(n)
            principal * (mRate * f) / (f - 1)
        }
    } else {
        (principal + principal * (r / 100.0) * n) / n
    }

    LazyColumn(modifier = Modifier.fillMaxSize().padding(12.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
        item { Text("فروش اقساطی، وثایق و تهاتر کالا", style = MaterialTheme.typography.titleLarge) }

        item {
            Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(16.dp)) {
                Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("محاسبه‌گر آنی اقساط (${session.currency})", fontWeight = FontWeight.Bold)
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        FilterChip(selected = method == "MARKET", onClick = { method = "MARKET" }, label = { Text("سود ماهانه بازاری") })
                        FilterChip(selected = method == "BANK", onClick = { method = "BANK" }, label = { Text("فرمول بانکی PMT") })
                    }
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(value = totalPrice, onValueChange = { totalPrice = it }, label = { Text("مبلغ کل") }, modifier = Modifier.weight(1f), singleLine = true)
                        OutlinedTextField(value = downPayment, onValueChange = { downPayment = it }, label = { Text("پیش‌پرداخت") }, modifier = Modifier.weight(1f), singleLine = true)
                    }
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(value = months, onValueChange = { months = it }, label = { Text("تعداد ماه") }, modifier = Modifier.weight(1f), singleLine = true)
                        OutlinedTextField(value = rate, onValueChange = { rate = it }, label = { Text(if (method == "BANK") "نرخ سالانه %" else "نرخ ماهانه %") }, modifier = Modifier.weight(1f), singleLine = true)
                    }
                    Text("اصل تسهیلات: ${formatMoney(principal)} ${session.currency}")
                    Text("مبلغ هر قسط: ${formatMoney(monthlyPayment)} ${session.currency}", fontWeight = FontWeight.Bold, color = MaterialTheme.colorScheme.tertiary)
                }
            }
        }

        if (contracts.isNotEmpty()) {
            item { Text("قراردادهای اقساطی ثبت‌شده", style = MaterialTheme.typography.titleMedium) }
            items(contracts, key = { it.id }) { c ->
                Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(12.dp)) {
                    Column(modifier = Modifier.padding(12.dp)) {
                        Text("${c.contractNumber ?: "قرارداد #${c.id}"} — ${c.customer?.name ?: ""}", fontWeight = FontWeight.Bold)
                        Text("مبلغ کل: ${formatMoney(c.totalAmount)} ${session.currency} • ${c.tenorMonths} قسط")
                    }
                }
            }
        }

        if (trades.isNotEmpty()) {
            item { Text("تبادل و تهاتر کالا با همکاران", style = MaterialTheme.typography.titleMedium) }
            items(trades, key = { it.id }) { t ->
                Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(12.dp)) {
                    Column(modifier = Modifier.padding(12.dp)) {
                        Text(t.title ?: "تهاتر #${t.id}", fontWeight = FontWeight.Bold)
                        Text("طرف حساب: ${t.customer?.name ?: "---"} • وضعیت: ${t.status ?: "---"}")
                    }
                }
            }
        }
    }
}
