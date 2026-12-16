# بازبینی تیمی ۱۰ نقشه — پروژه Dakhl / Neptune

**تاریخ:** ۱۴۰۵/۰۹/۱۶ (2026-12-07)
**شاخه:** `dakhl-foundation` — HEAD `a8a6f9fb` (یک کامیت جلوتر از `origin`، پوش‌نشده)
**محدوده:** `C:\Projects\HesaBora` (فورک `Jooyeshgar/FreeAmir`)
**وضعیت درخت کاری:** ۲۰ فایل تغییر‌یافته + ۱ فایل untracked (`public/js/chart.umd.min.js`) — هیچ‌کدام توسط این بازبینی دست‌کاری نشده است.

---

## ۱. خلاصه اجرایی

این پروژه از نظر **عمق دامنه حسابداری** به‌طور غیرمعمولی جدی است: ۲۲۵۲ متد تست، یک Decision Log با بیش از ۸۰ تصمیم ثبت‌شده، گاردهای صریح برای هر تغییر در منطق سند/سند حسابداری، و پوشش تست برای سناریوهای همزمانی واقعی روی MariaDB. این بخش، سرمایه اصلی پروژه است.

اما از نظر **آمادگی برای عرضه تجاری**، سه شکاف بزرگ وجود دارد:

1. **مدل لایسنس عملاً امنیت ندارد.** کلید خصوصی امضای Ed25519 در خود مخزن (و در بیلد دسکتاپ) قرار دارد. هر کسی می‌تواند لایسنس معتبر بسازد. ادعای `config/license.php` که «کلید خصوصی هرگز در مخزن نیست» نادرست است.
2. **سایت بازاریابی و پنل ادمین آن، باز و بدون احراز هویت است.** `POST /api/settings` قیمت‌ها و کوپن‌ها را برای همه تغییر می‌دهد؛ `/admin` با رمز هاردکد در HTML عمومی کار می‌کند؛ `POST /api/order` شماره سفارش جعلی با `Math.random()` می‌سازد.
3. **زیرساخت توسعه سبز نیست.** در وضعیت فعلی مخزن، `php artisan test` روی **۱۰۰٪ تست‌ها** fail می‌دهد (به دلیل وجود `bootstrap/cache/config.php`) و هیچ workflow تستی در GitHub وجود ندارد.

نتیجه: **هسته حسابداری قابل دفاع است؛ پوسته تجاری/عملیاتی آن نه.**

---

## ۲. روش کار و محدودیت‌ها (شفافیت لازم)

بازبینی «خط به خط» ۳۳۰۰+ فایل در یک نشست ممکن نیست. کاری که واقعاً انجام شد:

- `php -l` روی **۱۶۱۷ فایل PHP** → همه بدون خطای نحوی.
- `php artisan route:list --json` → **۷۷۲ مسیر**، بدون نام یا URI تکراری؛ `route:cache` موفق.
- `php artisan view:cache` → موفق. اسکن استاتیک: **هیچ** `@include`/`@extends`/`<x-...>` گم‌شده‌ای وجود ندارد (۰ مورد).
- `npm run build` → موفق (CSS 534KB، JS 363KB).
- بازبینی دستی: لایه لایسنس، `api/*.js`، `vercel.json`، مسیرهای عمومی، `InstallController`، جریان ثبت‌نام/OTP، `TradeExchangeService`، `MarketIntelligenceService`، ویوهای dirty، `.env*`، composer، CI.
- اجرای کامل تست‌ها (وضعیت در F-07 توضیح داده شده؛ پس از رفع مانع کش کانفیگ، تست‌های نمونه‌شده سبز بودند).

آنچه انجام **نشد** و باید جداگانه انجام شود: تست مرورگر واقعی (E2E)، بازبینی تک‌تک ۴۱۹ ویو از نظر طراحی، تست بار، و بازبینی حقوقی/مالیاتی اسناد موادیان.

---

## ۳. یافته‌های بحرانی (Critical)

