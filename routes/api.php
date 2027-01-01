<?php

use App\Http\Controllers\Api\AttendanceLogController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\DevicePairingController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\NumberingController;
use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\Api\V1\ApprovalController as V1ApprovalController;
use App\Http\Controllers\Api\V1\AttendanceLogController as V1AttendanceLogController;
use App\Http\Controllers\Api\V1\AuthController as V1AuthController;
use App\Http\Controllers\Api\V1\CompanyController as V1CompanyController;
use App\Http\Controllers\Api\V1\DocumentController as V1DocumentController;
use App\Http\Controllers\Api\V1\EmployeeController as V1EmployeeController;
use App\Http\Controllers\Api\V1\ErpResourceController as V1ErpResourceController;
use App\Http\Controllers\Api\V1\FieldOpsController as V1FieldOpsController;
use App\Http\Controllers\Api\V1\MobileController as V1MobileController;
use App\Http\Controllers\Api\V1\WebhookController as V1WebhookController;
use Illuminate\Support\Facades\Route;

// D-071 decision 6: pairing itself needs no prior device credential (the
// activation code IS the credential, single-use and short-lived) -- every
// other sync endpoint added from 2.4 onward requires 'auth.device'.
// Workstream T: brute-forcing the 8-char code (36^8 keyspace) within its
// 15-minute TTL is not practically feasible over HTTP even unthrottled, but
// throttle:10,1 is added anyway for defense-in-depth, mirroring the same
// convention already applied to /login and /reset-password.
Route::post('devices/pair', [DevicePairingController::class, 'pair'])
    ->middleware('throttle:10,1')
    ->name('api.devices.pair');

Route::middleware(['auth.device', 'compress.sync'])->group(function () {
    Route::get('devices/ping', [DevicePairingController::class, 'ping'])->name('api.devices.ping');

    // D-071 stage 2.5: gated Customer/Product Sync Pilot only.
    Route::post('sync/push', [SyncController::class, 'push'])->name('api.sync.push');
    Route::get('sync/pull', [SyncController::class, 'pull'])->name('api.sync.pull');

    // D-075 stage 2.7C-B: Reserve Range API, Invoice only.
    Route::post('sync/numbering/reserve-range', [NumberingController::class, 'reserveRange'])->name('api.sync.numbering.reserve-range');
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('companies', [CompanyController::class, 'index'])
        ->middleware('check-permission:companies.index')
        ->name('api.companies.index');
});

// Biometric Clock Devices Direct Push & ADMS Protocol (D4: throttled)
Route::match(['get', 'post'], 'attendance/iclock', [\App\Http\Controllers\Api\AttendanceDeviceApiController::class, 'handleIclock'])
    ->middleware('throttle:60,1')
    ->name('api.attendance.iclock');
Route::post('attendance-devices/{device}/push', [\App\Http\Controllers\Api\AttendanceDeviceApiController::class, 'pushPunches'])
    ->middleware('throttle:60,1')
    ->name('api.attendance.devices.push');

Route::prefix('companies/{company}')->middleware(['auth:sanctum', 'api-company'])->group(function () {
    Route::post('attendance/logs', [AttendanceLogController::class, 'store'])
        ->middleware('check-permission:attendance.attendance-logs.store')
        ->name('api.attendance-logs.store');
    Route::get('attendance/logs', [AttendanceLogController::class, 'index'])
        ->middleware('check-permission:attendance.attendance-logs.index')
        ->name('api.attendance-logs.index');

    Route::get('employees', [EmployeeController::class, 'index'])
        ->middleware('check-permission:hr.employees.index')
        ->name('api.employees.index');
    Route::post('employees', [EmployeeController::class, 'store'])
        ->middleware('check-permission:hr.employees.store')
        ->name('api.employees.store');

    Route::post('documents', [DocumentController::class, 'store'])
        ->middleware('check-permission:documents.store')
        ->name('api.documents.store');
    Route::get('documents/{documentId}', [DocumentController::class, 'show'])
        ->middleware('check-permission:documents.show')
        ->name('api.documents.show');
    Route::post('documents/{documentId}/files', [DocumentController::class, 'attachFile'])
        ->middleware('check-permission:documents.files.store')
        ->name('api.documents.files.store');
});

