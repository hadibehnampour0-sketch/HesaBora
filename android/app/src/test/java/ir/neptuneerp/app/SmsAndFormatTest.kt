package ir.neptuneerp.app

import ir.neptuneerp.app.core.hardware.SmsBankParser
import ir.neptuneerp.app.ui.theme.formatMoney
import ir.neptuneerp.app.ui.theme.toPersianDigits
import org.junit.Assert.assertEquals
import org.junit.Assert.assertNotNull
import org.junit.Assert.assertNull
import org.junit.Test

class SmsAndFormatTest {
    @Test
    fun parses_mellat_expense_sms_in_rial_to_toman() {
        val sms = "بانک ملت\nبرداشت: 1,500,000 ریال\nخرید از فروشگاه"
        val draft = SmsBankParser.parse(sms)
        assertNotNull(draft)
        assertEquals("EXPENSE", draft!!.kind)
        assertEquals(150000.0, draft.amount, 0.01)
        assertEquals("بانک ملت", draft.wallet)
    }

    @Test
    fun parses_blu_income_sms_with_persian_digits() {
        val sms = "بلوبانک: واریز ۲,۳۵۰,۰۰۰ تومان به حساب شما"
        val draft = SmsBankParser.parse(sms)
        assertNotNull(draft)
        assertEquals("INCOME", draft!!.kind)
        assertEquals(2350000.0, draft.amount, 0.01)
        assertEquals("بلوبانک", draft.wallet)
    }

    @Test
    fun returns_null_for_non_financial_sms() {
        assertNull(SmsBankParser.parse("سلام خوبی فردا میبینمت"))
    }

    @Test
    fun formats_persian_digits_and_money() {
        assertEquals("۱۴۰۵", toPersianDigits("1405"))
        assertEquals("۱,۲۵۰,۰۰۰", formatMoney(1250000.0, true))
    }
}
