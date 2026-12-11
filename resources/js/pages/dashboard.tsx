import AppLayout from '@/layouts/app-layout';
import { Head, router } from '@inertiajs/react';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import {
    ChartContainer,
    ChartTooltip,
    ChartTooltipContent,
} from '@/components/ui/chart';
import {
    BarChart,
    Bar,
    XAxis,
    YAxis,
    ResponsiveContainer,
    CartesianGrid,
} from 'recharts';
import {
    Users,
    Building2,
    CalendarCheck2,
    Clock,
    FileCheck2,
    Briefcase,
    DollarSign,
    Receipt,
    GraduationCap,
    TrendingUp,
    ShieldAlert,
    Calendar,
    Award,
    FileText,
    Layers,
    UserCheck,
    AlertCircle,
} from 'lucide-react';

interface MetricItem {
    label: string;
    value: string | number;
    subtext?: string;
    icon: string;
}

interface ChartItem {
    name: string;
    [key: string]: string | number;
}

interface SuperAdminMetrics {
    summary: {
        active_employees: number;
        total_branches: number;
        total_departments: number;
        latest_payroll_net: number;
        today_attendance_rate: number;
        pending_approvals: number;
    };
    attendance_trend: ChartItem[];
    headcount_by_department: ChartItem[];
    headcount_by_branch: ChartItem[];
    payroll_trend: ChartItem[];
    recent_audit_logs: Array<{
        id: number;
        user_name: string;
        action: string;
        module: string;
        created_at: string;
    }>;
}

interface HrAdminMetrics {
    summary: {
        active_headcount: number;
        today_checked_in: number;
        pending_leaves: number;
        pending_overtimes: number;
        open_jobs: number;
        active_candidates: number;
        active_offboardings: number;
    };
    weekly_attendance: ChartItem[];
    employment_status: ChartItem[];
    recruitment_pipeline: ChartItem[];
    pending_leaves_list: Array<{
        id: number;
        employee_name: string;
        leave_type: string;
        start_date: string;
        end_date: string;
    }>;
    pending_overtimes_list: Array<{
        id: number;
        employee_name: string;
        date: string;
        hours: number;
    }>;
}

interface FinanceAdminMetrics {
    summary: {
        latest_payroll_net: number;
        latest_pph21_total: number;
        latest_bpjs_company: number;
        latest_bpjs_employee: number;
        pending_claims_amount: number;
        active_loans_balance: number;
    };
    payroll_breakdown: ChartItem[];
    claims_by_category: ChartItem[];
    pending_claims_list: Array<{
        id: number;
        employee_name: string;
        category: string;
        amount: number;
        date: string;
    }>;
    active_loans_list: Array<{
        id: number;
        employee_name: string;
        loan_amount: number;
        remaining_balance: number;
        monthly_deduction: number;
    }>;
}

interface DeptManagerMetrics {
    summary: {
        department_name: string;
        team_size: number;
        team_present_today: number;
        pending_approvals_count: number;
        team_avg_kpi: number;
    };
    team_attendance_weekly: ChartItem[];
    team_kpi_distribution: ChartItem[];
    pending_approvals: Array<{
        id: number;
        type: string;
        employee_name: string;
        submitted_at: string;
    }>;
    team_on_leave_today: Array<{
        id: number;
        employee_name: string;
        leave_type: string;
    }>;
}

interface EmployeeMetrics {
    summary: {
        employee_name: string;
        nik: string;
        department: string;
        today_clock_in: string | null;
        today_clock_out: string | null;
        leave_balance: number;
        latest_take_home_pay: number;
        active_loan_balance: number;
    };
    monthly_activity: ChartItem[];
    payslip_breakdown: ChartItem[];
    recent_requests: Array<{
        id: number;
        type: string;
        status: string;
        date: string;
    }>;
    assigned_assets: Array<{
        id: number;
        name: string;
        serial: string;
        assigned_date: string;
    }>;
}