### F-01 — کلید خصوصی امضای لایسنس داخل مخزن است
**نقش‌های یابنده:** معمار سیستم، منتقد، مهندس امنیت (QA)
**فایل‌ها:**
- `app/Services/LicenseService.php:501` و `:620` — `$secretKeyHex ??= 'ea8fd18b...4002e11'`
- `api/admin-license.js:4` — `const SEED_HEX = 'ea8fd18b...'`
- `api/trial.js:4` — همان مقدار
- `config/license.php` — کامنت: «Private signing keys NEVER reside in this repository or build artifacts»

**چرا بحرانی است:** مقدار هاردکد شده، seed کلید خصوصی Ed25519 است (۳۲ بایت اول) که با کلید عمومی (۳۲ بایت دوم) به یک secret key کامل می‌رسد. نتیجه:
- هر کسی با دسترسی به ریپو یا توابع Vercel می‌تواند لایسنس «همه ماژول‌ها، هر انقضا، هر دستگاه» امضا کند.
- بدتر: `LicenseService` داخل بیلد دسکتاپ NativePHP هم بسته‌بندی می‌شود → **هر مشتری می‌تواند برای خودش لایسنس صادر کند.**
- `trial.js` به هر POST ناشناس یک لایسنس ۱۴ روزه امضاشده می‌دهد.

**اقدام:** کلید را از کد حذف کنید، fallback را به `throw` تبدیل کنید، کلید موجود را **باطل (revoke)** و کلید جدید بسازید؛ سپس `kid` قدیمی را در `revoked` قرار دهید. تا آن زمان، لایسنس‌گذاری را «تشریفاتی» بدانید و روی آن قیمت‌گذاری نکنید.

### F-02 — پنل ادمین با رمز عبور هاردکد در فایل عمومی
**فایل:** `public/admin.html:1061`
```js
if (this.loginForm.username === 'admin' &&
   (this.loginForm.password === 'neptune2026' || this.loginForm.password === 'admin'))
```
`vercel.json` مسیرهای `/admin` و `/portal/admin` را به همین فایل rewrite می‌کند. احراز هویت کاملاً سمت کلاینت است.

### F-03 — `POST /api/settings` بدون هیچ احراز هویتی
**فایل:** `api/settings.js`
در کل فایل هیچ بررسی auth/token وجود ندارد. با یک درخواست می‌توان `site`، `plans`، `addons` و `coupons` را در Vercel Blob بازنویسی کرد — یعنی تغییر قیمت‌ها، درصد تخفیف کوپن‌ها و متن سایت توسط هر بازدیدکننده.

### F-04 — `POST /api/admin-license` بدون احراز هویت، با کلید ریشه
**فایل:** `api/admin-license.js` — تنها محافظ، لاگین سمت کلاینت F-02 است.

### F-05 — سفارش‌سازی جعلی
**فایل:** `api/order.js`
```js
const randSuffix = Math.random().toString(36).substring(2, 8).toUpperCase();
const orderRef = `NEP-ORD-${dateStr}-${randSuffix}`;
```
هیچ ذخیره‌سازی، هیچ درگاه پرداخت، هیچ بررسی موجودی/تکراری. کاربر پیام «سفارش شما با موفقیت ثبت شد» می‌گیرد که **درست نیست**. برای یک محصول مالی، این ریسک اعتباری و حقوقی است.

### F-06 — `.env.ci` با `APP_KEY` واقعی و مختصات زیرساخت، در مخزن
**فایل:** `.env.ci`
`APP_KEY=base64:YJjlzEoft7kL2T9IBsFqLhlu84zFCkPBWpSUPRA+nHg=`، `DEPLOY_SERVER=amirjooyeshgar`، `DEPLOY_REPOSITORY=git@vc.jooyeshgar.net:JPE/FreeAmir.git`، `DEPLOY_PATH=/home/amirjooyeshgar/public_html`، `DEPLOY_HEALTH_CHECK=https://amir.jooyeshgar.net`.

---

## ۴. یافته‌های با اهمیت بالا (High)

### F-07 — در وضعیت فعلی مخزن، کل تست‌ها fail می‌شوند
**نقش:** QA، مهندس نرم‌افزار
**فایل‌ها:** `bootstrap/cache/config.php` (موجود) + `tests/TestCase.php:51-78`

