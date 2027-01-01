package ir.neptuneerp.app

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.compose.foundation.horizontalScroll
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.rememberScrollState
import androidx.compose.material3.ExperimentalMaterial3Api
import androidx.compose.material3.FilterChip
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.NavigationBar
import androidx.compose.material3.NavigationBarItem
import androidx.compose.material3.Scaffold
import androidx.compose.material3.Text
import androidx.compose.material3.TextButton
import androidx.compose.material3.TopAppBar
import androidx.compose.runtime.Composable
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.rememberCoroutineScope
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.unit.dp
import ir.neptuneerp.app.core.network.ApiClientFactory
import ir.neptuneerp.app.core.network.WorkspaceMode
import ir.neptuneerp.app.ui.screens.CopilotScreen
import ir.neptuneerp.app.ui.screens.CustomersScreen
import ir.neptuneerp.app.ui.screens.DeviceCenterScreen
import ir.neptuneerp.app.ui.screens.ExecutiveDashboardScreen
import ir.neptuneerp.app.ui.screens.FieldOpsScreen
import ir.neptuneerp.app.ui.screens.FinancingAndTradesScreen
import ir.neptuneerp.app.ui.screens.LoginScreen
import ir.neptuneerp.app.ui.screens.PersonalFinanceScreen
import ir.neptuneerp.app.ui.screens.RetailPosScreen
import ir.neptuneerp.app.ui.screens.StocktakeScreen
import ir.neptuneerp.app.ui.theme.NeptuneTheme
import kotlinx.coroutines.launch

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        val app = application as NeptuneApp
        setContent {
            val session by app.tokenStore.stateFlow.collectAsState(initial = null)
            val currentSession = session ?: return@setContent

            NeptuneTheme(darkTheme = currentSession.darkTheme) {
                if (currentSession.token.isNullOrBlank() && !currentSession.offlineMode) {
                    LoginScreen(initialServerUrl = currentSession.serverUrl, tokenStore = app.tokenStore)
                } else {
                    MainWorkspaceShell(app = app)
                }
            }
        }
    }
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable
private fun MainWorkspaceShell(app: NeptuneApp) {
    val scope = rememberCoroutineScope()
    val sessionState by app.tokenStore.stateFlow.collectAsState(initial = null)
    val session = sessionState ?: return
    val pendingSync by app.database.dao().observePendingOutboxCount().collectAsState(initial = 0)

    val api = remember(session.serverUrl, session.token) {
        if (session.token.isNullOrBlank()) null
        else ApiClientFactory.create(session.serverUrl) { session.token }
    }

    var activeTab by remember { mutableStateOf("main") }

    Scaffold(
        topBar = {
            Column {
                TopAppBar(
                    title = {
                        Column {
                            Text("نپتون ERP • ${session.activeCompanyName}", style = MaterialTheme.typography.titleMedium)
                            Text(
                                "${session.userName} • ${if (session.offlineMode) "آفلاین" else "آنلاین"} • صف: $pendingSync",
                                style = MaterialTheme.typography.labelSmall,
                                color = MaterialTheme.colorScheme.onSurfaceVariant
                            )
                        }
                    },
                    actions = {
                        TextButton(onClick = { scope.launch { app.tokenStore.setDarkTheme(!session.darkTheme) } }) {
                            Text(if (session.darkTheme) "☀️" else "🌙")
                        }
                        TextButton(onClick = { activeTab = "devices" }) { Text("🖨️") }
                        TextButton(onClick = {
                            scope.launch {
                                runCatching { api?.logout() }
                                app.tokenStore.clearSession()
                            }
                        }) { Text("خروج") }
                    }
                )
                // 5-Mode Workspace Switcher
                Row(
                    modifier = Modifier.fillMaxWidth().horizontalScroll(rememberScrollState()).padding(horizontal = 8.dp),
                    horizontalArrangement = Arrangement.spacedBy(6.dp)
                ) {
                    WorkspaceMode.entries.forEach { mode ->
                        FilterChip(
                            selected = session.mode == mode && activeTab == "main",
                            onClick = {
                                activeTab = "main"
                                scope.launch { app.tokenStore.setMode(mode) }
                            },
                            label = { Text("${mode.icon} ${mode.titleFa}") }
                        )
                    }
                }
            }
        },
        bottomBar = {
            NavigationBar {
                NavigationBarItem(selected = activeTab == "main", onClick = { activeTab = "main" }, icon = { Text(session.mode.icon) }, label = { Text("اصلی") })
                NavigationBarItem(selected = activeTab == "customers", onClick = { activeTab = "customers" }, icon = { Text("👥") }, label = { Text("مشتریان") })
                NavigationBarItem(selected = activeTab == "stocktake", onClick = { activeTab = "stocktake" }, icon = { Text("📷") }, label = { Text("انبار") })
                NavigationBarItem(selected = activeTab == "copilot", onClick = { activeTab = "copilot" }, icon = { Text("✨") }, label = { Text("هوش مصنوعی") })
                NavigationBarItem(selected = activeTab == "devices", onClick = { activeTab = "devices" }, icon = { Text("⚙️") }, label = { Text("تجهیزات") })
            }
        }
    ) { innerPadding ->
        Box(modifier = Modifier.fillMaxSize().padding(innerPadding)) {
            when (activeTab) {
                "customers" -> CustomersScreen(session = session, api = api, dao = app.database.dao())
                "stocktake" -> StocktakeScreen(session = session, api = api, dao = app.database.dao())
                "copilot" -> CopilotScreen(session = session, api = api)
                "devices" -> DeviceCenterScreen(session = session, dao = app.database.dao())
                else -> when (session.mode) {
                    WorkspaceMode.PERSONAL -> PersonalFinanceScreen(dao = app.database.dao())
                    WorkspaceMode.RETAIL -> RetailPosScreen(session = session, api = api, dao = app.database.dao())
                    WorkspaceMode.CORPORATE -> ExecutiveDashboardScreen(session = session, api = api)
                    WorkspaceMode.FIELD_OPS -> FieldOpsScreen(session = session, api = api)
                    WorkspaceMode.SPECIALIZED -> FinancingAndTradesScreen(session = session, api = api)
                }
            }
        }
    }
}
