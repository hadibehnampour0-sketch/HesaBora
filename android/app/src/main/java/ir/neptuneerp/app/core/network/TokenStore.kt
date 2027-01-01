package ir.neptuneerp.app.core.network

import android.content.Context
import androidx.datastore.preferences.core.booleanPreferencesKey
import androidx.datastore.preferences.core.edit
import androidx.datastore.preferences.core.intPreferencesKey
import androidx.datastore.preferences.core.stringPreferencesKey
import androidx.datastore.preferences.preferencesDataStore
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.first
import kotlinx.coroutines.flow.map

private val Context.dataStore by preferencesDataStore(name = "neptune_prefs")

enum class WorkspaceMode(val titleFa: String, val icon: String) {
    PERSONAL("شخصی", "💳"),
    RETAIL("فروشگاهی", "🛒"),
    CORPORATE("شرکتی", "🏢"),
    FIELD_OPS("مویرگی", "🚚"),
    SPECIALIZED("انبار و اقساط", "📦")
}

data class SessionState(
    val serverUrl: String = "https://neptuneerp.ir/",
    val token: String? = null,
    val offlineMode: Boolean = false,
    val userName: String = "کاربر نپتون",
    val activeCompanyId: Int = 1,
    val activeCompanyName: String = "شرکت اصلی",
    val currency: String = "تومان",
    val taxMoadianEnabled: Boolean = false,
    val mode: WorkspaceMode = WorkspaceMode.RETAIL,
    val darkTheme: Boolean = false
)

class TokenStore(private val context: Context) {
    private object Keys {
        val SERVER_URL = stringPreferencesKey("server_url")
        val TOKEN = stringPreferencesKey("token")
        val OFFLINE_MODE = booleanPreferencesKey("offline_mode")
        val USER_NAME = stringPreferencesKey("user_name")
        val COMPANY_ID = intPreferencesKey("company_id")
        val COMPANY_NAME = stringPreferencesKey("company_name")
        val CURRENCY = stringPreferencesKey("currency")
        val MOADIAN_ENABLED = booleanPreferencesKey("moadian_enabled")
        val WORKSPACE_MODE = stringPreferencesKey("workspace_mode")
        val DARK_THEME = booleanPreferencesKey("dark_theme")
    }

    val stateFlow: Flow<SessionState> = context.dataStore.data.map { prefs ->
        val modeRaw = prefs[Keys.WORKSPACE_MODE] ?: WorkspaceMode.RETAIL.name
        val mode = runCatching { WorkspaceMode.valueOf(modeRaw) }.getOrDefault(WorkspaceMode.RETAIL)
        SessionState(
            serverUrl = prefs[Keys.SERVER_URL] ?: "https://neptuneerp.ir/",
            token = prefs[Keys.TOKEN],
            offlineMode = prefs[Keys.OFFLINE_MODE] ?: false,
            userName = prefs[Keys.USER_NAME] ?: "کاربر نپتون",
            activeCompanyId = prefs[Keys.COMPANY_ID] ?: 1,
            activeCompanyName = prefs[Keys.COMPANY_NAME] ?: "شرکت اصلی",
            currency = prefs[Keys.CURRENCY] ?: "تومان",
            taxMoadianEnabled = prefs[Keys.MOADIAN_ENABLED] ?: false,
            mode = mode,
            darkTheme = prefs[Keys.DARK_THEME] ?: false
        )
    }

    suspend fun current(): SessionState = stateFlow.first()

    suspend fun saveLogin(serverUrl: String, token: String, userName: String, company: CompanyDto?) {
        val normalized = if (serverUrl.endsWith("/")) serverUrl else "$serverUrl/"
        context.dataStore.edit { prefs ->
            prefs[Keys.SERVER_URL] = normalized
            prefs[Keys.TOKEN] = token
            prefs[Keys.OFFLINE_MODE] = false
            prefs[Keys.USER_NAME] = userName
            if (company != null) {
                prefs[Keys.COMPANY_ID] = company.id
                prefs[Keys.COMPANY_NAME] = company.name
                prefs[Keys.CURRENCY] = company.currency ?: "تومان"
                prefs[Keys.MOADIAN_ENABLED] = company.taxMoadianEnabled
            }
        }
    }

    suspend fun enterOfflineMode(mode: WorkspaceMode = WorkspaceMode.PERSONAL) {
        context.dataStore.edit { prefs ->
            prefs[Keys.OFFLINE_MODE] = true
            prefs[Keys.WORKSPACE_MODE] = mode.name
        }
    }

    suspend fun setMode(mode: WorkspaceMode) {
        context.dataStore.edit { prefs -> prefs[Keys.WORKSPACE_MODE] = mode.name }
    }

    suspend fun setActiveCompany(company: CompanyDto) {
        context.dataStore.edit { prefs ->
            prefs[Keys.COMPANY_ID] = company.id
            prefs[Keys.COMPANY_NAME] = company.name
            prefs[Keys.CURRENCY] = company.currency ?: "تومان"
            prefs[Keys.MOADIAN_ENABLED] = company.taxMoadianEnabled
        }
    }

    suspend fun setDarkTheme(dark: Boolean) {
        context.dataStore.edit { prefs -> prefs[Keys.DARK_THEME] = dark }
    }

    suspend fun clearSession() {
        context.dataStore.edit { prefs ->
            prefs.remove(Keys.TOKEN)
            prefs[Keys.OFFLINE_MODE] = false
        }
    }
}