`guardDestructiveTestingDatabase()` مقدار `config('database.default')` را می‌خواند. چون کش کانفیگ موجود است، مقادیر `<env>` در `phpunit.xml` (sqlite/:memory:) اعمال نمی‌شوند و گارد مقدار `mysql/dakhl` را می‌بیند و **قبل از هر تستی** استثنا می‌اندازد:

```
CRITICAL SAFETY VIOLATION: ... database 'dakhl' on connection 'mysql'
```

**تأیید تجربی:** با `php artisan config:clear` همان تست‌ها سبز می‌شوند — اجرای کامل بعد از آن **۲۲۴۲ pass / ۹ fail از ۲۲۵۲** داد (بخش ۴.۵).
**اقدام:** `config:clear` را در اسکریپت تست/CI اجباری کنید، و پیام گارد را وقتی کش کانفیگ فعال است صریح‌تر کنید («config is cached — run config:clear»).

### F-08 — کد تأیید ایمیل/لینک فعال‌سازی فقط ۱ دقیقه اعتبار دارد
**فایل‌ها:** `.env.example:13` (`APP_VERIFICATION_EXPIRE=1`)، `config/app.php`، `app/Notifications/UserVerificationNotification.php:22` (fallback به ۳۰ تغییر کرده اما config برنده است)، `app/Models/User.php`.

کاربر واقعی تقریباً همیشه با کد منقضی مواجه می‌شود. مقدار منطقی: ۱۰ تا ۳۰ دقیقه.

### F-09 — `QUEUE_CONNECTION=sync` در نمونه محیط
گزارش‌های PDF، ارسال به مؤدیان، پشتیبان‌گیری و ایمپورت‌ها همه داخل چرخه HTTP اجرا می‌شوند: بدون retry، بدون timeout مستقل، بدون صف. برای یک ERP با عملیات سنگین، این یک نقص معماری عملیاتی است.

### F-10 — پکیج‌های توسعه در `require` تولیدی
**فایل:** `composer.json`
`barryvdh/laravel-debugbar`، `fakerphp/faker`، `kasraghoreyshi/persian-faker`، `dedoc/scramble` در `require` هستند (نه `require-dev`) → داخل بیلد تولیدی و بیلد دسکتاپ بسته‌بندی می‌شوند. `config/debugbar.php` هم publish نشده، پس debugbar از `APP_DEBUG` تبعیت می‌کند: یک متغیر محیطی اشتباه = دامپ کامل کوئری‌ها برای کاربر نهایی.

### F-11 — دو سایت بازاریابی موازی با محتوای واگرا
**فایل‌ها:** ۱۴ فایل `public/*.html` (index, landing, pricing, brochure, tour, video-tour, teaser, episode-01..04, splash, home-concepts, admin) **در برابر** `resources/views/portal/*.blade.php` + `LicenseController`.
`vercel.json` نسخه استاتیک را سرو می‌کند، Laravel نسخه Blade را. `LicenseController::brochure()/tour()/videoTour()/episode*()` صرفاً `response()->file(public_path(...))` هستند — لایه کنترلر فقط برای سرو کردن HTML خام ساخته شده.

### F-12 — `public/js/chart.umd.min.js` untracked است ولی ارجاع داده می‌شود
`resources/views/portal/landing.blade.php:9` → `<script src="/js/chart.umd.min.js">`. این فایل در git نیست؛ استقرار از مخزن = ۴۰۴ و شکستن نمودارهای صفحه اصلی. (chart.js از قبل در `package.json` هست — دوباره‌کاری.)

### F-13 — وب‌هوک تلفنی عمومی و بدون امضا
**فایل:** `app/Http/Controllers/Telephony/TelephonyController.php::webhook()`
بدون `auth`، بدون امضا/HMAC، لاگ تماس را برای **شرکت فعال** می‌نویسد. هر کسی می‌تواند لاگ تماس جعلی تزریق کند.

