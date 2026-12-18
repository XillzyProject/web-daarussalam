<section class="bg-surface-card p-6 rounded-lg shadow-sm border border-border-default">
    <h2 class="text-sm font-semibold text-text-primary mb-3">Tolak pendaftar</h2>
    <form method="POST" action="{{ route('admin.pendaftaran.tolak', $pendaftaran->no_pendaftaran) }}" class="space-y-3 text-sm">
        @csrf
        <textarea name="alasan_penolakan" rows="2" placeholder="Alasan penolakan (wajib, min. 10 karakter)" class="w-full px-3 py-2 border border-border-control rounded-md bg-surface-card focus:outline-none focus:border-brand-primary focus:ring-2 focus:ring-brand-primary" required></textarea>
        <button type="submit" class="w-full min-h-[44px] px-4 py-2 bg-status-error text-white text-sm font-semibold rounded-md hover:bg-[#911B12]">Tolak pendaftar</button>
    </form>
</section>