type DashboardMetrics =
    | SuperAdminMetrics
    | HrAdminMetrics
    | FinanceAdminMetrics
    | DeptManagerMetrics
    | EmployeeMetrics;

interface DashboardProps {
    active_role: string;
    available_roles: string[];
    metrics: DashboardMetrics;
}

const formatRupiah = (val: number): string => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(val);
};

const roleLabelMap: Record<string, string> = {
    super_admin: 'Super Admin',
    hr_admin: 'HR Admin',
    finance_admin: 'Finance Admin',
    dept_manager: 'Dept Manager',
    employee: 'Employee (ESS)',
};

export default function Dashboard({
    active_role,
    available_roles,
    metrics,
}: DashboardProps) {
    const handleSwitchRole = (role: string) => {
        router.get(
            '/dashboard',
            { role },
            { preserveState: true, preserveScroll: true },
        );
    };

    return (
        <AppLayout breadcrumbs={[{ title: 'Dashboard', href: '/dashboard' }]}>
            <Head
                title={`Dashboard - ${roleLabelMap[active_role] ?? active_role}`}
            />

            <div className="flex flex-col gap-6 p-6">
                <div className="flex flex-col gap-4 border-b pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 className="text-2xl font-bold tracking-tight">
                            Dashboard Ringkasan{' '}
                            {roleLabelMap[active_role] ?? active_role}
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            Ringkasan performa terintegrasi, operasional, dan
                            analitik real-time.
                        </p>
                    </div>

                    {available_roles.length > 1 && (
                        <div className="flex flex-wrap items-center gap-2">
                            <span className="text-xs font-medium text-muted-foreground">
                                Tampilan Peran:
                            </span>
                            {available_roles.map((role) => (
                                <Button
                                    key={role}
                                    variant={
                                        role === active_role
                                            ? 'default'
                                            : 'outline'
                                    }
                                    size="sm"
                                    onClick={() => handleSwitchRole(role)}
                                    className="h-8 text-xs font-semibold"
                                >
                                    {roleLabelMap[role] ?? role}
                                </Button>
                            ))}
                        </div>
                    )}
                </div>

                {active_role === 'super_admin' && (
                    <SuperAdminView metrics={metrics as SuperAdminMetrics} />
                )}
                {active_role === 'hr_admin' && (
                    <HrAdminView metrics={metrics as HrAdminMetrics} />
                )}
                {active_role === 'finance_admin' && (
                    <FinanceAdminView
                        metrics={metrics as FinanceAdminMetrics}
                    />
                )}
                {active_role === 'dept_manager' && (
                    <DeptManagerView metrics={metrics as DeptManagerMetrics} />
                )}
                {active_role === 'employee' && (
                    <EmployeeView metrics={metrics as EmployeeMetrics} />
                )}
            </div>
        </AppLayout>
    );
}

