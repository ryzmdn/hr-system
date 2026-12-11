<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ApprovalStatus;
use App\Enums\EmployeeStatus;
use App\Enums\JobPostingStatus;
use App\Models\ApprovalTransaction;
use App\Models\AttendanceLog;
use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeAsset;
use App\Models\EmployeeLoan;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\OffboardingRequest;
use App\Models\OvertimeRequest;
use App\Models\PayrollRun;
use App\Models\Payslip;
use App\Models\PerformanceAppraisal;
use App\Models\RecruitmentCandidate;
use App\Models\RecruitmentJobPosting;
use App\Models\ReimbursementRequest;
use App\Models\User;
use Carbon\Carbon;

class DashboardMetricsService
{
    public function __construct(
        protected ApprovalEngineService $approvalService,
    ) {}

    public function getDashboardData(User $user, ?string $selectedRole = null): array
    {
        $isSuperAdmin = $user->isSuperAdmin() || $user->hasRole('super_admin');
        $isHrAdmin = $user->hasRole('hr_admin');
        $isFinanceAdmin = $user->hasRole('finance_admin');
        $isDeptManager = $user->hasRole('dept_manager');

        $availableRoles = [];
        if ($isSuperAdmin) {
            $availableRoles[] = 'super_admin';
            $availableRoles[] = 'hr_admin';
            $availableRoles[] = 'finance_admin';
            $availableRoles[] = 'dept_manager';
            $availableRoles[] = 'employee';
        } else {
            if ($isHrAdmin) {
                $availableRoles[] = 'hr_admin';
            }
            if ($isFinanceAdmin) {
                $availableRoles[] = 'finance_admin';
            }
            if ($isDeptManager) {
                $availableRoles[] = 'dept_manager';
            }
            $availableRoles[] = 'employee';
        }

        $activeRole = $selectedRole && in_array($selectedRole, $availableRoles, true)
            ? $selectedRole
            : ($availableRoles[0] ?? 'employee');

        $metrics = match ($activeRole) {
            'super_admin' => $this->buildSuperAdminMetrics(),
            'hr_admin' => $this->buildHrAdminMetrics(),
            'finance_admin' => $this->buildFinanceAdminMetrics(),
            'dept_manager' => $this->buildDeptManagerMetrics($user),
            default => $this->buildEmployeeMetrics($user),
        };

        return [
            'active_role' => $activeRole,
            'available_roles' => $availableRoles,
            'metrics' => $metrics,
        ];
    }

    private function buildSuperAdminMetrics(): array
    {
        $today = Carbon::today()->toDateString();
        $totalActiveEmployees = Employee::where('status', EmployeeStatus::Active)->count();

        $todayAttendanceCount = AttendanceLog::whereDate('recorded_at', $today)
            ->where('type', 'CLOCK_IN')
            ->distinct('employee_id')
            ->count('employee_id');

        $attendanceRate = $totalActiveEmployees > 0
            ? round(($todayAttendanceCount / $totalActiveEmployees) * 100, 1)
            : 0.0;

        $latestPayroll = PayrollRun::with('period')->latest('id')->first();

        $headcountByDept = Department::withCount(['employees' => function ($q) {
            $q->where('status', EmployeeStatus::Active);
        }])->get()->map(fn (Department $d) => [
            'name' => $d->name,
            'count' => $d->employees_count,
        ])->all();

        $headcountByBranch = Branch::withCount(['employees' => function ($q) {
            $q->where('status', EmployeeStatus::Active);
        }])->get()->map(fn (Branch $b) => [
            'name' => $b->name,
            'count' => $b->employees_count,
        ])->all();

        $attendanceTrend = collect(range(6, 0))->map(function (int $daysAgo) {
            $target = Carbon::today()->subDays($daysAgo);
            $date = $target->toDateString();
            $dayLabel = $target->isoFormat('dd');
            $hadir = AttendanceLog::whereDate('recorded_at', $date)
                ->where('type', 'CLOCK_IN')
                ->distinct('employee_id')
                ->count('employee_id');

            return [
                'name' => $dayLabel,
                'hadir' => $hadir,
            ];
        })->all();

        $recentPayrolls = PayrollRun::with('period')
            ->latest('id')
            ->limit(5)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (PayrollRun $run) => [
                'name' => $run->period?->name ?? 'Run #'.$run->id,
                'amount' => (float) $run->total_net,
            ])->all();

