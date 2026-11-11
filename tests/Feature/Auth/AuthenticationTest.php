<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Enums\EmployeeStatus;
use App\Enums\EmploymentStatus;
use App\Enums\TaxPtkpStatus;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobGrade;
use App\Models\JobPosition;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Fortify\Features;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_with_two_factor_enabled_are_redirected_to_two_factor_challenge(): void
    {
        $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

        Features::twoFactorAuthentication([
            'confirm' => true,
            'confirmPassword' => true,
        ]);

        $user = User::factory()->withTwoFactor()->create();

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('two-factor.login'));
        $response->assertSessionHas('login.id', $user->id);
        $this->assertGuest();
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_users_are_rate_limited(): void
    {
        $user = User::factory()->create();

        RateLimiter::increment(md5('login'.implode('|', [$user->email, '127.0.0.1'])), amount: 5);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertTooManyRequests();
    }

    public function test_employee_can_login_using_nik(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $this->createEmployeeForUser($user, 'EMP-9901', '081299990001', EmployeeStatus::Active);

        $response = $this->post(route('login.store'), [
            'email' => 'EMP-9901',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_employee_can_login_using_phone_number(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $this->createEmployeeForUser($user, 'EMP-9902', '081299990002', EmployeeStatus::Active);

        $response = $this->post(route('login.store'), [
            'email' => '+6281299990002',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_inactive_employee_is_blocked_from_login(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $this->createEmployeeForUser($user, 'EMP-9903', '081299990003', EmployeeStatus::Resigned);

        $response = $this->post(route('login.store'), [
            'email' => 'EMP-9903',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email']);
    }

    private function createEmployeeForUser(User $user, string $nik, string $phone, EmployeeStatus $status): Employee
    {
        $company = Company::firstOrCreate(
            ['code' => 'TEST-CORP'],
            ['name' => 'Corporate Test', 'is_active' => true]
        );

        $branch = Branch::firstOrCreate(
            ['code' => 'TEST-BR'],
            ['company_id' => $company->id, 'name' => 'Branch Test', 'address' => 'Jl. Test', 'latitude' => -6.2, 'longitude' => 106.8, 'geofence_radius_meters' => 100, 'is_active' => true]
        );

        $dept = Department::firstOrCreate(
            ['code' => 'TEST-DP'],
            ['company_id' => $company->id, 'name' => 'Dept Test', 'is_active' => true]
        );

        $grade = JobGrade::firstOrCreate(
            ['company_id' => $company->id, 'grade_level' => 1],
            ['name' => 'Grade 1', 'min_salary' => 5000000.0, 'max_salary' => 10000000.0]
        );

        $position = JobPosition::firstOrCreate(
            ['code' => 'TEST-POS'],
            ['department_id' => $dept->id, 'name' => 'Pos Test', 'job_grade_id' => $grade->id, 'is_active' => true]
        );

        return Employee::create([
            'user_id' => $user->id,
            'nik' => $nik,
            'name' => $user->name,
            'email' => $user->email,
            'phone_number' => $phone,
            'id_card_number' => '3171012301900001',
            'tax_number' => '01.234.567.8-054.000',
            'gender' => 'MALE',
            'marital_status' => 'SINGLE',
            'tax_ptkp_status' => TaxPtkpStatus::Tk0,
            'employment_status' => EmploymentStatus::Pkwtt,
            'join_date' => now()->toDateString(),
            'current_branch_id' => $branch->id,
            'current_department_id' => $dept->id,
            'current_position_id' => $position->id,
            'status' => $status,
        ]);
    }
}
