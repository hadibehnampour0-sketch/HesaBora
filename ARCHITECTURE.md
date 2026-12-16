# Project Architecture & Dependency Map — Dakhl / Neptune ERP

> **AI Agent Instruction:** Always read this file before modifying schemas, APIs, services, or shared contracts. Update this file whenever you add new modules or change structural dependencies. For durable engineering guardrails and locked architectural decisions (`D-070` .. `D-151`), see `AGENTS.md` and `docs/project-context/Dakhl_DECISION_LOG_2026-09-12-r4.md`.

---

## 1. Tech Stack & Root Paths
- **Backend Framework:** Laravel 12 (`PHP ^8.2`, tested on `8.4`) → `app/`, `routes/web.php`, `routes/api.php`
- **Database (Production / Docker):** MariaDB 11 (`mysql` driver, InnoDB ACID + triggers) → `database/migrations/`, `docker/production/docker-compose.yml`
- **Database (Automated Tests):** SQLite `:memory:` (`phpunit.xml`) + optional MariaDB race tests (`phpunit.mariadb.xml`)
- **Frontend (Web App & Blade Portal):** Blade + Tailwind CSS 3 + DaisyUI 4 + Alpine.js 3 + Chart.js (Vite 7) → `resources/views/`, `resources/css/`, `resources/js/`, `public/build/`
- **Static Marketing & Serverless Portal (Vercel):** Static HTML + Node.js Serverless Functions → `public/*.html`, `api/*.js`, `vercel.json`
- **Desktop Packaging:** NativePHP Desktop (`nativephp/desktop ^2.2`, Electron) → `nativephp/`
- **DTOs & Enums (Shared Contracts):** `app/DTO/`, `app/Enums/`, `app/Core/Contracts/`

---

## 2. Feature Dependency Matrix (Impact Map)
When modifying any item in a row, check **all other columns** in the same row.

| Feature / Domain | Database (Tables / Models) | Backend (Routes / Controllers / Services) | Frontend (Views / Assets) | DTOs / Enums / Contracts |
| :--- | :--- | :--- | :--- | :--- |
| **Auth, Users & Company Scoping** | `users`, `companies`, `company_user`, `fiscal_years`, `roles`, `permissions` (`User`, `Company`, `FiscalYearScope`) | `routes/web.php` (`LoginController`, `InstallController`, `DefaultCompany`) | `resources/views/auth/*`, `resources/views/components/login-layout.blade.php`, `resources/views/install/wizard.blade.php` | `app/Enums/`, `HasGlobalPermission`, Spatie RBAC |
| **Core Accounting & Journal Vouchers** | `documents`, `transactions`, `subjects`, `journal_vouchers`, `journal_voucher_lines` (`Document`, `Transaction`, `Subject`) | `DocumentService`, `DocumentController`, `app/Core/` | `resources/views/documents/*`, `resources/views/subjects/*` | `app/Enums/FinancialProvenance.php`, `app/Core/Contracts/` |
| **Invoicing, COGS & Ancillary Costs** | `invoices`, `invoice_items`, `ancillary_costs`, `products`, `warehouses`, `warehouse_product_stocks` | `InvoiceController`, `InvoiceService`, `InvoiceTransactionBuilder`, `CostOfGoodsService`, `AncillaryCostController`, `AncillaryCostTransactionBuilder` | `resources/views/invoices/*`, `resources/views/templates/rendered_invoice.blade.php` | `app/Enums/InvoiceStatus.php`, `InvoiceType.php` |
| **Payments, Allocations & Cheques** | `payments`, `payment_allocations`, `cheques`, `bank_accounts` (`Payment`, `PaymentAllocation`, `Cheque`) | `PaymentService`, `SettlementService`, `ChequeService` | `resources/views/payments/*`, `resources/views/cheques/*` | Guardrails `D-070`, `D-084` (no hard delete on posted payments/allocations) |
| **Offline / Online Sync & Mobile Companion (D-071 .. D-083)** | `device_installations`, `device_activation_codes`, `sync_outbox_entries`, `sync_inbox_entries`, `sync_conflicts`, `numbering_leases` | `routes/api.php` (`/api/devices/*`, `/api/sync/*`, `/api/v1/companies/{company}/mobile/*`), `routes/web.php` (`/mobile/pwa*`), `MobileCompanionService`, `Api\V1\MobileController`, `MobileAppController`, `DevicePairingService`, `app/Services/Sync/*` | `resources/views/sync/*`, `resources/views/mobile/app.blade.php`, `public/manifest.webmanifest`, `public/sw.js` | `app/Models/Concerns/HasSyncEnvelope.php`, `Syncs*ToOutbox.php`, `ApiResponds` |
| **Moadian (Tax Compliance)** | `moadian_histories`, `invoices` (`MoadianHistory`) | `MoadianService`, `MoadianReconciliationService`, `MoadianHistoryController`, `SyncMoadianStatusJob` | `resources/views/moadian/*` | `app/Enums/MoadianStatus.php`, `app/Support/Moadian/*` |
| **POS & Banking Hardware (PC-POS)** | `pos_terminals`, `pos_transactions` (`PosTerminal`, `PosTransaction`) | `PosTerminalController`, `PosTerminalService`, `PosInventoryLockService`, `PcPosTerminalController`, `PcPosManager` | `resources/views/pos/terminal.blade.php`, `resources/views/hardware/pos-terminals/*`, `resources/views/invoices/_pc-pos-modal.blade.php` | `app/Services/Hardware/Pos/Contracts/PosTerminalAdapterInterface.php` |
| **E-Commerce Integrations (WooCommerce / Digikala)** | `integration_connections` (`online_safety_buffer`), `integration_events`, `external_references`, `product_websites` | `routes/web.php` (`/integrations/*`), `IntegrationWebhookController`, `IntegrationHub`, `WooCommerceAdapter`, `DigikalaAdapter`, `IntegrationInventoryPushService` | `resources/views/integrations/*` | `app/Services/Integration/CanonicalEvent.php`, `IntegrationEventType.php` |
| **Licensing & Marketing Portal** | `licenses`, `portal_orders`, `portal_leads` (`License`, `PortalOrder`, `PortalLead`) | `LicenseController`, `PortalAdminController`, `LicenseService` (`free` tier quotas), `EnsureUsageQuota`, `config/license.php`; Vercel `api/*.js` (`_auth.js`, `_config.js`, `admin-auth.js`, `admin-license.js`, `trial.js`, `order.js`, `settings.js`, `coupon.js`) | `resources/views/portal/*`, `resources/views/management/license/*`, `resources/views/home.blade.php` (quota bar), `public/*.html`, `public/site-config.json` | `app/Support/License/LicenseCrypto.php` (Ed25519 `NEPTUNE-LIC-v2`), `D-026` (`tax_moadian` in basic/free plan) |
| **Data Migration & Sample DBs** | `customers`, `products`, `subjects`, `cheques`, `documents` | `CompetitorMigrationController`, `CompetitorMigrationService` (`/migration/*`, `/migration/samples/{file}`) | `resources/views/migration/index.blade.php` | `sample-databases/*` (served behind auth only) |