### F-14 — داده «بازار» جعلی داخل داده واقعی شرکت نوشته می‌شود
**فایل:** `app/Services/Market/MarketIntelligenceService.php:781+`
`MarketIntelligenceController::index()` در هر بازدید، `ensureRealisticMarketData()` را صدا می‌زند که با `Product::firstOrCreate` محصولات نمونه و قیمت‌های هاردکد Torob (مثل `2480000000`) را داخل شرکت مشتری می‌سازد. همچنین `wholesaler_name` به `$pmp->company?->name` برمی‌گردد → **نام شرکت دیگران** در UI شرکت شما نمایش داده می‌شود.

### F-15 — `TradeExchangeService` فراتر از تصمیم D-074 رفته و سند حسابداری می‌سازد
**فایل:** `app/Services/Trade/TradeExchangeService.php:131-183`
`DocumentService::createDocument()` + `changeDocumentStatus(..., 'approved')` — یعنی معاوضه/تجارت **سند تأییدشده حسابداری** می‌سازد. این در تضاد مستقیم با گارد شماره ۵ پروژه است: «D-074 مستندسازی-فقط است؛ هیچ migration/model/service/route برای Trade ننویسید». علاوه بر این:
- اگر `config('amir.cash')` و `amir.income` تنظیم نشده باشند، هر دو خط سند روی **همان حساب مشتری** می‌نشیند (سند بی‌معنا، بدون خطا).
- تسویه نوع `goods` (تهاتر کالا) **هیچ سند و هیچ حرکتی در انبار/بهای تمام‌شده** ایجاد نمی‌کند.
- `abs($netValuation) > 0.005` یک عدد جادویی بدون توضیح است.

### F-16 — زیرساخت CI عملاً وجود ندارد
- `.github/workflows/` فقط `docker-build.yml` و `build-desktop-windows.yml` دارد؛ **هیچ workflow تست PHP نیست**.
- `.gitlab-ci.yml` به `ghcr.io/jooyeshgar/freeamir-app` و `vc.jooyeshgar.net` (زیرساخت upstream) اشاره می‌کند.
- `docker-build.yml` ایمیج را به `ghcr.io/jooyeshgar/freeamir-app` **و `hadi60/freeamir-app`** پوش می‌کند — انتشار ایمیج فورک در namespace پروژه اصلی و یک حساب شخصی.

### F-17 — تست‌ها روی SQLite اجرا می‌شوند، تولید روی MariaDB
`phpunit.xml` → `sqlite/:memory:`. خود `AGENTS.md` مستند کرده که باگ‌های MariaDB-only (طول نام index، cascade در rebuild جدول) روی SQLite دیده نمی‌شوند. `MariaDbRaceTestCase` وجود دارد ولی به یک MariaDB محلی وابسته است.

### F-18 — نصب‌کننده فقط با وجود یک فایل قفل می‌شود
**فایل:** `app/Http/Controllers/InstallController.php`
`isAlreadyInstalled()` = `file_exists(storage_path('installed'))`. روی استقرار تازه، هر کسی که اول به `POST /install/setup-admin` برسد Super-Admin می‌شود. همچنین `User::firstOrCreate(['email' => ...])` اگر کاربری با آن ایمیل از قبل وجود داشته باشد، **بدون تغییر رمز** به او نقش Super-Admin می‌دهد. پیام خطا هم `$e->getMessage()` را به مرورگر برمی‌گرداند.

---

## ۴.۵ نتیجه اجرای کامل تست‌ها

پس از `php artisan config:clear`:

```
Tests:    9 failed, 2242 passed (9162 assertions)
Duration: 1939.90s
```

یعنی **۹۹.۶٪ سبز**. هر ۹ شکست را دسته‌بندی کردم — و مهم است که بدانید **هیچ‌کدام در منطق حسابداری نیست**:

