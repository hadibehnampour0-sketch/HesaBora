package ir.neptuneerp.app.core.hardware

data class ParsedSmsDraft(
    val kind: String, // EXPENSE | INCOME
    val amount: Double,
    val title: String,
    val wallet: String
)

/**
 * Fully local, privacy-preserving parser for Iranian bank SMS texts (Mellat, Melli, Saman,
 * Pasargad, Tejarat, Blu, Refah, Keshavarzi). Produces a *confirmable draft* — never auto-posts.
 */
object SmsBankParser {
    private val persianDigits = mapOf(
        '۰' to '0', '۱' to '1', '۲' to '2', '۳' to '3', '۴' to '4',
        '۵' to '5', '۶' to '6', '۷' to '7', '۸' to '8', '۹' to '9',
        '٠' to '0', '١' to '1', '٢' to '2', '٣' to '3', '٤' to '4',
        '٥' to '5', '٦' to '6', '٧' to '7', '٨' to '8', '٩' to '9'
    )

    private val bankNames = listOf(
        "بلوبانک" to "بلوبانک",
        "بلو" to "بلوبانک",
        "ملت" to "بانک ملت",
        "ملی" to "بانک ملی",
        "سامان" to "بانک سامان",
        "پاسارگاد" to "بانک پاسارگاد",
        "تجارت" to "بانک تجارت",
        "صادرات" to "بانک صادرات",
        "رفاه" to "بانک رفاه",
        "کشاورزی" to "بانک کشاورزی",
        "سپه" to "بانک سپه",
        "شهر" to "بانک شهر",
        "پارسیان" to "بانک پارسیان"
    )

    fun parse(rawSms: String): ParsedSmsDraft? {
        val normalized = rawSms.map { persianDigits[it] ?: it }.joinToString("")
        val isIncome = listOf("واریز", "بستانکار", "انتقال به", "+").any { normalized.contains(it) } &&
            !normalized.contains("برداشت") && !normalized.contains("خرید") && !normalized.contains("پرداخت")
        val kind = if (isIncome) "INCOME" else "EXPENSE"

        val amountRegex = Regex("""(\d{1,3}(?:[,\s]\d{3})+|\d{4,})\s*(ریال|تومان|ريال)?""")
        val match = amountRegex.find(normalized) ?: return null
        val rawNumber = match.groupValues[1].replace(",", "").replace(" ", "")
        val numericAmount = rawNumber.toDoubleOrNull() ?: return null
        val unit = match.groupValues.getOrNull(2).orEmpty()

        val wallet = bankNames.firstOrNull { normalized.contains(it.first) }?.second ?: "کارت بانکی"
        val title = when {
            normalized.contains("خرید") -> "خرید کارتی ($wallet)"
            normalized.contains("واریز") -> "واریز بانکی ($wallet)"
            normalized.contains("کارت به کارت") -> "کارت به کارت ($wallet)"
            normalized.contains("برداشت") -> "برداشت از حساب ($wallet)"
            else -> if (isIncome) "دریافتی پیامکی" else "پرداخت پیامکی"
        }

        val amountLabel = if (unit.contains("ریال") || unit.contains("ريال")) numericAmount / 10.0 else numericAmount
        return ParsedSmsDraft(
            kind = kind,
            amount = amountLabel,
            title = title,
            wallet = wallet
        )
    }
}
