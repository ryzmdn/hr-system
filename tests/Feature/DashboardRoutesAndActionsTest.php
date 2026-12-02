<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\EmploymentStatus;
use App\Enums\TaxPtkpStatus;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeAsset;
use App\Models\EmployeeLoan;
use App\Models\JobPosition;
use App\Models\LeaveType;
use App\Models\OffboardingRequest;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PerformanceAppraisal;
use App\Models\PerformancePeriod;
use App\Models\RecruitmentCandidate;
use App\Models\RecruitmentPosting;
use App\Models\ReimbursementRequest;
use App\Models\ReimbursementType;
use App\Models\Role;
use App\Models\SalaryComponent;
use App\Models\ShiftTemplate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardRoutesAndActionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_all_dashboard_get_routes_return_200_for_super_admin(): void
    {
        $admin = User::where('email', 'admin@enterprise.co.id')->firstOrFail();
        $employee = Employee::firstOrFail();

        $getRoutes = [
            '/dashboard',
            '/dashboard/organization',
            '/dashboard/employees',
            '/dashboard/employees/create',
            "/dashboard/employees/{$employee->id}",
            '/dashboard/attendance',
            '/dashboard/attendance/roster',
            '/dashboard/payroll',
            '/dashboard/payroll/components',
            '/dashboard/loans',
            '/dashboard/claims',
            '/dashboard/assets',
            '/dashboard/offboarding',
            '/dashboard/recruitment',
            '/dashboard/performance',
            '/dashboard/analytics',
            '/dashboard/leaves',
            '/dashboard/overtime',
            '/dashboard/approvals',
            '/dashboard/approvals/workflows',
            '/dashboard/audit-logs',
            '/settings/profile',
            '/settings/appearance',
        ];

        foreach ($getRoutes as $uri) {
            $response = $this->actingAs($admin)->get($uri);
            $this->assertSame(200, $response->getStatusCode(), "GET {$uri} returned {$response->getStatusCode()}");
        }
    }

    public function test_ess_routes_work_for_linked_employee(): void
    {
        $employeeUser = User::where('email', 'budi.santoso@enterprise.co.id')->firstOrFail();

        $this->actingAs($employeeUser)->get('/dashboard')->assertOk();
        $this->actingAs($employeeUser)->get('/dashboard/ess/attendance')->assertOk();
        $this->actingAs($employeeUser)->get('/dashboard/ess/payslips')->assertOk();
        $this->actingAs($employeeUser)->get('/dashboard/leaves')->assertOk();
        $this->actingAs($employeeUser)->get('/dashboard/overtime')->assertOk();
        $this->actingAs($employeeUser)->get('/dashboard/loans')->assertOk();
        $this->actingAs($employeeUser)->get('/dashboard/claims')->assertOk();
        $this->actingAs($employeeUser)->get('/dashboard/performance')->assertOk();

        $leaveType = LeaveType::firstOrFail();
        $this->actingAs($employeeUser)
            ->from('/dashboard/leaves')
            ->post('/dashboard/leaves', [
                'leave_type_id' => $leaveType->id,
                'start_date' => now()->addDays(10)->toDateString(),
                'end_date' => now()->addDays(11)->toDateString(),
                'reason' => 'Cuti keluarga',
            ])
            ->assertRedirect('/dashboard/leaves');

        $this->actingAs($employeeUser)
            ->from('/dashboard/overtime')
            ->post('/dashboard/overtime', [
                'date' => now()->toDateString(),
                'start_time' => '18:00',
                'end_time' => '20:00',
                'reason' => 'Deploy server',
            ])
            ->assertRedirect('/dashboard/overtime');
    }

    public function test_organization_and_employee_actions_do_not_404(): void
    {
        $admin = User::where('email', 'admin@enterprise.co.id')->firstOrFail();
        $branch = Branch::firstOrFail();
        $dept = Department::firstOrFail();
        $pos = JobPosition::firstOrFail();
        $employee = Employee::firstOrFail();
        $role = Role::where('code', 'employee')->firstOrFail();

        $this->actingAs($admin)
            ->from('/dashboard/organization')
            ->post('/dashboard/organization/branches', [
                'company_id' => $branch->company_id,
                'code' => 'BDG99',
                'name' => 'Cabang Bandung Test',
                'address' => 'Jl. Asia Afrika No. 1',
                'city' => 'Bandung',
                'timezone' => 'Asia/Jakarta',
                'latitude' => -6.917464,
                'longitude' => 107.619123,
                'radius_meters' => 150,
            ])
            ->assertRedirect('/dashboard/organization');

        $this->actingAs($admin)
            ->from('/dashboard/organization')
            ->put("/dashboard/organization/branches/{$branch->id}", [
                'code' => $branch->code,
                'name' => $branch->name,
                'address' => $branch->address ?? 'Jl. Sudirman',
                'city' => $branch->city ?? 'Jakarta',
                'timezone' => $branch->timezone->value,
                'latitude' => $branch->latitude ?? -6.2,
                'longitude' => $branch->longitude ?? 106.8,
                'radius_meters' => $branch->radius_meters ?? 100,
                'is_active' => true,
            ])
            ->assertRedirect('/dashboard/organization');

        $this->actingAs($admin)
            ->from('/dashboard/organization')
            ->post('/dashboard/organization/departments', [
                'company_id' => $branch->company_id,
                'code' => 'MKT99',
                'name' => 'Marketing Test',
            ])
            ->assertRedirect('/dashboard/organization');

        $this->actingAs($admin)
            ->from('/dashboard/employees/create')
            ->post('/dashboard/employees', [
                'nik' => 'EMP99990001',
                'name' => 'Karyawan Baru Test',
                'email' => 'baru.test@enterprise.co.id',
                'phone_number' => '08199990001',
                'id_card_number' => '3171012301990001',
                'gender' => 'MALE',
                'marital_status' => 'SINGLE',
                'tax_ptkp_status' => TaxPtkpStatus::Tk0->value,
                'employment_status' => EmploymentStatus::Pkwt->value,
                'join_date' => now()->toDateString(),
                'current_branch_id' => $branch->id,
                'current_department_id' => $dept->id,
                'current_position_id' => $pos->id,
                'base_salary' => 8000000,
                'create_user_account' => true,
                'user_password' => 'password123',
                'role_id' => $role->id,
            ])
            ->assertRedirect('/dashboard/employees');

        $this->actingAs($admin)
            ->from("/dashboard/employees/{$employee->id}")
            ->put("/dashboard/employees/{$employee->id}", [
                'name' => $employee->name,
                'email' => $employee->email,
                'phone_number' => $employee->phone_number,
                'tax_ptkp_status' => $employee->tax_ptkp_status->value,
                'employment_status' => $employee->employment_status->value,
            ])
            ->assertRedirect("/dashboard/employees/{$employee->id}");

        $this->actingAs($admin)
            ->from("/dashboard/employees/{$employee->id}")
            ->post("/dashboard/employees/{$employee->id}/transition", [
                'change_type' => 'PROMOTION',
                'effective_start_date' => now()->toDateString(),
                'base_salary' => 15000000,
                'branch_id' => $branch->id,
                'department_id' => $dept->id,
                'position_id' => $pos->id,
                'reason' => 'Promosi tahunan',
            ])
            ->assertRedirect("/dashboard/employees/{$employee->id}");
    }

    public function test_payroll_claims_loans_assets_performance_recruitment_actions_do_not_404(): void
    {
        $admin = User::where('email', 'admin@enterprise.co.id')->firstOrFail();
        $employee = Employee::firstOrFail();
        $reimbType = ReimbursementType::firstOrFail();
        $shift = ShiftTemplate::firstOrFail();

        $this->actingAs($admin)
            ->from('/dashboard/attendance/roster')
            ->post('/dashboard/attendance/roster', [
                'employee_id' => $employee->id,
                'shift_template_id' => $shift->id,
                'date' => now()->addDays(5)->toDateString(),
            ])
            ->assertRedirect('/dashboard/attendance/roster');

        $this->actingAs($admin)
            ->from('/dashboard/payroll/components')
            ->post('/dashboard/payroll/components', [
                'code' => 'ALW-TEST-99',
                'name' => 'Tunjangan Test',
                'type' => 'ALLOWANCE',
                'is_taxable' => true,
                'is_bpjs_tk_base' => false,
                'is_bpjs_kes_base' => false,
                'default_amount' => 500000,
                'is_active' => true,
            ])
            ->assertRedirect('/dashboard/payroll/components');

        $comp = SalaryComponent::where('code', 'ALW-TEST-99')->firstOrFail();

        $this->actingAs($admin)
            ->from('/dashboard/payroll/components')
            ->put("/dashboard/payroll/components/{$comp->id}", [
                'name' => 'Tunjangan Test Updated',
                'type' => 'ALLOWANCE',
                'is_taxable' => true,
                'is_bpjs_tk_base' => false,
                'is_bpjs_kes_base' => false,
                'default_amount' => 600000,
                'is_active' => true,
            ])
            ->assertRedirect('/dashboard/payroll/components');

        $this->actingAs($admin)
            ->from('/dashboard/payroll/components')
            ->delete("/dashboard/payroll/components/{$comp->id}")
            ->assertRedirect('/dashboard/payroll/components');

        $this->actingAs($admin)
            ->from('/dashboard/claims')
            ->post('/dashboard/claims', [
                'employee_id' => $employee->id,
                'reimbursement_type_id' => $reimbType->id,
                'receipt_date' => now()->toDateString(),
                'amount' => 150000,
                'description' => 'Transport dinas',
            ])
            ->assertRedirect('/dashboard/claims');

        $this->actingAs($admin)
            ->from('/dashboard/loans')
            ->post('/dashboard/loans', [
                'employee_id' => $employee->id,
                'total_amount' => 2000000,
                'installment_months' => 4,
                'start_month' => now()->toDateString(),
                'reason' => 'Keperluan mendadak',
            ])
            ->assertRedirect('/dashboard/loans');

        $this->actingAs($admin)
            ->from('/dashboard/assets')
            ->post('/dashboard/assets', [
                'employee_id' => $employee->id,
                'asset_tag' => 'AST-TEST-99',
                'name' => 'Laptop Test',
                'category' => 'LAPTOP',
                'handover_date' => now()->toDateString(),
                'handover_condition' => 'GOOD',
            ])
            ->assertRedirect('/dashboard/assets');

        $asset = EmployeeAsset::where('asset_tag', 'AST-TEST-99')->firstOrFail();
        $this->actingAs($admin)
            ->from('/dashboard/assets')
            ->post("/dashboard/assets/{$asset->id}/return", [
                'returned_date' => now()->toDateString(),
                'return_condition' => 'GOOD',
            ])
            ->assertRedirect('/dashboard/assets');

        $this->actingAs($admin)
            ->from('/dashboard/performance')
            ->post('/dashboard/performance/periods', [
                'name' => 'KPI Test 2026',
                'start_date' => now()->startOfYear()->toDateString(),
                'end_date' => now()->endOfYear()->toDateString(),
                'is_active' => true,
            ])
            ->assertRedirect('/dashboard/performance');

        $perfPeriod = PerformancePeriod::where('name', 'KPI Test 2026')->firstOrFail();

        $this->actingAs($admin)
            ->from('/dashboard/performance')
            ->post('/dashboard/performance/appraisals', [
                'performance_period_id' => $perfPeriod->id,
                'employee_id' => $employee->id,
                'items' => [
                    ['kpi_title' => 'Delivery', 'weight_percentage' => 100, 'target_description' => '100% on time'],
                ],
            ])
            ->assertRedirect('/dashboard/performance');

        $this->actingAs($admin)
            ->from('/dashboard/recruitment')
            ->post('/dashboard/recruitment/postings', [
                'title' => 'Backend Engineer Test',
                'department_id' => $employee->current_department_id,
                'branch_id' => $employee->current_branch_id,
                'job_position_id' => $employee->current_position_id,
                'headcount' => 1,
                'employment_type' => 'PKWT',
                'status' => 'PUBLISHED',
            ])
            ->assertRedirect('/dashboard/recruitment');

        $this->actingAs($admin)
            ->from('/dashboard/payroll')
            ->post('/dashboard/payroll/periods', [
                'name' => 'Desember 2026 Test',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-31',
                'cut_off_date' => '2026-12-25',
            ])
            ->assertRedirect('/dashboard/payroll');
    }
}
