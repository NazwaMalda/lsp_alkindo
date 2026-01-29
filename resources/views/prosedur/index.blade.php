@extends('layouts.app')

@section('title', 'Data Prosedur')

@section('content')

<div class="container">
    <a href="/admin/prosedurs/create" class="btn btn-primary mb-1">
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
                    <th>Sub judul</th>
                    <th>Gambar 1</th>
                    <th>Sub judul 1</th>
                    <th>Gambar 2</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($prosedurs as $prosedur)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $prosedur->title }}</td>
                    <td>
                        <img src="/image/{{ $prosedur->gambar }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>{{ $prosedur->subjudul }}</td>
                    <td>
                        <img src="/image/{{ $prosedur->gambar_1 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>{{ $prosedur->subjudul_1 }}</td>
                    <td>
                        <img src="/image/{{ $prosedur->gambar_2 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <a href="{{ route('prosedurs.edit', $prosedur->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('prosedurs.destroy', $prosedur->id) }}" method="POST" style="display:inline;">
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
