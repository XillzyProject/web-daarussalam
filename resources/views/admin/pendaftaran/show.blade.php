@extends('admin.layouts.app')

@section('title', 'Rincian Pendaftar - ' . $pendaftaran->nama_lengkap)

@section('content')
@php
    $isAdmin = auth()->user()->isAdmin();

    $statusMap = [
        'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-status-warning-bg text-status-warning', 'dot' => 'bg-status-warning'],
        'terverifikasi' => ['label' => 'Terverifikasi', 'class' => 'bg-status-info-bg text-status-info', 'dot' => 'bg-status-info'],
        'diterima' => ['label' => 'Diterima', 'class' => 'bg-status-success-bg text-status-success', 'dot' => 'bg-status-success'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-status-error-bg text-status-error', 'dot' => 'bg-status-error'],
    ];
    $status = $statusMap[$pendaftaran->status_pendaftaran] ?? ['label' => ucfirst(str_replace('_', ' ', $pendaftaran->status_pendaftaran)), 'class' => 'bg-brand-tint text-brand-primary', 'dot' => 'bg-brand-primary'];

    $berkasMap = [
        'belum_dicek' => ['label' => 'Belum Dicek', 'class' => 'bg-brand-tint text-brand-primary'],
        'kurang_berkas' => ['label' => 'Kurang Berkas / Susulan', 'class' => 'bg-status-warning-bg text-status-warning'],
        'lengkap' => ['label' => 'Lengkap', 'class' => 'bg-status-success-bg text-status-success'],
    ];
    $berkas = $berkasMap[$pendaftaran->status_berkas] ?? ['label' => ucfirst(str_replace('_', ' ', $pendaftaran->status_berkas)), 'class' => 'bg-brand-tint text-brand-primary'];

    $kelasPilihan = in_array($pendaftaran->kelompok_belajar, ['A', 'B'], true) ? 'Kelompok '.$pendaftaran->kelompok_belajar : $pendaftaran->kelompok_belajar;
    $tanggal = fn ($nilai, string $format = 'j F Y') => $nilai ? \Illuminate\Support\Carbon::parse($nilai)->locale('id')->translatedFormat($format) : '-';

    $tombolGaris = 'inline-flex min-h-[44px] items-center justify-center gap-2 rounded-md border border-border-control bg-surface-card px-4 py-2 text-sm font-medium text-text-primary transition-colors hover:bg-brand-tint focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2';
    $pdfUrl = route('admin.tahun-ajaran.pendaftaran.pdf', [$pendaftaran->tahun_ajaran_id, $pendaftaran->no_pendaftaran]);

    $tahapanBayar = [
        'pembayaran_1' => ['tahap' => 1, 'judul' => 'Tahap 1'],
        'cicilan_2' => ['tahap' => 2, 'judul' => 'Tahap 2'],
        'pelunasan' => ['tahap' => 3, 'judul' => 'Tahap 3'],
    ];
    $tercatat = $pendaftaran->pembayaran->keyBy('kategori_pembayaran');
    $totalBiaya = (int) (optional($pendaftaran->tahunAjaran)->total_biaya ?? 0);

    $cekStatus = $pendaftaran->status_berkas === 'lengkap'
        ? ['ok', 'ok', 'ok']
        : ($pendaftaran->status_berkas === 'kurang_berkas' ? ['ok', 'ok', 'pending'] : ['pending', 'pending', 'pending']);
@endphp

