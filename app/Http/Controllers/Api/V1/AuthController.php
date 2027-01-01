<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponds;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LicenseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class AuthController extends Controller
{
    use ApiResponds;

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|string|max:255',
            'password' => 'required|string|max:255',
            'device_name' => 'nullable|string|max:120',
        ]);

        $login = trim($validated['email']);
        $user = User::query()
            ->where('email', $login)
            ->orWhere('username', $login)
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return $this->error(__('Invalid credentials.'), [], 401);
        }

        $abilities = $this->resolveScopedPermissions($user);
        if (empty($abilities) && $user->isSuperAdmin()) {
            $abilities = ['*'];
        }
        $tokenName = $validated['device_name'] ?? 'neptune-mobile-api';
        $token = $user->createToken($tokenName, $abilities)->plainTextToken;

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username ?? null,
            ],
        ]);
    }

    public function me(Request $request, LicenseService $licenseService): JsonResponse
    {
        $user = $request->user();
        $allModules = array_keys($licenseService->getAllModules());
        $companyModels = $user->companies()->get();
        $activeCompanyId = (int) (config('active-company-id') ?: ($companyModels->first()?->id ?? 0));

        $companies = $companyModels->map(function ($company) use ($licenseService, $allModules) {
            $license = $licenseService->getActiveLicense($company->id);
            $enabledModules = array_values(array_filter(
                $allModules,
                fn (string $key) => $licenseService->isModuleLicensed($key, $company->id)
            ));

            return [
                'id' => $company->id,
                'name' => $company->name,
                'fiscal_year' => $company->fiscal_year,
                'currency' => $company->currency ?? 'Rial',
                'edition' => $license->edition ?? 'free',
                'enabled_modules' => $enabledModules,
                'tax_moadian_enabled' => $licenseService->isModuleLicensed(LicenseService::MODULE_TAX_MOADIAN, $company->id),
                'quota' => $licenseService->getUsageQuotaSummary($company->id),
            ];
        })->values();

        [$roles, $permissions] = $this->resolveCompanyRolesAndPermissions($user, $activeCompanyId);

        return $this->success([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username ?? null,
                'ui_mode' => $user->ui_mode ?? 'standard',
            ],
            'roles' => $roles,
            'permissions' => $permissions,
            'companies' => $companies,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return $this->success(['logged_out' => true]);
    }

    /**
     * Collect union of the user's Spatie permissions across all assigned companies
     * (never minting a blind '*' wildcard for non-Super-Admin users when active-company-id is unset).
     */
    private function resolveScopedPermissions(User $user): array
    {
        $registrar = app(PermissionRegistrar::class);
        $companyIds = $user->companies()->pluck('companies.id')->all();
        $activeCompanyId = config('active-company-id');
        if ($activeCompanyId && ! in_array((int) $activeCompanyId, $companyIds, true)) {
            $companyIds[] = (int) $activeCompanyId;
        }

        $permissions = [];
        try {
            if (empty($companyIds)) {
                return $user->getAllPermissions()->pluck('name')->values()->all();
            }

            foreach ($companyIds as $companyId) {
                $registrar->setPermissionsTeamId((int) $companyId);
                $user->unsetRelation('roles')->unsetRelation('permissions');
                foreach ($user->getAllPermissions()->pluck('name')->all() as $name) {
                    $permissions[$name] = true;
                }
            }

            // Also include global sentinel permissions (company_id = 0) if any
            $registrar->setPermissionsTeamId(0);
            $user->unsetRelation('roles')->unsetRelation('permissions');
            foreach ($user->getAllPermissions()->pluck('name')->all() as $name) {
                $permissions[$name] = true;
            }
        } finally {
            $registrar->setPermissionsTeamId(null);
            $user->unsetRelation('roles')->unsetRelation('permissions');
        }

        return array_keys($permissions);
    }

    private function resolveCompanyRolesAndPermissions(User $user, int $companyId): array
    {
        $registrar = app(PermissionRegistrar::class);
        try {
            if ($companyId > 0) {
                $registrar->setPermissionsTeamId($companyId);
            }
            $user->unsetRelation('roles')->unsetRelation('permissions');

            return [
                $user->getRoleNames()->values()->all(),
                $user->getAllPermissions()->pluck('name')->values()->all(),
            ];
        } finally {
            $registrar->setPermissionsTeamId(null);
            $user->unsetRelation('roles')->unsetRelation('permissions');
        }
    }
}
