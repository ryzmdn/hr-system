import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';

export default function VerifyEmail() {
    return (
        <div className="flex flex-col items-center justify-center gap-4 text-center">
            <Head title="Verifikasi Email" />
            <h1 className="text-xl font-bold">
                Verifikasi Email Tidak Diperlukan
            </h1>
            <p className="text-sm text-muted-foreground">
                Sistem tidak lagi mewajibkan verifikasi email. Anda dapat
                langsung mengakses seluruh fitur dashboard yang diizinkan untuk
                peran Anda.
            </p>
            <Button asChild className="mt-2">
                <Link href={dashboard()}>Menuju Dashboard</Link>
            </Button>
        </div>
    );
}

VerifyEmail.layout = {
    title: 'Verifikasi Email',
    description:
        'Verifikasi email tidak diperlukan untuk mengakses sistem perusahaan.',
};
