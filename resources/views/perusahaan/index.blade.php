@extends('layouts.app')

@section('title', 'Data Perusahaan')

@section('content')

<div class="container">
    <a href="/admin/perusahaans/create" class="btn btn-primary mb-1">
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
                    <th>Deskripsi 1</th>
                    <th>Gambar 1</th>
                    <th>Deskripsi 2</th>
                    <th>Gambar 2</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($perusahaans as $perusahaan)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $perusahaan->deskripsi_1 }}</td>
                    <td>
                        <img src="/image/{{ $perusahaan->gambar_1 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>{{ $perusahaan->deskripsi_2 }}</td>
                    <td>
                        <img src="/image/{{ $perusahaan->gambar_2 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <a href="{{ route('perusahaans.edit', $perusahaan->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('perusahaans.destroy', $perusahaan->id) }}" method="POST" style="display:inline;">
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
