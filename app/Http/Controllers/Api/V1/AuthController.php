<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponds;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LicenseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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

        $abilities = $user->getAllPermissions()->pluck('name')->values()->all();
        if (empty($abilities)) {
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

        $companies = $user->companies()->get()->map(function ($company) use ($licenseService, $allModules) {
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

        return $this->success([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username ?? null,
                'ui_mode' => $user->ui_mode ?? 'standard',
            ],
            'roles' => $user->getRoleNames()->values(),
            'permissions' => $user->getAllPermissions()->pluck('name')->values(),
            'companies' => $companies,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return $this->success(['logged_out' => true]);
    }
}
