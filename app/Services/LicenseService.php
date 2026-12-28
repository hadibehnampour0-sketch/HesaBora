<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\License;
use App\Models\Product;
use App\Models\User;
use App\Support\License\LicenseCrypto;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

/**
 * Commercial Licensing & Entitlements Engine (Decision D-125 & D-129).
 *
 * Implements offline-verifiable asymmetric Ed25519 licensing:
 * - Public key verification only (private key held offline)
 * - Anti-tampering, clock-rollback detection, and node-locking
 * - 14-day grace period
 * - Non-destructive read-only mode upon expiration (D-024)
 * - Moadian & Core accounting included in Basic plan (D-026 / Master Context §39.6)
 * - Signed re-bind flow and benign hardware drift tolerance
 *
 * IMPORTANT LEGAL & LICENSING NOTICE:
 * While GPL-derived code remains in Dakhl during the clean-room transition,
 * license enforcement is a convenience and scaffolding mechanism only.
 * No closed-source build, installer, or update channel may be distributed
 * until Clean-Room Phase CR-7 is complete and approved via the Owner Release Gate (owner decision before first distribution).
 *
 * License: MIT
 */
class LicenseService
{
    // Canonical 16 Modular Capabilities
    public const MODULE_CORE_ACCOUNTING = 'core_accounting';

    public const MODULE_SALES_PURCHASE = 'sales_purchase';

    public const MODULE_INVENTORY = 'inventory_warehouse';

    public const MODULE_CHEQUES_TREASURY = 'cheques_treasury';

    public const MODULE_TAX_MOADIAN = 'tax_moadian';

    public const MODULE_POS_RETAIL = 'pos_retail';

    public const MODULE_DISTRIBUTION = 'distribution';

    public const MODULE_PRODUCTION_BOM = 'production_bom';

    public const MODULE_HR_PAYROLL = 'hr_payroll';

    public const MODULE_SMS_AUTOMATION = 'sms_automation';

    public const MODULE_CUSTOMER_LOYALTY = 'customer_loyalty';

    public const MODULE_TELEPHONY_VOIP = 'telephony_voip';

    public const MODULE_OFFICIAL_INQUIRY = 'official_inquiries';

    public const MODULE_FINANCING = 'installment_financing';

    public const MODULE_AI_COPILOT = 'ai_copilot';

    public const MODULE_MIGRATION_TOOLS = 'migration_tools';

    private const CACHE_KEY = 'neptune_active_license';

    /**
     * Generate a deterministic machine fingerprint for offline node-locking.
     */
    public function generateMachineFingerprint(): string
    {
        $components = $this->getMachineFingerprintComponents();
        $hash = strtoupper(hash('sha256', implode('|', $components)));

        return 'NEP-'.substr($hash, 0, 4).'-'.substr($hash, 4, 4).'-'.substr($hash, 8, 4).'-'.substr($hash, 12, 4);
    }

    /**
     * Machine fingerprint components for benign drift tolerance.
     *
     * @return array<string, string>
     */
    public function getMachineFingerprintComponents(): array
    {
        $winGuid = PHP_OS_FAMILY === 'Windows'
            ? (getenv('COMPUTERNAME') ?: gethostname() ?: 'WIN-HOST')
            : (file_exists('/etc/machine-id') ? trim((string) @file_get_contents('/etc/machine-id')) : 'UNIX-HOST');

        return [
            'os' => php_uname('s'),
            'host' => php_uname('n'),
            'arch' => php_uname('m'),
            'family' => PHP_OS_FAMILY,
            'machine_id' => $winGuid,
        ];
    }

    /**
     * Invariant core hardware hash for benign drift tolerance.
     */
    public function generateCoreHardwareHash(?array $components = null): string
    {
        $components ??= $this->getMachineFingerprintComponents();

        return strtoupper(hash('sha256', implode('|', [
            $components['os'] ?? '',
            $components['arch'] ?? '',
            $components['family'] ?? '',
            $components['machine_id'] ?? '',
        ])));
    }

    /**
     * Verify machine fingerprint with tolerance for benign drift (e.g. hostname change).
     */
    public function verifyMachineFingerprint(
        string $requiredFingerprint,
        ?string $currentFingerprint = null,
        ?array $hardwareProfile = null
    ): bool {
        $requiredFingerprint = trim($requiredFingerprint);
        if ($requiredFingerprint === '*' || $requiredFingerprint === '') {
            return true;
        }

        $currentFingerprint ??= $this->generateMachineFingerprint();
        if ($requiredFingerprint === $currentFingerprint) {
            return true;
        }

        // Benign drift tolerance: compare invariant core hardware properties
        if ($hardwareProfile !== null) {
            $currentCore = $this->generateCoreHardwareHash();
            $profileCore = $this->generateCoreHardwareHash($hardwareProfile);
            if ($currentCore === $profileCore) {
                return true;
            }
        }

        return false;
    }

