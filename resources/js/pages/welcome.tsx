import { Head, Link, usePage } from '@inertiajs/react';
import {
    ArrowRight,
    Briefcase,
    CalendarCheck2,
    Clock,
    CreditCard,
    FileCheck2,
    Lock,
    ShieldCheck,
    TrendingUp,
    UserCheck,
    Users,
} from 'lucide-react';
import AppLogoIcon from '@/components/app-logo-icon';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { dashboard, login } from '@/routes';

const modules = [
    {
        icon: Clock,
        title: 'Presensi & Shift',
        description:
            'Clock-in harian dan cek jadwal shift langsung dari mana saja.',
    },
    {
        icon: CalendarCheck2,
        title: 'Cuti & Lembur',
        description:
            'Ajukan cuti atau lembur dalam hitungan detik, kuota otomatis terhitung.',
    },
    {
        icon: CreditCard,
        title: 'Payroll & Slip Gaji',
        description:
            'Rincian gaji dan potongan transparan. Unduh slip kapan saja.',
    },
    {
        icon: FileCheck2,
        title: 'Approval Instan',
        description:
            'Setujui pengajuan tim tanpa ribet—semua tertata di satu inbox.',
    },
    {
        icon: TrendingUp,
        title: 'Evaluasi Kinerja',
        description:
            'Pantau target KPI dan perkembangan kinerja secara berkala.',
    },
    {
        icon: Briefcase,
        title: 'Aset & Klaim',
        description:
            'Cek inventaris, ajukan pinjaman, dan klaim reimbursement lebih mudah.',
    },
];

const steps = [
    {
        icon: UserCheck,
        step: '01',
        title: 'Akun Disiapkan HR',
        description:
            'Tak perlu daftar mandiri—akun dibuatkan langsung oleh Admin atau HR.',
    },
    {
        icon: Lock,
        step: '02',
        title: 'Login Fleksibel',
        description:
            'Masuk pakai email kantor, NIK, atau nomor HP yang terdaftar.',
    },
    {
        icon: ShieldCheck,
        step: '03',
        title: 'Langsung Pakai',
        description:
            'Tampilan dashboard otomatis menyesuaikan peran dan kebutuhan Anda.',
    },
];

