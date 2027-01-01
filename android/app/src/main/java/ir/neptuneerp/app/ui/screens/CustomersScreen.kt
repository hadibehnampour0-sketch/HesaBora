package ir.neptuneerp.app.ui.screens

import android.content.Intent
import android.net.Uri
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
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedButton
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import ir.neptuneerp.app.core.db.CachedCustomerEntity
import ir.neptuneerp.app.core.db.NeptuneDao
import ir.neptuneerp.app.core.network.CreateCustomerRequest
import ir.neptuneerp.app.core.network.NeptuneApiService
import ir.neptuneerp.app.core.network.SessionState
import ir.neptuneerp.app.ui.theme.formatMoney
import kotlinx.coroutines.launch

@Composable
fun CustomersScreen(
    session: SessionState,
    api: NeptuneApiService?,
    dao: NeptuneDao
) {
    val context = LocalContext.current
    val scope = rememberCoroutineScope()
    val customers by dao.observeCustomers().collectAsState(initial = emptyList())
    var query by remember { mutableStateOf("") }
    var newName by remember { mutableStateOf("") }
    var newMobile by remember { mutableStateOf("") }
    var status by remember { mutableStateOf<String?>(null) }

    LaunchedEffect(session.activeCompanyId, session.token) {
        if (api != null && !session.offlineMode) {
            runCatching {
                val res = api.customers(session.activeCompanyId)
                if (res.isSuccessful) {
                    val rows = res.body()?.data.orEmpty().map {
                        CachedCustomerEntity(it.id, it.name, it.mobile ?: it.phone, it.address, it.balance, it.credit)
                    }
                    if (rows.isNotEmpty()) dao.upsertCustomers(rows)
                }
            }
        }
    }

    val filtered = remember(customers, query) {
        if (query.isBlank()) customers else customers.filter {
            it.name.contains(query, ignoreCase = true) || (it.mobile?.contains(query) == true)
        }
    }

    Column(modifier = Modifier.fillMaxSize().padding(12.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
        Text("دفتر حساب مشتریان و یادآور بدهی", style = MaterialTheme.typography.titleLarge)

        Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(14.dp)) {
            Column(modifier = Modifier.padding(10.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                    OutlinedTextField(value = newName, onValueChange = { newName = it }, label = { Text("نام مشتری") }, modifier = Modifier.weight(1f), singleLine = true)
                    OutlinedTextField(value = newMobile, onValueChange = { newMobile = it }, label = { Text("موبایل") }, modifier = Modifier.weight(1f), singleLine = true)
                }
                Button(
                    onClick = {
                        if (newName.isBlank()) return@Button
                        scope.launch {
                            if (api != null && !session.offlineMode) {
                                val res = runCatching {
                                    api.createCustomer(session.activeCompanyId, CreateCustomerRequest(newName.trim(), newMobile.trim().ifBlank { null }))
                                }.getOrNull()
                                if (res?.isSuccessful == true && res.body()?.data != null) {
                                    val c = res.body()!!.data
                                    dao.upsertCustomers(listOf(CachedCustomerEntity(c.id, c.name, c.mobile, c.address, c.balance, c.credit)))
                                    newName = ""; newMobile = ""
                                    status = "مشتری با موفقیت ثبت شد."
                                    return@launch
                                }
                            }
                            dao.upsertCustomers(listOf(CachedCustomerEntity((System.currentTimeMillis() % 100000).toInt(), newName.trim(), newMobile.trim(), null, 0.0, 0.0)))
                            newName = ""; newMobile = ""
                            status = "مشتری به‌صورت آفلاین ذخیره شد."
                        }
                    },
                    modifier = Modifier.fillMaxWidth()
                ) { Text("+ افزودن مشتری جدید") }
            }
        }

        status?.let { Text(it, color = MaterialTheme.colorScheme.tertiary) }
        OutlinedTextField(value = query, onValueChange = { query = it }, label = { Text("جستجوی مشتری...") }, singleLine = true, modifier = Modifier.fillMaxWidth())

        LazyColumn(modifier = Modifier.weight(1f), verticalArrangement = Arrangement.spacedBy(8.dp)) {
            items(filtered, key = { it.id }) { cust ->
                Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(14.dp)) {
                    Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(6.dp)) {
                        Text(cust.name, fontWeight = FontWeight.Bold)
                        Text("مانده حساب: ${formatMoney(cust.balance)} ${session.currency} | موبایل: ${cust.mobile ?: "---"}")
                        Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                            cust.mobile?.takeIf { it.isNotBlank() }?.let { phone ->
                                OutlinedButton(onClick = {
                                    context.startActivity(Intent(Intent.ACTION_DIAL, Uri.parse("tel:$phone")))
                                }) { Text("📞 تماس") }
                            }
                            OutlinedButton(onClick = {
                                val text = "سلام ${cust.name} عزیز، مانده حساب شما در ${session.activeCompanyName}: ${formatMoney(cust.balance)} ${session.currency} است."
                                val share = Intent(Intent.ACTION_SEND).apply {
                                    type = "text/plain"
                                    putExtra(Intent.EXTRA_TEXT, text)
                                }
                                context.startActivity(Intent.createChooser(share, "ارسال یادآور حساب"))
                            }) { Text("💬 ارسال یادآور") }
                        }
                    }
                }
            }
        }
    }
}
