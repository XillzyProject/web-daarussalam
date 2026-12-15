<h1>Ubah {{ $item->nama_gelombang }} tahun ajaran {{ $item->tahunAjaran->nama_tahun }}</h1>
<form method="POST" action="{{ route('admin.gelombang.update', $item) }}">
    @csrf
    @method('PUT')
    @foreach ($errors->all() as $error)
        <p role="alert">{{ $error }}</p>
    @endforeach
    <p><label>Tanggal mulai <input type="date" required name="tanggal_mulai" value="{{ old('tanggal_mulai', $item->tanggal_mulai->toDateString()) }}"></label></p>
    <p><label>Tanggal selesai <input type="date" required name="tanggal_selesai" value="{{ old('tanggal_selesai', $item->tanggal_selesai->toDateString()) }}"></label></p>
    <input type="hidden" name="status_buka" value="0">
    <p><label><input type="checkbox" name="status_buka" value="1" @checked(old('status_buka', $item->status_buka))> Buka gelombang</label></p>
    <p>Pendaftaran hanya tersedia dalam rentang tanggal di atas untuk tahun ajaran aktif dan kelas yang masih memiliki kursi.</p>
    <button type="submit">Simpan</button>
    <a href="{{ route('admin.gelombang.index') }}">Batal</a>
</form>
