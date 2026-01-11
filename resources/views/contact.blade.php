@extends('layouts.main')

@section('title', 'Contact')

@section('content')
<h1>Halaman Contact</h1>
<img src="https://i.imgur.com/4I9zJ5H.jpeg" class="banner">

<form>
    <label>Nama:</label>
    <input type="text" style="width:100%; padding:10px;"><br><br>

    <label>Pesan:</label>
    <textarea style="width:100%; padding:10px;"></textarea><br><br>

    <button style="background:#1abc9c; padding:10px 20px; border:none; color:white;">
        Kirim
    </button>
</form>
@endsection
