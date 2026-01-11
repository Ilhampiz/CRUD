@extends('layouts.main')

@section('title', 'Edit Mahasiswa')

@section('content')

<h1>Edit Mahasiswa</h1>

<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama:</label><br>
    <input type="text" name="nama" value="{{ $mahasiswa->nama }}" style="width:100%; padding:10px;"><br><br>

    <label>NIM:</label><br>
    <input type="text" name="nim" value="{{ $mahasiswa->nim }}" style="width:100%; padding:10px;"><br><br>

    <label>Fakultas:</label><br>
    <input type="text" name="fakultas" value="{{ $mahasiswa->fakultas }}" style="width:100%; padding:10px;"><br><br>

    <button style="background:#1abc9c; color:white; border:none; padding:10px 20px;">
        Update
    </button>
</form>

@endsection