    /**
     * Verify an offline license token mathematically against tampering, expiration, and hardware lock.
     * Supports both modern signature (key, verifyHw) and legacy caller signature (key, hash, verifyHw).
     *
     * @param  string  $licenseKey  Token in DAKHL-LIC-v2 format
     * @param  mixed  $arg2  bool verifyHardware OR ?string legacyHash
     * @param  bool  $verifyHardware  Whether to enforce hardware fingerprint lock
     * @return array{valid: bool, reason: ?string, payload: ?array, signature: ?string}
     */
    public function verifyLicenseKey(string $licenseKey, mixed $arg2 = true, bool $verifyHardware = true): array
    {
        if (is_bool($arg2)) {
            $verifyHardware = $arg2;
        } elseif ($arg2 === null && func_num_args() >= 3) {
            // Called with ($licenseKey, null, $verifyHardware)
        } elseif ($arg2 === null) {
            $verifyHardware = true;
        }

        $token = trim($licenseKey);

        $parts = explode('.', $token);
        if (count($parts) !== 3 || !in_array($parts[0], ['NEPTUNE-LIC-v2', 'DAKHL-LIC-v2'], true)) {
            return [
                'valid' => false,
                'reason' => 'فرمت کد لایسنس نامعتبر است (باید با NEPTUNE-LIC-v2 آغاز شود).',
                'payload' => null,
                'signature' => null,
            ];
        }

        $payloadBase64 = $parts[1];
        $sigBase64 = $parts[2];

        $payloadJson = LicenseCrypto::base64UrlDecode($payloadBase64);
        $signatureBinary = LicenseCrypto::base64UrlDecode($sigBase64);

        if ($payloadJson === null || $signatureBinary === null) {
            return [
                'valid' => false,
                'reason' => 'کدگذاری Base64URL اجزای لایسنس مخدوش یا نامعتبر است.',
                'payload' => null,
                'signature' => null,
            ];
        }

        $payload = json_decode($payloadJson, true);
        if (! is_array($payload)) {
            return [
                'valid' => false,
                'reason' => 'داده‌های ساختاری لایسنس قابل پردازش نیست.',
                'payload' => null,
                'signature' => null,
            ];
        }

        // Key ID verification & revocation check
        $kid = $payload['kid'] ?? null;
        if (empty($kid)) {
            return [
                'valid' => false,
                'reason' => 'شناسه کلید امضا (kid) در لایسنس مشخص نشده است.',
                'payload' => $payload,
                'signature' => null,
            ];
        }

        $revokedKids = config('license.revoked_kids', []);
        if (in_array($kid, $revokedKids, true)) {
            return [
                'valid' => false,
                'reason' => 'کلید امضاکننده این لایسنس به دلیل مسائل امنیتی باطل شده است.',
                'payload' => $payload,
                'signature' => null,
            ];
        }

        $registeredKeys = config('license.keys', []);
        $publicKeyHex = $registeredKeys[$kid] ?? null;

        if (empty($publicKeyHex)) {
            return [
                'valid' => false,
                'reason' => "کلید عمومی برای شناسه '{$kid}' در سیستم موجود نیست.",
                'payload' => $payload,
                'signature' => null,
            ];
        }

        $publicKeyBinary = hex2bin($publicKeyHex);
        $sigValid = LicenseCrypto::verify($payloadJson, $signatureBinary, $publicKeyBinary);

        if (! $sigValid) {
            return [
                'valid' => false,
                'reason' => 'امضای دیجیتال لایسنس نامعتبر یا دستکاری شده است.',
                'payload' => null,
                'signature' => null,
            ];
        }

        // Anti-Rollback & Clock tampering checks
        $now = now()->timestamp;
        $issuedAt = (int) ($payload['issued_at'] ?? 0);
        $notBefore = (int) ($payload['not_before'] ?? $issuedAt);

        if ($issuedAt > $now + 300) {
            return [
                'valid' => false,
                'reason' => 'تاریخ صدور لایسنس در آینده است یا ساعت سیستم تغییر یافته است.',
                'payload' => $payload,
                'signature' => $sigBase64,
            ];
        }

        if ($notBefore > $now + 300) {
            return [
                'valid' => false,
                'reason' => 'دوره اعتبار لایسنس هنوز آغاز نشده است.',
                'payload' => $payload,
                'signature' => $sigBase64,
            ];
        }

        // Clock rollback check against latest stored system records
        $latestDbTime = $this->getLatestDatabaseTimestamp();
        if ($latestDbTime > $now + 300) {
            return [
                'valid' => false,
                'reason' => 'ساعت سیستم به گذشته بازگردانده شده است (Clock rollback detected).',
                'payload' => $payload,
                'signature' => $sigBase64,
            ];
        }

        // Hardware lock check
        if ($verifyHardware) {
            $requiredFp = $payload['fingerprint'] ?? ($payload['hardware_fingerprint'] ?? '*');
            if (! $this->verifyMachineFingerprint($requiredFp)) {
                return [
                    'valid' => false,
                    'reason' => "شناسه سخت‌افزاری دستگاه تطابق ندارد (مخصوص سخت‌افزار {$requiredFp}).",
                    'payload' => $payload,
                    'signature' => $sigBase64,
                ];
            }
        }

        // Expiry & Grace period check
        if (! empty($payload['expires_at'])) {
            $expiresAt = (int) $payload['expires_at'];
            $graceDays = (int) ($payload['grace_days'] ?? config('license.grace_period_days', 14));
            $hardDeadline = Carbon::createFromTimestamp($expiresAt)->addDays($graceDays)->timestamp;

            if ($now > $hardDeadline) {
                return [
                    'valid' => false,
                    'reason' => "اعتبار لایسنس و دوره مهلت {$graceDays} روزه تمدید آن منقضی شده است.",
                    'payload' => $payload,
                    'signature' => $sigBase64,
                ];
            }
        }

        return [
            'valid' => true,
            'reason' => null,
            'payload' => $payload,
            'signature' => $sigBase64,
        ];
    }

