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
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateListOf
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.unit.dp
import ir.neptuneerp.app.core.network.CopilotChatRequest
import ir.neptuneerp.app.core.network.NeptuneApiService
import ir.neptuneerp.app.core.network.SessionState
import kotlinx.coroutines.launch

private data class ChatBubble(val isUser: Boolean, val text: String)

@Composable
fun CopilotScreen(session: SessionState, api: NeptuneApiService?) {
    val scope = rememberCoroutineScope()
    val messages = remember {
        mutableStateListOf(ChatBubble(false, "سلام! من دستیار مالی هوشمند نپتون هستم. درباره فروش، چک‌های پیش‌رو، بدهکاران یا موجودی انبار بپرسید."))
    }
    var input by remember { mutableStateOf("") }
    var convId by remember { mutableStateOf<Int?>(null) }

    Column(modifier = Modifier.fillMaxSize().padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
        Text("✨ دستیار مالی هوشمند نپتون", style = MaterialTheme.typography.titleLarge)

        LazyColumn(modifier = Modifier.weight(1f), verticalArrangement = Arrangement.spacedBy(8.dp)) {
            items(messages) { msg ->
                Card(
                    modifier = Modifier.fillMaxWidth(),
                    shape = RoundedCornerShape(14.dp),
                    colors = CardDefaults.cardColors(
                        containerColor = if (msg.isUser) MaterialTheme.colorScheme.primary.copy(alpha = 0.12f)
                        else MaterialTheme.colorScheme.surfaceVariant
                    )
                ) {
                    Text(msg.text, modifier = Modifier.padding(12.dp))
                }
            }
        }

        Row(modifier = Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.spacedBy(8.dp)) {
            OutlinedTextField(
                value = input,
                onValueChange = { input = it },
                label = { Text("سوال مالی خود را بنویسید...") },
                modifier = Modifier.weight(1f),
                singleLine = true
            )
            Button(onClick = {
                val q = input.trim()
                if (q.isEmpty()) return@Button
                messages.add(ChatBubble(true, q))
                input = ""
                scope.launch {
                    if (api == null || session.offlineMode) {
                        messages.add(ChatBubble(false, "برای پاسخ زنده از داده‌های شرکت، به اینترنت متصل شوید."))
                        return@launch
                    }
                    val res = runCatching { api.copilotChat(session.activeCompanyId, CopilotChatRequest(q, convId)) }.getOrNull()
                    if (res?.isSuccessful == true && res.body()?.data != null) {
                        val data = res.body()!!.data
                        convId = data.conversationId
                        messages.add(ChatBubble(false, data.assistantMessage?.content ?: "پاسخی دریافت نشد."))
                    } else {
                        messages.add(ChatBubble(false, "دریافت پاسخ با خطا مواجه شد (${res?.code() ?: "offline"})."))
                    }
                }
            }) { Text("ارسال") }
        }
    }
}
