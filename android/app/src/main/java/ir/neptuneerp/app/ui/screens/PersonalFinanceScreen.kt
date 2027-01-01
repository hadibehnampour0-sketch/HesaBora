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
import androidx.compose.material3.LinearProgressIndicator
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
import ir.neptuneerp.app.BuildConfig
import ir.neptuneerp.app.core.db.NeptuneDao
import ir.neptuneerp.app.core.db.PersonalBudgetEntity
import ir.neptuneerp.app.core.db.PersonalTransactionEntity
import ir.neptuneerp.app.core.db.SplitExpenseEntity
import ir.neptuneerp.app.core.hardware.SmsBankParser
import ir.neptuneerp.app.ui.theme.formatMoney
import kotlinx.coroutines.launch

@Composable
fun PersonalFinanceScreen(dao: NeptuneDao) {
    val scope = rememberCoroutineScope()
    val transactions by dao.observePersonalTransactions().collectAsState(initial = emptyList())
    val budgets by dao.observeBudgets().collectAsState(initial = emptyList())
    val splits by dao.observeSplitExpenses().collectAsState(initial = emptyList())

    var kind by remember { mutableStateOf("EXPENSE") }
    var amountInput by remember { mutableStateOf("") }
    var titleInput by remember { mutableStateOf("") }
    var categoryInput by remember { mutableStateOf("خوراک و خرید") }
    var smsText by remember { mutableStateOf("") }
    var smsMessage by remember { mutableStateOf<String?>(null) }

    // Budget
    var budgetCategory by remember { mutableStateOf("خوراک و خرید") }
    var budgetLimit by remember { mutableStateOf("10000000") }

    // Splitwise (Dong)
    var dongTitle by remember { mutableStateOf("") }
    var dongPaidBy by remember { mutableStateOf("من") }
    var dongParticipants by remember { mutableStateOf("من, علی, رضا") }
    var dongAmount by remember { mutableStateOf("") }

    val totalIncome = transactions.filter { it.kind == "INCOME" }.sumOf { it.amount }
    val totalExpense = transactions.filter { it.kind == "EXPENSE" }.sumOf { it.amount }
    val netBalance = totalIncome - totalExpense

    LazyColumn(
        modifier = Modifier.fillMaxSize().padding(12.dp),
        verticalArrangement = Arrangement.spacedBy(10.dp)
    ) {
        item { Text("حسابداری شخصی، بودجه پاکتی و دنگ (آفلاین)", style = MaterialTheme.typography.titleLarge) }

        item {
            Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                SummaryBox("درآمد", formatMoney(totalIncome), Modifier.weight(1f))
                SummaryBox("هزینه", formatMoney(totalExpense), Modifier.weight(1f))
                SummaryBox("تراز", formatMoney(netBalance), Modifier.weight(1f))
            }
        }

        // 2-tap Quick Add (Monefy style)
        item {
            Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(16.dp)) {
                Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("ثبت سریع درآمد / هزینه (تومان)", fontWeight = FontWeight.Bold)
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        FilterChip(selected = kind == "EXPENSE", onClick = { kind = "EXPENSE" }, label = { Text("هزینه (-)") })
                        FilterChip(selected = kind == "INCOME", onClick = { kind = "INCOME" }, label = { Text("درآمد (+)") })
                        FilterChip(selected = kind == "TRANSFER", onClick = { kind = "TRANSFER" }, label = { Text("انتقال") })
                    }
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(value = amountInput, onValueChange = { amountInput = it }, label = { Text("مبلغ") }, modifier = Modifier.weight(1f), singleLine = true)
                        OutlinedTextField(value = categoryInput, onValueChange = { categoryInput = it }, label = { Text("دسته‌بندی") }, modifier = Modifier.weight(1f), singleLine = true)
                    }
                    OutlinedTextField(value = titleInput, onValueChange = { titleInput = it }, label = { Text("شرح کوتاه") }, modifier = Modifier.fillMaxWidth(), singleLine = true)
                    Button(onClick = {
                        val amt = amountInput.toDoubleOrNull() ?: return@Button
                        scope.launch {
                            dao.insertPersonalTransaction(
                                PersonalTransactionEntity(
                                    kind = kind,
                                    amount = amt,
                                    category = categoryInput.ifBlank { "عمومی" },
                                    wallet = "کیف پول اصلی",
                                    title = titleInput.ifBlank { categoryInput }
                                )
                            )
                            amountInput = ""; titleInput = ""
                        }
                    }, modifier = Modifier.fillMaxWidth()) { Text("+ ثبت فوری") }
                }
            }
        }

        // SMS Draft Parser (active in Bazaar flavor; manual paste works in both!)
        item {
            Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(16.dp)) {
                Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text(
                        if (BuildConfig.SMS_PARSER_ENABLED) "📩 تبدیل پیامک بانکی به پیش‌نویس (نسخه کافه‌بازار)"
                        else "📩 تحلیل هوشمند متن پیامک بانکی (جایگزین سازگار با گوگل‌پلی)",
                        fontWeight = FontWeight.Bold
                    )
                    OutlinedTextField(
                        value = smsText,
                        onValueChange = { smsText = it },
                        label = { Text("متن پیامک بانک را بچسبانید...") },
                        modifier = Modifier.fillMaxWidth()
                    )
                    smsMessage?.let { Text(it, color = MaterialTheme.colorScheme.tertiary) }
                    OutlinedButton(onClick = {
                        val draft = SmsBankParser.parse(smsText)
                        if (draft != null) {
                            scope.launch {
                                dao.insertPersonalTransaction(
                                    PersonalTransactionEntity(
                                        kind = draft.kind,
                                        amount = draft.amount,
                                        category = "تراکنش بانکی",
                                        wallet = draft.wallet,
                                        title = draft.title,
                                        source = "SMS_DRAFT"
                                    )
                                )
                                smsText = ""
                                smsMessage = "پیش‌نویس «${draft.title}» به مبلغ ${formatMoney(draft.amount)} تومان ثبت شد."
                            }
                        } else {
                            smsMessage = "مبلغ معتبر در متن پیامک شناسایی نشد."
                        }
                    }, modifier = Modifier.fillMaxWidth()) { Text("تحلیل و ثبت پیش‌نویس امن") }
                }
            }
        }

        // Envelope Budgets (YNAB style)
        item {
            Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(16.dp)) {
                Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("🎯 بودجه‌بندی پاکتی ماهانه", fontWeight = FontWeight.Bold)
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(value = budgetCategory, onValueChange = { budgetCategory = it }, label = { Text("دسته") }, modifier = Modifier.weight(1f), singleLine = true)
                        OutlinedTextField(value = budgetLimit, onValueChange = { budgetLimit = it }, label = { Text("سقف ماهانه") }, modifier = Modifier.weight(1f), singleLine = true)
                    }
                    OutlinedButton(onClick = {
                        val limit = budgetLimit.toDoubleOrNull() ?: return@OutlinedButton
                        scope.launch { dao.upsertBudget(PersonalBudgetEntity(budgetCategory.trim(), limit)) }
                    }, modifier = Modifier.fillMaxWidth()) { Text("ذخیره سقف بودجه") }
                    budgets.forEach { b ->
                        val spent = transactions.filter { it.kind == "EXPENSE" && it.category == b.category }.sumOf { it.amount }
                        val progress = if (b.monthlyLimit > 0) (spent / b.monthlyLimit).toFloat().coerceIn(0f, 1f) else 0f
                        Column(verticalArrangement = Arrangement.spacedBy(4.dp)) {
                            Text("${b.category}: ${formatMoney(spent)} / ${formatMoney(b.monthlyLimit)} تومان")
                            LinearProgressIndicator(progress = { progress }, modifier = Modifier.fillMaxWidth())
                        }
                    }
                }
            }
        }

        // Splitwise Dong Module
        item {
            Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(16.dp)) {
                Column(modifier = Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text("🤝 دنگ و شراکت (Splitwise)", fontWeight = FontWeight.Bold)
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(value = dongTitle, onValueChange = { dongTitle = it }, label = { Text("عنوان هزینه") }, modifier = Modifier.weight(1f), singleLine = true)
                        OutlinedTextField(value = dongAmount, onValueChange = { dongAmount = it }, label = { Text("مبلغ کل") }, modifier = Modifier.weight(1f), singleLine = true)
                    }
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedTextField(value = dongPaidBy, onValueChange = { dongPaidBy = it }, label = { Text("پرداخت‌کننده") }, modifier = Modifier.weight(1f), singleLine = true)
                        OutlinedTextField(value = dongParticipants, onValueChange = { dongParticipants = it }, label = { Text("اعضا (با کاما)") }, modifier = Modifier.weight(1.5f), singleLine = true)
                    }
                    Button(onClick = {
                        val amt = dongAmount.toDoubleOrNull() ?: return@Button
                        scope.launch {
                            dao.insertSplitExpense(SplitExpenseEntity(title = dongTitle.ifBlank { "هزینه مشترک" }, paidBy = dongPaidBy, participantsCsv = dongParticipants, totalAmount = amt))
                            dongTitle = ""; dongAmount = ""
                        }
                    }, modifier = Modifier.fillMaxWidth()) { Text("+ ثبت دنگ جدید") }
                    splits.forEach { sp ->
                        val people = sp.participantsCsv.split(",", "،").map { it.trim() }.filter { it.isNotEmpty() }
                        val share = if (people.isNotEmpty()) sp.totalAmount / people.size else sp.totalAmount
                        Text("• ${sp.title}: ${formatMoney(sp.totalAmount)} تومان (پرداخت: ${sp.paidBy} — سهم هر نفر: ${formatMoney(share)} تومان)")
                    }
                }
            }
        }

        if (transactions.isNotEmpty()) {
            item { Text("آخرین تراکنش‌های شخصی", style = MaterialTheme.typography.titleMedium) }
            items(transactions.take(15), key = { it.id }) { tx ->
                Card(modifier = Modifier.fillMaxWidth(), shape = RoundedCornerShape(12.dp)) {
                    Row(modifier = Modifier.fillMaxWidth().padding(12.dp), horizontalArrangement = Arrangement.SpaceBetween) {
                        Column {
                            Text(tx.title, fontWeight = FontWeight.Bold)
                            Text("${tx.category} • ${tx.wallet} • ${tx.source}", style = MaterialTheme.typography.labelSmall)
                        }
                        Text(
                            "${if (tx.kind == "INCOME") "+" else "-"}${formatMoney(tx.amount)} ت",
                            color = if (tx.kind == "INCOME") MaterialTheme.colorScheme.tertiary else MaterialTheme.colorScheme.error,
                            fontWeight = FontWeight.Bold
                        )
                    }
                }
            }
        }
    }
}

@Composable
private fun SummaryBox(label: String, value: String, modifier: Modifier = Modifier) {
    Card(modifier = modifier, shape = RoundedCornerShape(14.dp)) {
        Column(modifier = Modifier.padding(10.dp)) {
            Text(label, style = MaterialTheme.typography.labelSmall, color = MaterialTheme.colorScheme.onSurfaceVariant)
            Text(value, fontWeight = FontWeight.Bold)
        }
    }
}
