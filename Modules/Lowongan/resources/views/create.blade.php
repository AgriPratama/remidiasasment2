@extends('layouts.main')

@section('content')
<h2>Tambah Lowongan</h2>

<form method="POST" action="{{ route('lowongan.store') }}">
    @csrf
    <input type="text" name="posisi" placeholder="Posisi"><br><br>
    <input type="text" name="perusahaan" placeholder="Perusahaan"><br><br>
    <input type="text" name="lokasi_kerja" placeholder="Lokasi Kerja"><br><br>
    <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br><br>
    <input type="number" name="gaji" placeholder="Gaji"><br><br>
    <button type="submit">Simpan</button>
</form>
@endsection
