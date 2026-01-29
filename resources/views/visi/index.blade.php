@extends('layouts.app')

@section('title', 'Data Visi')

@section('content')

<div class="container">
    <a href="/admin/visis/create" class="btn btn-primary mb-1">
        <i class="fas fa-plus"></i> Tambah Data
    </a>
    @if ($message = Session::get('message'))
        <div class="alert alert-success">
            <strong>Berhasil</strong>
            <p>{{$message}}</p>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul 1</th>
                    <th>Deskripsi 1</th>
                    <th>Judul 2</th>
                    <th>Deskripsi 2</th>
                    <th>Deskripsi 3</th>
                    <th>Deskripsi 4</th>
                    <th>Deskripsi 5</th>
                    <th>Deskripsi 6</th>
                    <th>Judul 3</th>
                    <th>Deskripsi 7</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($visis as $visi)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $visi->judul_1 }}</td>
                    <td>{{ $visi->deskripsi_1 }}</td>
                    <td>{{ $visi->judul_2 }}</td>
                    <td>{{ $visi->deskripsi_2 }}</td>
                    <td>{{ $visi->deskripsi_3 }}</td>
                    <td>{{ $visi->deskripsi_4 }}</td>
                    <td>{{ $visi->deskripsi_5 }}</td>
                    <td>{{ $visi->deskripsi_6 }}</td>
                    <td>{{ $visi->judul_3 }}</td>
                    <td>{{ $visi->deskripsi_7 }}</td>
                    <td>
                        <a href="{{ route('visis.edit', $visi->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('visis.destroy', $visi->id) }}" method="POST" style="display:inline;">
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
