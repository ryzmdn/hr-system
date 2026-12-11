import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { login } from '@/routes';

export default function Register() {
    return (
        <div className="flex flex-col items-center justify-center gap-4 text-center">
            <Head title="Registrasi Ditutup" />
            <h1 className="text-xl font-bold">Pendaftaran Akun Internal</h1>
            <p className="text-sm text-muted-foreground">
                Pendaftaran mandiri telah dinonaktifkan. Akun karyawan hanya
                dapat didaftarkan oleh Administrator melalui portal dashboard
                perusahaan.
            </p>
            <Button asChild className="mt-2">
                <Link href={login()}>Kembali ke Halaman Login</Link>
            </Button>
        </div>
    );
}

Register.layout = {
    title: 'Pendaftaran Akun Perusahaan',
    description:
        'Pendaftaran akun internal hanya dapat dilakukan oleh Administrator melalui dashboard.',
};