function SuperAdminView({ metrics }: { metrics: SuperAdminMetrics }) {
    const chartConfig = {
        hadir: { label: 'Kehadiran (%)', color: 'hsl(var(--chart-1))' },
        count: { label: 'Jumlah Karyawan', color: 'hsl(var(--chart-2))' },
        amount: { label: 'Nominal (Juta Rp)', color: 'hsl(var(--chart-3))' },
    };

    return (
        <div className="space-y-6">
            <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Total Karyawan Aktif
                        </CardTitle>
                        <Users className="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.active_employees}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Tersebar di {metrics.summary.total_branches} cabang
                            & {metrics.summary.total_departments} departemen
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Presensi Hari Ini
                        </CardTitle>
                        <CalendarCheck2 className="h-4 w-4 text-emerald-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.today_attendance_rate}%
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Tingkat kehadiran on-time & valid
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Payroll Terakhir
                        </CardTitle>
                        <DollarSign className="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {formatRupiah(metrics.summary.latest_payroll_net)}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Total THP terdisbursi periode mutakhir
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Pusat Antrian Approval
                        </CardTitle>
                        <FileCheck2 className="h-4 w-4 text-amber-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.pending_approvals}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Menunggu validasi lintas departemen
                        </p>
                    </CardContent>
                </Card>
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Tren Kehadiran 7 Hari Terakhir</CardTitle>
                        <CardDescription>
                            Persentase kehadiran seluruh karyawan aktif
                            enterprise
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ChartContainer
                            config={chartConfig}
                            className="h-[260px] w-full"
                        >
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={metrics.attendance_trend}>
                                    <CartesianGrid
                                        strokeDasharray="3 3"
                                        vertical={false}
                                    />
                                    <XAxis
                                        dataKey="name"
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <YAxis
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                        domain={[0, 100]}
                                    />
                                    <ChartTooltip
                                        content={<ChartTooltipContent />}
                                    />
                                    <Bar
                                        dataKey="hadir"
                                        fill="var(--color-hadir)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </ChartContainer>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>
                            Distribusi Karyawan per Departemen
                        </CardTitle>
                        <CardDescription>
                            Penyebaran headcount pada unit kerja utama
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ChartContainer
                            config={chartConfig}
                            className="h-[260px] w-full"
                        >
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart
                                    data={metrics.headcount_by_department}
                                >
                                    <CartesianGrid
                                        strokeDasharray="3 3"
                                        vertical={false}
                                    />
                                    <XAxis
                                        dataKey="name"
                                        stroke="#888888"
                                        fontSize={11}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <YAxis
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <ChartTooltip
                                        content={<ChartTooltipContent />}
                                    />
                                    <Bar
                                        dataKey="count"
                                        fill="var(--color-count)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </ChartContainer>
                    </CardContent>
                </Card>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>
                        Aktivitas Audit Keamanan & Akses Terakhir
                    </CardTitle>
                    <CardDescription>
                        Jejak audit otomatis sistem untuk compliance enterprise
                    </CardDescription>
                </CardHeader>
                <CardContent>
                    <div className="space-y-3">
                        {metrics.recent_audit_logs.length === 0 ? (
                            <p className="text-sm text-muted-foreground">
                                Belum ada catatan audit mutakhir.
                            </p>
                        ) : (
                            metrics.recent_audit_logs.map((log) => (
                                <div
                                    key={log.id}
                                    className="flex items-center justify-between border-b pb-2 last:border-b-0"
                                >
                                    <div className="space-y-0.5">
                                        <p className="text-sm font-semibold">
                                            {log.user_name}
                                        </p>
                                        <p className="text-xs text-muted-foreground">
                                            {log.action} &bull; Modul:{' '}
                                            {log.module}
                                        </p>
                                    </div>
                                    <Badge
                                        variant="outline"
                                        className="font-mono text-xs"
                                    >
                                        {log.created_at}
                                    </Badge>
                                </div>
                            ))
                        )}
                    </div>
                </CardContent>
            </Card>
        </div>
    );
}

