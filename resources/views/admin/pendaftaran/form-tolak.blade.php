<section class="bg-white p-6 rounded-lg shadow-sm">
    <h2 class="text-sm font-semibold text-gray-700 mb-3">Tolak pendaftar</h2>
    <form method="POST" action="{{ route('admin.pendaftaran.tolak', $pendaftaran->no_pendaftaran) }}" class="space-y-3 text-sm">
        @csrf
        <textarea name="alasan_penolakan" rows="2" placeholder="Alasan penolakan (wajib, min. 10 karakter)" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required></textarea>
        <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700">Tolak pendaftar</button>
    </form>
</section>
