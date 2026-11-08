<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ApprovalModule;
use App\Enums\ApprovalStatus;
use App\Models\ApprovalTransaction;
use App\Models\ApprovalWorkflow;
use App\Models\AuditLog;
use App\Models\EmployeeAsset;
use App\Models\LeaveRequest;
use App\Models\OvertimeRequest;
use App\Models\PayrollRun;
use App\Models\RecruitmentJobPosting;
use App\Models\ReimbursementRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DashboardActivitySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@enterprise.co.id')->first();
        $hrUser = User::where('email', 'hr.director@enterprise.co.id')->first();
        $financeUser = User::where('email', 'finance.manager@enterprise.co.id')->first();
        $techMgr = User::where('email', 'tech.lead@enterprise.co.id')->first();
        $budiUser = User::where('email', 'budi.santoso@enterprise.co.id')->first();
        $sitiUser = User::where('email', 'siti.aminah@enterprise.co.id')->first();

        $now = Carbon::now();

        $auditData = [
            [
                'user_id' => $admin?->id,
                'event' => 'SECURITY_POLICY_UPDATE',
                'auditable_type' => User::class,
                'auditable_id' => $admin?->id ?? 1,
                'old_values' => ['two_factor_enforced' => false],
                'new_values' => ['two_factor_enforced' => true],
                'ip_address' => '10.0.1.5',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/122.0',
                'created_at' => $now->copy()->subMinutes(12),
            ],
            [
                'user_id' => $financeUser?->id,
                'event' => 'PAYROLL_DISBURSEMENT_LOCKED',
                'auditable_type' => PayrollRun::class,
                'auditable_id' => 1,
                'old_values' => ['status' => 'DRAFT'],
                'new_values' => ['status' => 'COMPLETED'],
                'ip_address' => '10.0.1.22',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/122.0',
                'created_at' => $now->copy()->subMinutes(35),
            ],
            [
                'user_id' => $hrUser?->id,
                'event' => 'JOB_POSTING_PUBLISHED',
                'auditable_type' => RecruitmentJobPosting::class,
                'auditable_id' => 1,
                'old_values' => ['status' => 'DRAFT'],
                'new_values' => ['status' => 'PUBLISHED'],
                'ip_address' => '10.0.1.18',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
                'created_at' => $now->copy()->subHours(2),
            ],
            [
                'user_id' => $techMgr?->id,
                'event' => 'ASSET_HANDOVER_CONFIRMED',
                'auditable_type' => EmployeeAsset::class,
                'auditable_id' => 1,
                'old_values' => ['status' => 'IN_STOCK'],
                'new_values' => ['status' => 'ASSIGNED'],
                'ip_address' => '10.0.1.45',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
                'created_at' => $now->copy()->subHours(4),
            ],
            [
                'user_id' => $hrUser?->id,
                'event' => 'LEAVE_QUOTA_ADJUSTMENT',
                'auditable_type' => LeaveRequest::class,
                'auditable_id' => 1,
                'old_values' => ['status' => 'PENDING'],
                'new_values' => ['status' => 'APPROVED'],
                'ip_address' => '10.0.1.18',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
                'created_at' => $now->copy()->subHours(6),
            ],
            [
                'user_id' => $admin?->id,
                'event' => 'USER_ROLE_ASSIGNMENT',
                'auditable_type' => User::class,
                'auditable_id' => $sitiUser?->id ?? 2,
                'old_values' => ['roles' => ['guest']],
                'new_values' => ['roles' => ['employee']],
                'ip_address' => '10.0.1.5',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/122.0',
                'created_at' => $now->copy()->subHours(12),
            ],
        ];

        foreach ($auditData as $entry) {
            AuditLog::firstOrCreate(
                [
                    'user_id' => $entry['user_id'],
                    'event' => $entry['event'],
                    'auditable_type' => $entry['auditable_type'],
                    'auditable_id' => $entry['auditable_id'],
                ],
                $entry
            );
        }

        $leaveWf = ApprovalWorkflow::where('module', ApprovalModule::Leave->value)->first();
        $overtimeWf = ApprovalWorkflow::where('module', ApprovalModule::Overtime->value)->first();
        $reimburseWf = ApprovalWorkflow::where('module', ApprovalModule::Reimbursement->value)->first();

        $pendingLeave = LeaveRequest::where('status', 'PENDING')->first();
        if ($pendingLeave && $leaveWf) {
            ApprovalTransaction::firstOrCreate(
                [
                    'workflow_id' => $leaveWf->id,
                    'reference_type' => LeaveRequest::class,
                    'reference_id' => $pendingLeave->id,
                ],
                [
                    'current_step_order' => 1,
                    'status' => ApprovalStatus::Pending,
                    'requester_user_id' => $sitiUser?->id ?? $admin?->id,
                    'notes' => 'Permohonan Cuti Tahunan '.$pendingLeave->total_days.' hari kerja',
                ]
            );
        }

        $pendingOvertime = OvertimeRequest::where('status', 'PENDING')->first();
        if ($pendingOvertime && $overtimeWf) {
            ApprovalTransaction::firstOrCreate(
                [
                    'workflow_id' => $overtimeWf->id,
                    'reference_type' => OvertimeRequest::class,
                    'reference_id' => $pendingOvertime->id,
                ],
                [
                    'current_step_order' => 1,
                    'status' => ApprovalStatus::Pending,
                    'requester_user_id' => $budiUser?->id ?? $admin?->id,
                    'notes' => 'Surat Perintah Lembur: '.$pendingOvertime->reason,
                ]
            );
        }

        $pendingClaim = ReimbursementRequest::where('status', 'SUBMITTED')->first();
        if ($pendingClaim && $reimburseWf) {
            ApprovalTransaction::firstOrCreate(
                [
                    'workflow_id' => $reimburseWf->id,
                    'reference_type' => ReimbursementRequest::class,
                    'reference_id' => $pendingClaim->id,
                ],
                [
                    'current_step_order' => 1,
                    'status' => ApprovalStatus::Pending,
                    'requester_user_id' => $budiUser?->id ?? $admin?->id,
                    'notes' => 'Klaim reimbursement medis rawat jalan',
                ]
            );
        }
    }
}

