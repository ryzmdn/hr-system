<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\AttendanceType;
use App\Enums\EmployeeStatus;
use App\Enums\VerificationStatus;
use App\Models\AttendanceLog;
use App\Models\AttendanceSummary;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\EmployeeRoster;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\OvertimeRequest;
use App\Models\ShiftTemplate;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TimeAndAttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $regShift = ShiftTemplate::firstOrCreate(
            ['code' => 'REG01'],
            [
                'name' => 'Regular Office Non-Shift',
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'is_cross_day' => false,
                'break_minutes' => 60,
                'grace_period_minutes' => 15,
                'is_active' => true,
            ]
        );

        $shift1 = ShiftTemplate::firstOrCreate(
            ['code' => 'SHF01'],
            [
                'name' => 'Shift 1 - Pagi Operasional',
                'start_time' => '07:00:00',
                'end_time' => '15:00:00',
                'is_cross_day' => false,
                'break_minutes' => 60,
                'grace_period_minutes' => 10,
                'is_active' => true,
            ]
        );

        $shift2 = ShiftTemplate::firstOrCreate(
            ['code' => 'SHF02'],
            [
                'name' => 'Shift 2 - Siang Operasional',
                'start_time' => '15:00:00',
                'end_time' => '23:00:00',
                'is_cross_day' => false,
                'break_minutes' => 60,
                'grace_period_minutes' => 10,
                'is_active' => true,
            ]
        );

        $shift3 = ShiftTemplate::firstOrCreate(
            ['code' => 'SHF03'],
            [
                'name' => 'Shift 3 - Malam (Cross-Day)',
                'start_time' => '23:00:00',
                'end_time' => '07:00:00',
                'is_cross_day' => true,
                'break_minutes' => 60,
                'grace_period_minutes' => 10,
                'is_active' => true,
            ]
        );

        $annualLeave = LeaveType::firstOrCreate(
            ['code' => 'ANNUAL'],
            [
                'name' => 'Cuti Tahunan Berbayar',
                'default_quota' => 12,
                'is_paid' => true,
                'requires_attachment' => false,
                'max_consecutive_days' => 12,
                'is_active' => true,
            ]
        );

        $sickLeave = LeaveType::firstOrCreate(
            ['code' => 'SICK'],
            [
                'name' => 'Izin Sakit dengan Surat Dokter',
                'default_quota' => 14,
                'is_paid' => true,
                'requires_attachment' => true,
                'max_consecutive_days' => 14,
                'is_active' => true,
            ]
        );

        $maternityLeave = LeaveType::firstOrCreate(
            ['code' => 'MATERNITY'],
            [
                'name' => 'Cuti Melahirkan (Hamil)',
                'default_quota' => 90,
                'is_paid' => true,
                'requires_attachment' => true,
                'max_consecutive_days' => 90,
                'is_active' => true,
            ]
        );

        $marriageLeave = LeaveType::firstOrCreate(
            ['code' => 'MARRIAGE'],
            [
                'name' => 'Cuti Menikah',
                'default_quota' => 3,
                'is_paid' => true,
                'requires_attachment' => false,
                'max_consecutive_days' => 3,
                'is_active' => true,
            ]
        );

        $unpaidLeave = LeaveType::firstOrCreate(
            ['code' => 'UNPAID'],
            [
                'name' => 'Izin Tidak Dibayar (Unpaid Leave)',
                'default_quota' => 0,
                'is_paid' => false,
                'requires_attachment' => false,
                'max_consecutive_days' => 30,
                'is_active' => true,
            ]
        );

        $currentYear = Carbon::now()->year;
        $activeEmployees = Employee::where('status', EmployeeStatus::Active)->get();

        foreach ($activeEmployees as $emp) {
            LeaveBalance::firstOrCreate(
                [
                    'employee_id' => $emp->id,
                    'leave_type_id' => $annualLeave->id,
                    'year' => $currentYear,
                ],
                [
                    'allocated_days' => 12,
                    'used_days' => 2,
                    'carry_over_days' => 0,
                    'remaining_days' => 10,
                ]
            );

            LeaveBalance::firstOrCreate(
                [
                    'employee_id' => $emp->id,
                    'leave_type_id' => $sickLeave->id,
                    'year' => $currentYear,
                ],
                [
                    'allocated_days' => 14,
                    'used_days' => 1,
                    'carry_over_days' => 0,
                    'remaining_days' => 13,
                ]
            );
        }

        $budi = Employee::where('nik', 'EMP202302005')->first();
        $siti = Employee::where('nik', 'EMP202403006')->first();
        $dian = Employee::where('nik', 'EMP202201004')->first();
        $denny = Employee::where('nik', 'EMP202406009')->first();
        $eko = Employee::where('nik', 'EMP202208011')->first();

        $today = Carbon::today();
        for ($i = -14; $i <= 7; $i++) {
            $date = $today->copy()->addDays($i);
            $isWeekend = $date->isWeekend();

            if ($budi) {
                $exists = EmployeeRoster::where('employee_id', $budi->id)->whereDate('date', $date)->exists();
                if (! $exists) {
                    EmployeeRoster::create([
                        'employee_id' => $budi->id,
                        'date' => $date->toDateString(),
                        'shift_template_id' => $isWeekend ? null : $regShift->id,
                        'is_off_day' => $isWeekend,
                        'notes' => $isWeekend ? 'Libur Akhir Pekan' : 'Jadwal Normal SCBD',
                    ]);
                }
            }

            if ($siti) {
                $exists = EmployeeRoster::where('employee_id', $siti->id)->whereDate('date', $date)->exists();
                if (! $exists) {
                    EmployeeRoster::create([
                        'employee_id' => $siti->id,
                        'date' => $date->toDateString(),
                        'shift_template_id' => $isWeekend ? null : $regShift->id,
                        'is_off_day' => $isWeekend,
                        'notes' => $isWeekend ? 'Libur Akhir Pekan' : 'Jadwal Normal SCBD',
                    ]);
                }
            }

            if ($denny) {
                $exists = EmployeeRoster::where('employee_id', $denny->id)->whereDate('date', $date)->exists();
                if (! $exists) {
                    $shiftToUse = ($i % 3 === 0) ? $shift1 : (($i % 3 === 1) ? $shift2 : $shift3);
                    EmployeeRoster::create([
                        'employee_id' => $denny->id,
                        'date' => $date->toDateString(),
                        'shift_template_id' => $isWeekend ? null : $shiftToUse->id,
                        'is_off_day' => $isWeekend,
                        'notes' => $isWeekend ? 'Libur Roster' : 'Shift Operasional Surabaya',
                    ]);
                }
            }
        }

        $jktBranch = Branch::where('code', 'JKT01')->first();
        $lat = $jktBranch ? (float) $jktBranch->latitude : -6.2245;
        $lon = $jktBranch ? (float) $jktBranch->longitude : 106.8095;

        for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
            $targetDate = $today->copy()->subDays($daysAgo);

            foreach ($activeEmployees as $emp) {
                if ($daysAgo === 0 && $emp->nik === 'EMP202208011') {
                    continue;
                }

                $clockInTime = $targetDate->copy()->setTime(7, 50 + (int) ($emp->id % 20), 0);
                $clockOutTime = $targetDate->copy()->setTime(17, 5 + (int) ($emp->id % 25), 0);

                AttendanceLog::firstOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'recorded_at' => $clockInTime->toDateTimeString(),
                        'type' => AttendanceType::ClockIn->value,
                    ],
                    [
                        'latitude' => $lat,
                        'longitude' => $lon,
                        'distance_to_branch_meters' => 12,
                        'is_within_geofence' => true,
                        'verification_status' => VerificationStatus::Valid->value,
                    ]
                );

                if ($daysAgo > 0 || Carbon::now()->hour >= 17) {
                    AttendanceLog::firstOrCreate(
                        [
                            'employee_id' => $emp->id,
                            'recorded_at' => $clockOutTime->toDateTimeString(),
                            'type' => AttendanceType::ClockOut->value,
                        ],
                        [
                            'latitude' => $lat,
                            'longitude' => $lon,
                            'distance_to_branch_meters' => 14,
                            'is_within_geofence' => true,
                            'verification_status' => VerificationStatus::Valid->value,
                        ]
                    );
                }

                AttendanceSummary::firstOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'date' => $targetDate->toDateString(),
                    ],
                    [
                        'clock_in_at' => $clockInTime,
                        'clock_out_at' => ($daysAgo > 0 || Carbon::now()->hour >= 17) ? $clockOutTime : null,
                        'late_minutes' => 0,
                        'early_leave_minutes' => 0,
                        'work_duration_minutes' => 540,
                        'status' => AttendanceStatus::Present->value,
                        'is_overtime' => false,
                    ]
                );
            }
        }

        if ($eko) {
            LeaveRequest::firstOrCreate(
                [
                    'employee_id' => $eko->id,
                    'start_date' => $today->copy()->subDays(1)->toDateString(),
                    'end_date' => $today->copy()->addDays(2)->toDateString(),
                ],
                [
                    'leave_type_id' => $annualLeave->id,
                    'total_days' => 4,
                    'reason' => 'Keperluan keluarga dan mudik tahunan',
                    'status' => 'APPROVED',
                ]
            );
        }

        if ($siti) {
            LeaveRequest::firstOrCreate(
                [
                    'employee_id' => $siti->id,
                    'start_date' => $today->copy()->addDays(5)->toDateString(),
                    'end_date' => $today->copy()->addDays(7)->toDateString(),
                ],
                [
                    'leave_type_id' => $annualLeave->id,
                    'total_days' => 3,
                    'reason' => 'Liburan akhir semester keluarga',
                    'status' => 'PENDING',
                ]
            );
        }

        if ($denny) {
            LeaveRequest::firstOrCreate(
                [
                    'employee_id' => $denny->id,
                    'start_date' => $today->copy()->addDays(12)->toDateString(),
                    'end_date' => $today->copy()->addDays(14)->toDateString(),
                ],
                [
                    'leave_type_id' => $marriageLeave->id,
                    'total_days' => 3,
                    'reason' => 'Acara resepsi pernikahan pribadi',
                    'status' => 'PENDING',
                ]
            );
        }

        if ($budi) {
            OvertimeRequest::firstOrCreate(
                [
                    'employee_id' => $budi->id,
                    'date' => $today->copy()->subDays(3)->toDateString(),
                ],
                [
                    'start_time' => '17:30:00',
                    'end_time' => '21:30:00',
                    'is_holiday' => false,
                    'duration_hours' => 4.0,
                    'reason' => 'Deployment hotfix security patch microservices production',
                    'status' => 'APPROVED',
                    'calculated_overtime_hours' => 4.0,
                ]
            );

            OvertimeRequest::firstOrCreate(
                [
                    'employee_id' => $budi->id,
                    'date' => $today->toDateString(),
                ],
                [
                    'start_time' => '17:30:00',
                    'end_time' => '20:30:00',
                    'is_holiday' => false,
                    'duration_hours' => 3.0,
                    'reason' => 'Migrasi data pipeline ETL bulanan database',
                    'status' => 'PENDING',
                ]
            );
        }

        if ($siti) {
            OvertimeRequest::firstOrCreate(
                [
                    'employee_id' => $siti->id,
                    'date' => $today->copy()->addDays(1)->toDateString(),
                ],
                [
                    'start_time' => '17:30:00',
                    'end_time' => '19:30:00',
                    'is_holiday' => false,
                    'duration_hours' => 2.0,
                    'reason' => 'Finishing user acceptance testing dashboard modul HR',
                    'status' => 'PENDING',
                ]
            );
        }
    }
}
