package ir.neptuneerp.app.ui.screens

import androidx.compose.foundation.Image
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.AlertDialog
import androidx.compose.material3.Button
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.FilterChip
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedButton
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Text
import androidx.compose.material3.TextButton
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateListOf
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.asImageBitmap
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import com.google.gson.Gson
import ir.neptuneerp.app.core.db.CachedProductEntity
import ir.neptuneerp.app.core.db.LocalOrderEntity
import ir.neptuneerp.app.core.db.NeptuneDao
import ir.neptuneerp.app.core.db.OutboxOperationEntity
import ir.neptuneerp.app.core.db.PrintQueueEntity
import ir.neptuneerp.app.core.hardware.PersianReceiptRasterizer
import ir.neptuneerp.app.core.hardware.ReceiptData
import ir.neptuneerp.app.core.hardware.ReceiptLineItem
import ir.neptuneerp.app.core.network.NeptuneApiService
import ir.neptuneerp.app.core.network.SessionState
import ir.neptuneerp.app.ui.theme.formatMoney
import kotlinx.coroutines.launch

private data class CartLine(val product: CachedProductEntity, var qty: Double)

@Composable
fun RetailPosScreen(
    session: SessionState,
    api: NeptuneApiService?,
    dao: NeptuneDao
) {
    val context = LocalContext.current
    val scope = rememberCoroutineScope()
    val cachedProducts by dao.observeProducts().collectAsState(initial = emptyList())
    val orders by dao.observeOrders().collectAsState(initial = emptyList())

    var searchQuery by remember { mutableStateOf("") }
    var discountInput by remember { mutableStateOf("0") }
    var paymentMethod by remember { mutableStateOf("نقدی") }
    var statusMessage by remember { mutableStateOf<String?>(null) }
    var previewReceipt by remember { mutableStateOf<ReceiptData?>(null) }
    val cart = remember { mutableStateListOf<CartLine>() }

    LaunchedEffect(session.activeCompanyId, session.token) {
        if (api != null && !session.offlineMode) {
            runCatching {
                val res = api.products(session.activeCompanyId)
                if (res.isSuccessful) {
                    val rows = res.body()?.data.orEmpty().map {
                        CachedProductEntity(
                            id = it.id,
                            code = it.code,
                            barcode = it.barcode,
                            name = it.name,
                            sellingPrice = it.sellingPrice,
                            quantity = it.quantity
                        )
                    }
                    if (rows.isNotEmpty()) dao.upsertProducts(rows)
                }
            }
        }
    }

    val displayedProducts = remember(cachedProducts, searchQuery) {
        val base = cachedProducts.ifEmpty {
            listOf(
                CachedProductEntity(1, "1001", "6261234567890", "گلس سرامیکی آیفون ۱۵", 150000.0, 24.0),
                CachedProductEntity(2, "1002", "6261234567891", "کاور سیلیکونی ضدضربه", 220000.0, 15.0),
                CachedProductEntity(3, "1003", "6261234567892", "شارژر سریع ۲۵ وات", 850000.0, 8.0)
            )
        }
        if (searchQuery.isBlank()) base else base.filter {
            it.name.contains(searchQuery, ignoreCase = true) ||
                (it.barcode?.contains(searchQuery) == true) ||
                (it.code?.contains(searchQuery) == true)
        }
    }

    val subtotal = cart.sumOf { it.product.sellingPrice * it.qty }
    val discount = discountInput.toDoubleOrNull()?.coerceAtLeast(0.0) ?: 0.0
    val total = (subtotal - discount).coerceAtLeast(0.0)

    Column(
        modifier = Modifier.fillMaxSize().padding(12.dp),
        verticalArrangement = Arrangement.spacedBy(10.dp)
    ) {
        OutlinedTextField(
            value = searchQuery,
            onValueChange = { searchQuery = it },
            label = { Text("جستجو با نام کالا، کد یا بارکد") },
            singleLine = true,
            modifier = Modifier.fillMaxWidth()
        )

        statusMessage?.let {
            Text(it, color = MaterialTheme.colorScheme.tertiary, style = MaterialTheme.typography.labelLarge)
        }

        LazyColumn(modifier = Modifier.weight(1f), verticalArrangement = Arrangement.spacedBy(8.dp)) {
            items(displayedProducts, key = { it.id }) { product ->
                Card(
                    modifier = Modifier.fillMaxWidth(),
                    shape = RoundedCornerShape(14.dp),
                    colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.surface)
                ) {
                    Row(
                        modifier = Modifier.fillMaxWidth().padding(12.dp),
                        verticalAlignment = Alignment.CenterVertically,
                        horizontalArrangement = Arrangement.SpaceBetween
                    ) {
                        Column(modifier = Modifier.weight(1f)) {
                            Text(product.name, style = MaterialTheme.typography.titleMedium)
                            Text(
                                "قیمت: ${formatMoney(product.sellingPrice)} ${session.currency} • موجودی: ${formatMoney(product.quantity)}",
                                style = MaterialTheme.typography.bodyMedium,
                                color = MaterialTheme.colorScheme.onSurfaceVariant
                            )
                        }
                        Button(
                            onClick = {
                                val existing = cart.indexOfFirst { it.product.id == product.id }
                                if (existing >= 0) {
                                    cart[existing] = cart[existing].copy(qty = cart[existing].qty + 1)
                                } else {
                                    cart.add(CartLine(product, 1.0))
                                }
                            },
                            shape = RoundedCornerShape(10.dp)
                        ) {
                            Text("+ سبد")
                        }
                    }
                }
            }
        }

        Card(
            modifier = Modifier.fillMaxWidth(),
            shape = RoundedCornerShape(18.dp),
            colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.surfaceVariant)
        ) {
            Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                    Text("اقلام سبد: ${cart.size} • جمع: ${formatMoney(total)} ${session.currency}", fontWeight = FontWeight.Bold)
                    TextButton(onClick = { cart.clear() }) { Text("پاک کردن") }
                }

                Row(horizontalArrangement = Arrangement.spacedBy(6.dp)) {
                    listOf("نقدی", "کارتخوان", "ترکیبی", "نسیه").forEach { method ->
                        FilterChip(
                            selected = paymentMethod == method,
                            onClick = { paymentMethod = method },
                            label = { Text(method) }
                        )
                    }
                }

                OutlinedTextField(
                    value = discountInput,
                    onValueChange = { discountInput = it },
                    label = { Text("تخفیف (${session.currency})") },
                    singleLine = true,
                    modifier = Modifier.fillMaxWidth()
                )

                Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                    OutlinedButton(
                        enabled = cart.isNotEmpty(),
                        onClick = {
                            previewReceipt = ReceiptData(
                                companyName = session.activeCompanyName,
                                invoiceNumber = "TMP-${orders.size + 1}",
                                customerName = "مشتری عمومی",
                                currency = session.currency,
                                paymentMethod = paymentMethod,
                                items = cart.map { ReceiptLineItem(it.product.name, it.qty, it.product.sellingPrice) },
                                discount = discount
                            )
                        },
                        modifier = Modifier.weight(1f)
                    ) {
                        Text("پیش‌نمایش رسید")
                    }
                    Button(
                        enabled = cart.isNotEmpty(),
                        onClick = {
                            val itemsJson = Gson().toJson(cart.map {
                                mapOf("product_id" to it.product.id, "qty" to it.qty, "price" to it.product.sellingPrice)
                            })
                            val receipt = ReceiptData(
                                companyName = session.activeCompanyName,
                                invoiceNumber = "OFF-${orders.size + 101}",
                                customerName = "مشتری عمومی",
                                currency = session.currency,
                                paymentMethod = paymentMethod,
                                items = cart.map { ReceiptLineItem(it.product.name, it.qty, it.product.sellingPrice) },
                                discount = discount
                            )
                            scope.launch {
                                dao.insertOrder(
                                    LocalOrderEntity(
                                        customerId = null,
                                        customerName = "مشتری عمومی",
                                        totalAmount = total,
                                        discount = discount,
                                        paymentMethod = paymentMethod,
                                        itemsJson = itemsJson
                                    )
                                )
                                dao.insertOutbox(OutboxOperationEntity(entityType = "invoice_draft", payloadJson = itemsJson))
                                dao.insertPrintJob(PrintQueueEntity(title = receipt.invoiceNumber, payloadJson = itemsJson))
                                previewReceipt = receipt
                                cart.clear()
                                discountInput = "0"
                                statusMessage = "سفارش در صف آفلاین ثبت و در صف چاپ قرار گرفت."
                            }
                        },
                        modifier = Modifier.weight(1f)
                    ) {
                        Text("ثبت و چاپ")
                    }
                }
            }
        }
    }

    previewReceipt?.let { receipt ->
        val bmp = remember(receipt) { PersianReceiptRasterizer.renderReceiptBitmap(context, receipt, 58) }
        AlertDialog(
            onDismissRequest = { previewReceipt = null },
            title = { Text("پیش‌نمایش چاپ حرارتی ۵۸ میلی‌متری (فارسی)") },
            text = {
                Image(
                    bitmap = bmp.asImageBitmap(),
                    contentDescription = "Receipt Preview",
                    modifier = Modifier.fillMaxWidth()
                )
            },
            confirmButton = {
                TextButton(onClick = { previewReceipt = null }) { Text("بستن") }
            }
        )
    }
}