function HrAdminView({ metrics }: { metrics: HrAdminMetrics }) {
    const chartConfig = {
        hadir: { label: 'Hadir', color: 'hsl(var(--chart-1))' },
        count: { label: 'Jumlah', color: 'hsl(var(--chart-2))' },
    };

    return (
        <div className="space-y-6">
            <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Headcount Aktif
                        </CardTitle>
                        <Users className="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.active_headcount}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            {metrics.summary.today_checked_in} sudah presensi
                            hari ini
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Antrian Cuti & SPL
                        </CardTitle>
                        <Clock className="h-4 w-4 text-amber-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.pending_leaves +
                                metrics.summary.pending_overtimes}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            {metrics.summary.pending_leaves} Cuti &bull;{' '}
                            {metrics.summary.pending_overtimes} Lembur
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Rekrutmen & ATS
                        </CardTitle>
                        <Briefcase className="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.active_candidates}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Pelamar dalam pipeline ({metrics.summary.open_jobs}{' '}
                            lowongan terbuka)
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Offboarding Aktif
                        </CardTitle>
                        <AlertCircle className="h-4 w-4 text-rose-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.active_offboardings}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Karyawan dalam proses clearance PP 35/2021
                        </p>
                    </CardContent>
                </Card>
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>
                            Status Hubungan Kerja (PKWT / PKWTT)
                        </CardTitle>
                        <CardDescription>
                            Komposisi status perjanjian ketenagakerjaan
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ChartContainer
                            config={chartConfig}
                            className="h-[250px] w-full"
                        >
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={metrics.employment_status}>
                                    <CartesianGrid
                                        strokeDasharray="3 3"
                                        vertical={false}
                                    />
                                    <XAxis
                                        dataKey="name"
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <YAxis
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <ChartTooltip
                                        content={<ChartTooltipContent />}
                                    />
                                    <Bar
                                        dataKey="count"
                                        fill="var(--color-count)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </ChartContainer>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Pipeline Seleksi Pelamar (ATS)</CardTitle>
                        <CardDescription>
                            Distribusi kandidat di berbagai tahapan rekrutmen
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ChartContainer
                            config={chartConfig}
                            className="h-[250px] w-full"
                        >
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={metrics.recruitment_pipeline}>
                                    <CartesianGrid
                                        strokeDasharray="3 3"
                                        vertical={false}
                                    />
                                    <XAxis
                                        dataKey="name"
                                        stroke="#888888"
                                        fontSize={11}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <YAxis
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <ChartTooltip
                                        content={<ChartTooltipContent />}
                                    />
                                    <Bar
                                        dataKey="count"
                                        fill="var(--color-count)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </ChartContainer>
                    </CardContent>
                </Card>
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>
                            Pengajuan Cuti Menunggu Verifikasi
                        </CardTitle>
                        <CardDescription>
                            Permohonan cuti yang belum diselesaikan
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-3">
                            {metrics.pending_leaves_list.length === 0 ? (
                                <p className="text-sm text-muted-foreground">
                                    Tidak ada permohonan cuti tertunda.
                                </p>
                            ) : (
                                metrics.pending_leaves_list.map((item) => (
                                    <div
                                        key={item.id}
                                        className="flex items-center justify-between border-b pb-2 last:border-b-0"
                                    >
                                        <div>
                                            <p className="text-sm font-semibold">
                                                {item.employee_name}
                                            </p>
                                            <p className="text-xs text-muted-foreground">
                                                {item.leave_type}
                                            </p>
                                        </div>
                                        <Badge
                                            variant="secondary"
                                            className="text-xs"
                                        >
                                            {item.start_date} s/d{' '}
                                            {item.end_date}
                                        </Badge>
                                    </div>
                                ))
                            )}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>
                            Pengajuan SPL Lembur Menunggu Verifikasi
                        </CardTitle>
                        <CardDescription>
                            Permohonan surat perintah lembur
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-3">
                            {metrics.pending_overtimes_list.length === 0 ? (
                                <p className="text-sm text-muted-foreground">
                                    Tidak ada pengajuan lembur tertunda.
                                </p>
                            ) : (
                                metrics.pending_overtimes_list.map((item) => (
                                    <div
                                        key={item.id}
                                        className="flex items-center justify-between border-b pb-2 last:border-b-0"
                                    >
                                        <div>
                                            <p className="text-sm font-semibold">
                                                {item.employee_name}
                                            </p>
                                            <p className="text-xs text-muted-foreground">
                                                {item.date}
                                            </p>
                                        </div>
                                        <Badge
                                            variant="secondary"
                                            className="text-xs"
                                        >
                                            {item.hours} Jam
                                        </Badge>
                                    </div>
                                ))
                            )}
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}

