<h1>Gelombang pendaftaran</h1>
<a href="{{ route('admin.tahun-ajaran.index') }}">Tahun ajaran</a>
<table>
    <thead>
        <tr><th>Tahun ajaran</th><th>Gelombang</th><th>Mulai</th><th>Selesai</th><th>Status manual</th><th>Tindakan</th></tr>
    </thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->tahunAjaran->nama_tahun }}</td>
            <th scope="row">{{ $item->nama_gelombang }}</th>
            <td>{{ $item->tanggal_mulai->toDateString() }}</td>
            <td>{{ $item->tanggal_selesai->toDateString() }}</td>
            <td>{{ $item->status_buka ? 'Buka' : 'Tutup' }}</td>
            <td><a href="{{ route('admin.gelombang.edit', $item) }}">Ubah</a></td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada gelombang.</td></tr>
    @endforelse
    </tbody>
</table>
