@extends('admin.profil-sekolah.cms.form', ['title' => 'Profil Sekolah', 'action' => route('admin.profil-sekolah.update'), 'item' => $profil, 'back' => 'admin.dashboard'])
@section('fields')
    <label>Nama sekolah<input required maxlength="255" name="nama_sekolah" value="{{ old('nama_sekolah', $profil->nama_sekolah) }}"></label>
    <label>NSM<input required maxlength="50" name="nsm" value="{{ old('nsm', $profil->nsm) }}"></label>
    <label>NPSN<input required maxlength="50" name="npsn" value="{{ old('npsn', $profil->npsn) }}"></label>
    <label>Akreditasi<input required maxlength="10" name="akreditasi" value="{{ old('akreditasi', $profil->akreditasi) }}"></label>
    <label>Alamat<textarea required name="alamat">{{ old('alamat', $profil->alamat) }}</textarea></label>
    <label>Visi<textarea name="visi">{{ old('visi', $profil->visi) }}</textarea></label>
    <label>Misi<textarea name="misi">{{ old('misi', $profil->misi) }}</textarea></label>
    <label>Sejarah<textarea name="sejarah">{{ old('sejarah', $profil->sejarah) }}</textarea></label>
    <label>Nomor telepon<input type="tel" maxlength="20" name="no_telepon" value="{{ old('no_telepon', $profil->no_telepon) }}"></label>
    <label>Email<input type="email" maxlength="255" name="email" value="{{ old('email', $profil->email) }}"></label>
    <label>Jam operasional<input maxlength="100" name="jam_operasional" value="{{ old('jam_operasional', $profil->jam_operasional) }}"></label>
@endsection
