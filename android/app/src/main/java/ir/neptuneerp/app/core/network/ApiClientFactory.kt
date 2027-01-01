package ir.neptuneerp.app.core.network

import okhttp3.OkHttpClient
import retrofit2.Retrofit
import retrofit2.converter.gson.GsonConverterFactory
import java.util.UUID
import java.util.concurrent.TimeUnit

object ApiClientFactory {
    fun create(baseUrl: String, tokenProvider: () -> String?): NeptuneApiService {
        val safeBase = if (baseUrl.endsWith("/")) baseUrl else "$baseUrl/"
        val client = OkHttpClient.Builder()
            .connectTimeout(15, TimeUnit.SECONDS)
            .readTimeout(25, TimeUnit.SECONDS)
            .writeTimeout(25, TimeUnit.SECONDS)
            .addInterceptor { chain ->
                val original = chain.request()
                val builder = original.newBuilder()
                    .header("Accept", "application/json")
                tokenProvider()?.takeIf { it.isNotBlank() }?.let { token ->
                    builder.header("Authorization", "Bearer $token")
                }
                if (original.method == "POST" && original.header("Idempotency-Key") == null) {
                    builder.header("Idempotency-Key", UUID.randomUUID().toString())
                }
                chain.proceed(builder.build())
            }
            .build()

        return Retrofit.Builder()
            .baseUrl(safeBase)
            .client(client)
            .addConverterFactory(GsonConverterFactory.create())
            .build()
            .create(NeptuneApiService::class.java)
    }
}
