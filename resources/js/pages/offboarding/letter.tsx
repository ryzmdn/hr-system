import { Head, Link } from '@inertiajs/react';
import {
    ArrowLeft,
    Building2,
    CheckCircle2,
    FileCheck2,
    Printer,
    QrCode,
    ShieldCheck,
} from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { ExperienceLetterItem } from '@/types/hris';

interface Props {
    letter: ExperienceLetterItem;
}

export default function ExperienceLetterPage({ letter }: Props) {
    const formatDate = (dateStr: string) => {
        return new Date(dateStr).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });
    };

    return (
        <div className="flex min-h-screen flex-col items-center bg-neutral-100 p-4 sm:p-8 dark:bg-neutral-900 print:bg-white print:p-0">
            <Head title={`Surat Pengalaman Kerja - ${letter.employee?.name}`} />

            <div className="mb-6 flex w-full max-w-4xl items-center justify-between print:hidden">
                <Button
                    variant="outline"
                    size="sm"
                    onClick={() => window.history.back()}
                >
                    <ArrowLeft className="mr-2 h-4 w-4" />
                    Kembali
                </Button>
                <div className="flex items-center gap-2">
                    <Button size="sm" onClick={() => window.print()}>
                        <Printer className="mr-2 h-4 w-4" />
                        Cetak / Simpan PDF
                    </Button>
                </div>
            </div>

            <div className="w-full max-w-4xl rounded-2xl border bg-white p-12 text-neutral-900 shadow-md print:rounded-none print:border-none print:p-0 print:shadow-none">
                <div className="border-b-2 border-neutral-800 pb-6 text-center">
                    <h2 className="text-xl font-bold tracking-widest text-neutral-800 uppercase">
                        PT ENTERPRISE PRIMA INDONESIA
                    </h2>
                    <p className="mt-1 text-xs text-neutral-500">
                        Gedung Menara Mandiri, Jl. Jend. Sudirman Kav. 54-55,
                        Jakarta Selatan 12190
                    </p>
                    <p className="text-xs text-neutral-400">
                        Telepon: (021) 5299-8800 • Email: hr@enterprise.id •
                        Website: https://enterprise.id
                    </p>
                </div>

                <div className="my-8 space-y-1 text-center">
                    <h1 className="text-xl font-bold tracking-wider uppercase underline">
                        SURAT PENGALAMAN KERJA
                    </h1>
                    <p className="font-serif text-sm text-neutral-600 italic">
                        Certificate of Employment
                    </p>
                    <p className="pt-1 font-mono text-xs font-medium text-neutral-500">
                        Nomor: {letter.letter_number}
                    </p>
                </div>

                <div className="my-8 space-y-6 text-sm leading-relaxed text-neutral-800">
                    <p>
                        Yang bertanda tangan di bawah ini, Manajemen Human
                        Resources PT Enterprise Prima Indonesia, dengan ini
                        menerangkan dengan sebenarnya bahwa:
                    </p>

                    <div className="space-y-2 border-l-2 border-neutral-300 pl-6">
                        <div className="grid grid-cols-3 gap-2">
                            <span className="font-medium text-neutral-600">
                                Nama Lengkap
                            </span>
                            <span className="col-span-2 font-bold text-neutral-900">
                                : {letter.employee?.name}
                            </span>
                        </div>
                        <div className="grid grid-cols-3 gap-2">
                            <span className="font-medium text-neutral-600">
                                Nomor Induk Karyawan
                            </span>
                            <span className="col-span-2 font-mono font-semibold">
                                : {letter.employee?.nik}
                            </span>
                        </div>
                        <div className="grid grid-cols-3 gap-2">
                            <span className="font-medium text-neutral-600">
                                Jabatan Terakhir
                            </span>
                            <span className="col-span-2 font-semibold">
                                : {letter.last_position}
                            </span>
                        </div>
                        <div className="grid grid-cols-3 gap-2">
                            <span className="font-medium text-neutral-600">
                                Departemen / Divisi
                            </span>
                            <span className="col-span-2 font-semibold">
                                : {letter.last_department}
                            </span>
                        </div>
                    </div>

                    <p>
                        Benar telah bekerja pada perusahaan kami terhitung sejak
                        tanggal{' '}
                        <span className="font-semibold">
                            {formatDate(letter.start_date)}
                        </span>{' '}
                        sampai dengan tanggal{' '}
                        <span className="font-semibold">
                            {formatDate(letter.end_date)}
                        </span>
                        .
                    </p>

                    <p>
                        Selama masa pengabdian dan hubungan kerja di perusahaan
                        kami, yang bersangkutan telah menunjukkan dedikasi,
                        loyalitas, integritas, serta etos kerja yang sangat baik
                        bagi kemajuan perusahaan.
                    </p>

                    <p>
                        Kami menyampaikan penghargaan dan terima kasih yang
                        setinggi-tingginya atas seluruh kontribusi dan kerja
                        sama yang telah diberikan, serta mendoakan semoga sukses
                        dalam perjalanan karir dan masa depan selanjutnya.
                    </p>
                </div>

                <div className="mt-16 grid grid-cols-2 items-end gap-8 pt-8">
                    <div className="space-y-3">
                        <div className="inline-flex items-center gap-2 rounded-lg border bg-neutral-50 p-3 text-xs">
                            <QrCode className="h-10 w-10 shrink-0 text-neutral-800" />
                            <div>
                                <span className="block text-[11px] font-semibold text-neutral-900">
                                    Verifikasi Keaslian Dokumen
                                </span>
                                <span className="block max-w-xs font-mono text-[10px] break-all text-neutral-500">
                                    Token:{' '}
                                    {letter.verification_token.substring(0, 24)}
                                    ...
                                </span>
                                <span className="mt-0.5 block text-[9px] font-semibold text-emerald-600">
                                    ✓ Dokumen Resmi Terdaftar di HRIS
                                </span>
                            </div>
                        </div>
                    </div>

                    <div className="space-y-1 text-right text-sm">
                        <p className="text-xs text-neutral-600">
                            Jakarta, {formatDate(letter.issued_date)}
                        </p>
                        <p className="text-xs font-semibold text-neutral-800">
                            PT ENTERPRISE PRIMA INDONESIA
                        </p>
                        <div className="flex h-20 items-center justify-end pr-8">
                            <div className="font-serif text-xs text-neutral-400 italic">
                                [Digital Signature Valid]
                            </div>
                        </div>
                        <p className="font-bold text-neutral-900 underline">
                            HERDIAN SANTOSO, S.Psi., M.M.
                        </p>
                        <p className="text-xs text-neutral-500">
                            Head of People & Culture
                        </p>
                    </div>
                </div>
            </div>
        </div>
    );
}