// P6 (API v1 Platform): a NEW, parallel namespace -- deliberately additive.
// The unversioned routes above are left untouched (native app/device
// clients depend on their exact URLs and response shapes today); v1
// re-exposes the same functional surface through thin adapter controllers
// (App\Http\Controllers\Api\V1\*) that delegate to the SAME legacy
// controllers/services and just re-shape the response into the standard
// {data, meta}/{message, errors} envelope (ApiResponds trait). Permission
// strings are reused verbatim from the unversioned routes -- a token
// already scoped for e.g. `companies.index` works on both versions, since
// scoping is a Spatie-permission concept, not a URL-version concept.
Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('auth/login', [V1AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('auth.login');

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('auth/me', [V1AuthController::class, 'me'])
            ->name('auth.me');
        Route::post('auth/logout', [V1AuthController::class, 'logout'])
            ->name('auth.logout');
        Route::get('companies', [V1CompanyController::class, 'index'])
            ->middleware('check-permission:companies.index')
            ->name('companies.index');
    });

    Route::prefix('companies/{company}')->middleware(['auth:sanctum', 'api-company'])->group(function () {
        Route::post('attendance/logs', [V1AttendanceLogController::class, 'store'])
            ->middleware(['check-permission:attendance.attendance-logs.store', 'idempotency'])
            ->name('attendance-logs.store');
        Route::get('attendance/logs', [V1AttendanceLogController::class, 'index'])
            ->middleware('check-permission:attendance.attendance-logs.index')
            ->name('attendance-logs.index');

        Route::get('employees', [V1EmployeeController::class, 'index'])
            ->middleware('check-permission:hr.employees.index')
            ->name('employees.index');
        Route::post('employees', [V1EmployeeController::class, 'store'])
            ->middleware(['check-permission:hr.employees.store', 'idempotency'])
            ->name('employees.store');

        Route::post('documents', [V1DocumentController::class, 'store'])
            ->middleware(['check-permission:documents.store', 'idempotency'])
            ->name('documents.store');
        Route::get('documents/{documentId}', [V1DocumentController::class, 'show'])
            ->middleware('check-permission:documents.show')
            ->name('documents.show');
        Route::post('documents/{documentId}/files', [V1DocumentController::class, 'attachFile'])
            ->middleware(['check-permission:documents.files.store', 'idempotency'])
            ->name('documents.files.store');

        Route::get('webhooks', [V1WebhookController::class, 'index'])
            ->middleware('check-permission:webhooks.index')
            ->name('webhooks.index');
        Route::post('webhooks', [V1WebhookController::class, 'store'])
            ->middleware(['check-permission:webhooks.store', 'idempotency'])
            ->name('webhooks.store');
        Route::delete('webhooks/{webhook}', [V1WebhookController::class, 'destroy'])
            ->middleware('check-permission:webhooks.destroy')
            ->name('webhooks.destroy');

        Route::prefix('mobile')->name('mobile.')->group(function () {
            Route::get('dashboard', [V1MobileController::class, 'dashboard'])
                ->middleware('check-permission:home')
                ->name('dashboard');
            Route::get('products/barcode/{barcode}', [V1MobileController::class, 'lookupByBarcode'])
                ->middleware('check-permission:products.index')
                ->name('products.barcode');
            Route::post('stocktake', [V1MobileController::class, 'stocktake'])
                ->middleware(['check-permission:products.edit', 'idempotency'])
                ->name('stocktake');
            Route::post('stocktake/batch', [V1MobileController::class, 'batchStocktake'])
                ->middleware(['check-permission:products.edit', 'idempotency'])
                ->name('stocktake.batch');
        });

        // Unified Manager Approval Inbox
        Route::get('approvals', [V1ApprovalController::class, 'index'])
            ->name('approvals.index');
        Route::post('approvals/{type}/{id}/decide', [V1ApprovalController::class, 'decide'])
            ->middleware('idempotency')
            ->name('approvals.decide');

        // Field Distribution / SFA / Van Sales / Delivery POD
        Route::prefix('field-ops')->name('field-ops.')->group(function () {
            Route::get('sales-routes', [V1FieldOpsController::class, 'salesRoutes'])
                ->name('sales-routes.index');
            Route::get('visit-plans', [V1FieldOpsController::class, 'visitPlans'])
                ->name('visit-plans.index');
            Route::get('promotions', [V1FieldOpsController::class, 'promotions'])
                ->name('promotions.index');
            Route::get('daily-settlements', [V1FieldOpsController::class, 'dailySettlements'])
                ->name('daily-settlements.index');
            Route::post('daily-settlements', [V1FieldOpsController::class, 'storeDailySettlement'])
                ->middleware('idempotency')
                ->name('daily-settlements.store');
            Route::get('visit-checkins', [V1FieldOpsController::class, 'visitCheckins'])
                ->name('visit-checkins.index');
            Route::post('visit-checkins', [V1FieldOpsController::class, 'storeVisitCheckin'])
                ->name('visit-checkins.store');
            Route::post('visit-checkins/{checkin}/checkout', [V1FieldOpsController::class, 'checkoutVisit'])
                ->name('visit-checkins.checkout');
            Route::get('delivery-proofs', [V1FieldOpsController::class, 'deliveryProofs'])
                ->name('delivery-proofs.index');
            Route::post('delivery-proofs', [V1FieldOpsController::class, 'storeDeliveryProof'])
                ->name('delivery-proofs.store');
        });

        // Core ERP Resource Adapters for Android Editions
        Route::get('customers', [V1ErpResourceController::class, 'customers'])
            ->middleware('check-permission:customers.index')
            ->name('customers.index');
        Route::post('customers', [V1ErpResourceController::class, 'storeCustomer'])
            ->middleware(['check-permission:customers.store', 'idempotency'])
            ->name('customers.store');
        Route::get('products', [V1ErpResourceController::class, 'products'])
            ->middleware('check-permission:products.index')
            ->name('products.index');
        Route::get('products/{product}', [V1ErpResourceController::class, 'showProduct'])
            ->middleware('check-permission:products.index')
            ->name('products.show');
        Route::get('invoices', [V1ErpResourceController::class, 'invoices'])
            ->middleware('check-permission:invoices.index')
            ->name('invoices.index');
        Route::get('invoices/{invoice}', [V1ErpResourceController::class, 'showInvoice'])
            ->middleware('check-permission:invoices.index')
            ->name('invoices.show');
        Route::get('cheques', [V1ErpResourceController::class, 'cheques'])
            ->middleware('check-permission:cheques.index')
            ->name('cheques.index');
        Route::get('financing/contracts', [V1ErpResourceController::class, 'financingContracts'])
            ->name('financing.contracts.index');
        Route::get('trades', [V1ErpResourceController::class, 'trades'])
            ->name('trades.index');
        Route::get('market-quotes', [V1ErpResourceController::class, 'marketQuotes'])
            ->name('market-quotes.index');
        Route::get('moadian/status', [V1ErpResourceController::class, 'moadianStatus'])
            ->name('moadian.status');
        Route::get('reports/summary', [V1ErpResourceController::class, 'reportsSummary'])
            ->middleware('check-permission:home')
            ->name('reports.summary');
        Route::post('copilot/chat', [V1ErpResourceController::class, 'copilotChat'])
            ->middleware('check-permission:copilot.chat')
            ->name('copilot.chat');
    });
});
