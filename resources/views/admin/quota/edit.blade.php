<h1>Ubah kuota {{ $item->nama_tahun }}</h1>
@foreach ($errors->all() as $message)
    <p role="alert">{{ $message }}</p>
@endforeach
@foreach ($remaining as $kelas => $seats)
    @php
        $quota = $kelas === 'A' ? $item->kuota_kelas_a : $item->kuota_kelas_b;
        $open = $kelas === 'A' ? $item->kelas_a_buka : $item->kelas_b_buka;
        $value = old('kelas') === $kelas ? old('kuota', $quota) : $quota;
    @endphp
    <form method="POST" action="{{ route('admin.quota.update', $item) }}">
        @csrf
        @method('PUT')
        <h2>Kelas {{ $kelas }}</h2>
        <p>{{ $open ? 'Buka' : 'Tutup' }} — Sisa kursi: {{ $seats }}</p>
        <input type="hidden" name="kelas" value="{{ $kelas }}">
        <label for="kuota-{{ $kelas }}">Kuota kelas {{ $kelas }}</label>
        <input id="kuota-{{ $kelas }}" type="number" name="kuota" min="0" max="2147483647" required
               value="{{ is_scalar($value) ? $value : $quota }}">
        <button type="submit">Simpan kelas {{ $kelas }}</button>
    </form>
@endforeach
<a href="{{ route('admin.tahun-ajaran.index') }}">Kembali ke tahun ajaran</a>
