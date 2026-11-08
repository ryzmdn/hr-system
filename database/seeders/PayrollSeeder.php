<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\SalaryComponentType;
use App\Enums\TaxCalculationMethod;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\EmployeeLoan;
use App\Models\EmployeeSalaryComponent;
use App\Models\LoanInstallment;
use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Models\SalaryComponent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PayrollSeeder extends Seeder
{
    public function run(): void
    {
        $compBasic = SalaryComponent::firstOrCreate(
            ['code' => 'BASIC'],
            [
                'name' => 'Gaji Pokok',
                'type' => SalaryComponentType::Allowance->value,
                'is_taxable' => true,
                'is_bpjs_tk_base' => true,
                'is_bpjs_kes_base' => true,
                'default_amount' => 0.0,
                'is_active' => true,
            ]
        );

        $compJab = SalaryComponent::firstOrCreate(
            ['code' => 'TUNJ_JAB'],
            [
                'name' => 'Tunjangan Jabatan',
                'type' => SalaryComponentType::Allowance->value,
                'is_taxable' => true,
                'is_bpjs_tk_base' => true,
                'is_bpjs_kes_base' => true,
                'default_amount' => 0.0,
                'is_active' => true,
            ]
        );

        $compTrans = SalaryComponent::firstOrCreate(
            ['code' => 'TUNJ_TRANS'],
            [
                'name' => 'Tunjangan Transportasi',
                'type' => SalaryComponentType::Allowance->value,
                'is_taxable' => true,
                'is_bpjs_tk_base' => false,
                'is_bpjs_kes_base' => false,
                'default_amount' => 1500000.0,
                'is_active' => true,
            ]
        );

        $compMakan = SalaryComponent::firstOrCreate(
            ['code' => 'TUNJ_MAKAN'],
            [
                'name' => 'Tunjangan Uang Makan',
                'type' => SalaryComponentType::Allowance->value,
                'is_taxable' => true,
                'is_bpjs_tk_base' => false,
                'is_bpjs_kes_base' => false,
                'default_amount' => 1200000.0,
                'is_active' => true,
            ]
        );

        $compKom = SalaryComponent::firstOrCreate(
            ['code' => 'TUNJ_KOM'],
            [
                'name' => 'Tunjangan Komunikasi & Internet',
                'type' => SalaryComponentType::Allowance->value,
                'is_taxable' => true,
                'is_bpjs_tk_base' => false,
                'is_bpjs_kes_base' => false,
                'default_amount' => 500000.0,
                'is_active' => true,
            ]
        );

        $compKasbon = SalaryComponent::firstOrCreate(
            ['code' => 'POT_KASBON'],
            [
                'name' => 'Pemotongan Angsuran Pinjaman',
                'type' => SalaryComponentType::Deduction->value,
                'is_taxable' => false,
                'is_bpjs_tk_base' => false,
                'is_bpjs_kes_base' => false,
                'default_amount' => 0.0,
                'is_active' => true,
            ]
        );

        $budi = Employee::where('nik', 'EMP202302005')->first();
        $siti = Employee::where('nik', 'EMP202403006')->first();
        $dian = Employee::where('nik', 'EMP202201004')->first();
        $jktBranch = Branch::where('code', 'JKT01')->first();

        if ($budi) {
            EmployeeSalaryComponent::firstOrCreate(
                ['employee_id' => $budi->id, 'salary_component_id' => $compJab->id],
                ['amount' => 3000000.0]
            );
            EmployeeSalaryComponent::firstOrCreate(
                ['employee_id' => $budi->id, 'salary_component_id' => $compTrans->id],
                ['amount' => 1500000.0]
            );
            EmployeeSalaryComponent::firstOrCreate(
                ['employee_id' => $budi->id, 'salary_component_id' => $compKom->id],
                ['amount' => 500000.0]
            );
        }

        if ($siti) {
            EmployeeSalaryComponent::firstOrCreate(
                ['employee_id' => $siti->id, 'salary_component_id' => $compTrans->id],
                ['amount' => 1200000.0]
            );
            EmployeeSalaryComponent::firstOrCreate(
                ['employee_id' => $siti->id, 'salary_component_id' => $compMakan->id],
                ['amount' => 1000000.0]
            );
        }

        if ($dian) {
            EmployeeSalaryComponent::firstOrCreate(
                ['employee_id' => $dian->id, 'salary_component_id' => $compJab->id],
                ['amount' => 5000000.0]
            );
            EmployeeSalaryComponent::firstOrCreate(
                ['employee_id' => $dian->id, 'salary_component_id' => $compTrans->id],
                ['amount' => 2000000.0]
            );
        }

        $now = Carbon::now();
        $twoMonthsAgo = $now->copy()->subMonths(2);
        $prevMonth = $now->copy()->subMonth();

        $olderPeriod = PayrollPeriod::firstOrCreate(
            ['name' => 'Payroll ' . $twoMonthsAgo->translatedFormat('F Y')],
            [
                'start_date' => $twoMonthsAgo->copy()->startOfMonth()->toDateString(),
                'end_date' => $twoMonthsAgo->copy()->endOfMonth()->toDateString(),
                'cut_off_date' => $twoMonthsAgo->copy()->day(25)->toDateString(),
                'status' => 'LOCKED',
            ]
        );

        $prevPeriod = PayrollPeriod::firstOrCreate(
            ['name' => 'Payroll ' . $prevMonth->translatedFormat('F Y')],
            [
                'start_date' => $prevMonth->copy()->startOfMonth()->toDateString(),
                'end_date' => $prevMonth->copy()->endOfMonth()->toDateString(),
                'cut_off_date' => $prevMonth->copy()->day(25)->toDateString(),
                'status' => 'LOCKED',
            ]
        );

        $currentPeriod = PayrollPeriod::firstOrCreate(
            ['name' => 'Payroll ' . $now->translatedFormat('F Y')],
            [
                'start_date' => $now->copy()->startOfMonth()->toDateString(),
                'end_date' => $now->copy()->endOfMonth()->toDateString(),
                'cut_off_date' => $now->copy()->day(25)->toDateString(),
                'status' => 'DRAFT',
            ]
        );

        $financeUser = User::where('email', 'finance.manager@enterprise.co.id')->first();

        if ($budi) {
            $loan = EmployeeLoan::firstOrCreate(
                ['loan_number' => 'LOAN-2026-001'],
                [
                    'employee_id' => $budi->id,
                    'total_amount' => 6000000.0,
                    'installment_months' => 6,
                    'monthly_amount' => 1000000.0,
                    'remaining_amount' => 4000000.0,
                    'start_month' => $now->copy()->subMonths(2)->startOfMonth()->toDateString(),
                    'reason' => 'Pinjaman lunak biaya renovasi rumah tinggal',
                    'status' => 'ACTIVE',
                    'approved_by_user_id' => $financeUser?->id,
                ]
            );

            for ($i = 1; $i <= 6; $i++) {
                $isPaid = $i <= 2;
                LoanInstallment::firstOrCreate(
                    ['loan_id' => $loan->id, 'installment_number' => $i],
                    [
                        'payroll_period_id' => $isPaid ? ($i === 1 ? $olderPeriod->id : $prevPeriod->id) : null,
                        'amount' => 1000000.0,
                        'is_paid' => $isPaid,
                        'paid_at' => $isPaid ? ($i === 1 ? $twoMonthsAgo->copy()->day(28)->toDateTimeString() : $prevMonth->copy()->day(28)->toDateTimeString()) : null,
                    ]
                );
            }
        }

        $olderRun = PayrollRun::firstOrCreate(
            ['payroll_period_id' => $olderPeriod->id, 'branch_id' => $jktBranch?->id],
            [
                'total_gross' => 210000000.0,
                'total_net' => 184500000.0,
                'total_tax' => 12500000.0,
                'total_bpjs_company' => 11200000.0,
                'total_bpjs_employee' => 5200000.0,
                'status' => 'COMPLETED',
                'processed_by_user_id' => $financeUser?->id,
                'processed_at' => $twoMonthsAgo->copy()->day(28)->toDateTimeString(),
            ]
        );

        $latestRun = PayrollRun::firstOrCreate(
            ['payroll_period_id' => $prevPeriod->id, 'branch_id' => $jktBranch?->id],
            [
                'total_gross' => 225000000.0,
                'total_net' => 197800000.0,
                'total_tax' => 13400000.0,
                'total_bpjs_company' => 11900000.0,
                'total_bpjs_employee' => 5500000.0,
                'status' => 'COMPLETED',
                'processed_by_user_id' => $financeUser?->id,
                'processed_at' => $prevMonth->copy()->day(28)->toDateTimeString(),
            ]
        );

        if ($budi) {
            Payslip::firstOrCreate(
                ['payroll_run_id' => $latestRun->id, 'employee_id' => $budi->id],
                [
                    'basic_salary' => 12000000.0,
                    'gross_income' => 17000000.0,
                    'total_deductions' => 2800000.0,
                    'take_home_pay' => 14200000.0,
                    'overtime_pay' => 0.0,
                    'tax_pph21_method' => TaxCalculationMethod::Gross->value,
                    'tax_pph21_ter_category' => 'TER A',
                    'tax_pph21_rate' => 7.0,
                    'tax_pph21_amount' => 1190000.0,
                    'bpjs_jkk_company' => 28800.0,
                    'bpjs_jkm_company' => 36000.0,
                    'bpjs_jht_company' => 444000.0,
                    'bpjs_jht_employee' => 240000.0,
                    'bpjs_jp_company' => 200000.0,
                    'bpjs_jp_employee' => 100000.0,
                    'bpjs_kes_company' => 480000.0,
                    'bpjs_kes_employee' => 120000.0,
                    'loan_deduction' => 1000000.0,
                    'components_snapshot' => [],
                    'is_published' => true,
                ]
            );
        }

        if ($siti) {
            Payslip::firstOrCreate(
                ['payroll_run_id' => $latestRun->id, 'employee_id' => $siti->id],
                [
                    'basic_salary' => 9000000.0,
                    'gross_income' => 11200000.0,
                    'total_deductions' => 980000.0,
                    'take_home_pay' => 10220000.0,
                    'overtime_pay' => 0.0,
                    'tax_pph21_method' => TaxCalculationMethod::Gross->value,
                    'tax_pph21_ter_category' => 'TER A',
                    'tax_pph21_rate' => 5.0,
                    'tax_pph21_amount' => 560000.0,
                    'bpjs_jkk_company' => 21600.0,
                    'bpjs_jkm_company' => 27000.0,
                    'bpjs_jht_company' => 333000.0,
                    'bpjs_jht_employee' => 180000.0,
                    'bpjs_jp_company' => 180000.0,
                    'bpjs_jp_employee' => 90000.0,
                    'bpjs_kes_company' => 360000.0,
                    'bpjs_kes_employee' => 90000.0,
                    'loan_deduction' => 0.0,
                    'components_snapshot' => [],
                    'is_published' => true,
                ]
            );
        }

        if ($dian) {
            Payslip::firstOrCreate(
                ['payroll_run_id' => $latestRun->id, 'employee_id' => $dian->id],
                [
                    'basic_salary' => 18000000.0,
                    'gross_income' => 25000000.0,
                    'total_deductions' => 3200000.0,
                    'take_home_pay' => 21800000.0,
                    'overtime_pay' => 0.0,
                    'tax_pph21_method' => TaxCalculationMethod::Gross->value,
                    'tax_pph21_ter_category' => 'TER B',
                    'tax_pph21_rate' => 9.0,
                    'tax_pph21_amount' => 2250000.0,
                    'bpjs_jkk_company' => 43200.0,
                    'bpjs_jkm_company' => 54000.0,
                    'bpjs_jht_company' => 666000.0,
                    'bpjs_jht_employee' => 360000.0,
                    'bpjs_jp_company' => 200000.0,
                    'bpjs_jp_employee' => 100000.0,
                    'bpjs_kes_company' => 480000.0,
                    'bpjs_kes_employee' => 120000.0,
                    'loan_deduction' => 0.0,
                    'components_snapshot' => [],
                    'is_published' => true,
                ]
            );
        }
    }
}
