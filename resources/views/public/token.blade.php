<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran {{ $no_pendaftaran }} - RA Daarussalam</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="mx-auto max-w-3xl px-4 py-6 sm:py-10">
        <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('public.home') }}" class="flex min-h-[44px] items-center gap-3">
                <img src="/assets/images/logo-ra-daarussalam.png" alt="Logo RA Daarussalam" class="h-9 w-9 rounded-md bg-white object-contain p-1 ring-1 ring-border-default">
                <span class="font-semibold text-brand-primary">RA Daarussalam</span>
            </a>
            <a href="{{ route('public.home') }}" class="inline-flex min-h-[44px] items-center text-sm font-medium text-text-muted hover:text-brand-primary">&larr; Beranda</a>
        </header>

        <div class="overflow-hidden rounded-xl border border-border-default bg-surface-card shadow-sm">
            <div class="border-b border-border-default bg-brand-tint px-6 py-5">
                <h1 class="text-xl font-bold tracking-tight text-brand-primary sm:text-2xl">Detail Pendaftaran</h1>
                <p class="mt-1 text-sm text-text-muted">Data lengkap pendaftar dan pembayaran.</p>
            </div>

            <div class="p-6 sm:p-8">
                @if (session('error'))
                    <div class="mb-5 rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">{{ session('error') }}</div>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-default pb-4">
                    <h3 class="text-lg font-semibold text-brand-primary">Data Pendaftaran</h3>
                    <span class="rounded-md border border-accent-rose bg-brand-tint px-3 py-1.5 font-mono text-sm font-semibold text-brand-primary">{{ $no_pendaftaran }}</span>
                </div>

                <dl class="mt-1 divide-y divide-border-default text-sm">
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">No. Pendaftaran</dt><dd class="min-w-0 break-words text-right font-semibold"><span class="font-mono">{{ $no_pendaftaran }}</span></dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Nama Lengkap</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $nama_lengkap }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Nama Panggilan</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $nama_panggilan }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">NIK Anak</dt><dd class="min-w-0 break-words text-right font-semibold"><span class="font-mono">{{ $nik_anak }}</span></dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">No. Akta Lahir</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $no_akta_lahir }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Tempat Lahir</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $tempat_lahir }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Tanggal Lahir</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $tanggal_lahir }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Jenis Kelamin</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $jenis_kelamin }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Anak Ke</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $anak_ke }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Jumlah Saudara</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $jumlah_saudara }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Alamat</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $alamat_lengkap }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Ukuran Seragam</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $ukuran_seragam }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Kelas</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $kelompok_belajar }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Tahun Ajaran</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $tahun_ajaran }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Gelombang</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $gelombang }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Status Pendaftaran</dt><dd class="min-w-0 break-words text-right font-semibold">{{ ucfirst(str_replace('_', ' ', $status_pendaftaran)) }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Status Berkas</dt><dd class="min-w-0 break-words text-right font-semibold">{{ ucfirst(str_replace('_', ' ', $status_berkas)) }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Jalur Daftar</dt><dd class="min-w-0 break-words text-right font-semibold">{{ ucfirst($jalur_daftar) }}</dd></div>
                </dl>

                <h3 class="mt-6 border-b border-border-default pb-2 text-lg font-semibold text-brand-primary">Data Orang Tua</h3>
                <dl class="divide-y divide-border-default text-sm">
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">No. KK</dt><dd class="min-w-0 break-words text-right font-semibold"><span class="font-mono">{{ $orang_tua['no_kk'] }}</span></dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Nama Ayah</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $orang_tua['nama_ayah'] }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">NIK Ayah</dt><dd class="min-w-0 break-words text-right font-semibold"><span class="font-mono">{{ $orang_tua['nik_ayah'] }}</span></dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Pekerjaan Ayah</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $orang_tua['pekerjaan_ayah'] }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Penghasilan Ayah</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $orang_tua['penghasilan_ayah'] }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Nama Ibu</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $orang_tua['nama_ibu'] }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">NIK Ibu</dt><dd class="min-w-0 break-words text-right font-semibold"><span class="font-mono">{{ $orang_tua['nik_ibu'] }}</span></dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Pekerjaan Ibu</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $orang_tua['pekerjaan_ibu'] }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Penghasilan Ibu</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $orang_tua['penghasilan_ibu'] }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">No. HP/WA</dt><dd class="min-w-0 break-words text-right font-semibold"><span class="font-mono">{{ $orang_tua['no_hp_wa'] }}</span></dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Alamat Orang Tua</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $orang_tua['alamat_ortu'] }}</dd></div>
                </dl>

                <h3 class="mt-6 border-b border-border-default pb-2 text-lg font-semibold text-brand-primary">Pembayaran</h3>
                <dl class="divide-y divide-border-default text-sm">
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Status</dt><dd class="min-w-0 break-words text-right font-semibold">{{ ucfirst($pembayaran['status']) }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Nominal</dt><dd class="min-w-0 break-words text-right font-semibold">Rp {{ number_format($pembayaran['nominal'], 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-text-muted">Tanggal Bayar</dt><dd class="min-w-0 break-words text-right font-semibold">{{ $pembayaran['tanggal_bayar'] ?? '-' }}</dd></div>
                </dl>
            </div>
        </div>

        <p class="mt-5 text-center text-sm">
            <a href="/" class="inline-flex min-h-[44px] items-center text-brand-primary underline-offset-4 hover:underline">← Kembali ke Beranda</a>
        </p>
    </div>
</body>
</html>