function FinanceAdminView({ metrics }: { metrics: FinanceAdminMetrics }) {
    const chartConfig = {
        amount: { label: 'Nominal (Rp)', color: 'hsl(var(--chart-1))' },
    };

    return (
        <div className="space-y-6">
            <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Beban Gaji Bersih
                        </CardTitle>
                        <DollarSign className="h-4 w-4 text-emerald-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {formatRupiah(metrics.summary.latest_payroll_net)}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Disbursement payroll periode mutakhir
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            PPh 21 TER
                        </CardTitle>
                        <Receipt className="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {formatRupiah(metrics.summary.latest_pph21_total)}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Total pemotongan pajak PP 58/2023
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Kontribusi BPJS
                        </CardTitle>
                        <Layers className="h-4 w-4 text-amber-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {formatRupiah(
                                metrics.summary.latest_bpjs_company +
                                    metrics.summary.latest_bpjs_employee,
                            )}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Perusahaan:{' '}
                            {formatRupiah(metrics.summary.latest_bpjs_company)}
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Klaim Reimbursement Menunggu
                        </CardTitle>
                        <FileText className="h-4 w-4 text-purple-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {formatRupiah(
                                metrics.summary.pending_claims_amount,
                            )}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Total permohonan klaim menunggu approval
                        </p>
                    </CardContent>
                </Card>
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Struktur Pembebanan Biaya Gaji</CardTitle>
                        <CardDescription>
                            Komposisi gaji pokok, tunjangan, dan lembur
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ChartContainer
                            config={chartConfig}
                            className="h-[250px] w-full"
                        >
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={metrics.payroll_breakdown}>
                                    <CartesianGrid
                                        strokeDasharray="3 3"
                                        vertical={false}
                                    />
                                    <XAxis
                                        dataKey="name"
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <YAxis
                                        stroke="#888888"
                                        fontSize={11}
                                        tickLine={false}
                                        axisLine={false}
                                        tickFormatter={(val) =>
                                            `${(val / 1000000).toFixed(0)}M`
                                        }
                                    />
                                    <ChartTooltip
                                        content={<ChartTooltipContent />}
                                    />
                                    <Bar
                                        dataKey="amount"
                                        fill="var(--color-amount)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </ChartContainer>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Penyaluran Klaim Reimbursement</CardTitle>
                        <CardDescription>
                            Distribusi klaim berdasarkan kategori benefit
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ChartContainer
                            config={chartConfig}
                            className="h-[250px] w-full"
                        >
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={metrics.claims_by_category}>
                                    <CartesianGrid
                                        strokeDasharray="3 3"
                                        vertical={false}
                                    />
                                    <XAxis
                                        dataKey="name"
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <YAxis
                                        stroke="#888888"
                                        fontSize={11}
                                        tickLine={false}
                                        axisLine={false}
                                        tickFormatter={(val) =>
                                            `${(val / 1000000).toFixed(0)}M`
                                        }
                                    />
                                    <ChartTooltip
                                        content={<ChartTooltipContent />}
                                    />
                                    <Bar
                                        dataKey="amount"
                                        fill="var(--color-amount)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </ChartContainer>
                    </CardContent>
                </Card>
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>
                            Klaim Menunggu Verifikasi Finansial
                        </CardTitle>
                        <CardDescription>
                            Daftar tagihan reimbursement yang belum dicairkan
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-3">
                            {metrics.pending_claims_list.length === 0 ? (
                                <p className="text-sm text-muted-foreground">
                                    Tidak ada klaim tertunda.
                                </p>
                            ) : (
                                metrics.pending_claims_list.map((c) => (
                                    <div
                                        key={c.id}
                                        className="flex items-center justify-between border-b pb-2 last:border-b-0"
                                    >
                                        <div>
                                            <p className="text-sm font-semibold">
                                                {c.employee_name}
                                            </p>
                                            <p className="text-xs text-muted-foreground">
                                                {c.category} &bull; {c.date}
                                            </p>
                                        </div>
                                        <div className="text-right">
                                            <p className="text-sm font-bold">
                                                {formatRupiah(c.amount)}
                                            </p>
                                        </div>
                                    </div>
                                ))
                            )}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>
                            Pinjaman Karyawan Berjalan (Kasbon)
                        </CardTitle>
                        <CardDescription>
                            Saldo pemotongan angsuran payroll aktif
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-3">
                            {metrics.active_loans_list.length === 0 ? (
                                <p className="text-sm text-muted-foreground">
                                    Tidak ada kasbon berjalan.
                                </p>
                            ) : (
                                metrics.active_loans_list.map((l) => (
                                    <div
                                        key={l.id}
                                        className="flex items-center justify-between border-b pb-2 last:border-b-0"
                                    >
                                        <div>
                                            <p className="text-sm font-semibold">
                                                {l.employee_name}
                                            </p>
                                            <p className="text-xs text-muted-foreground">
                                                Cicilan:{' '}
                                                {formatRupiah(
                                                    l.monthly_deduction,
                                                )}
                                                /bln
                                            </p>
                                        </div>
                                        <div className="text-right">
                                            <p className="text-sm font-bold text-amber-500">
                                                Sisa:{' '}
                                                {formatRupiah(
                                                    l.remaining_balance,
                                                )}
                                            </p>
                                        </div>
                                    </div>
                                ))
                            )}
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}