---

## 3. Critical Side Effects & Hidden Links
Things that do not show up in direct imports but break if modified:
- **Config Cache Breaks Tests (`F-07`):** `bootstrap/cache/config.php` overrides `phpunit.xml` `<env>` settings (`sqlite/:memory:`) and causes `tests/TestCase.php::guardDestructiveTestingDatabase()` to abort all tests. Always run `php artisan config:clear` before testing.
- **Database Triggers (MariaDB vs SQLite):** `database/migrations/2026_11_03_110000_install_cleanroom_immutability_triggers.php` installs `BEFORE UPDATE`/`BEFORE DELETE` triggers on `journal_vouchers` and `journal_voucher_lines` for `mysql` and `sqlite` only (no PostgreSQL branch).
- **Models Without `FiscalYearScope`:** `Payment`, `PaymentAllocation`, `Transaction`, `WarehouseProductStock`, and `MoadianHistory` do not auto-scope by `FiscalYearScope`; every new query/controller touching them must explicitly enforce `company_id` ownership.
- **Inventory Push Observer:** Updating `WarehouseProductStock` triggers `WarehouseProductStockObserver` → `PushProductStockJob` → `IntegrationInventoryPushService` (outbound WooCommerce/Digikala stock sync).
- **Payment SMS Observer:** Creating/updating `Payment` fires `PaymentSmsObserver` → `SendSmsJob` when SMS automation is enabled.
- **Static Portal vs Vite Assets:** Static marketing pages (`public/index.html`, `landing.html`, `pricing.html`, `admin.html`) load hashed bundles from `public/assets/`, while Laravel Blade views use `@vite(...)` from `public/build/`. After running `npm run build`, sync `public/build/assets/*` to `public/assets/` if asset hashes change.
- **Blade JSON-LD Escaping:** Inside `.blade.php` `<script type="application/ld+json">` blocks, `@context` and `@type` must be escaped as `@@context` and `@@type` so Blade does not parse them as directives.

---

## 4. Environment & Global Contracts
- **Server-Only Licensing Keys:** `NEPTUNE_LICENSE_PRIVKEY` (Ed25519 seed/secret hex) and `NEPTUNE_ADMIN_TOKEN` must reside **only** in server environment variables — never in `config/license.php`, `app/`, `api/`, or `public/`.
- **Telephony Webhook Secret:** `TELEPHONY_WEBHOOK_SECRET` is required by `TelephonyController::webhook()` via `X-Telephony-Secret` / `secret`.
- **Verification & Queues:** `.env.example` sets `APP_VERIFICATION_EXPIRE=15` and `QUEUE_CONNECTION=database`; `docker/production/docker-compose.yml` configures `redis`, `queue-worker`, and `scheduler`, with encrypted off-site MariaDB backups in `script/backup-to-s3.sh`.
- **API Response Shapes:**
  - Vercel `api/*.js`: `{ success: boolean, message?: string, ... }`
  - Sync `/api/sync/*`: idempotent `operation_id`-keyed outbox/inbox envelopes (`D-071`..`D-083`).

---

## 5. Verification Commands (Run After Changes)
- **Clear Config Cache (Mandatory before tests):** `php artisan config:clear`
- **PHP Syntax Lint:** `php -l <file.php>`
- **Node Serverless Lint:** `node -c api/<file>.js`
- **Route & View Cache Validation:** `php artisan route:cache && php artisan route:clear && php artisan view:cache && php artisan view:clear`
- **Frontend Asset Build:** `npm run build`
- **Composer Lock Validation:** `composer validate --no-check-publish`
- **Full Test Suite:** `php artisan test`
- **Targeted Tests:** `php artisan test tests/Feature/ModularLicensingTest.php`
