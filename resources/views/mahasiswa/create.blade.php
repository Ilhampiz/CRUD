@extends('layouts.main')

@section('title', 'Tambah Mahasiswa')

@section('content')

<h1>Tambah Mahasiswa</h1>

<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf

    <label>Nama:</label><br>
    <input type="text" name="nama" style="width:100%; padding:10px;"><br><br>

    <label>NIM:</label><br>
    <input type="text" name="nim" style="width:100%; padding:10px;"><br><br>

    <label>Fakultas:</label><br>
    <input type="text" name="fakultas" style="width:100%; padding:10px;"><br><br>

    <button style="background:#1abc9c; color:white; border:none; padding:10px 20px;">
        Simpan
    </button>
</form>

@endsection