function DeptManagerView({ metrics }: { metrics: DeptManagerMetrics }) {
    const chartConfig = {
        hadir: { label: 'Hadir', color: 'hsl(var(--chart-1))' },
        count: { label: 'Jumlah', color: 'hsl(var(--chart-2))' },
    };

    return (
        <div className="space-y-6">
            <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Unit Departemen
                        </CardTitle>
                        <Building2 className="h-4 w-4 text-muted-foreground" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.department_name}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            {metrics.summary.team_size} Total Anggota Tim
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Kehadiran Tim Hari Ini
                        </CardTitle>
                        <UserCheck className="h-4 w-4 text-emerald-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.team_present_today} /{' '}
                            {metrics.summary.team_size}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Karyawan telah melakukan check-in
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Antrian Persetujuan
                        </CardTitle>
                        <Clock className="h-4 w-4 text-amber-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.pending_approvals_count}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Menunggu persetujuan Anda
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Rata-rata KPI Tim
                        </CardTitle>
                        <Award className="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.team_avg_kpi} / 100
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Skor evaluasi performa kuartal ini
                        </p>
                    </CardContent>
                </Card>
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Kehadiran Tim Mingguan</CardTitle>
                        <CardDescription>
                            Jumlah anggota tim yang hadir per hari
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ChartContainer
                            config={chartConfig}
                            className="h-[250px] w-full"
                        >
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={metrics.team_attendance_weekly}>
                                    <CartesianGrid
                                        strokeDasharray="3 3"
                                        vertical={false}
                                    />
                                    <XAxis
                                        dataKey="name"
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <YAxis
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <ChartTooltip
                                        content={<ChartTooltipContent />}
                                    />
                                    <Bar
                                        dataKey="hadir"
                                        fill="var(--color-hadir)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </ChartContainer>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Distribusi Grade Performa Tim</CardTitle>
                        <CardDescription>
                            Penyebaran capaian evaluasi KPI bawahan
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ChartContainer
                            config={chartConfig}
                            className="h-[250px] w-full"
                        >
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={metrics.team_kpi_distribution}>
                                    <CartesianGrid
                                        strokeDasharray="3 3"
                                        vertical={false}
                                    />
                                    <XAxis
                                        dataKey="name"
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <YAxis
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <ChartTooltip
                                        content={<ChartTooltipContent />}
                                    />
                                    <Bar
                                        dataKey="count"
                                        fill="var(--color-count)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </ChartContainer>
                    </CardContent>
                </Card>
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>
                            Pengajuan Bawahan Menunggu Persetujuan
                        </CardTitle>
                        <CardDescription>
                            Cuti, lembur, dan klaim yang membutuhkan tindak
                            lanjut
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-3">
                            {metrics.pending_approvals.length === 0 ? (
                                <p className="text-sm text-muted-foreground">
                                    Tidak ada antrian persetujuan.
                                </p>
                            ) : (
                                metrics.pending_approvals.map((req) => (
                                    <div
                                        key={req.id}
                                        className="flex items-center justify-between border-b pb-2 last:border-b-0"
                                    >
                                        <div>
                                            <p className="text-sm font-semibold">
                                                {req.employee_name}
                                            </p>
                                            <p className="text-xs text-muted-foreground">
                                                Jenis: {req.type} &bull;{' '}
                                                {req.submitted_at}
                                            </p>
                                        </div>
                                        <Badge
                                            variant="outline"
                                            className="text-xs"
                                        >
                                            Menunggu Review
                                        </Badge>
                                    </div>
                                ))
                            )}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Anggota Tim Cuti Hari Ini</CardTitle>
                        <CardDescription>
                            Karyawan departemen yang sedang tidak bertugas
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-3">
                            {metrics.team_on_leave_today.length === 0 ? (
                                <p className="text-sm text-muted-foreground">
                                    Semua anggota tim bertugas hari ini.
                                </p>
                            ) : (
                                metrics.team_on_leave_today.map((member) => (
                                    <div
                                        key={member.id}
                                        className="flex items-center justify-between border-b pb-2 last:border-b-0"
                                    >
                                        <p className="text-sm font-medium">
                                            {member.employee_name}
                                        </p>
                                        <Badge
                                            variant="secondary"
                                            className="text-xs"
                                        >
                                            {member.leave_type}
                                        </Badge>
                                    </div>
                                ))
                            )}
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}

