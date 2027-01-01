package ir.neptuneerp.app.core.hardware

import android.content.Context
import android.graphics.Bitmap
import android.graphics.Canvas
import android.graphics.Color
import android.graphics.Paint
import android.graphics.Typeface
import android.text.Layout
import android.text.StaticLayout
import android.text.TextPaint
import androidx.core.content.res.ResourcesCompat
import ir.neptuneerp.app.R
import ir.neptuneerp.app.ui.theme.formatMoney
import java.io.ByteArrayOutputStream

data class ReceiptLineItem(
    val name: String,
    val quantity: Double,
    val unitPrice: Double
)

data class ReceiptData(
    val companyName: String,
    val invoiceNumber: String,
    val customerName: String,
    val currency: String,
    val paymentMethod: String,
    val items: List<ReceiptLineItem>,
    val discount: Double = 0.0,
    val dateLabel: String = ""
) {
    val subtotal: Double get() = items.sumOf { it.quantity * it.unitPrice }
    val total: Double get() = (subtotal - discount).coerceAtLeast(0.0)
}

/**
 * ESC/POS Canvas Rasterizer Pipeline (per Dakhl_FieldOperations_Mobile_Hardware_Spec.md §4.2):
 * Renders the full Persian RTL receipt into a Bitmap using Android's bundled Vazirmatn font
 * (avoiding buggy CP1256 printer firmware) and emits chunked GS v 0 raster bands (<= 256px).
 */
object PersianReceiptRasterizer {
    fun renderReceiptBitmap(
        context: Context,
        receipt: ReceiptData,
        paperWidthMm: Int = 58
    ): Bitmap {
        val widthPx = if (paperWidthMm >= 80) 576 else 384
        val regularFont = ResourcesCompat.getFont(context, R.font.vazirmatn_regular) ?: Typeface.DEFAULT
        val boldFont = ResourcesCompat.getFont(context, R.font.vazirmatn_bold) ?: Typeface.DEFAULT_BOLD

        val sb = StringBuilder()
        sb.appendLine(receipt.companyName)
        sb.appendLine("────────────────────────")
        sb.appendLine("شماره فاکتور: ${receipt.invoiceNumber}")
        if (receipt.dateLabel.isNotBlank()) sb.appendLine("تاریخ: ${receipt.dateLabel}")
        sb.appendLine("مشتری: ${receipt.customerName}")
        sb.appendLine("روش تسویه: ${receipt.paymentMethod}")
        sb.appendLine("────────────────────────")
        receipt.items.forEach { item ->
            val lineTotal = item.quantity * item.unitPrice
            sb.appendLine(item.name)
            sb.appendLine("  ${item.quantity} × ${formatMoney(item.unitPrice)} = ${formatMoney(lineTotal)}")
        }
        sb.appendLine("────────────────────────")
        if (receipt.discount > 0) {
            sb.appendLine("تخفیف: ${formatMoney(receipt.discount)} ${receipt.currency}")
        }
        sb.appendLine("مبلغ قابل پرداخت: ${formatMoney(receipt.total)} ${receipt.currency}")
        sb.appendLine("────────────────────────")
        sb.appendLine("با تشکر از خرید شما • نپتون ERP")

        val textPaint = TextPaint(Paint.ANTI_ALIAS_FLAG).apply {
            color = Color.BLACK
            textSize = if (paperWidthMm >= 80) 24f else 20f
            typeface = regularFont
        }
        val padding = 16
        val contentWidth = widthPx - padding * 2
        val staticLayout = StaticLayout.Builder
            .obtain(sb.toString(), 0, sb.length, textPaint, contentWidth)
            .setAlignment(Layout.Alignment.ALIGN_NORMAL)
            .setLineSpacing(6f, 1.0f)
            .build()

        val headerHeight = 46
        val heightPx = staticLayout.height + headerHeight + padding * 2
        val bitmap = Bitmap.createBitmap(widthPx, heightPx, Bitmap.Config.ARGB_8888)
        val canvas = Canvas(bitmap)
        canvas.drawColor(Color.WHITE)

        val titlePaint = Paint(Paint.ANTI_ALIAS_FLAG).apply {
            color = Color.BLACK
            textSize = if (paperWidthMm >= 80) 30f else 24f
            typeface = boldFont
            textAlign = Paint.Align.CENTER
        }
        canvas.drawText("نپتون ERP — رسید فروش", widthPx / 2f, 34f, titlePaint)

        canvas.save()
        canvas.translate(padding.toFloat(), headerHeight.toFloat())
        staticLayout.draw(canvas)
        canvas.restore()

        return bitmap
    }

    /**
     * Converts rendered receipt Bitmap into chunked ESC/POS GS v 0 monochrome raster bands.
     */
    fun encodeEscPosRasterBands(bitmap: Bitmap, threshold: Int = 160, maxBandHeight: Int = 256): ByteArray {
        val width = bitmap.width
        val height = bitmap.height
        val bytesPerRow = (width + 7) / 8
        val out = ByteArrayOutputStream()

        var yStart = 0
        while (yStart < height) {
            val bandHeight = minOf(maxBandHeight, height - yStart)
            // GS v 0 m xL xH yL yH
            out.write(0x1D)
            out.write(0x76)
            out.write(0x30)
            out.write(0x00)
            out.write(bytesPerRow and 0xFF)
            out.write((bytesPerRow shr 8) and 0xFF)
            out.write(bandHeight and 0xFF)
            out.write((bandHeight shr 8) and 0xFF)

            for (y in yStart until (yStart + bandHeight)) {
                for (xb in 0 until bytesPerRow) {
                    var b = 0
                    for (bit in 0 until 8) {
                        val x = xb * 8 + bit
                        if (x < width) {
                            val px = bitmap.getPixel(x, y)
                            val lum = (Color.red(px) * 299 + Color.green(px) * 587 + Color.blue(px) * 114) / 1000
                            if (lum < threshold) {
                                b = b or (1 shl (7 - bit))
                            }
                        }
                    }
                    out.write(b)
                }
            }
            yStart += bandHeight
        }
        return out.toByteArray()
    }
}
