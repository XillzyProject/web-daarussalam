<h1>Tahun Ajaran</h1>
<a href="{{ route('admin.tahun-ajaran.create') }}">Tambah tahun ajaran</a>
<a href="{{ route('admin.gelombang.index') }}">Kelola gelombang</a>
@error('tahun_ajaran') <p role="alert">{{ $message }}</p> @enderror
<table>
    <thead>
        <tr><th>Tahun ajaran</th><th>Status</th><th>Kuota A</th><th>Kuota B</th><th>Biaya</th><th>Tindakan</th></tr>
    </thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <th scope="row">{{ $item->nama_tahun }}</th>
            <td>{{ $item->is_active ? 'Aktif' : 'Tidak aktif' }}</td>
            <td>{{ $item->kuota_kelas_a }}</td>
            <td>{{ $item->kuota_kelas_b }}</td>
            <td>Rp{{ number_format($item->total_biaya, 0, ',', '.') }}</td>
            <td>
                <a href="{{ route('admin.tahun-ajaran.edit', $item) }}">Ubah</a>
                <a href="{{ route('admin.quota.edit', $item) }}">Kelola Kuota</a>
                @unless ($item->is_active)
                    <form method="POST" action="{{ route('admin.tahun-ajaran.destroy', $item) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                @endunless
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada tahun ajaran.</td></tr>
    @endforelse
    </tbody>
</table>
