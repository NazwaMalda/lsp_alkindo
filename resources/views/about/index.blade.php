@extends('layouts.app')

@section('title', 'Data Sekilas LSP ALKINDO')

@section('content')

<div class="container">
    <a href="/admin/abouts/create" class="btn btn-primary mb-1">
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
                    <th>Deskripsi 2</th>
                    <th>Deskripsi 3</th>
                    <th>Deskripsi 4</th>
                    <th>Deskripsi 5</th>
                    <th>Deskripsi 6</th>
                    <th>Deskripsi 7</th>
                    <th>Deskripsi 8</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($abouts as $about)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $about->deskripsi_1 }}</td>
                    <td>{{ $about->deskripsi_2 }}</td>
                    <td>{{ $about->deskripsi_3 }}</td>
                    <td>{{ $about->deskripsi_4 }}</td>
                    <td>{{ $about->deskripsi_5 }}</td>
                    <td>{{ $about->deskripsi_6 }}</td>
                    <td>{{ $about->deskripsi_7 }}</td>
                    <td>{{ $about->deskripsi_8 }}</td>
                    <td>
                        <img src="/image/{{ $about->gambar }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <a href="{{ route('abouts.edit', $about->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('abouts.destroy', $about->id) }}" method="POST" style="display:inline;">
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