    /**
     * Activate a new cryptographically signed Ed25519 license key.
     */
    public function activateLicenseKey(string $licenseKey, ?int $companyId = null, bool $verifyHardware = true): array
    {
        $verification = $this->verifyLicenseKey($licenseKey, $verifyHardware);

        if (! $verification['valid']) {
            return [
                'success' => false,
                'message' => $verification['reason'],
                'license' => null,
            ];
        }

        $payload = $verification['payload'];
        $signature = $verification['signature'];
        $hash = hash('sha256', $licenseKey);

        $edition = $payload['tier'] ?? ($payload['edition'] ?? 'custom');
        $customerName = $payload['org'] ?? ($payload['customer_name'] ?? 'مشتری گرامی دخل');
        $limits = $payload['limits'] ?? [];
        $fingerprint = $payload['fingerprint'] ?? ($payload['hardware_fingerprint'] ?? null);

        // Check if this is an Add-on Feature Key meant to enrich the active license
        if ($edition === 'addon' || ($payload['type'] ?? '') === 'addon') {
            $activeLicense = $this->getActiveLicense($companyId);
            $newModules = $payload['modules'] ?? [];
            $existingModules = $activeLicense->modules ?? [];

            $mergedModules = in_array('*', $existingModules, true)
                ? ['*']
                : array_values(array_unique(array_merge($existingModules, $newModules)));

            $addLimits = $payload['add_limits'] ?? [];
            $maxCompanies = $activeLicense->max_companies === -1
                ? -1
                : $activeLicense->max_companies + (int) ($addLimits['companies'] ?? ($payload['add_companies'] ?? 0));

            $maxUsers = $activeLicense->max_users === -1
                ? -1
                : $activeLicense->max_users + (int) ($addLimits['users'] ?? ($payload['add_users'] ?? 0));

            $maxDevices = $activeLicense->max_devices === -1
                ? -1
                : $activeLicense->max_devices + (int) ($addLimits['devices'] ?? ($payload['add_devices'] ?? 0));

            $metadata = $activeLicense->metadata ?? [];
            $metadata['addons'] = $metadata['addons'] ?? [];
            $metadata['addons'][] = [
                'name' => $payload['addon_name'] ?? 'افزونه ماژولار',
                'modules' => $newModules,
                'activated_at' => now()->toIso8601String(),
                'signature' => $signature,
            ];

            $expiresAt = $activeLicense->expires_at;
            if (! empty($payload['expires_at'])) {
                $addonExpires = Carbon::createFromTimestamp($payload['expires_at']);
                if ($expiresAt === null || $addonExpires->greaterThan($expiresAt)) {
                    $expiresAt = $addonExpires;
                }
            }

            $activeLicense->update([
                'modules' => $mergedModules,
                'max_companies' => $maxCompanies,
                'max_users' => $maxUsers,
                'max_devices' => $maxDevices,
                'expires_at' => $expiresAt,
                'metadata' => $metadata,
            ]);

            $this->flushCache();
            $addonName = $payload['addon_name'] ?? 'ماژول انتخابی';

            return [
                'success' => true,
                'message' => "افزونه «{$addonName}» با موفقیت فعال و به لایسنس شما اضافه گردید.",
                'license' => $activeLicense->fresh(),
            ];
        }

        // Deactivate old active licenses
        License::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId), fn ($q) => $q->whereNull('company_id'))
            ->update(['is_active' => false]);

        $license = License::create([
            'license_key' => $licenseKey,
            'license_hash' => $hash,
            'edition' => $edition,
            'customer_name' => $customerName,
            'customer_national_id' => $payload['customer_national_id'] ?? null,
            'hardware_fingerprint' => $fingerprint !== '*' ? $fingerprint : null,
            'max_companies' => (int) ($limits['companies'] ?? ($payload['max_companies'] ?? 1)),
            'max_users' => (int) ($limits['users'] ?? ($payload['max_users'] ?? 2)),
            'max_devices' => (int) ($limits['devices'] ?? ($payload['max_devices'] ?? 1)),
            'modules' => $payload['modules'] ?? ['*'],
            'issued_at' => Carbon::createFromTimestamp($payload['issued_at'] ?? now()->timestamp),
            'expires_at' => ! empty($payload['expires_at']) ? Carbon::createFromTimestamp($payload['expires_at']) : null,
            'grace_period_days' => (int) ($payload['grace_days'] ?? ($payload['grace_period_days'] ?? 14)),
            'is_active' => true,
            'signature' => $signature,
            'company_id' => $companyId,
            'metadata' => array_merge($payload['metadata'] ?? [], [
                'kid' => $payload['kid'] ?? null,
                'lic_id' => $payload['lic_id'] ?? null,
                'activated_at' => now()->toIso8601String(),
                'activated_by_user_id' => auth()->id(),
                'ip_address' => request()->ip() ?? '127.0.0.1',
            ]),
        ]);

        $this->flushCache();

        return [
            'success' => true,
            'message' => 'لایسنس با موفقیت فعال گردید و تمامی ماژول‌های مجاز فعال شدند.',
            'license' => $license,
        ];
    }

    /**
     * Issue an offline license key using an Ed25519 secret key.
     * Note: In production, issuing is performed via the offline tool tools/license-issuer.
     * This method supports test suites and local integration.
     */
    public function issueLicenseKey(array $data, ?string $secretKeyHex = null, ?string $kid = null): string
    {
        $now = time();
        $issuedAt = isset($data['issued_at'])
            ? (is_numeric($data['issued_at']) ? (int) $data['issued_at'] : Carbon::parse($data['issued_at'])->timestamp)
            : $now;

        $expiresAt = null;
        if (! empty($data['expires_at'])) {
            $expiresAt = is_numeric($data['expires_at'])
                ? (int) $data['expires_at']
                : Carbon::parse($data['expires_at'])->timestamp;
        }

        $kid ??= config('license.default_kid', 'neptune-prod-2026');

        $payload = [
            'v' => 2,
            'kid' => $kid,
            'lic_id' => $data['lic_id'] ?? Uuid::uuid4()->toString(),
            'org' => $data['org'] ?? ($data['customer_name'] ?? 'مشتری گرامی نپتون'),
            'customer_national_id' => $data['customer_national_id'] ?? null,
            'tier' => $data['tier'] ?? ($data['edition'] ?? 'professional'),
            'modules' => $data['modules'] ?? ['*'],
            'limits' => $data['limits'] ?? [
                'companies' => (int) ($data['max_companies'] ?? 1),
                'users' => (int) ($data['max_users'] ?? 2),
                'devices' => (int) ($data['max_devices'] ?? 1),
            ],
            'issued_at' => $issuedAt,
            'not_before' => $data['not_before'] ?? $issuedAt,
            'expires_at' => $expiresAt,
            'grace_days' => (int) ($data['grace_days'] ?? ($data['grace_period_days'] ?? 14)),
            'fingerprint' => $data['fingerprint'] ?? ($data['hardware_fingerprint'] ?? '*'),
            'issuer' => 'Neptune Licensing Authority',
            'nonce' => Str::random(16),
        ];

        if (isset($data['type'])) {
            $payload['type'] = $data['type'];
        }
        if (isset($data['addon_name'])) {
            $payload['addon_name'] = $data['addon_name'];
        }
        if (isset($data['metadata']) && is_array($data['metadata'])) {
            $payload['metadata'] = $data['metadata'];
        }
        if (isset($data['add_companies']) || isset($data['add_users']) || isset($data['add_devices'])) {
            $payload['add_limits'] = [
                'companies' => (int) ($data['add_companies'] ?? 0),
                'users' => (int) ($data['add_users'] ?? 0),
                'devices' => (int) ($data['add_devices'] ?? 0),
            ];
        }

        $canonicalJson = LicenseCrypto::canonicalJson($payload);

        $secretKeyHex ??= config('license.signing_secret_key');
        if (! is_string($secretKeyHex) || $secretKeyHex === '') {
            throw new \RuntimeException('کلید خصوصی امضای لایسنس روی سرور پیکربندی نشده است (NEPTUNE_LICENSE_PRIVKEY).');
        }
        $signatureBinary = LicenseCrypto::sign($canonicalJson, hex2bin($secretKeyHex));

        return sprintf(
            'NEPTUNE-LIC-v2.%s.%s',
            LicenseCrypto::base64UrlEncode($canonicalJson),
            LicenseCrypto::base64UrlEncode($signatureBinary)
        );
    }

    /**
     * Issue an add-on feature key that enriches an active base license.
     */
    public function issueAddonKey(array $data, ?string $secretKeyHex = null, ?string $kid = null): string
    {
        $data['type'] = 'addon';
        $data['tier'] = 'addon';

        return $this->issueLicenseKey($data, $secretKeyHex, $kid);
    }

    /**
     * Re-bind an active license to a new hardware fingerprint using a cryptographically signed re-bind token.
     *
     * Format: NEPTUNE-LIC-REBIND-v2.{base64Url(canonicalJson)}.{base64Url(sig)}
     *
     * @return array{success: bool, message: string, license: ?License}
     */
    public function rebindLicense(string $rebindToken, ?int $companyId = null): array
    {
        $token = trim($rebindToken);
        $parts = explode('.', $token);

        if (count($parts) !== 3 || !in_array($parts[0], ['NEPTUNE-LIC-REBIND-v2', 'DAKHL-LIC-REBIND-v2'], true)) {
            return [
                'success' => false,
                'message' => 'فرمت توکن انتقال لایسنس نامعتبر است (باید با NEPTUNE-LIC-REBIND-v2 آغاز شود).',
                'license' => null,
            ];
        }

        $payloadJson = LicenseCrypto::base64UrlDecode($parts[1]);
        $sigBinary = LicenseCrypto::base64UrlDecode($parts[2]);

        if (! $payloadJson || ! $sigBinary) {
            return [
                'success' => false,
                'message' => 'کدگذاری توکن انتقال مخدوش است.',
                'license' => null,
            ];
        }

        $payload = json_decode($payloadJson, true);
        if (! is_array($payload) || empty($payload['rebind_to'])) {
            return [
                'success' => false,
                'message' => 'محتوای توکن انتقال فاقد شناسه سخت‌افزاری مقصد است.',
                'license' => null,
            ];
        }

        $kid = $payload['kid'] ?? config('license.default_kid', 'neptune-prod-2026');
        $pubKeyHex = config("license.keys.{$kid}");
        if (! $pubKeyHex) {
            return [
                'success' => false,
                'message' => "کلید عمومی معتبر برای شناسه کلید '{$kid}' یافت نشد.",
                'license' => null,
            ];
        }

        if (! LicenseCrypto::verify($payloadJson, $sigBinary, hex2bin($pubKeyHex))) {
            return [
                'success' => false,
                'message' => 'امضای دیجیتال توکن انتقال نامعتبر است.',
                'license' => null,
            ];
        }

        $activeLicense = $this->getActiveLicense($companyId);
        $metadata = $activeLicense->metadata ?? [];

        // Apply hardware re-bind
        $activeLicense->update([
            'hardware_fingerprint' => $payload['rebind_to'],
            'metadata' => array_merge($metadata, [
                'rebound_at' => now()->toIso8601String(),
                'rebind_reason' => $payload['reason'] ?? 'تغییر سخت‌افزار تایید شده توسط مراجع صدور دخل',
                'rebound_by' => auth()->id(),
            ]),
        ]);

        $this->flushCache();

        return [
            'success' => true,
            'message' => "لایسنس با موفقیت به سخت‌افزار جدید ({$payload['rebind_to']}) متصل گردید.",
            'license' => $activeLicense->fresh(),
        ];
    }

    /**
     * Issue a signed re-bind token for hardware transfers.
     */
    public function issueRebindToken(array $data, ?string $secretKeyHex = null, ?string $kid = null): string
    {
        $kid ??= config('license.default_kid', 'neptune-prod-2026');
        $payload = [
            'v' => 2,
            'type' => 'rebind',
            'kid' => $kid,
            'lic_id' => $data['lic_id'] ?? Uuid::uuid4()->toString(),
            'rebind_to' => $data['rebind_to'],
            'reason' => $data['reason'] ?? 'مجوز انتقال به سخت‌افزار جدید',
            'issued_at' => time(),
            'nonce' => Str::random(16),
        ];

        $canonicalJson = LicenseCrypto::canonicalJson($payload);
        $secretKeyHex ??= config('license.signing_secret_key');
        if (! is_string($secretKeyHex) || $secretKeyHex === '') {
            throw new \RuntimeException('کلید خصوصی امضای لایسنس روی سرور پیکربندی نشده است (NEPTUNE_LICENSE_PRIVKEY).');
        }
        $sigBinary = LicenseCrypto::sign($canonicalJson, hex2bin($secretKeyHex));

        return sprintf(
            'NEPTUNE-LIC-REBIND-v2.%s.%s',
            LicenseCrypto::base64UrlEncode($canonicalJson),
            LicenseCrypto::base64UrlEncode($sigBinary)
        );
    }

    /**
     * Fetch latest timestamp in database records for clock rollback detection.
     */
    public function getLatestDatabaseTimestamp(): int
    {
        try {
            $latest = License::max('updated_at');
            if ($latest) {
                return Carbon::parse($latest)->timestamp;
            }
        } catch (\Throwable) {
            // Table may be absent during initial migration
        }

        return 0;
    }

    /**
     * Get the active license (with auto-provisioning of 14-day trial if brand new).
     */
    public function getActiveLicense(?int $companyId = null): License
    {
        $cacheKey = self::CACHE_KEY.'_'.($companyId ?? 'global');

        return Cache::remember($cacheKey, 3600, function () use ($companyId) {
            $license = License::query()
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->where('is_active', true)
                ->latest('id')
                ->first();

            if (! $license) {
                if ($companyId) {
                    $global = License::whereNull('company_id')->where('is_active', true)->latest('id')->first();
                    if ($global) {
                        return $global;
                    }
                }

                $license = $this->provisionDefaultTrial($companyId);
            }

            return $license;
        });
    }

    /**
     * Auto-provisions a default 14-day trial license for new installations.
     */
    public function provisionDefaultTrial(?int $companyId = null): License
    {
        $trialData = [
            'edition' => 'trial',
            'customer_name' => 'کاربر آزمایشی نپتون',
            'hardware_fingerprint' => '*',
            'modules' => ['*'],
            'max_companies' => 2,
            'max_users' => 5,
            'max_devices' => 2,
            'issued_at' => now()->timestamp,
            'expires_at' => now()->addDays(14)->timestamp,
            'grace_days' => 14,
        ];

        try {
            $key = $this->issueLicenseKey($trialData);
            $verification = $this->verifyLicenseKey($key, false);
            $payload = $verification['payload'];
            $signature = $verification['signature'];
            $metadata = ['provisioned' => 'auto_first_run'];
        } catch (\RuntimeException) {
            // Client/server without private signing key falls back to an un-signed 14-day trial
            $key = 'LOCAL-TRIAL-'.strtoupper(Str::random(12));
            $payload = [
                'org' => $trialData['customer_name'],
                'limits' => [
                    'companies' => $trialData['max_companies'],
                    'users' => $trialData['max_users'],
                    'devices' => $trialData['max_devices'],
                ],
                'issued_at' => $trialData['issued_at'],
                'expires_at' => $trialData['expires_at'],
            ];
            $signature = 'unsigned-local-trial';
            $metadata = ['provisioned' => 'auto_first_run_unsigned'];
        }

        return License::create([
            'license_key' => $key,
            'license_hash' => hash('sha256', $key),
            'edition' => 'trial',
            'customer_name' => $payload['org'],
            'hardware_fingerprint' => null,
            'max_companies' => $payload['limits']['companies'],
            'max_users' => $payload['limits']['users'],
            'max_devices' => $payload['limits']['devices'],
            'modules' => ['*'],
            'issued_at' => Carbon::createFromTimestamp($payload['issued_at']),
            'expires_at' => Carbon::createFromTimestamp($payload['expires_at']),
            'grace_period_days' => 14,
            'is_active' => true,
            'signature' => $signature,
            'company_id' => $companyId,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Auto-provisions the SaaS Free tier license for a newly onboarded company.
     */
    public function provisionFreeTierForCompany(Company $company): License
    {
        $existing = License::where('company_id', $company->id)->where('is_active', true)->first();
        if ($existing) {
            return $existing;
        }

        $freePlan = $this->getAllPlans()['free'];

        $license = License::create([
            'license_key' => 'FREE-SAAS-'.$company->id.'-'.strtoupper(Str::random(10)),
            'license_hash' => hash('sha256', 'free-'.$company->id.'-'.Str::uuid()),
            'edition' => 'free',
            'customer_name' => $company->name,
            'hardware_fingerprint' => null,
            'max_companies' => $freePlan['max_companies'],
            'max_users' => $freePlan['max_users'],
            'max_devices' => 1,
            'modules' => $freePlan['modules'],
            'issued_at' => now(),
            'expires_at' => null,
            'grace_period_days' => 14,
            'is_active' => true,
            'signature' => 'saas-free-tier',
            'company_id' => $company->id,
            'metadata' => [
                'provisioned' => 'saas_auto_free',
                'max_monthly_invoices' => $freePlan['max_monthly_invoices'],
                'max_products' => $freePlan['max_products'],
            ],
        ]);

        Cache::forget(self::CACHE_KEY."_{$company->id}");

        return $license;
    }

    public function isModuleLicensed(string $moduleKey, ?int $companyId = null): bool
    {
        $license = $this->getActiveLicense($companyId);

        return $license->hasModule($moduleKey);
    }

    public function canAddCompany(): bool
    {
        $license = $this->getActiveLicense();

        if ($license->max_companies === -1) {
            return true;
        }

        return Company::count() < $license->max_companies;
    }

    public function canAddUser(): bool
    {
        $license = $this->getActiveLicense();

        if ($license->max_users === -1) {
            return true;
        }

        return User::count() < $license->max_users;
    }

    public function getMonthlyInvoiceLimit(?int $companyId = null): int
    {
        $license = $this->getActiveLicense($companyId);
        $metaLimit = $license->metadata['max_monthly_invoices'] ?? null;
        if ($metaLimit !== null) {
            return (int) $metaLimit;
        }

        return $license->edition === 'free' ? 50 : -1;
    }

    public function getProductLimit(?int $companyId = null): int
    {
        $license = $this->getActiveLicense($companyId);
        $metaLimit = $license->metadata['max_products'] ?? null;
        if ($metaLimit !== null) {
            return (int) $metaLimit;
        }

        return $license->edition === 'free' ? 100 : -1;
    }

    public function canCreateInvoice(?int $companyId = null): bool
    {
        $limit = $this->getMonthlyInvoiceLimit($companyId);
        if ($limit === -1) {
            return true;
        }

        $targetCompanyId = $companyId ?? (function_exists('getActiveCompany') ? (int) getActiveCompany() : null);
        $query = Invoice::withoutGlobalScopes()
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
        if ($targetCompanyId) {
            $query->where('company_id', $targetCompanyId);
        }

        return $query->count() < $limit;
    }

    public function canCreateProduct(?int $companyId = null): bool
    {
        $limit = $this->getProductLimit($companyId);
        if ($limit === -1) {
            return true;
        }

        $targetCompanyId = $companyId ?? (function_exists('getActiveCompany') ? (int) getActiveCompany() : null);
        $query = Product::withoutGlobalScopes();
        if ($targetCompanyId) {
            $query->where('company_id', $targetCompanyId);
        }

        return $query->count() < $limit;
    }

    public function getUsageQuotaSummary(?int $companyId = null): array
    {
        $license = $this->getActiveLicense($companyId);
        $targetCompanyId = $companyId ?? (function_exists('getActiveCompany') ? (int) getActiveCompany() : null);

        $invoiceQuery = Invoice::withoutGlobalScopes()
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
        $productQuery = Product::withoutGlobalScopes();

        if ($targetCompanyId) {
            $invoiceQuery->where('company_id', $targetCompanyId);
            $productQuery->where('company_id', $targetCompanyId);
        }

        return [
            'edition' => $license->edition,
            'invoices' => [
                'used' => $invoiceQuery->count(),
                'limit' => $this->getMonthlyInvoiceLimit($companyId),
            ],
            'products' => [
                'used' => $productQuery->count(),
                'limit' => $this->getProductLimit($companyId),
            ],
        ];
    }

    public function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY.'_global');
        $companies = Company::pluck('id');
        foreach ($companies as $id) {
            Cache::forget(self::CACHE_KEY."_{$id}");
        }
    }

    /**
     * All 16 Modular Capabilities with Persian labels and categories.
     */
    public function getAllModules(): array
    {
        return [
            self::MODULE_CORE_ACCOUNTING => [
                'key' => self::MODULE_CORE_ACCOUNTING,
                'title' => 'حسابداری پایه و دفاتر مالی',
                'description' => 'اسناد دوبل حسابداری، دفاتر کل، روزنامه، معین و تراز آزمایشی چهار و هشت ستونی.',
                'category' => 'حسابداری و مالی',
                'icon' => '📑',
                'is_core' => true,
            ],
            self::MODULE_SALES_PURCHASE => [
                'key' => self::MODULE_SALES_PURCHASE,
                'title' => 'خرید و فروش پیشرفته',
                'description' => 'صدور فاکتور رسمی و غیررسمی فروش، خرید، برگشت از فروش، پیش‌فاکتور و تخفیفات پلکانی.',
                'category' => 'فروش و مشتریان',
                'icon' => '📝',
                'is_core' => true,
            ],
            self::MODULE_INVENTORY => [
                'key' => self::MODULE_INVENTORY,
                'title' => 'انبارداری و چندانباره',
                'description' => 'مدیریت چند انبار، کاردکس کالا، حواله و رسید انبار، قیمت‌گذاری میانگین موزون و انبارگردانی.',
                'category' => 'انبار و کالا',
                'icon' => '📦',
                'is_core' => true,
            ],
            self::MODULE_CHEQUES_TREASURY => [
                'key' => self::MODULE_CHEQUES_TREASURY,
                'title' => 'خزانه‌داری و چک صیادی',
                'description' => 'چرخه کامل چک صیادی، خواباندن به حساب، پاس، برگشت، عودت و مغایرت‌گیری بانکی خودکار.',
                'category' => 'حسابداری و مالی',
                'icon' => '🏦',
                'is_core' => true,
            ],
            self::MODULE_TAX_MOADIAN => [
                'key' => self::MODULE_TAX_MOADIAN,
                'title' => 'سامانه مودیان و مالیات فصلی',
                'description' => 'اتصال مستقیم به سامانه مودیان سازمان امور مالیاتی با به‌روزرسانی مستمر، گزارش ارزش افزوده ماده ۱۰ و اظهارنامه (ویژه پلن‌های تجاری پولی).',
                'category' => 'مالیات و انطباق',
                'icon' => '⚖️',
                'is_core' => false, // Paid commercial module due to continuous regulatory updates
            ],
            self::MODULE_POS_RETAIL => [
                'key' => self::MODULE_POS_RETAIL,
                'title' => 'صندوق فروشگاهی سریع (POS)',
                'description' => 'رابط تاچ فروشگاهی، بارکدخوان سریع، فیش‌پرینتر حرارتی، کشوی پول و کارتخوان متصل به LAN.',
                'category' => 'فروش و مشتریان',
                'icon' => '🛒',
                'is_core' => false,
            ],
            self::MODULE_DISTRIBUTION => [
                'key' => self::MODULE_DISTRIBUTION,
                'title' => 'پخش مویرگی و ویزیتوری',
                'description' => 'انبار ماشین (وان)، مسیربندی ویزیتورها، سفارش‌گیری گرم و سرد و تسویه فاکتور روزانه.',
                'category' => 'عملیات و پخش',
                'icon' => '🚚',
                'is_core' => false,
            ],
            self::MODULE_PRODUCTION_BOM => [
                'key' => self::MODULE_PRODUCTION_BOM,
                'title' => 'تولید سبک و فرمول ساخت (BOM)',
                'description' => 'تعریف فرمول ترکیب مواد اولیه، سفارش ساخت، بهای تمام‌شده کالای تولیدی و سربار مستقیم.',
                'category' => 'تولید و بهای تمام‌شده',
                'icon' => '⚙️',
                'is_core' => false,
            ],
            self::MODULE_HR_PAYROLL => [
                'key' => self::MODULE_HR_PAYROLL,
                'title' => 'حقوق، دستمزد و پرسنلی',
                'description' => 'احکام کارگزینی، ثبت ورود/خروج کارکرد، فیش حقوقی قانون کار، جدول مالیات حقوق و بیمه تامین اجتماعی.',
                'category' => 'منابع انسانی',
                'icon' => '👥',
                'is_core' => false,
            ],
            self::MODULE_SMS_AUTOMATION => [
                'key' => self::MODULE_SMS_AUTOMATION,
                'title' => 'اتوماسیون پیامک هوشمند',
                'description' => 'ارسال خودکار پیامک صدور فاکتور، یادآوری سررسید چک، تبریک تولد و اطلاع‌رسانی بدهی با پترن خدماتی.',
                'category' => 'ارتباطات و مارکتینگ',
                'icon' => '💬',
                'is_core' => false,
            ],
            self::MODULE_CUSTOMER_LOYALTY => [
                'key' => self::MODULE_CUSTOMER_LOYALTY,
                'title' => 'باشگاه مشتریان و کیف پول اعتباری',
                'description' => 'محاسبه امتیاز وفاداری از هر خرید، کش‌بک درصدی و کیف پول شارژی جهت خریدهای بعدی.',
                'category' => 'ارتباطات و مارکتینگ',
                'icon' => '🎁',
                'is_core' => false,
            ],
            self::MODULE_TELEPHONY_VOIP => [
                'key' => self::MODULE_TELEPHONY_VOIP,
                'title' => 'کالرآیدی و تلفن سانترال',
                'description' => 'پاپ‌آپ مشخصات مشتری با زنگ خوردن تلفن، مشاهده آخرین فاکتورها، مانده حساب و چک‌های فعال در حین مکالمه.',
                'category' => 'ارتباطات و مارکتینگ',
                'icon' => '📞',
                'is_core' => false,
            ],
            self::MODULE_OFFICIAL_INQUIRY => [
                'key' => self::MODULE_OFFICIAL_INQUIRY,
                'title' => 'استعلامات رسمی شاهکار و بانکی',
                'description' => 'استعلام تطابق کدملی با شماره موبایل (شاهکار)، صحت‌سنجی شماره شبا و نام صاحب حساب بانکی.',
                'category' => 'اعتبارسنجی و مالی',
                'icon' => '🔍',
                'is_core' => false,
            ],
            self::MODULE_FINANCING => [
                'key' => self::MODULE_FINANCING,
                'title' => 'فروش اقساطی و محاسبات سود/دیرکرد',
                'description' => 'تقسیط مبالغ فاکتور با فرمول بانکی یا تجاری، جریمه تاخیر روزشمار و دفترچه اقساط چاپی.',
                'category' => 'اعتبارسنجی و مالی',
                'icon' => '💳',
                'is_core' => false,
            ],
            self::MODULE_AI_COPILOT => [
                'key' => self::MODULE_AI_COPILOT,
                'title' => 'دستیار مالی هوش مصنوعی و OCR فاکتور',
                'description' => 'تحلیل و مکالمه هوشمند صوتی و متنی، خواندن فاکتورهای کاغذی با دوربین/اسکنر و تبدیل خودکار به سند.',
                'category' => 'هوشمند و فناوری',
                'icon' => '✨',
                'is_core' => false,
            ],
            self::MODULE_MIGRATION_TOOLS => [
                'key' => self::MODULE_MIGRATION_TOOLS,
                'title' => 'مهاجرت از نرم‌افزارهای رقیب',
                'description' => 'انتقال ۱۰۰٪ خودکار اشخاص، کالاها، انبارها و مانده‌حساب‌ها از هلو، سپیدار، پارسیان و همکاران سیستم.',
                'category' => 'عملیات و پخش',
                'icon' => '🔄',
                'is_core' => false,
            ],
        ];
    }

    public function getMaxAllowedIndustries(?int $companyId = null): int
    {
        return $this->getActiveLicense($companyId)->getMaxIndustries();
    }

    /**
     * Commercial Pricing Plans Catalog.
     * Respects D-125 & Master Context §39.6 "Never Re-Gate":
     * Moadian and all pre-licensing core features remain in Basic.
     */
    public function getAllPlans(): array
    {
        return [
            'free' => [
                'id' => 'free',
                'name' => 'نسخه رایگان (شروع آنلاین + سینک)',
                'price' => '۰',
                'period' => 'رایگان',
                'description' => 'مناسب برای شروع بدون نصب، تست حسابداری پایه، فاکتور، انبار و سینک آنلاین/لوکال تا سقف ۵۰ فاکتور ماهانه (بدون سامانه مودیان).',
                'popular' => false,
                'max_companies' => 1,
                'max_users' => 1,
                'max_industries' => 1,
                'max_monthly_invoices' => 50,
                'max_products' => 100,
                'badge' => 'شروع رایگان',
                'badge_color' => 'badge-success',
                'modules' => [
                    self::MODULE_CORE_ACCOUNTING,
                    self::MODULE_SALES_PURCHASE,
                    self::MODULE_INVENTORY,
                    self::MODULE_CHEQUES_TREASURY,
                ],
            ],
            'basic' => [
                'id' => 'basic',
                'alias' => 'shop',
                'name' => 'نسخه برنزی (فروشگاهی و اصناف خرد)',
                'price' => '۵,۰۰۰,۰۰۰',
                'period' => 'سالانه',
                'description' => 'مناسب برای فروشگاه‌ها، مغازه‌ها، بوتیک‌ها و اصناف خرد نیازمند صندوق فروشگاهی سریع و سامانه مودیان.',
                'popular' => false,
                'max_companies' => 1,
                'max_users' => 1,
                'max_industries' => 1,
                'max_monthly_invoices' => -1,
                'max_products' => -1,
                'badge' => 'پایه اصناف',
                'badge_color' => 'badge-ghost',
                'modules' => [
                    self::MODULE_CORE_ACCOUNTING,
                    self::MODULE_SALES_PURCHASE,
                    self::MODULE_INVENTORY,
                    self::MODULE_CHEQUES_TREASURY,
                    self::MODULE_TAX_MOADIAN, // Never re-gated: included in Basic
                    self::MODULE_POS_RETAIL,
                    self::MODULE_MIGRATION_TOOLS,
                ],
            ],
            'professional' => [
                'id' => 'professional',
                'alias' => 'commercial',
                'name' => 'نسخه نقره‌ای (بازرگانی و شرکتی)',
                'price' => '۱۵,۰۰۰,۰۰۰',
                'period' => 'سالانه',
                'description' => 'ویژه دفاتر بازرگانی، عمده‌فروشان و شرکت‌های خدماتی نیازمند چند ارزی، مراکز هزینه، پیش‌فاکتور و چک‌های صیادی.',
                'popular' => true,
                'max_companies' => 3,
                'max_users' => 3,
                'max_industries' => 2,
                'badge' => 'پرفروش‌ترین',
                'badge_color' => 'badge-primary',
                'modules' => [
                    self::MODULE_CORE_ACCOUNTING,
                    self::MODULE_SALES_PURCHASE,
                    self::MODULE_INVENTORY,
                    self::MODULE_CHEQUES_TREASURY,
                    self::MODULE_TAX_MOADIAN,
                    self::MODULE_POS_RETAIL,
                    self::MODULE_CUSTOMER_LOYALTY,
                    self::MODULE_SMS_AUTOMATION,
                    self::MODULE_OFFICIAL_INQUIRY,
                    self::MODULE_FINANCING,
                    self::MODULE_TELEPHONY_VOIP,
                    self::MODULE_HR_PAYROLL,
                    self::MODULE_MIGRATION_TOOLS,
                ],
            ],
            'distribution' => [
                'id' => 'distribution',
                'name' => 'نسخه پخش مویرگی و توزیع (Capillary Distribution)',
                'price' => '۳۵,۰۰۰,۰۰۰',
                'period' => 'سالانه',
                'description' => 'ویژه شرکت‌های پخش گرم و سرد، ویزیتوری میدانی، انبار ماشین (وان)، مسیربندی فروش و تسویه روزانه.',
                'popular' => false,
                'max_companies' => 5,
                'max_users' => 5,
                'max_industries' => 16,
                'badge' => 'تخصصی توزیع',
                'badge_color' => 'badge-secondary',
                'modules' => [
                    self::MODULE_CORE_ACCOUNTING,
                    self::MODULE_SALES_PURCHASE,
                    self::MODULE_INVENTORY,
                    self::MODULE_CHEQUES_TREASURY,
                    self::MODULE_TAX_MOADIAN,
                    self::MODULE_DISTRIBUTION,
                    self::MODULE_POS_RETAIL,
                    self::MODULE_CUSTOMER_LOYALTY,
                    self::MODULE_SMS_AUTOMATION,
                    self::MODULE_OFFICIAL_INQUIRY,
                    self::MODULE_FINANCING,
                    self::MODULE_TELEPHONY_VOIP,
                    self::MODULE_HR_PAYROLL,
                    self::MODULE_MIGRATION_TOOLS,
                ],
            ],
            'manufacturing' => [
                'id' => 'manufacturing',
                'name' => 'نسخه تولیدی و صنعتی (Manufacturing)',
                'price' => '۵۰,۰۰۰,۰۰۰',
                'period' => 'سالانه',
                'description' => 'ویژه کارخانجات و کارگاه‌های تولیدی، فرمول ساخت (BOM)، بهای تمام‌شده کالای ساخته‌شده، خطوط تولید و سربار.',
                'popular' => false,
                'max_companies' => 5,
                'max_users' => 5,
                'max_industries' => 16,
                'badge' => 'تخصصی تولید',
                'badge_color' => 'badge-warning',
                'modules' => [
                    self::MODULE_CORE_ACCOUNTING,
                    self::MODULE_SALES_PURCHASE,
                    self::MODULE_INVENTORY,
                    self::MODULE_CHEQUES_TREASURY,
                    self::MODULE_TAX_MOADIAN,
                    self::MODULE_PRODUCTION_BOM,
                    self::MODULE_POS_RETAIL,
                    self::MODULE_CUSTOMER_LOYALTY,
                    self::MODULE_SMS_AUTOMATION,
                    self::MODULE_OFFICIAL_INQUIRY,
                    self::MODULE_FINANCING,
                    self::MODULE_TELEPHONY_VOIP,
                    self::MODULE_HR_PAYROLL,
                    self::MODULE_MIGRATION_TOOLS,
                ],
            ],
            'enterprise' => [
                'id' => 'enterprise',
                'name' => 'نسخه طلایی (سازمانی و هلدینگ)',
                'price' => '۸۰,۰۰۰,۰۰۰',
                'period' => 'سالانه (یا دائمی)',
                'description' => 'برای کارخانجات، شرکت‌های پخش مویرگی و هلدینگ‌هایی که به تمامی امکانات بدون هیچ‌گونه محدودیتی نیاز دارند.',
                'popular' => false,
                'max_companies' => -1,
                'max_users' => -1,
                'max_industries' => 16,
                'badge' => 'کامل‌ترین پکیج',
                'badge_color' => 'badge-accent',
                'modules' => ['*'],
            ],
        ];
    }
}
