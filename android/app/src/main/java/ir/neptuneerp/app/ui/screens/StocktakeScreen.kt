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
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedButton
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import ir.neptuneerp.app.core.db.NeptuneDao
import ir.neptuneerp.app.core.db.StockCountItemEntity
import ir.neptuneerp.app.core.network.BatchStocktakeItemDto
import ir.neptuneerp.app.core.network.BatchStocktakeRequest
import ir.neptuneerp.app.core.network.NeptuneApiService
import ir.neptuneerp.app.core.network.SessionState
import ir.neptuneerp.app.ui.theme.formatMoney
import kotlinx.coroutines.launch

@Composable
fun StocktakeScreen(
    session: SessionState,
    api: NeptuneApiService?,
    dao: NeptuneDao
) {
    val scope = rememberCoroutineScope()
    val counts by dao.observeStockCounts().collectAsState(initial = emptyList())
    var barcode by remember { mutableStateOf("") }
    var countedQty by remember { mutableStateOf("1") }
    var warehouseId by remember { mutableStateOf("1") }
    var statusMsg by remember { mutableStateOf<String?>(null) }

    Column(modifier = Modifier.fillMaxSize().padding(12.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
        Text("انبارگردانی سریع و دسته‌ای (PDA / بارکد)", style = MaterialTheme.typography.titleLarge)

        Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(16.dp)) {
            Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                    OutlinedTextField(
                        value = barcode,
                        onValueChange = { barcode = it },
                        label = { Text("بارکد یا کد کالا") },
                        singleLine = true,
                        modifier = Modifier.weight(2f)
                    )
                    OutlinedTextField(
                        value = warehouseId,
                        onValueChange = { warehouseId = it },
                        label = { Text("کد انبار") },
                        singleLine = true,
                        modifier = Modifier.weight(1f)
                    )
                }
                OutlinedTextField(
                    value = countedQty,
                    onValueChange = { countedQty = it },
                    label = { Text("تعداد شمارش‌شده") },
                    singleLine = true,
                    modifier = Modifier.fillMaxWidth()
                )
                Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                    Button(
                        onClick = {
                            val qty = countedQty.toDoubleOrNull() ?: return@Button
                            val wh = warehouseId.toIntOrNull() ?: 1
                            scope.launch {
                                var productId = 0
                                var productName = "کالای بارکد $barcode"
                                var systemQty = 0.0
                                if (api != null && !session.offlineMode && barcode.isNotBlank()) {
                                    runCatching {
                                        val res = api.lookupBarcode(session.activeCompanyId, barcode.trim())
                                        if (res.isSuccessful && res.body()?.data != null) {
                                            val p = res.body()!!.data
                                            productId = p.id
                                            productName = p.name
                                            systemQty = p.quantity
                                        }
                                    }
                                }
                                dao.insertStockCount(
                                    StockCountItemEntity(
                                        productId = productId.coerceAtLeast(1),
                                        productName = productName,
                                        barcode = barcode.trim(),
                                        warehouseId = wh,
                                        systemQty = systemQty,
                                        countedQty = qty
                                    )
                                )
                                barcode = ""
                                statusMsg = "شمارش در صف آفلاین انبارگردانی ثبت شد."
                            }
                        },
                        modifier = Modifier.weight(1f)
                    ) { Text("+ ثبت شمارش") }

                    OutlinedButton(
                        onClick = {
                            scope.launch {
                                val pending = dao.pendingStockCounts()
                                if (pending.isEmpty()) {
                                    statusMsg = "آیتم در انتظار همگام‌سازی وجود ندارد."
                                    return@launch
                                }
                                if (api == null || session.offlineMode) {
                                    statusMsg = "در حالت آفلاین هستید؛ به محض اتصال اینترنت ارسال می‌شود."
                                    return@launch
                                }
                                val res = runCatching {
                                    api.batchStocktake(
                                        session.activeCompanyId,
                                        BatchStocktakeRequest(
                                            pending.map {
                                                BatchStocktakeItemDto(it.productId, it.warehouseId, it.countedQty)
                                            }
                                        )
                                    )
                                }.getOrNull()
                                if (res?.isSuccessful == true) {
                                    dao.markStockCountsSynced(pending.map { it.id })
                                    statusMsg = "همگام‌سازی موفق: ${pending.size} قلم ثبت شد."
                                } else {
                                    statusMsg = "ارسال ناموفق؛ در صف باقی ماند."
                                }
                            }
                        },
                        modifier = Modifier.weight(1f)
                    ) { Text("ارسال دسته‌ای") }
                }
            }
        }

        statusMsg?.let { Text(it, color = MaterialTheme.colorScheme.tertiary, fontWeight = FontWeight.Bold) }

        LazyColumn(modifier = Modifier.weight(1f), verticalArrangement = Arrangement.spacedBy(8.dp)) {
            items(counts, key = { it.id }) { item ->
                val variance = item.countedQty - item.systemQty
                Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(12.dp)) {
                    Row(modifier = Modifier.fillMaxWidth().padding(12.dp), horizontalArrangement = Arrangement.SpaceBetween) {
                        Column {
                            Text(item.productName, fontWeight = FontWeight.Bold)
                            Text("بارکد: ${item.barcode ?: "---"} | سیستم: ${formatMoney(item.systemQty)} | شمارش: ${formatMoney(item.countedQty)}")
                        }
                        Column {
                            Text(
                                "مغایرت: ${formatMoney(variance)}",
                                color = if (variance == 0.0) MaterialTheme.colorScheme.tertiary else MaterialTheme.colorScheme.error,
                                fontWeight = FontWeight.Bold
                            )
                            Text(item.syncStatus, style = MaterialTheme.typography.labelSmall)
                        }
                    }
                }
            }
        }
    }
}