export default function Welcome() {
    const { auth, name } = usePage<{
        auth: { user: { name: string } | null };
        name?: string;
    }>().props;

    const appName = name || 'HRIS Enterprise';

    return (
        <>
            <Head title="Beranda" />
            <div className="flex min-h-screen flex-col bg-background text-foreground">
                <header className="sticky top-0 z-30 border-b bg-background/80 backdrop-blur-sm">
                    <div className="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
                        <Link
                            href="/"
                            className="flex items-center gap-2.5 font-semibold tracking-tight"
                        >
                            <div className="flex size-8 items-center justify-center rounded-md bg-primary text-primary-foreground">
                                <AppLogoIcon className="size-4 fill-current" />
                            </div>
                            <span className="text-sm sm:text-base">
                                {appName}
                            </span>
                        </Link>

                        <nav className="flex items-center gap-3">
                            {auth.user ? (
                                <Button asChild size="sm">
                                    <Link href={dashboard()}>
                                        Buka Dashboard
                                        <ArrowRight className="ml-1.5 size-4" />
                                    </Link>
                                </Button>
                            ) : (
                                <Button asChild size="sm">
                                    <Link href={login()}>
                                        Masuk
                                        <ArrowRight className="ml-1.5 size-4" />
                                    </Link>
                                </Button>
                            )}
                        </nav>
                    </div>
                </header>

                <main className="flex-1">
                    <section className="mx-auto max-w-6xl px-6 py-20 md:py-28">
                        <div className="mx-auto flex max-w-2xl flex-col items-center text-center">
                            <Badge
                                variant="secondary"
                                className="mb-5 font-normal"
                            >
                                <Users className="mr-1.5 size-3.5" />
                                Portal HR Internal
                            </Badge>

                            <h1 className="text-3xl font-semibold tracking-tight sm:text-4xl md:text-5xl">
                                Semua urusan HR, beres di satu tempat.
                            </h1>

                            <p className="mt-5 max-w-xl text-base leading-relaxed text-muted-foreground sm:text-lg">
                                Absensi, cuti, slip gaji, hingga
                                persetujuan—lebih cepat dan rapi untuk seluruh
                                tim.
                            </p>

                            <div className="mt-8 flex flex-wrap items-center justify-center gap-3">
                                {auth.user ? (
                                    <Button asChild size="lg">
                                        <Link href={dashboard()}>
                                            Buka Dashboard
                                            <ArrowRight className="ml-2 size-4" />
                                        </Link>
                                    </Button>
                                ) : (
                                    <Button asChild size="lg">
                                        <Link href={login()}>
                                            Masuk Sekarang
                                            <ArrowRight className="ml-2 size-4" />
                                        </Link>
                                    </Button>
                                )}
                            </div>

                            {!auth.user && (
                                <p className="mt-4 text-xs text-muted-foreground">
                                    Khusus karyawan terdaftar. Belum punya
                                    akses? Hubungi tim HR.
                                </p>
                            )}
                        </div>
                    </section>

                    <section className="border-t bg-muted/30 py-16 md:py-20">
                        <div className="mx-auto max-w-6xl px-6">
                            <div className="mb-10 max-w-xl">
                                <h2 className="text-xl font-semibold tracking-tight sm:text-2xl">
                                    Satu platform untuk kerja lebih fokus
                                </h2>
                                <p className="mt-1.5 text-sm text-muted-foreground">
                                    Semua kebutuhan administrasi karyawan,
                                    dibuat ringkas.
                                </p>
                            </div>

                            <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                {modules.map((item) => {
                                    const Icon = item.icon;
                                    return (
                                        <Card
                                            key={item.title}
                                            className="border bg-card shadow-none transition-colors hover:border-foreground/20"
                                        >
                                            <CardHeader className="space-y-2.5">
                                                <div className="flex size-9 items-center justify-center rounded-md border bg-muted/50 text-foreground">
                                                    <Icon className="size-4" />
                                                </div>
                                                <CardTitle className="text-base font-medium">
                                                    {item.title}
                                                </CardTitle>
                                                <CardDescription className="text-sm leading-relaxed">
                                                    {item.description}
                                                </CardDescription>
                                            </CardHeader>
                                        </Card>
                                    );
                                })}
                            </div>
                        </div>
                    </section>

                    <section className="border-t py-16 md:py-20">
                        <div className="mx-auto max-w-6xl px-6">
                            <div className="mb-10 max-w-xl">
                                <h2 className="text-xl font-semibold tracking-tight sm:text-2xl">
                                    Mulai dalam hitungan menit
                                </h2>
                                <p className="mt-1.5 text-sm text-muted-foreground">
                                    Akses aman dan langsung terhubung dengan
                                    data karyawan Anda.
                                </p>
                            </div>

                            <div className="grid gap-6 md:grid-cols-3">
                                {steps.map((item) => {
                                    const Icon = item.icon;
                                    return (
                                        <div
                                            key={item.step}
                                            className="flex flex-col gap-3 rounded-lg border bg-card p-6"
                                        >
                                            <div className="flex items-center justify-between">
                                                <div className="flex size-9 items-center justify-center rounded-md bg-muted text-foreground">
                                                    <Icon className="size-4" />
                                                </div>
                                                <span className="text-xs font-medium text-muted-foreground">
                                                    {item.step}
                                                </span>
                                            </div>
                                            <h3 className="text-base font-medium">
                                                {item.title}
                                            </h3>
                                            <p className="text-sm leading-relaxed text-muted-foreground">
                                                {item.description}
                                            </p>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </section>
                </main>

                <footer className="border-t py-6">
                    <div className="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-6 text-xs text-muted-foreground sm:flex-row">
                        <span>
                            &copy; {new Date().getFullYear()} {appName}
                        </span>
                        <span>Human Resource Information System</span>
                    </div>
                </footer>
            </div>
        </>
    );
}
