@extends('layouts.app')

@section('title', 'Data Struktur Organisasi')

@section('content')

<div class="container">
    <a href="/admin/organisasis/create" class="btn btn-primary mb-1">
        <i class="fas fa-plus"></i> Tambah Data
    </a>
    @if ($message = Session::get('message'))
        <div class="alert alert-success">
            <strong>Berhasil</strong>
            <p>{{ $message }}</p>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Title</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($organisasis as $organisasi)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $organisasi->title }}</td>
                    <td>
                        <img src="/image/{{ $organisasi->gambar }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <a href="{{ route('organisasis.edit', $organisasi->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('organisasis.destroy', $organisasi->id) }}" method="POST" style="display:inline;">
                        @csrf    
                        @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>      
</div>

@endsection
