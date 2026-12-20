@if (! $stats)
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-status-warning/30 bg-status-warning-bg p-4 text-sm text-status-warning">
        <span>Belum ada tahun ajaran aktif.</span>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="inline-flex min-h-[44px] items-center rounded-md border border-border-default bg-brand-tint px-4 font-semibold text-brand-primary hover:bg-border-default">Atur Tahun Ajaran</a>
        @endif
    </div>
@else
    @php
        $tahun = $stats['tahun_ajaran'];
        $isAdmin = auth()->user()->isAdmin();
        $kelasKuota = [
            'A' => [
                'judul' => 'Kelompok A',
                'usia' => 'Rekomendasi Usia 4–<5 Tahun',
                'terisi' => $stats['per_kelas']['A'],
                'sisa' => $stats['sisa_kursi']['A'],
                'kuota' => $stats['per_kelas']['A'] + $stats['sisa_kursi']['A'],
            ],
            'B' => [
                'judul' => 'Kelompok B',
                'usia' => 'Rekomendasi Usia ≥5 Tahun',
                'terisi' => $stats['per_kelas']['B'],
                'sisa' => $stats['sisa_kursi']['B'],
                'kuota' => $stats['per_kelas']['B'] + $stats['sisa_kursi']['B'],
            ],
        ];
        $totalKursi = $kelasKuota['A']['kuota'] + $kelasKuota['B']['kuota'];

        $kartuStatus = [
            ['menunggu_verifikasi', 'Menunggu Verifikasi', 'Perlu pemeriksaan berkas & data', 'border-t-status-warning', 'bg-status-warning-bg text-status-warning'],
            ['terverifikasi', 'Terverifikasi', 'Data sesuai & siap penetapan', 'border-t-status-info', 'bg-status-info-bg text-status-info'],
            ['diterima', 'Diterima', 'Resmi masuk kuota kelas aktif', 'border-t-status-success', 'bg-status-success-bg text-status-success'],
            ['ditolak', 'Ditolak', 'Tidak memenuhi syarat usia/duplikat', 'border-t-status-error', 'bg-status-error-bg text-status-error'],
        ];

        $berkasGaya = [
            'belum_dicek' => ['label' => 'Belum dicek', 'titik' => 'bg-border-control', 'bar' => 'bg-border-control', 'nilai' => 'text-text-primary', 'teks' => 'text-text-primary'],
            'kurang_berkas' => ['label' => 'Kurang berkas / susulan', 'titik' => 'bg-status-warning', 'bar' => 'bg-status-warning', 'nilai' => 'text-status-warning', 'teks' => 'text-status-warning'],
            'lengkap' => ['label' => 'Lengkap', 'titik' => 'bg-status-success', 'bar' => 'bg-status-success', 'nilai' => 'text-status-success', 'teks' => 'text-status-success'],
        ];
        $totalBerkas = collect($stats['per_status_berkas'])->sum();
    @endphp

    <div class="flex flex-col gap-6 lg:gap-8">

        {{-- Kelompok 1: Ketersediaan Kuota Kelas A & B --}}
        <section aria-labelledby="heading-kuota" class="flex flex-col gap-4">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 id="heading-kuota" class="text-lg font-semibold text-text-primary lg:text-xl">Ketersediaan Kuota Kelas A &amp; B</h2>
                <span class="text-sm tabular-nums text-text-muted">Total kapasitas tahun ajaran {{ $tahun->nama_tahun }}: {{ $totalKursi }} kursi</span>
            </div>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-6">
                @foreach ($kelasKuota as $kode => $k)
                    @php($persenTerisi = $k['kuota'] > 0 ? min(100, (int) round(($k['terisi'] / $k['kuota']) * 100)) : 0)
                    <article class="flex flex-col gap-4 rounded-lg border border-border-default bg-surface-card p-5 lg:p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex flex-col gap-1">
                                <span class="text-xs font-semibold uppercase text-brand-accent">{{ $k['usia'] }}</span>
                                <h3 class="text-lg font-semibold text-text-primary lg:text-xl">{{ $k['judul'] }}</h3>
                            </div>
                            <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $k['sisa'] > 0 ? 'bg-status-success-bg text-status-success' : 'bg-status-error-bg text-status-error' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $k['sisa'] > 0 ? 'bg-status-success' : 'bg-status-error' }}" aria-hidden="true"></span>
                                <span>{{ $k['sisa'] > 0 ? 'Buka' : 'Tutup' }}</span>
                            </span>
                        </div>

                        <div class="flex flex-col gap-2">
                            <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 tabular-nums">
                                <p class="text-sm text-text-primary">
                                    <strong class="font-semibold text-brand-primary">{{ $k['terisi'] }} / {{ $k['kuota'] }} terisi</strong>
                                    <span class="text-text-muted"> &middot; Sisa kursi Kelas {{ $kode }}: {{ $k['sisa'] }}</span>
                                </p>
                                <span class="text-xs font-medium text-text-muted">{{ $persenTerisi }}% terisi</span>
                            </div>
                            <div class="h-3 w-full overflow-hidden rounded-full bg-brand-tint" role="progressbar" aria-valuenow="{{ $k['terisi'] }}" aria-valuemin="0" aria-valuemax="{{ $k['kuota'] }}" aria-label="Kuota terisi Kelompok {{ $kode }}">
                                <div class="h-full rounded-full {{ $k['sisa'] > 0 ? 'bg-brand-primary' : 'bg-status-error' }}" style="width: {{ $persenTerisi }}%"></div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-border-default pt-3">
                            <span class="text-sm text-text-muted">Kuota manual dapat disesuaikan sewaktu-waktu</span>
                            @if ($isAdmin)
                                <a href="{{ route('admin.quota.edit', $tahun->id) }}" class="inline-flex min-h-[44px] shrink-0 items-center gap-1.5 rounded-md px-2 text-sm font-semibold text-brand-primary underline underline-offset-4 hover:text-brand-hover">
                                    <span>Atur Kuota</span>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 12h15M13 6l6 6-6 6" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Kelompok 2: Ringkasan Status Pendaftaran --}}
        <section aria-labelledby="heading-status-pendaftaran" class="flex flex-col gap-4">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <h2 id="heading-status-pendaftaran" class="text-lg font-semibold text-text-primary lg:text-xl">Status pendaftaran</h2>
                <p class="text-sm tabular-nums text-text-muted">
                    Total pendaftar: <strong class="font-semibold text-text-primary">{{ $stats['total_pendaftar'] }}</strong> &middot; TA {{ $tahun->nama_tahun }}
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
                @foreach ($kartuStatus as [$kunci, $label, $ket, $borderAtas, $pill])
                    <div class="flex flex-col gap-2 rounded-lg border border-t-4 {{ $borderAtas }} border-border-default bg-surface-card p-4 lg:p-5">
                        <span class="inline-flex self-start items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $pill }}">{{ $label }}</span>
                        <p class="text-3xl font-bold tabular-nums text-text-primary lg:text-4xl">{{ $stats['per_status'][$kunci] ?? 0 }}</p>
                        <p class="text-sm text-text-muted">{{ $ket }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Kelompok 3 & 4: Status Berkas Fisik + Dua Metrik Keuangan --}}
        <div class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-12 lg:gap-6">
            <section aria-labelledby="heading-berkas-fisik" class="flex flex-col justify-between gap-5 rounded-lg border border-border-default bg-surface-card p-5 lg:col-span-5 lg:p-6">
                <div class="flex flex-col gap-1">
                    <h2 id="heading-berkas-fisik" class="text-lg font-semibold text-text-primary">Status berkas fisik</h2>
                    <p class="text-sm text-text-muted">Rekap penyerahan Akta, KK, &amp; pasfoto 4R di ruang TU</p>
                </div>

                <div class="flex h-3.5 w-full overflow-hidden rounded-full bg-brand-tint" aria-hidden="true">
                    @foreach ($stats['per_status_berkas'] as $statusBerkas => $jumlah)
                        @if ($totalBerkas > 0 && $jumlah > 0)
                            <div class="h-full {{ $berkasGaya[$statusBerkas]['bar'] ?? 'bg-border-control' }}" style="width: {{ round(($jumlah / $totalBerkas) * 100, 2) }}%"></div>
                        @endif
                    @endforeach
                </div>

                <ul class="flex flex-col gap-3">
                    @foreach ($stats['per_status_berkas'] as $statusBerkas => $jumlah)
                        @php($gaya = $berkasGaya[$statusBerkas] ?? ['label' => ucfirst(str_replace('_', ' ', $statusBerkas)), 'titik' => 'bg-border-control', 'nilai' => 'text-text-primary'])
                        <li class="flex items-center justify-between gap-4 border-b border-border-default py-1.5 last:border-b-0">
                            <span class="inline-flex min-w-0 flex-wrap items-center gap-x-2 gap-y-0.5 text-sm text-text-primary">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $gaya['titik'] }}" aria-hidden="true"></span>
                                <span>{{ $gaya['label'] }}</span>
                                <code class="font-mono text-[11px] text-text-muted">{{ $statusBerkas }}</code>
                            </span>
                            <span class="text-base font-semibold tabular-nums {{ $gaya['nilai'] }}">{{ $jumlah }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section aria-labelledby="heading-keuangan" class="flex flex-col gap-4 lg:col-span-7">
                <h2 id="heading-keuangan" class="sr-only">Ringkasan Keuangan PPDB</h2>
                <div class="grid h-full grid-cols-1 gap-4 md:grid-cols-2 lg:gap-6">
                    <article class="flex flex-col justify-between gap-4 rounded-lg border border-border-default bg-surface-card p-5 lg:p-6">
                        <div class="flex flex-col gap-2">
                            <span class="inline-flex self-start rounded-full bg-brand-tint px-3 py-1 text-xs font-semibold text-brand-primary">Penerimaan Bruto</span>
                            <h3 class="text-base font-semibold text-text-primary lg:text-lg">Total diterima</h3>
                            <p class="pt-1 text-3xl font-bold tabular-nums text-brand-primary lg:text-4xl">Rp{{ number_format($stats['total_diterima'], 0, ',', '.') }}</p>
                        </div>
                        <p class="border-t border-border-default pt-3 text-pretty text-sm text-text-muted">Seluruh catatan pembayaran tahun ajaran aktif</p>
                    </article>

                    <article class="flex flex-col justify-between gap-4 rounded-lg bg-brand-primary p-5 text-white lg:p-6">
                        <div class="flex flex-col gap-2">
                            <span class="inline-flex self-start rounded-full bg-brand-accent px-3 py-1 text-xs font-semibold text-white">Dana Terkonfirmasi</span>
                            <h3 class="text-base font-semibold text-white lg:text-lg">Total terverifikasi</h3>
                            <p class="pt-1 text-3xl font-bold tabular-nums text-white lg:text-4xl">Rp{{ number_format($stats['total_terverifikasi'], 0, ',', '.') }}</p>
                        </div>
                        <p class="border-t border-brand-accent/40 pt-3 text-pretty text-sm text-accent-rose-soft">Khusus pendaftar aktif berstatus terverifikasi &amp; diterima</p>
                    </article>
                </div>
            </section>
        </div>

        {{-- Pendaftar per gelombang --}}
        <section aria-labelledby="heading-gelombang" class="flex flex-col gap-3">
            <h2 id="heading-gelombang" class="text-lg font-semibold text-text-primary lg:text-xl">Pendaftar per gelombang</h2>
            @if ($stats['per_gelombang']->isEmpty())
                <p class="rounded-lg border border-border-default bg-surface-card p-5 text-sm text-text-muted">Belum ada data.</p>
            @else
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($stats['per_gelombang'] as $gel)
                        <div class="flex items-center justify-between gap-3 rounded-lg border border-border-default bg-surface-card px-5 py-4">
                            <span class="min-w-0 truncate text-sm font-medium text-text-primary">{{ $gel->nama_gelombang }}</span>
                            <span class="shrink-0 rounded-full bg-brand-tint px-3 py-1 text-sm font-semibold tabular-nums text-brand-primary">{{ $gel->jumlah }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endif