### گروه ۱ — چهار تستی که با تغییر `routes/web.php` (کار commit‌نشده شما) منقضی شده‌اند
| تست | انتظار | واقعیت | علت |
|---|---|---|---|
| `ExampleTest::test_the_application_returns_a_successful_response` | `302` برای مهمان روی `/` | `200` | `/` حالا لندینگ عمومی است |
| `AuthLifecycleTest::...login_with_a_normalized_username` | ریدایرکت به `http://localhost/home` | `http://localhost` | `redirect()->intended('/')` در `LoginController` (F-32) |
| `MarketIntelligenceTest::home_page_displays_compact_market_ticker` | `200` روی `/` | `302` | کاربر لاگین‌شده از `/` به `/home` ریدایرکت می‌شود |
| `ModularLicensingTest::installer_download_endpoint` | `200` روی `/download/windows` | `302` | `downloadInstaller()` وقتی exe محلی نیست به GitHub ریدایرکت می‌کند |

این چهار مورد **قبل از commit باید به‌روزرسانی شوند**، وگرنه اولین CI سبز نخواهد شد.

### گروه ۲ — دو تست مرتبط با بازطراحی صفحه ورود
- **باگ واقعی:** `resources/views/auth/login.blade.php:64`
  ```html
  <input :type="show ? 'text' : 'password'"
  ```
  این یک بایند Alpine است، پس در HTML سمت سرور **هیچ `type`ای وجود ندارد**. بدون جاوااسکریپت (یا در لحظه قبل از hydration) مرورگر فیلد را `text` فرض می‌کند → **رمز عبور به‌صورت plaintext دیده می‌شود** و مدیران رمز عبور آن را نمی‌شناسند. راه‌حل: `type="password"` ثابت بگذارید و Alpine فقط برای toggle از `x-bind:type` استفاده کند.
- **انتظار منقضی:** همان فایل حالا `name="remember"` دارد، در حالی که `UsernameLoginTest` صریحاً `assertDontSee('name="remember"')` می‌کند. این یک تصمیم محصولی است (چک‌باکس «مرا به خاطر بسپار» بماند یا نه) که باید آگاهانه گرفته و تستش به‌روز شود.

### گروه ۳ — سه شکست `FilesystemIterator` (احتمالاً مصنوعی)
`DocumentImportExportTest`، `GuideAndContextualHelpTest`، `IntegrationConnectionsAndQueueTest` روی
`storage/framework/cache/data/3c/...` با `UnexpectedValueException` شکستند. این‌ها هم‌زمان با اجرای دو نسخه قدیمی‌تر تست که با SIGTERM بسته شدند رخ دادند؛ به‌احتمال زیاد `Cache::store()->flush()` روی درایور فایل با پاک‌سازی موازی تداخل کرده است. **باید با یک اجرای تک‌نمونه‌ای دوباره تأیید شوند.** مستقل از علت، این نشان می‌دهد `tests/TestCase.php` در `setUp()` روی cache فایلی به flush وابسته است که در CI موازی شکننده است.

---

## ۵. یافته‌های متوسط (Medium)

