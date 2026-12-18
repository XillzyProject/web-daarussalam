<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pendaftaran - RA Daarussalam</title>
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
                <h1 class="text-xl font-bold tracking-tight text-brand-primary sm:text-2xl">Cek Status Pendaftaran</h1>
                <p class="mt-1 text-sm text-text-muted">Masukkan data pendaftar untuk melihat status terkini.</p>
            </div>

            <div class="p-6 sm:p-8">
                @if (session('error'))
                    <div class="mb-5 rounded-lg border border-[#F5C2C0] bg-[#FEECEB] p-4 text-sm text-status-error">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('public.cek-status.store') }}" id="statusForm" class="grid gap-5">
                    @csrf

                    <div>
                        <label for="nik_anak" class="block text-sm font-medium">NIK Anak <span class="text-status-error" aria-hidden="true">*</span></label>
                        <input type="text" name="nik_anak" id="nik_anak" required maxlength="16" inputmode="numeric" placeholder="16 digit angka" autocomplete="off" value="{{ old('nik_anak') }}" class="mt-1.5 block min-h-[44px] w-full rounded-md border border-border-control bg-white px-3 py-2 font-mono text-base focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/25">
                        <p class="mt-1 text-xs text-text-muted">Nomor Induk Kependudukan 16 digit</p>
                    </div>

                    <div>
                        <label for="no_hp_wa_last4" class="block text-sm font-medium">4 Digit Terakhir No. HP <span class="text-status-error" aria-hidden="true">*</span></label>
                        <input type="text" name="no_hp_wa_last4" id="no_hp_wa_last4" required maxlength="4" minlength="4" inputmode="numeric" placeholder="Contoh: 7890" autocomplete="off" value="{{ old('no_hp_wa_last4') }}" class="mt-1.5 block min-h-[44px] w-full rounded-md border border-border-control bg-white px-3 py-2 font-mono text-base focus:border-brand-primary focus:outline-none focus:ring-2 focus:ring-brand-primary/25">
                        <p class="mt-1 text-xs text-text-muted">4 digit terakhir nomor HP/WA yang terdaftar</p>
                    </div>

                    <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-md bg-brand-primary px-6 py-2 font-semibold text-white hover:bg-brand-hover">Cek Status</button>
                </form>

                @if (isset($data) && $data['success'])
                    @php
                        $statusKey = $data['data']['status_pendaftaran'];
                        $statusBadge = [
                            'menunggu_verifikasi' => 'bg-[#FDF4E3] text-[#7D5000]',
                            'terverifikasi' => 'bg-[#EAF2FA] text-[#1E4B7A]',
                            'diterima' => 'bg-[#EAF6EE] text-[#1F6A3F]',
                            'ditolak' => 'bg-[#FEECEB] text-[#B42318]',
                        ][$statusKey] ?? 'bg-brand-tint text-brand-primary';
                    @endphp

                    <div class="mt-8 rounded-lg border border-border-default bg-surface-canvas p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-border-default pb-4">
                            <h3 class="text-lg font-semibold text-brand-primary">Hasil Pencarian</h3>
                            <span class="rounded-md border border-accent-rose bg-brand-tint px-3 py-1.5 font-mono text-sm font-semibold text-brand-primary">{{ $data['data']['no_pendaftaran'] }}</span>
                        </div>

                        <dl class="mt-2 divide-y divide-border-default text-sm">
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-text-muted">No. Pendaftaran</dt>
                                <dd class="text-right font-semibold"><span class="font-mono">{{ $data['data']['no_pendaftaran'] }}</span></dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-text-muted">Nama Lengkap</dt>
                                <dd class="text-right font-semibold">{{ $data['data']['nama_lengkap'] }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-text-muted">NIK Anak</dt>
                                <dd class="text-right font-semibold"><span class="font-mono">{{ $data['data']['nik_anak'] }}</span></dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-text-muted">Kelas</dt>
                                <dd class="text-right font-semibold">{{ $data['data']['kelompok_belajar'] }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-text-muted">Tahun Ajaran</dt>
                                <dd class="text-right font-semibold">{{ $data['data']['tahun_ajaran'] }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-text-muted">Gelombang</dt>
                                <dd class="text-right font-semibold">{{ $data['data']['gelombang'] }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-text-muted">Status Pendaftaran</dt>
                                <dd class="text-right">
                                    <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $statusBadge }}">
                                        {{ ucfirst(str_replace('_', ' ', $data['data']['status_pendaftaran'])) }}
                                    </span>
                                </dd>
                            </div>
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-text-muted">Status Berkas</dt>
                                <dd class="text-right font-semibold">{{ ucfirst(str_replace('_', ' ', $data['data']['status_berkas'])) }}</dd>
                            </div>

                            @if (isset($data['data']['orang_tua']))
                                <div class="pt-4">
                                    <h4 class="text-base font-semibold text-brand-primary">Informasi Orang Tua</h4>
                                </div>
                                <div class="flex justify-between gap-4 py-3">
                                    <dt class="text-text-muted">Nama Ayah</dt>
                                    <dd class="text-right font-semibold">{{ $data['data']['orang_tua']['nama_ayah'] }}</dd>
                                </div>
                                <div class="flex justify-between gap-4 py-3">
                                    <dt class="text-text-muted">Nama Ibu</dt>
                                    <dd class="text-right font-semibold">{{ $data['data']['orang_tua']['nama_ibu'] }}</dd>
                                </div>
                                <div class="flex justify-between gap-4 py-3">
                                    <dt class="text-text-muted">No. HP/WA</dt>
                                    <dd class="text-right font-semibold"><span class="font-mono">{{ $data['data']['orang_tua']['no_hp_wa'] }}</span></dd>
                                </div>
                                <div class="flex justify-between gap-4 py-3">
                                    <dt class="text-text-muted">Alamat</dt>
                                    <dd class="text-right font-semibold">{{ $data['data']['orang_tua']['alamat'] }}</dd>
                                </div>
                            @endif

                            @if (isset($data['data']['pembayaran']))
                                <div class="pt-4">
                                    <h4 class="text-base font-semibold text-brand-primary">Informasi Pembayaran</h4>
                                </div>
                                <div class="flex justify-between gap-4 py-3">
                                    <dt class="text-text-muted">Status</dt>
                                    <dd class="text-right font-semibold">{{ ucfirst($data['data']['pembayaran']['status']) }}</dd>
                                </div>
                                <div class="flex justify-between gap-4 py-3">
                                    <dt class="text-text-muted">Nominal</dt>
                                    <dd class="text-right font-semibold">Rp {{ number_format($data['data']['pembayaran']['nominal'], 0, ',', '.') }}</dd>
                                </div>
                            @endif
                        </dl>

                        <p class="mt-5 text-sm">
                            <a href="{{ route('public.cek-status.token', ['no' => $data['data']['no_pendaftaran']]) }}" class="inline-flex min-h-[44px] items-center font-semibold text-brand-primary underline-offset-4 hover:underline">
                                Lihat detail lengkap →
                            </a>
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <p class="mt-5 text-center text-sm">
            <a href="/" class="inline-flex min-h-[44px] items-center text-brand-primary underline-offset-4 hover:underline">← Kembali ke Beranda</a>
        </p>
    </div>
</body>
</html>
