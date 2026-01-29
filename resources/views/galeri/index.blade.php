@extends('layouts.app')

@section('title', 'Data Gallery')

@section('content')

<div class="container">
    <a href="/admin/galeris/create" class="btn btn-primary mb-1">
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
                    <th>Gambar</th>
                    <th>Gambar 1</th>
                    <th>Gambar 2</th>
                    <th>Gambar 3</th>
                    <th>Gambar 4</th>
                    <th>Gambar 5</th>
                    <th>Gambar 6</th>
                    <th>Gambar 7</th>
                    <th>Gambar 8</th>
                    <th>Gambar 9</th>
                    <th>Gambar 10</th>
                    <th>Gambar 11</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($galeris as $galeri)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>
                        <img src="/image/{{ $galeri->gambar }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_1 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_2 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_3 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_4 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_5 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_6 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_7 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_8 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_9 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_10 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <img src="/image/{{ $galeri->gambar_11 }}" alt="" class="img-fluid" width="90">
                    </td>
                    <td>
                        <a href="{{ route('galeris.edit', $galeri->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('galeris.destroy', $galeri->id) }}" method="POST" style="display:inline;">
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