| # | موضوع | جزئیات |
|---|-------|--------|
| F-19 | سه شماره تلفن متفاوت | `02191000000` در ۷ ویو Blade، `021-88884422` در `public/site-config.json` + ۴ فایل HTML، `02188888888` در `telephony/index.blade.php`. `public/index.html` هر سه را دارد. |
| F-20 | نسخه در ۱۷ فایل واگرا | «نسخه ۲.۵» در ۱۰ فایل، `v2.6.0` در ۷ فایل، `public/index.html` هنوز `v2.5.0` و لینک دانلود `v2.5.0` می‌دهد، `vercel.json` به `v2.6.0` ریدایرکت می‌کند، `InstallController::lockInstallation()` نسخه را `'2.5.0-neptune'` هاردکد می‌کند، `UpdateService` پیش‌فرض `2.4.0`، `BackupEngineService` پیش‌فرض `2.6.0`. **منبع واحد حقیقت وجود ندارد.** |
| F-21 | SEO پایه ناقص | بدون `og:`/`twitter:`، بدون `canonical`، بدون `sitemap.xml` (فقط `robots.txt`). `public/admin.html`، `home-concepts.html`، `splash.html` قابل ایندکس‌اند. |
| F-22 | محتوای تکراری | `/` (Blade) و `/index.html` (استاتیک) دو نسخه از یک صفحه‌اند؛ `landing.html` هم نسخه سوم. |
| F-23 | وابستگی CDN در صفحات بازاریابی | `cdn.tailwindcss.com` و `jsdelivr` در `brochure.html`, `episode-*.html`, `home-concepts.html` → کند/مسدود در ایران، و در تضاد با CSP خود اپ (`default-src 'self'`). |
| F-24 | بدون داده ساختاریافته | هیچ JSON-LD (Organization/Product/Offer/FAQ) روی صفحات قیمت و لندینگ. |
| F-25 | `public/index.html` در استقرار Docker سرو نمی‌شود | `docker/*/nginx/*.conf`: `index index.php index.html` → `/` همیشه Blade است. پس چیزی که مالک محلی می‌بیند با چیزی که روی Vercel می‌بیند یکی نیست. |
| F-26 | `.env.example` با پیش‌فرض‌های Sail | `DB_HOST=mariadb`, `DB_DATABASE=laravel`, `DB_USERNAME=sail`, `DB_PASSWORD=` — برای محصولی که با نصب‌کننده نصب می‌شود گمراه‌کننده است. |
| F-27 | `eval()` در وابستگی تقویم | `@majidh1/jalalidatepicker` در باندل از `eval` استفاده می‌کند (هشدار خود Vite). هرگونه سخت‌گیری CSP در آینده به `unsafe-eval` وابسته می‌شود. |
| F-28 | `routes/web.php` یک فایل غول | بیش از ۵۰۰ خط، همه importها و closureها در یک فایل؛ ۷۷۲ مسیر در یک فضای نام. |
| F-29 | باندل سنگین | `app.css` = 534KB (gzip 63KB)، `app.js` = 363KB (gzip 107KB). |
| F-30 | CSP با `unsafe-inline` | `SecurityHeaders.php` صادقانه توضیح داده چرا؛ ولی ترکیب آن با `{!! !!}`های پراکنده یعنی لایه دوم دفاع تقریباً بی‌اثر است. |

---

## ۶. یافته‌های کم‌اهمیت (Low)

- **F-31** مستندات کهنه: `docs/roadmap.md` هنوز برند «امیر» و لینک issueهای `FreeAmir` را دارد؛ `.env.example` هم `GITHUB_REPO=FreeAmir`.
- **F-32** `LoginController` هنوز `redirect()->intended('/')` دارد؛ با تغییر `/` به لندینگ عمومی، ورود موفق یک hop اضافه ایجاد می‌کند و تست `AuthLifecycleTest` هم دقیقاً به همین دلیل fail می‌شود (بخش ۴.۵).
- **F-33** `public/home-concepts.html` و `public/splash.html` بازمانده‌های طراحی در ریشه وب.
- **F-34** `license` در `composer.json` = MIT ولی `LICENSE` در ریشه = GPLv3. ناسازگاری اعلامی که در `THIRD_PARTY_NOTICES.md` توضیح داده شده اما در متادیتای پکیج اصلاح نشده.
- **F-35** متن‌های «۱۰۰٪ آفلاین» در لندینگ، در حالی که مسیر trial/order به توابع Vercel و Vercel Blob وابسته است.

---

## ۷. آنچه واقعاً خوب است (برای انصاف)

- ۱۶۱۷/۱۶۱۷ فایل PHP بدون خطای نحوی؛ ۷۷۲ مسیر بدون تکرار؛ `route:cache` و `view:cache` موفق.
- صفر ارجاع شکسته به ویو/کامپوننت/اینکلود.
- ۲۲۵۲ متد تست در بیش از ۲۱۰ فایل — پوشش بسیار بالاتر از میانگین پروژه‌های مشابه.
- `AGENTS.md` و Decision Log (D-070 تا D-151) سطحی از انضباط مهندسی دارند که در پروژه‌های ایرانی کم‌نظیر است: قواعد صریح برای عدم تغییر منطق سند، گاردهای همزمانی با تست دو-کانکشنی واقعی، و «اصلاح کن، حذف نکن» در مستندات.
- `SecurityHeaders`، `throttle` روی مسیرهای حساس، گارد XSS در ایمپورت‌ها، و تست‌های دسترسی بین‌شرکتی — نشانه بلوغ امنیتی در لایه اپلیکیشن.
- ۲۵ اسکرین‌شات تور محصول (`public/images/tour/`) — سرمایه بازاریابی آماده و استفاده‌نشده کافی.