<div class="flex flex-col gap-6 lg:gap-8">

    {{-- Tajuk identitas pendaftar + aksi dokumen --}}
    <header class="flex flex-wrap items-start justify-between gap-4 rounded-lg border border-border-default bg-surface-card p-5 lg:p-6">
        <div class="flex min-w-0 flex-col gap-2">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center rounded-md border border-accent-rose bg-brand-tint px-3 py-1 font-mono text-xs font-semibold tabular-nums text-brand-primary">{{ $pendaftaran->no_pendaftaran }}</span>
                <span class="inline-flex items-center rounded-full border border-border-default bg-surface-canvas px-3 py-1 text-xs font-semibold text-text-primary">Jalur {{ ucfirst($pendaftaran->jalur_daftar) }}</span>
                <span role="status" class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $status['class'] }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $status['dot'] }}" aria-hidden="true"></span>
                    <span>{{ $status['label'] }}</span>
                </span>
                @unless ($isAdmin)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-accent-rose bg-brand-tint px-3.5 py-1.5 text-xs font-semibold text-brand-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3 5 5.5v5.8c0 4 2.9 7.6 7 8.7 4.1-1.1 7-4.7 7-8.7V5.5L12 3Z" />
                            <path d="m8.7 11.8 2.3 2.3 4.3-4.6" />
                        </svg>
                        <span>Akses Pimpinan</span>
                    </span>
                @endunless
            </div>
            <h1 class="text-2xl font-bold leading-tight tracking-tight text-text-primary">{{ $pendaftaran->nama_lengkap }}</h1>
            <p class="text-sm tabular-nums text-text-muted">
                TA {{ optional($pendaftaran->tahunAjaran)->nama_tahun ?? '-' }} &middot; {{ optional($pendaftaran->gelombang)->nama_gelombang ?? '-' }} &middot; Pilihan awal: <strong class="font-semibold text-text-primary">{{ $kelasPilihan }}</strong>
            </p>
        </div>

        <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto lg:justify-end">
            @if ($isAdmin)
                <a href="{{ route('admin.pendaftaran.edit', $pendaftaran->no_pendaftaran) }}" class="{{ $tombolGaris }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="text-brand-primary" aria-hidden="true">
                        <path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3z" />
                        <path d="m13.5 7.5 3 3" />
                    </svg>
                    <span>Edit Biodata</span>
                </a>
            @endif
            <a href="{{ $pdfUrl }}" class="{{ $tombolGaris }} border-brand-primary font-semibold text-brand-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="text-brand-primary" aria-hidden="true">
                    <path d="M7 8V3.5h10V8M7 17h10v3.5H7zM5 8h14a2 2 0 0 1 2 2v4.5a2 2 0 0 1-2 2h-1.5V13h-11v3.5H5a2 2 0 0 1-2-2V10a2 2 0 0 1 2-2z" />
                </svg>
                <span>Cetak Formulir PDF (1 Hal. A4)</span>
            </a>
            <a href="{{ route('admin.pendaftaran.index') }}" class="{{ $tombolGaris }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 6l-6 6 6 6M8.5 12H20" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>
    </header>

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12 lg:gap-8">

        {{-- KOLOM KIRI --}}
        <div class="{{ $isAdmin ? 'lg:col-span-7' : 'lg:col-span-8' }} flex flex-col gap-6">

            {{-- Biodata anak & orang tua (garis pemisah tipis) --}}
            <section aria-labelledby="heading-biodata" class="flex flex-col gap-6 rounded-lg border border-border-default bg-surface-card p-5 lg:p-6">
                <h2 id="heading-biodata" class="border-b border-border-default pb-4 text-lg font-semibold text-text-primary">Biodata Anak &amp; Orang Tua</h2>

                <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                    <div class="flex flex-col gap-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-brand-accent">Data Calon Peserta Didik</h3>
                        <dl class="divide-y divide-border-default text-sm">
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="text-text-muted">Nama Panggilan</dt>
                                <dd class="text-right font-medium text-text-primary">{{ $pendaftaran->nama_panggilan }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="text-text-muted">NIK Anak</dt>
                                <dd class="break-all text-right font-mono text-xs font-semibold tabular-nums text-text-primary">{{ $pendaftaran->nik_anak }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="text-text-muted">No. Akta Kelahiran</dt>
                                <dd class="break-all text-right font-mono text-xs font-semibold tabular-nums text-text-primary">{{ $pendaftaran->no_akta_lahir }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="text-text-muted">Tempat, Tgl Lahir</dt>
                                <dd class="text-right font-medium tabular-nums text-text-primary">{{ $pendaftaran->tempat_lahir }}, {{ $tanggal($pendaftaran->tanggal_lahir) }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="text-text-muted">Jenis Kelamin</dt>
                                <dd class="text-right font-medium text-text-primary">{{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="text-text-muted">Anak Ke- / Saudara</dt>
                                <dd class="text-right font-medium tabular-nums text-text-primary">Anak ke-{{ $pendaftaran->anak_ke }} ({{ $pendaftaran->jumlah_saudara }} saudara)</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="text-text-muted">Kelompok Pilihan</dt>
                                <dd class="text-right font-semibold text-brand-primary">{{ $kelasPilihan }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 py-2.5">
                                <dt class="text-text-muted">Ukuran Seragam</dt>
                                <dd class="text-right font-medium text-text-primary">{{ $pendaftaran->ukuran_seragam }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="flex flex-col gap-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-brand-accent">Data Orang Tua / Wali</h3>
                        @if ($pendaftaran->orangTua)
                            <dl class="divide-y divide-border-default text-sm">
                                <div class="flex justify-between gap-4 py-2.5">
                                    <dt class="text-text-muted">No. Kartu Keluarga</dt>
                                    <dd class="break-all text-right font-mono text-xs font-semibold tabular-nums text-text-primary">{{ $pendaftaran->orangTua->no_kk }}</dd>
                                </div>
                                <div class="flex justify-between gap-4 py-2.5">
                                    <dt class="shrink-0 text-text-muted">Data Ayah</dt>
                                    <dd class="min-w-0 text-right font-medium text-text-primary">
                                        <strong class="font-semibold">{{ $pendaftaran->orangTua->nama_ayah }}</strong><br>
                                        <span class="font-mono text-xs tabular-nums text-text-muted">NIK {{ $pendaftaran->orangTua->nik_ayah }}</span><br>
                                        <span class="text-xs text-text-muted">{{ $pendaftaran->orangTua->pekerjaan_ayah }} &middot; {{ $pendaftaran->orangTua->penghasilan_ayah }}</span>
                                    </dd>
                                </div>
                                <div class="flex justify-between gap-4 py-2.5">
                                    <dt class="shrink-0 text-text-muted">Data Ibu</dt>
                                    <dd class="min-w-0 text-right font-medium text-text-primary">
                                        <strong class="font-semibold">{{ $pendaftaran->orangTua->nama_ibu }}</strong><br>
                                        <span class="font-mono text-xs tabular-nums text-text-muted">NIK {{ $pendaftaran->orangTua->nik_ibu }}</span><br>
                                        <span class="text-xs text-text-muted">{{ $pendaftaran->orangTua->pekerjaan_ibu }} &middot; {{ $pendaftaran->orangTua->penghasilan_ibu }}</span>
                                    </dd>
                                </div>
                                <div class="flex justify-between gap-4 py-2.5">
                                    <dt class="text-text-muted">No. HP / WhatsApp</dt>
                                    <dd class="text-right font-mono text-xs font-semibold tabular-nums text-brand-primary">{{ $pendaftaran->orangTua->no_hp_wa }}</dd>
                                </div>
                            </dl>
                        @else
                            <p class="text-sm text-text-muted">Data orang tua belum ada.</p>
                        @endif

                        <div class="flex flex-col gap-1 pt-1">
                            <span class="text-xs font-semibold text-text-muted">Alamat Lengkap</span>
                            <p class="text-sm font-medium text-text-primary">{{ $pendaftaran->alamat_lengkap }}</p>
                        </div>
                    </div>
                </div>

                @if ($isAdmin)
                    <div class="grid grid-cols-1 gap-x-6 gap-y-2 border-t border-border-default pt-4 text-sm sm:grid-cols-2">
                        <div class="flex justify-between gap-3">
                            <span class="text-text-muted">Status pendaftaran</span>
                            <span class="font-semibold {{ $status['class'] }} rounded-full px-2.5 py-0.5 text-xs">{{ $status['label'] }}</span>
                        </div>
                        <div class="flex justify-between gap-3">
                            <span class="text-text-muted">Status berkas</span>
                            <span class="font-semibold {{ $berkas['class'] }} rounded-full px-2.5 py-0.5 text-xs">{{ $berkas['label'] }}</span>
                        </div>
                        @if ($pendaftaran->catatan_kekurangan)
                            <p class="text-text-muted sm:col-span-2">Catatan kekurangan: <span class="text-text-primary">{{ $pendaftaran->catatan_kekurangan }}</span></p>
                        @endif
                        @if ($pendaftaran->alasan_penolakan)
                            <p class="text-status-error sm:col-span-2">Alasan penolakan: {{ $pendaftaran->alasan_penolakan }}</p>
                        @endif
                        @if ($pendaftaran->verifiedBy)
                            <p class="text-text-muted">Diverifikasi oleh {{ $pendaftaran->verifiedBy->nama }} pada {{ $tanggal($pendaftaran->verified_at, 'd-m-Y H:i') }}</p>
                        @endif
                        @if ($pendaftaran->approvedBy)
                            <p class="text-text-muted">Disetujui oleh {{ $pendaftaran->approvedBy->nama }} pada {{ $tanggal($pendaftaran->approved_at, 'd-m-Y H:i') }}</p>
                        @endif
                    </div>
                @endif
            </section>

            @if ($isAdmin)
                @include('admin.pendaftaran.form-berkas', ['pendaftaran' => $pendaftaran])
            @else
                {{-- Ceklis berkas fisik read-only untuk Kepala Sekolah --}}
                <section aria-labelledby="heading-ceklis-berkas" class="flex flex-col gap-5 rounded-lg border border-border-default bg-surface-card p-5 lg:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 id="heading-ceklis-berkas" class="text-lg font-semibold text-text-primary">Ceklis Berkas Fisik</h2>
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $berkas['class'] }}">{{ $berkas['label'] }}</span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        @foreach ([['Akta Kelahiran', $cekStatus[0]], ['Kartu Keluarga', $cekStatus[1]], ['Pasfoto 4R (2 lbr)', $cekStatus[2]]] as [$namaBerkas, $keadaan])
                            @if ($keadaan === 'ok')
                                <div class="flex items-center gap-3 rounded-md border border-border-default bg-surface-canvas p-3.5">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-status-success" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="m8.2 12.4 2.5 2.5 5-5.4" />
                                    </svg>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-text-primary">{{ $namaBerkas }}</span>
                                        <span class="text-xs font-semibold text-status-success">Sudah Diserahkan</span>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-center gap-3 rounded-md border border-status-warning/30 bg-status-warning-bg p-3.5">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-status-warning" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7.5V12l3 1.8" />
                                    </svg>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-text-primary">{{ $namaBerkas }}</span>
                                        <span class="text-xs font-semibold text-status-warning">{{ $pendaftaran->status_berkas === 'belum_dicek' ? 'Belum Dicek' : 'Menunggu Susulan' }}</span>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    @if ($pendaftaran->catatan_kekurangan)
                        <div class="flex items-start gap-3 rounded-md border border-status-warning/30 bg-status-warning-bg p-4">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" class="mt-0.5 shrink-0 text-status-warning" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 11v5M12 8h.01" />
                            </svg>
                            <p class="text-sm text-status-warning"><strong class="font-semibold">Catatan Berkas Susulan (Admin TU):</strong> {{ $pendaftaran->catatan_kekurangan }}</p>
                        </div>
                    @endif
                </section>

                {{-- Riwayat pembayaran 3 tahap read-only --}}
                <section aria-labelledby="heading-riwayat-pembayaran" class="flex flex-col gap-5 rounded-lg border border-border-default bg-surface-card p-5 lg:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 id="heading-riwayat-pembayaran" class="text-lg font-semibold text-text-primary">Riwayat Pembayaran 3 Tahap</h2>
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-accent-rose bg-brand-tint px-2.5 py-0.5 text-xs font-semibold text-brand-primary">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <span>Mode Baca</span>
                            </span>
                        </div>
                        <span class="text-sm text-text-muted">Tampilan baca saja untuk Kepala Sekolah.</span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 rounded-md border border-border-default bg-surface-canvas p-4 tabular-nums sm:grid-cols-3">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-xs font-semibold text-text-muted">Total Biaya Masuk</span>
                            <span class="text-base font-semibold text-text-primary">Rp{{ number_format($totalBiaya, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-xs font-semibold text-text-muted">Sudah Dibayar</span>
                            <span class="text-base font-semibold text-status-success">Rp{{ number_format($totalDibayar, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-xs font-semibold text-text-muted">Sisa Tagihan</span>
                            <span class="text-base font-semibold text-brand-primary">Rp{{ number_format($sisaTagihan, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-md border border-border-default">
                        <table class="w-full min-w-[640px] border-collapse text-left text-sm">
                            <thead class="border-b border-border-default bg-brand-tint">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-brand-primary">Tahap Pembayaran</th>
                                    <th scope="col" class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-brand-primary">Tanggal</th>
                                    <th scope="col" class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-brand-primary">Metode</th>
                                    <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-brand-primary">Nominal</th>
                                    <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-brand-primary">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-default bg-surface-card tabular-nums">
                                @foreach ($tahapanBayar as $kategori => $tahap)
                                    @php($bayar = $tercatat->get($kategori))
                                    <tr>
                                        <td class="px-4 py-3.5">
                                            <div class="font-semibold text-text-primary">{{ $tahap['judul'] }}</div>
                                            <div class="font-mono text-xs text-text-muted">{{ $kategori }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3.5 {{ $bayar ? 'text-text-primary' : 'text-text-muted' }}">{{ $bayar ? optional($bayar->tanggal_bayar)->format('d-m-Y') : '—' }}</td>
                                        <td class="whitespace-nowrap px-4 py-3.5 {{ $bayar ? 'text-text-primary' : 'text-text-muted' }}">{{ $bayar ? ucfirst($bayar->metode_bayar) : 'Tunai / Transfer' }}</td>
                                        <td class="whitespace-nowrap px-4 py-3.5 text-right font-semibold {{ $bayar ? 'text-text-primary' : 'text-text-muted' }}">Rp{{ number_format((int) ($bayar->nominal ?? 0), 0, ',', '.') }}</td>
                                        <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                            @if ($bayar)
                                                <span class="inline-flex items-center rounded-full bg-status-success-bg px-2.5 py-1 text-xs font-semibold text-status-success">Tercatat</span>
                                            @elseif ($kategori === 'pelunasan')
                                                <span class="inline-flex items-center rounded-full bg-brand-tint px-2.5 py-1 text-xs font-semibold text-text-primary">Belum Lunas</span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-status-warning-bg px-2.5 py-1 text-xs font-semibold text-status-warning">Menunggu</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        </div>

        {{-- KOLOM KANAN --}}
        <div class="{{ $isAdmin ? 'lg:col-span-5' : 'lg:col-span-4' }} flex flex-col gap-6 {{ $isAdmin ? '' : 'lg:sticky lg:top-28' }}">
            @if ($isAdmin)
                @include('admin.pendaftaran.form-pembayaran', ['pendaftaran' => $pendaftaran, 'sisaTagihan' => $sisaTagihan, 'totalDibayar' => $totalDibayar])

                @if ($pendaftaran->status_pendaftaran !== 'ditolak')
                    @include('admin.pendaftaran.form-tolak', ['pendaftaran' => $pendaftaran])
                @endif
            @else
                @if ($pendaftaran->status_pendaftaran !== 'ditolak')
                    <form method="POST" action="{{ route('kepsek.pendaftaran.setujui', $pendaftaran->no_pendaftaran) }}" class="flex flex-col gap-5 rounded-lg border-2 border-brand-primary bg-surface-card p-5 lg:p-6">
                        @csrf
                        <div class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold uppercase tracking-wide text-brand-primary">Wewenang Eksklusif Pimpinan</span>
                            <h2 id="heading-pengesahan" class="text-lg font-semibold text-text-primary">Pengesahan Akhir &amp; Penetapan Kelas</h2>
                        </div>

                        <div class="flex items-start gap-2.5 rounded-md border border-accent-rose/60 bg-brand-tint p-3.5">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" class="mt-0.5 shrink-0 text-brand-primary" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 11v5M12 8h.01" />
                            </svg>
                            <p class="text-sm text-text-primary">Pendaftar berstatus <strong class="font-semibold">{{ $status['label'] }}</strong> tetap dapat disahkan meskipun masih memiliki berkas susulan.</p>
                        </div>

                        <fieldset class="flex flex-col gap-3">
                            <legend class="pb-1 text-sm font-semibold text-text-primary">Penetapan Kelas Akhir</legend>

                            @foreach ([['A', 'Kelompok A', 'Rekomendasi usia 4–&lt;5 tahun'], ['B', 'Kelompok B', 'Rekomendasi usia ≥5 tahun']] as [$kodeKelas, $labelKelas, $subKelas])
                                <label for="kelompok_belajar_{{ $kodeKelas }}" class="flex min-h-[44px] cursor-pointer items-start gap-3 rounded-md border border-border-control bg-surface-card p-3.5 transition-colors hover:bg-surface-canvas has-[:checked]:border-2 has-[:checked]:border-brand-primary has-[:checked]:bg-brand-tint/50">
                                    <input type="radio" name="kelompok_belajar" id="kelompok_belajar_{{ $kodeKelas }}" value="{{ $kodeKelas }}" @checked(old('kelompok_belajar', $pendaftaran->kelompok_belajar) === $kodeKelas)
                                        class="mt-0.5 h-5 w-5 shrink-0 border-border-control accent-brand-primary focus:ring-2 focus:ring-brand-primary">
                                    <span class="flex flex-col gap-0.5">
                                        <span class="text-sm font-semibold text-text-primary">{{ $labelKelas }}@if ($pendaftaran->kelompok_belajar === $kodeKelas) <span class="font-normal text-text-muted">&middot; Pilihan awal pendaftar</span>@endif</span>
                                        <span class="text-xs text-text-muted">{!! $subKelas !!}</span>
                                    </span>
                                </label>
                            @endforeach
                            @error('kelompok_belajar')
                                <p class="text-sm text-status-error">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <button type="submit" class="inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-md bg-brand-primary px-5 py-3 text-[15px] font-semibold text-white transition-colors hover:bg-brand-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-primary focus-visible:ring-offset-2">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="m8.2 12.4 2.5 2.5 5-5.4" />
                            </svg>
                            <span>Sahkan Status Diterima</span>
                        </button>

                        <div class="flex flex-col gap-3 border-t border-border-default pt-4">
                            <h3 class="text-xs font-semibold uppercase tracking-wide text-text-muted">Riwayat Audit Ringkas</h3>
                            <ul class="flex flex-col gap-2.5 text-sm tabular-nums">
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $pendaftaran->verifiedBy ? 'bg-status-info' : 'bg-border-control' }}" aria-hidden="true"></span>
                                    <div class="flex flex-col">
                                        @if ($pendaftaran->verifiedBy)
                                            <span class="font-medium text-text-primary">Diverifikasi oleh {{ $pendaftaran->verifiedBy->nama }}</span>
                                            <span class="text-xs text-text-muted">{{ $tanggal($pendaftaran->verified_at, 'j M Y') }}</span>
                                        @else
                                            <span class="font-medium text-status-warning">Belum diverifikasi Admin TU</span>
                                            <span class="text-xs text-text-muted">Menunggu verifikasi pembayaran pertama</span>
                                        @endif
                                    </div>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $pendaftaran->approvedBy ? 'bg-status-success' : 'bg-status-warning' }}" aria-hidden="true"></span>
                                    <div class="flex flex-col">
                                        @if ($pendaftaran->approvedBy)
                                            <span class="font-medium text-text-primary">Disahkan oleh {{ $pendaftaran->approvedBy->nama }}</span>
                                            <span class="text-xs text-text-muted">{{ $tanggal($pendaftaran->approved_at, 'j M Y') }}</span>
                                        @else
                                            <span class="font-medium text-status-warning">Belum disahkan Kepala Sekolah</span>
                                            <span class="text-xs text-text-muted">Menunggu penetapan {{ auth()->user()->nama }}</span>
                                        @endif
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </form>
                @else
                    <section class="flex flex-col gap-3 rounded-lg border border-status-error/30 bg-status-error-bg/40 p-5 lg:p-6">
                        <h2 id="heading-pengesahan" class="text-lg font-semibold text-status-error">Pendaftaran Ditolak</h2>
                        <p class="text-sm text-text-primary">{{ $pendaftaran->alasan_penolakan ?? 'Pendaftaran ini telah ditolak.' }}</p>
                        @if ($pendaftaran->verifiedBy)
                            <p class="text-sm text-text-muted">Diverifikasi oleh {{ $pendaftaran->verifiedBy->nama }} pada {{ $tanggal($pendaftaran->verified_at, 'd-m-Y H:i') }}</p>
                        @endif
                    </section>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
