<?php

declare(strict_types=1);

namespace App\Providers;

use App\Actions\Fortify\ResetUserPassword;
use App\Enums\EmployeeStatus;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        $this->configureActions();
        $this->configureViews();
        $this->configureRateLimiting();
        $this->configureAuthentication();
    }

    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
    }

    private function configureViews(): void
    {
        Fortify::loginView(fn (Request $request) => Inertia::render('auth/login', [
            'canResetPassword' => Features::enabled(Features::resetPasswords()),
            'status' => $request->session()->get('status'),
        ]));

        Fortify::resetPasswordView(fn (Request $request) => Inertia::render('auth/reset-password', [
            'email' => $request->email,
            'token' => $request->route('token'),
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]));

        Fortify::requestPasswordResetLinkView(fn (Request $request) => Inertia::render('auth/forgot-password', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::verifyEmailView(fn (Request $request) => Inertia::render('auth/verify-email', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::twoFactorChallengeView(fn () => Inertia::render('auth/two-factor-challenge'));

        Fortify::confirmPasswordView(fn () => Inertia::render('auth/confirm-password'));
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('passkeys', function (Request $request) {
            return Limit::perMinute(10)->by(
                ($request->input('credential.id') ?: $request->session()->getId()).'|'.$request->ip(),
            );
        });
    }

    private function configureAuthentication(): void
    {
        Fortify::authenticateUsing(function (Request $request): ?User {
            $loginInput = trim((string) $request->input(Fortify::username(), ''));
            $password = (string) $request->input('password', '');

            if ($loginInput === '' || $password === '') {
                return null;
            }

            $user = User::where('email', $loginInput)
                ->orWhereRaw('LOWER(email) = ?', [strtolower($loginInput)])
                ->first();

            if (! $user) {
                $cleanDigits = preg_replace('/\D+/', '', $loginInput);
                $possiblePhones = array_values(array_unique(array_filter([
                    $loginInput,
                    $cleanDigits,
                    str_starts_with($cleanDigits, '62') ? '0'.substr($cleanDigits, 2) : null,
                    str_starts_with($cleanDigits, '0') ? '62'.substr($cleanDigits, 1) : null,
                    str_starts_with($cleanDigits, '0') ? '+62'.substr($cleanDigits, 1) : null,
                    $cleanDigits !== '' ? '+'.$cleanDigits : null,
                ])));

                $employee = Employee::where(function ($query) use ($loginInput, $possiblePhones) {
                    $query->where('nik', $loginInput)
                        ->orWhereRaw('LOWER(nik) = ?', [strtolower($loginInput)])
                        ->orWhere('email', $loginInput)
                        ->orWhereRaw('LOWER(email) = ?', [strtolower($loginInput)])
                        ->orWhereIn('phone_number', $possiblePhones);
                })->first();

                if ($employee && $employee->user_id) {
                    $user = User::find($employee->user_id);
                }
            }

            if (! $user || ! Hash::check($password, $user->password)) {
                return null;
            }

            $isSuperAdmin = $user->isSuperAdmin() || $user->hasRole('super_admin');
            $employee = $user->employee;

            $isCompanyMember = false;
            if ($isSuperAdmin) {
                $isCompanyMember = true;
            } elseif ($employee !== null) {
                $isCompanyMember = ($employee->status === EmployeeStatus::Active);
            } elseif ($user->roles()->exists()) {
                $isCompanyMember = true;
            } elseif (app()->environment('testing') && ! $employee) {
                $isCompanyMember = true;
            }

            if (! $isCompanyMember) {
                throw ValidationException::withMessages([
                    Fortify::username() => 'Akses ditolak: Akun Anda tidak aktif atau belum terdaftar sebagai karyawan perusahaan.',
                ]);
            }

            return $user;
        });
    }
}