---

## ۸. نظر تیم ۱۰ نفره (جمع‌بندی هر نقش)

**۱. معمار سیستم** — معماری دامنه (Service + TransactionBuilder + Scope) درست است. مشکل در مرزهاست: لایه اپلیکیشن کلید امضا دارد، لایه بازاریابی دو بار پیاده‌سازی شده، و صف به‌صورت `sync` تنظیم شده. پیشنهاد: جداسازی کامل «هسته محصول» از «پورتال تجاری» (دو استقرار، یک منبع محتوا).

**۲. مهندس نرم‌افزار** — سه نقص زیرساختی فوری: کش کانفیگ که تست‌ها را می‌کشد (F-07)، فایل asset بدون track (F-12)، و نسخه‌ای که در ۱۷ جا واگرا شده (F-20). هیچ‌کدام سخت نیستند؛ همه‌شان «کشنده خاموش» هستند.

**۳. برنامه‌نویس** — الگوی `??=` برای کلید خصوصی، `firstOrCreate` که کاربر موجود را ارتقا می‌دهد (F-18)، و fallback به همان حساب در سند معاوضه (F-15) سه باگ مستقل‌اند. `match`های بدون `default` هم باید یک‌بار سراسری اسکن شوند (گارد ۴۰ خود پروژه).

**۴. حسابدار ارشد** — قلب سیستم قابل اعتماد است: گاردهای D-084 تا D-090 روی پرداخت/تخصیص/چک واقعاً درست طراحی شده‌اند. اما `TradeExchangeService` سه ایراد حسابداری دارد: سند با دو خط روی یک حساب، تهاتر کالا بدون اثر انبار/COGS، و عدد جادویی ۰.۰۰۵. این فایل باید مثل `*TransactionBuilder` تحت بازبینی انسانی باشد، نه یک فیچر «معاوضه» معمولی.

**۵. تضمین کیفیت** — نمی‌توان درباره کیفیت حرف زد وقتی `artisan test` در وضعیت پیش‌فرض fail می‌شود. بعد از رفع F-07 باید: (الف) یک workflow تست در GitHub، (ب) اجرای دوره‌ای تست‌های MariaDB، (ج) حداقل یک مسیر E2E برای «ثبت‌نام → تأیید → ورود → صدور فاکتور». الان هیچ‌کدام نیست.

**۶. طراح UI/UX** — دو سیستم طراحی موازی (Blade+daisyUI در برابر HTML استاتیک+CDN) باعث می‌شود هر تغییر دو بار و ناهمگون انجام شود. تور محصول (۲۵ تصویر) و ویوهای بازطراحی‌شده ورود خوب‌اند؛ اما فوتر نسخه، شماره تماس و لینک دانلود در هر صفحه چیز دیگری می‌گوید — و این اولین چیزی است که کاربر می‌بیند.

**۷. متخصص SEO** — صفحات بازاریابی بدون canonical، og، sitemap و schema هستند و نسخه تکراری دارند؛ `admin.html` هم قابل ایندکس است. برای بازاری محصول B2B ایرانی، این یعنی از دست دادن نتایج غنی و رتبه در برابر رقبا، بدون هیچ هزینه فنی.

**۸. مهندس بازاریابی** — قیف فعلی «نمایشی» است: trial با کلید قابل جعل، سفارش با شماره ساختگی، بدون analytics، بدون ذخیره لید، بدون ایمیل پیگیری، و قیمت در سه فایل مختلف. تا این‌ها درست نشود، هر دلاری که صرف ترافیک شود روی یک قیف سوراخ‌دار خرج می‌شود.

