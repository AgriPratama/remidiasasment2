@extends('layouts.main')

@section('content')
<h2>Edit Lowongan</h2>

<form method="POST" action="{{ route('lowongan.update', $lowongan->id) }}">
    @csrf
    @method('PUT')
    <input type="text" name="posisi" value="{{ $lowongan->posisi }}"><br><br>
    <input type="text" name="perusahaan" value="{{ $lowongan->perusahaan }}"><br><br>
    <input type="text" name="lokasi_kerja" value="{{ $lowongan->lokasi_kerja }}"><br><br>
    <textarea name="deskripsi">{{ $lowongan->deskripsi }}</textarea><br><br>
    <input type="number" name="gaji" value="{{ $lowongan->gaji }}"><br><br>
    <button type="submit">Update</button>
</form>
@endsection
