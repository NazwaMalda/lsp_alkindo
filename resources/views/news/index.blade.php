@extends('layouts.app')

@section('title', 'Data News')

@section('content')

<div class="container">
    <a href="/admin/newss/create" class="btn btn-primary mb-1">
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
                    <th>Judul</th>
                    <th>Deskripsi 1</th>
                    <th>Deskripsi 2</th>
                    <th>Deskripsi 3</th>
                    <th>Deskripsi 4</th>
                    <th>Gambar 1</th>
                    <th>Gambar 2</th>
                    <th>Judul 1</th>
                    <th>Deskripsi 5</th>
                    <th>Deskripsi 6</th>
                    <th>Deskripsi 7</th>
                    <th>Deskripsi 8</th>
                    <th>Gambar 3</th>
                    <th>Gambar 4</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($newss as $news)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $news->judul }}</td>
                    <td>{{ $news->deskripsi_1 }}</td>
                    <td>{{ $news->deskripsi_2 }}</td>
                    <td>{{ $news->deskripsi_3 }}</td>
                    <td>{{ $news->deskripsi_4 }}</td>
                    <td>
                        <img src="/image/{{ $news->gambar_1 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $news->gambar_2 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>{{ $news->judul_1 }}</td>
                    <td>{{ $news->deskripsi_5 }}</td>
                    <td>{{ $news->deskripsi_6 }}</td>
                    <td>{{ $news->deskripsi_7 }}</td>
                    <td>{{ $news->deskripsi_8 }}</td>
                    <td>
                        <img src="/image/{{ $news->gambar_3 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $news->gambar_4 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <a href="{{ route('newss.edit', $news->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('newss.destroy', $news->id) }}" method="POST" style="display:inline;">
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