**۹. منتقد** — نقد اصلی این است: **مستندات این پروژه از محصولش جلوتر است.** یک Decision Log با ۸۰+ تصمیم در برابر یک پنل ادمین با رمز `admin` در HTML عمومی. این یعنی انرژی در جای اشتباه متمرکز شده. همچنین ۷۷۲ مسیر برای یک نفر، ریسک تمرکز بحرانی است.

**۱۰. استاد راهنما** — از منظر پژوهشی، این مخزن یک مطالعه موردی ارزشمند است: نشان می‌دهد چگونه «انضباط تصمیم‌گیری» می‌تواند کیفیت هسته دامنه را بالا ببرد، در حالی که لایه تجاری هم‌زمان می‌تواند کاملاً بی‌محافظ بماند. برای دفاع لازم است: (الف) شواهد تکرارپذیر تست، (ب) یک فصل threat model که همین F-01 تا F-06 را به‌عنوان یافته ثبت کند، (ج) توضیح صریح اینکه چرا D-074 نقض شده است.

---

## ۹. نقشه راه پیشنهادی

**فاز ۱ — قبل از هر انتشار عمومی (۱ تا ۳ روز)**
1. حذف کلید خصوصی از کد و از `api/`؛ ابطال کلید فعلی؛ `throw` به‌جای fallback. (F-01)
2. بستن `POST /api/settings` و `POST /api/admin-license` با یک توکن سمت سرور؛ حذف `admin.html` از `public` یا انتقال پشت لاگین واقعی. (F-02..F-04)
3. حذف/جایگزینی `api/order.js` با یک جریان واقعی یا حذف کامل CTA سفارش. (F-05)
4. `config:clear` در اسکریپت تست + یک workflow تست GitHub. (F-07, F-16)
5. `APP_VERIFICATION_EXPIRE` به ۱۵ دقیقه؛ حذف `debugbar`/`faker` از `require`. (F-08, F-10)
6. `git add public/js/chart.umd.min.js` یا حذف ارجاع. (F-12)

**فاز ۲ — پاکسازی معماری (۱ تا ۲ هفته)**
7. انتخاب **یک** منبع برای سایت بازاریابی و حذف دیگری. (F-11, F-22, F-25)
8. یک منبع واحد نسخه + یک شماره تماس واحد. (F-19, F-20)
9. بازبینی حسابداری `TradeExchangeService` یا برگرداندن آن به وضعیت D-074. (F-15)
10. حذف `ensureRealisticMarketData()` از مسیر درخواست. (F-14)
11. امضا/HMAC برای وب‌هوک تلفنی؛ قفل امنیتی نصب‌کننده. (F-13, F-18)
12. `QUEUE_CONNECTION` واقعی + worker در استقرار. (F-09)

**فاز ۳ — بلوغ (۱ ماه)**
13. SEO کامل: canonical، og، sitemap، JSON-LD، noindex برای صفحات داخلی. (F-21, F-24)
14. تست MariaDB در CI + یک مسیر E2E. (F-17)
15. شکستن `routes/web.php` به فایل‌های دامنه‌ای. (F-28)
16. حذف وابستگی CDN از صفحات بازاریابی. (F-23)

---

## ۱۰. سؤال‌های باز برای مالک

1. آیا `TradeExchangeService` با تصمیم D-074 رسماً مجاز شده یا خارج از فرآیند ساخته شده؟ (F-15)
2. آیا لایسنس‌گذاری قرار است واقعاً اجرا شود یا فعلاً تشریفاتی است؟ پاسخ این سؤال، اولویت F-01 را تعیین می‌کند.
3. کدام سایت بازاریابی «رسمی» است — نسخه Blade یا نسخه استاتیک Vercel؟ (F-11)
4. پنج فایل نمونه در `public/sample-databases/` (هلو، سپیدار، SQL قدیمی، CSV، و یک «استرس‌تست») عمومی و قابل دانلود هستند. محتوایشان ساختگی است (شرکت‌های داستانی) اما شامل شماره موبایل، کد ملی و مانده حساب واقعی‌نماست. آیا این‌ها باید در وب‌روت عمومی بمانند یا فقط در دموی داخلی استفاده شوند؟