function EmployeeView({ metrics }: { metrics: EmployeeMetrics }) {
    const chartConfig = {
        hari: { label: 'Hari', color: 'hsl(var(--chart-1))' },
        amount: { label: 'Nominal (Rp)', color: 'hsl(var(--chart-2))' },
    };

    return (
        <div className="space-y-6">
            <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Presensi Hari Ini
                        </CardTitle>
                        <Clock className="h-4 w-4 text-emerald-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.today_clock_in
                                ? metrics.summary.today_clock_in
                                : 'Belum Masuk'}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Pulang:{' '}
                            {metrics.summary.today_clock_out
                                ? metrics.summary.today_clock_out
                                : '-'}
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Sisa Kuota Cuti Tahunan
                        </CardTitle>
                        <Calendar className="h-4 w-4 text-blue-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {metrics.summary.leave_balance} Hari
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Hak cuti tahun berjalan
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Take-Home Pay Terakhir
                        </CardTitle>
                        <DollarSign className="h-4 w-4 text-emerald-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {formatRupiah(metrics.summary.latest_take_home_pay)}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Gaji bersih setelah potongan PPh 21 & BPJS
                        </p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader className="flex flex-row items-center justify-between pb-2">
                        <CardTitle className="text-sm font-medium">
                            Sisa Kasbon / Pinjaman
                        </CardTitle>
                        <Receipt className="h-4 w-4 text-amber-500" />
                    </CardHeader>
                    <CardContent>
                        <div className="text-2xl font-bold">
                            {formatRupiah(metrics.summary.active_loan_balance)}
                        </div>
                        <p className="text-xs text-muted-foreground">
                            Saldo angsuran belum lunas
                        </p>
                    </CardContent>
                </Card>
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Ringkasan Aktivitas Bulanan</CardTitle>
                        <CardDescription>
                            Akumulasi kehadiran, lembur, dan cuti bulan berjalan
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ChartContainer
                            config={chartConfig}
                            className="h-[250px] w-full"
                        >
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={metrics.monthly_activity}>
                                    <CartesianGrid
                                        strokeDasharray="3 3"
                                        vertical={false}
                                    />
                                    <XAxis
                                        dataKey="name"
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <YAxis
                                        stroke="#888888"
                                        fontSize={12}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <ChartTooltip
                                        content={<ChartTooltipContent />}
                                    />
                                    <Bar
                                        dataKey="hari"
                                        fill="var(--color-hari)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </ChartContainer>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Rincian Slip Gaji Terakhir</CardTitle>
                        <CardDescription>
                            Komponen penerimaan dan potongan gaji
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ChartContainer
                            config={chartConfig}
                            className="h-[250px] w-full"
                        >
                            <ResponsiveContainer width="100%" height="100%">
                                <BarChart data={metrics.payslip_breakdown}>
                                    <CartesianGrid
                                        strokeDasharray="3 3"
                                        vertical={false}
                                    />
                                    <XAxis
                                        dataKey="name"
                                        stroke="#888888"
                                        fontSize={11}
                                        tickLine={false}
                                        axisLine={false}
                                    />
                                    <YAxis
                                        stroke="#888888"
                                        fontSize={11}
                                        tickLine={false}
                                        axisLine={false}
                                        tickFormatter={(val) =>
                                            `${(val / 1000000).toFixed(1)}M`
                                        }
                                    />
                                    <ChartTooltip
                                        content={<ChartTooltipContent />}
                                    />
                                    <Bar
                                        dataKey="amount"
                                        fill="var(--color-amount)"
                                        radius={[4, 4, 0, 0]}
                                    />
                                </BarChart>
                            </ResponsiveContainer>
                        </ChartContainer>
                    </CardContent>
                </Card>
            </div>

            <div className="grid gap-6 md:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Riwayat Pengajuan Terakhir</CardTitle>
                        <CardDescription>
                            Status permohonan cuti, lembur, atau reimbursement
                            Anda
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-3">
                            {metrics.recent_requests.length === 0 ? (
                                <p className="text-sm text-muted-foreground">
                                    Belum ada pengajuan mutakhir.
                                </p>
                            ) : (
                                metrics.recent_requests.map((req) => (
                                    <div
                                        key={req.id}
                                        className="flex items-center justify-between border-b pb-2 last:border-b-0"
                                    >
                                        <div>
                                            <p className="text-sm font-semibold">
                                                {req.type}
                                            </p>
                                            <p className="text-xs text-muted-foreground">
                                                {req.date}
                                            </p>
                                        </div>
                                        <Badge
                                            variant={
                                                req.status === 'APPROVED'
                                                    ? 'default'
                                                    : req.status === 'PENDING'
                                                      ? 'secondary'
                                                      : 'destructive'
                                            }
                                            className="text-xs"
                                        >
                                            {req.status}
                                        </Badge>
                                    </div>
                                ))
                            )}
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Aset Perusahaan yang Dipinjam</CardTitle>
                        <CardDescription>
                            Inventaris dan perangkat kerja terdaftar atas nama
                            Anda
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-3">
                            {metrics.assigned_assets.length === 0 ? (
                                <p className="text-sm text-muted-foreground">
                                    Tidak ada aset terdaftar.
                                </p>
                            ) : (
                                metrics.assigned_assets.map((asset) => (
                                    <div
                                        key={asset.id}
                                        className="flex items-center justify-between border-b pb-2 last:border-b-0"
                                    >
                                        <div>
                                            <p className="text-sm font-semibold">
                                                {asset.name}
                                            </p>
                                            <p className="text-xs text-muted-foreground">
                                                SN: {asset.serial}
                                            </p>
                                        </div>
                                        <Badge
                                            variant="outline"
                                            className="text-xs"
                                        >
                                            {asset.assigned_date}
                                        </Badge>
                                    </div>
                                ))
                            )}
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}
