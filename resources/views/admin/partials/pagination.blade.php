{{-- Paginasi bertema: target sentuh 44px, halaman aktif Deep Purple (DESIGN.md §Table Pendaftar). --}}
@if ($paginator->hasPages())
    @php
        $tombol = 'inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md border border-border-control bg-surface-card px-3 text-sm font-medium text-text-primary transition-colors hover:border-brand-primary hover:bg-brand-tint motion-reduce:transition-none';
        $tombolNonaktif = 'inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md border border-border-default bg-surface-canvas px-3 text-sm text-text-muted opacity-60';
    @endphp
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-text-muted">
            Menampilkan
            @if ($paginator->firstItem())
                <span class="font-medium text-text-primary">{{ $paginator->firstItem() }}</span>&ndash;<span class="font-medium text-text-primary">{{ $paginator->lastItem() }}</span>
            @else
                {{ $paginator->count() }}
            @endif
            dari <span class="font-medium text-text-primary">{{ $paginator->total() }}</span> data
        </p>

        <ul class="flex flex-wrap items-center gap-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Halaman sebelumnya" class="{{ $tombolNonaktif }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="{{ $tombol }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li>
                        <span aria-hidden="true" class="inline-flex h-11 min-w-11 items-center justify-center px-2 text-sm text-text-muted">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md bg-brand-primary px-3 text-sm font-semibold text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="{{ $tombol }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="{{ $tombol }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Halaman berikutnya" class="{{ $tombolNonaktif }}">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
