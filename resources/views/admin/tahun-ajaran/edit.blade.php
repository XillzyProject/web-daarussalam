<h1>Ubah tahun ajaran {{ $item->nama_tahun }}</h1>
<form method="POST" action="{{ route('admin.tahun-ajaran.update', $item) }}">
    @method('PUT')
    @include('admin.tahun-ajaran.form')
</form>
