package ir.neptuneerp.app.ui.screens

import androidx.compose.foundation.Image
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.foundation.verticalScroll
import androidx.compose.material3.Card
import androidx.compose.material3.FilterChip
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableIntStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.asImageBitmap
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import ir.neptuneerp.app.core.db.NeptuneDao
import ir.neptuneerp.app.core.hardware.PersianReceiptRasterizer
import ir.neptuneerp.app.core.hardware.ReceiptData
import ir.neptuneerp.app.core.hardware.ReceiptLineItem
import ir.neptuneerp.app.core.network.SessionState

@Composable
fun DeviceCenterScreen(session: SessionState, dao: NeptuneDao) {
    val context = LocalContext.current
    val printQueue by dao.observePrintQueue().collectAsState(initial = emptyList())
    var paperWidth by remember { mutableIntStateOf(58) }

    val sampleBitmap = remember(paperWidth, session.activeCompanyName) {
        val sample = ReceiptData(
            companyName = session.activeCompanyName,
            invoiceNumber = "TEST-۱۴۰۵",
            customerName = "مشتری نمونه",
            currency = session.currency,
            paymentMethod = "کارتخوان SmartPOS",
            items = listOf(
                ReceiptLineItem("کالای تستی شماره یک", 2.0, 150000.0),
                ReceiptLineItem("خدمات پشتیبانی", 1.0, 50000.0)
            ),
            dateLabel = "۱۴۰۵/۱۰/۱۲"
        )
        PersianReceiptRasterizer.renderReceiptBitmap(context, sample, paperWidth)
    }

    val escPosBytes = remember(sampleBitmap) {
        PersianReceiptRasterizer.encodeEscPosRasterBands(sampleBitmap).size
    }

    Column(
        modifier = Modifier.fillMaxSize().verticalScroll(rememberScrollState()).padding(12.dp),
        verticalArrangement = Arrangement.spacedBy(12.dp)
    ) {
        Text("مرکز تجهیزات و سخت‌افزارها", style = MaterialTheme.typography.titleLarge)

        Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(16.dp)) {
            Column(modifier = Modifier.padding(14.dp), verticalArrangement = Arrangement.spacedBy(6.dp)) {
                Text("🖨️ چاپگر حرارتی بلوتوث / USB (ESC/POS Rasterizer)", fontWeight = FontWeight.Bold)
                Text("رندر کامل فارسی به‌صورت تصویر Bitmap با فونت Vazirmatn (حل قطعی مشکل حروف بریده در پرینترهای ارزان).")
                Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                    FilterChip(selected = paperWidth == 58, onClick = { paperWidth = 58 }, label = { Text("۵۸ میلی‌متری (384px)") })
                    FilterChip(selected = paperWidth == 80, onClick = { paperWidth = 80 }, label = { Text("۸۰ میلی‌متری (576px)") })
                }
                Text("حجم بسته GS v 0 آماده ارسال: $escPosBytes بایت • صف چاپ آفلاین: ${printQueue.size}", style = MaterialTheme.typography.labelSmall)
                Image(bitmap = sampleBitmap.asImageBitmap(), contentDescription = "Sample Thermal Print", modifier = Modifier.fillMaxWidth())
            }
        }

        Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(16.dp)) {
            Column(modifier = Modifier.padding(14.dp), verticalArrangement = Arrangement.spacedBy(4.dp)) {
                Text("📷 بارکدخوان دوربین و HID بلوتوثی", fontWeight = FontWeight.Bold)
                Text("پشتیبانی از ورودی سریع بارکدخوان‌های سخت‌افزاری (HID/USB) و بارکدهای وزنی ترازو.")
            }
        }

        Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(16.dp)) {
            Column(modifier = Modifier.padding(14.dp), verticalArrangement = Arrangement.spacedBy(4.dp)) {
                Text("💳 پایانه کارتخوان (SmartPOS)", fontWeight = FontWeight.Bold)
                Text("نقطه اتصال پلاگین به‌پرداخت / سامان‌کیش / سداد — پس از ارائه SDK رسمی بانک فعال می‌شود.")
            }
        }
    }
}
