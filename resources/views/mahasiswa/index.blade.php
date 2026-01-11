@extends('layouts.main')

@section('title', 'Data Mahasiswa')

@section('content')
<h1>Data Mahasiswa</h1>

<a href="{{ route('mahasiswa.create') }}" 
   style="background:#1abc9c; padding:10px 15px; color:white; text-decoration:none; border-radius:5px;">
   + Tambah Data
</a>

<br><br>

@if(session('success'))
<div style="background:#d4edda; padding:10px; border-left:5px solid #28a745; margin-bottom:15px;">
    {{ session('success') }}
</div>
@endif

<table width="100%" border="1" cellpadding="10" cellspacing="0">
    <tr style="background:#2c3e50; color:white;">
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Fakultas</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $m)
 <tr>
    <td>{{ $m->id }}</td>
    <td>{{ $m->nama }}</td>
    <td>{{ $m->nim }}</td>
    <td>{{ $m->fakultas }}</td>
    <td>

        {{-- Tombol Edit --}}
        <a href="{{ route('mahasiswa.edit', $m->id) }}" 
           style="background: blue; 
                  color: white; 
                  padding: 6px 12px; 
                  border-radius: 4px; 
                  text-decoration:none; 
                  display:inline-block;
                  font-size:14px;">
            Edit
        </a>

        |

        {{-- Tombol Hapus --}}
        <form action="{{ route('mahasiswa.destroy', $m->id) }}"
              method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Hapus data ini?')"
                    style="background: red; 
                           color:white; 
                           padding: 6px 12px; 
                           border:none; 
                           border-radius:4px; 
                           cursor:pointer;
                           font-size:14px;">
                Hapus
            </button>
        </form>

    </td>
</tr>

    @endforeach

</table>
@endsection