        $recentAudits = AuditLog::with('actor')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (AuditLog $log) => [
                'id' => $log->id,
                'user_name' => $log->actor?->name ?? 'System',
                'action' => $log->event,
                'module' => class_basename($log->auditable_type),
                'created_at' => $log->created_at->diffForHumans(),
            ])->all();

        return [
            'summary' => [
                'active_employees' => $totalActiveEmployees,
                'total_branches' => Branch::where('is_active', true)->count(),
                'total_departments' => Department::where('is_active', true)->count(),
                'latest_payroll_net' => (float) ($latestPayroll?->total_net ?? 0),
                'today_attendance_rate' => $attendanceRate,
                'pending_approvals' => ApprovalTransaction::where('status', ApprovalStatus::Pending)->count(),
            ],
            'attendance_trend' => $attendanceTrend,
            'headcount_by_department' => $headcountByDept,
            'headcount_by_branch' => $headcountByBranch,
            'payroll_trend' => $recentPayrolls,
            'recent_audit_logs' => $recentAudits,
        ];
    }

    private function buildHrAdminMetrics(): array
    {
        $today = Carbon::today()->toDateString();
        $totalActive = Employee::where('status', EmployeeStatus::Active)->count();
        $todayCheckedIn = AttendanceLog::whereDate('recorded_at', $today)
            ->where('type', 'CLOCK_IN')
            ->distinct('employee_id')
            ->count('employee_id');

        $statusDistribution = [
            ['name' => 'PKWTT', 'count' => Employee::where('status', EmployeeStatus::Active)->where('employment_status', 'PKWTT')->count()],
            ['name' => 'PKWT', 'count' => Employee::where('status', EmployeeStatus::Active)->where('employment_status', 'PKWT')->count()],
            ['name' => 'Probation', 'count' => Employee::where('status', EmployeeStatus::Active)->where('employment_status', 'PROBATION')->count()],
        ];

        $candidatesByStage = [
            ['name' => 'Screening', 'count' => RecruitmentCandidate::where('stage', 'SCREENING')->count()],
            ['name' => 'Technical', 'count' => RecruitmentCandidate::where('stage', 'TECHNICAL_TEST')->count()],
            ['name' => 'Interview', 'count' => RecruitmentCandidate::where('stage', 'INTERVIEW')->count()],
            ['name' => 'Offering', 'count' => RecruitmentCandidate::where('stage', 'OFFERING')->count()],
            ['name' => 'Hired', 'count' => RecruitmentCandidate::where('stage', 'HIRED')->count()],
        ];

        $attendanceWeekly = collect(range(6, 0))->map(function (int $daysAgo) {
            $target = Carbon::today()->subDays($daysAgo);
            $date = $target->toDateString();
            $dayLabel = $target->isoFormat('dd');
            $clockIns = AttendanceLog::whereDate('recorded_at', $date)
                ->where('type', 'CLOCK_IN')
                ->distinct('employee_id')
                ->count('employee_id');

            return [
                'name' => $dayLabel,
                'hadir' => $clockIns,
            ];
        })->all();

        $recentLeaves = LeaveRequest::with(['employee', 'leaveType'])
            ->where('status', 'PENDING')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (LeaveRequest $l) => [
                'id' => $l->id,
                'employee_name' => $l->employee?->name ?? '-',
                'leave_type' => $l->leaveType?->name ?? '-',
                'start_date' => $l->start_date->toDateString(),
                'end_date' => $l->end_date->toDateString(),
            ])->all();

        $recentOvertimes = OvertimeRequest::with('employee')
            ->where('status', 'PENDING')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (OvertimeRequest $o) => [
                'id' => $o->id,
                'employee_name' => $o->employee?->name ?? '-',
                'date' => $o->date->toDateString(),
                'hours' => (float) $o->duration_hours,
            ])->all();

        return [
            'summary' => [
                'active_headcount' => $totalActive,
                'today_checked_in' => $todayCheckedIn,
                'pending_leaves' => LeaveRequest::where('status', 'PENDING')->count(),
                'pending_overtimes' => OvertimeRequest::where('status', 'PENDING')->count(),
                'open_jobs' => RecruitmentJobPosting::where('status', JobPostingStatus::Published)->count(),
                'active_candidates' => RecruitmentCandidate::whereNotIn('stage', ['REJECTED', 'HIRED'])->count(),
                'active_offboardings' => OffboardingRequest::whereNotIn('status', ['COMPLETED', 'REJECTED'])->count(),
            ],
            'weekly_attendance' => $attendanceWeekly,
            'employment_status' => $statusDistribution,
            'recruitment_pipeline' => $candidatesByStage,
            'pending_leaves_list' => $recentLeaves,
            'pending_overtimes_list' => $recentOvertimes,
        ];
    }

    private function buildFinanceAdminMetrics(): array
    {
        $latestPayroll = PayrollRun::with('period')->latest('id')->first();

        $claimsPendingAmount = (float) ReimbursementRequest::whereIn('status', ['SUBMITTED', 'APPROVED'])->sum('amount');
        $activeLoansBalance = (float) EmployeeLoan::where('status', 'ACTIVE')->sum('remaining_amount');

        $payrollBreakdown = [];
        if ($latestPayroll) {
            $payrollBreakdown = [
                ['name' => 'Take Home Pay (Net)', 'amount' => (float) $latestPayroll->total_net],
                ['name' => 'PPh 21 TER', 'amount' => (float) $latestPayroll->total_tax],
                ['name' => 'BPJS Perusahaan', 'amount' => (float) $latestPayroll->total_bpjs_company],
                ['name' => 'BPJS Karyawan', 'amount' => (float) $latestPayroll->total_bpjs_employee],
            ];
        }

        $claimsByCategory = ReimbursementRequest::with('type')
            ->selectRaw('reimbursement_type_id, sum(amount) as total')
            ->groupBy('reimbursement_type_id')
            ->get()
            ->map(fn ($c) => [
                'name' => $c->type?->name ?? 'Lain-lain',
                'amount' => (float) $c->total,
            ])->all();

        $pendingClaims = ReimbursementRequest::with(['employee', 'type'])
            ->whereIn('status', ['SUBMITTED', 'APPROVED'])
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (ReimbursementRequest $claim) => [
                'id' => $claim->id,
                'employee_name' => $claim->employee?->name ?? '-',
                'category' => $claim->type?->name ?? 'Lain-lain',
                'amount' => (float) $claim->amount,
                'date' => $claim->receipt_date ? $claim->receipt_date->format('d/m/Y') : '-',
            ])->all();

        $activeLoans = EmployeeLoan::with('employee')
            ->where('status', 'ACTIVE')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (EmployeeLoan $loan) => [
                'id' => $loan->id,
                'employee_name' => $loan->employee?->name ?? '-',
                'loan_amount' => (float) $loan->total_amount,
                'remaining_balance' => (float) $loan->remaining_amount,
                'monthly_deduction' => (float) $loan->monthly_amount,
            ])->all();

        return [
            'summary' => [
                'latest_payroll_net' => (float) ($latestPayroll?->total_net ?? 0),
                'latest_pph21_total' => (float) ($latestPayroll?->total_tax ?? 0),
                'latest_bpjs_company' => (float) ($latestPayroll?->total_bpjs_company ?? 0),
                'latest_bpjs_employee' => (float) ($latestPayroll?->total_bpjs_employee ?? 0),
                'pending_claims_amount' => $claimsPendingAmount,
                'active_loans_balance' => $activeLoansBalance,
            ],
            'payroll_breakdown' => $payrollBreakdown,
            'claims_by_category' => $claimsByCategory,
            'pending_claims_list' => $pendingClaims,
            'active_loans_list' => $activeLoans,
        ];
    }

    private function buildDeptManagerMetrics(User $user): array
    {
        $employee = $user->employee;
        $departmentId = $employee?->current_department_id;
        $department = $departmentId ? Department::find($departmentId) : null;

        $teamQuery = Employee::query()->where('status', EmployeeStatus::Active);
        if ($departmentId) {
            $teamQuery->where('current_department_id', $departmentId);
        }

        $teamEmployeeIds = $teamQuery->pluck('id')->all();
        $teamSize = count($teamEmployeeIds);

        $today = Carbon::today()->toDateString();
        $presentCount = AttendanceLog::whereIn('employee_id', $teamEmployeeIds)
            ->whereDate('recorded_at', $today)
            ->where('type', 'CLOCK_IN')
            ->distinct('employee_id')
            ->count('employee_id');

        $pendingApprovals = $this->approvalService->getPendingTransactionsForUser($user);

        $teamAppraisals = PerformanceAppraisal::whereIn('employee_id', $teamEmployeeIds)->get();
        $avgScore = $teamAppraisals->isNotEmpty()
            ? round((float) $teamAppraisals->avg('overall_score'), 1)
            : 0.0;

        $kpiDistribution = [
            ['name' => 'A (Istimewa)', 'count' => $teamAppraisals->where('rating_grade', 'A')->count()],
            ['name' => 'B (Baik)', 'count' => $teamAppraisals->where('rating_grade', 'B')->count()],
            ['name' => 'C (Cukup)', 'count' => $teamAppraisals->where('rating_grade', 'C')->count()],
            ['name' => 'D (Kurang)', 'count' => $teamAppraisals->where('rating_grade', 'D')->count()],
        ];

        $weeklyAttendance = collect(range(6, 0))->map(function (int $daysAgo) use ($teamEmployeeIds) {
            $target = Carbon::today()->subDays($daysAgo);
            $date = $target->toDateString();
            $dayLabel = $target->isoFormat('dd');
            $hadir = AttendanceLog::whereIn('employee_id', $teamEmployeeIds)
                ->whereDate('recorded_at', $date)
                ->where('type', 'CLOCK_IN')
                ->distinct('employee_id')
                ->count('employee_id');

            return [
                'name' => $dayLabel,
                'hadir' => $hadir,
            ];
        })->all();

        $mappedApprovals = $pendingApprovals->take(5)->map(fn (ApprovalTransaction $tx) => [
            'id' => $tx->id,
            'type' => $tx->workflow->module->label(),
            'employee_name' => $tx->requester->name,
            'submitted_at' => $tx->created_at->diffForHumans(),
        ])->all();

        $teamOnLeaveToday = LeaveRequest::with(['employee', 'leaveType'])
            ->whereIn('employee_id', $teamEmployeeIds)
            ->where('status', 'APPROVED')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->get()
            ->map(fn (LeaveRequest $l) => [
                'id' => $l->id,
                'employee_name' => $l->employee?->name ?? '-',
                'leave_type' => $l->leaveType?->name ?? '-',
            ])->all();

        return [
            'summary' => [
                'department_name' => $department?->name ?? 'Departemen',
                'team_size' => $teamSize,
                'team_present_today' => $presentCount,
                'pending_approvals_count' => $pendingApprovals->count(),
                'team_avg_kpi' => $avgScore,
            ],
            'team_attendance_weekly' => $weeklyAttendance,
            'team_kpi_distribution' => $kpiDistribution,
            'pending_approvals' => $mappedApprovals,
            'team_on_leave_today' => $teamOnLeaveToday,
        ];
    }

    private function buildEmployeeMetrics(User $user): array
    {
        $employee = $user->employee;
        $today = Carbon::today()->toDateString();

        $todayClockInLog = $employee
            ? AttendanceLog::where('employee_id', $employee->id)
                ->whereDate('recorded_at', $today)
                ->where('type', 'CLOCK_IN')
                ->first()
            : null;

        $todayClockOutLog = $employee
            ? AttendanceLog::where('employee_id', $employee->id)
                ->whereDate('recorded_at', $today)
                ->where('type', 'CLOCK_OUT')
                ->first()
            : null;

        $leaveBalance = $employee
            ? LeaveBalance::where('employee_id', $employee->id)->where('year', Carbon::today()->year)->sum('remaining_days')
            : 0;

        $latestPayslip = $employee
            ? Payslip::where('employee_id', $employee->id)->latest('id')->first()
            : null;

        $activeLoan = $employee
            ? EmployeeLoan::where('employee_id', $employee->id)->where('status', 'ACTIVE')->first()
            : null;

        $payslipBreakdown = [];
        if ($latestPayslip) {
            $payslipBreakdown = [
                ['name' => 'Take Home Pay', 'amount' => (float) $latestPayslip->take_home_pay],
                ['name' => 'Potongan PPh 21 TER', 'amount' => (float) $latestPayslip->tax_pph21_amount],
                ['name' => 'Potongan BPJS', 'amount' => (float) ($latestPayslip->bpjs_jht_employee + $latestPayslip->bpjs_jp_employee + $latestPayslip->bpjs_kes_employee)],
                ['name' => 'Potongan Kasbon', 'amount' => (float) $latestPayslip->loan_deduction],
            ];
        }

        $currentMonthLogs = $employee
            ? AttendanceLog::where('employee_id', $employee->id)
                ->where('type', 'CLOCK_IN')
                ->whereMonth('recorded_at', Carbon::today()->month)
                ->whereYear('recorded_at', Carbon::today()->year)
                ->distinct()
                ->count('recorded_at')
            : 0;

        $monthlyOvertimeHours = $employee
            ? (float) OvertimeRequest::where('employee_id', $employee->id)
                ->where('status', 'APPROVED')
                ->whereMonth('date', Carbon::today()->month)
                ->whereYear('date', Carbon::today()->year)
                ->sum('duration_hours')
            : 0.0;

        $personalActivity = [
            ['name' => 'Hari Hadir', 'hari' => $currentMonthLogs],
            ['name' => 'Jam Lembur', 'hari' => (int) round($monthlyOvertimeHours)],
            ['name' => 'Sisa Cuti', 'hari' => (int) $leaveBalance],
        ];

        $myRecentLeaves = $employee
            ? LeaveRequest::with('leaveType')->where('employee_id', $employee->id)->latest('id')->limit(3)->get()->map(fn ($l) => [
                'id' => $l->id,
                'type' => 'Cuti: '.($l->leaveType?->name ?? 'Tahunan'),
                'date' => $l->start_date->toDateString().' s/d '.$l->end_date->toDateString(),
                'status' => $l->status,
            ])->all()
            : [];

        $myRecentOvertimes = $employee
            ? OvertimeRequest::where('employee_id', $employee->id)->latest('id')->limit(3)->get()->map(fn ($o) => [
                'id' => $o->id,
                'type' => 'Lembur: '.$o->duration_hours.' Jam',
                'date' => $o->date->toDateString(),
                'status' => $o->status,
            ])->all()
            : [];

        $myRecentClaims = $employee
            ? ReimbursementRequest::with('type')->where('employee_id', $employee->id)->latest('id')->limit(3)->get()->map(fn ($c) => [
                'id' => $c->id,
                'type' => 'Klaim: '.($c->type?->name ?? 'Biaya'),
                'date' => 'Rp '.number_format((float) $c->amount, 0, ',', '.'),
                'status' => $c->status instanceof \BackedEnum ? $c->status->value : (string) $c->status,
            ])->all()
            : [];

        $myRequests = array_merge($myRecentLeaves, $myRecentOvertimes, $myRecentClaims);

        $myAssets = $employee
            ? EmployeeAsset::where('employee_id', $employee->id)->where('status', 'ASSIGNED')->get()->map(fn ($a) => [
                'id' => $a->id,
                'name' => $a->name,
                'serial' => $a->serial_number ?? ($a->asset_tag ?? '-'),
                'assigned_date' => $a->handover_date ? $a->handover_date->format('d/m/Y') : '-',
            ])->all()
            : [];

        return [
            'summary' => [
                'employee_name' => $employee?->name ?? $user->name,
                'nik' => $employee?->nik ?? '-',
                'department' => $employee?->department?->name ?? '-',
                'today_clock_in' => $todayClockInLog ? $todayClockInLog->recorded_at->format('H:i') : null,
                'today_clock_out' => $todayClockOutLog ? $todayClockOutLog->recorded_at->format('H:i') : null,
                'leave_balance' => (int) $leaveBalance,
                'latest_take_home_pay' => (float) ($latestPayslip?->take_home_pay ?? 0),
                'active_loan_balance' => (float) ($activeLoan?->remaining_amount ?? 0),
            ],
            'monthly_activity' => $personalActivity,
            'payslip_breakdown' => $payslipBreakdown,
            'recent_requests' => $myRequests,
            'assigned_assets' => $myAssets,
        ];
    }
}
