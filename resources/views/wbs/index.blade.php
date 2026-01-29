@extends('layouts.app')

@section('title', 'Data Whistle Blowing System')

@section('content')

<div class="container">
    <a href="/admin/wbss/create" class="btn btn-primary mb-1">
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
                    <th>Nama</th>
                    <th>Deksripsi</th>
                    <th>Materi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($wbss as $wbs)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $wbs->nama }}</td>
                    <td>{{ $wbs->deksripsi }}</td>
                    <td>
                        <a href="{{ url('storage/'.$wbs->materi) }}" class="btn btn-sm btn-info" target="_blank"><i class="fa fa-solid fa-download"></i></a>
                    </td>
                    <td>
                        <a href="{{ url('storage/'.$wbs->gambar) }}" class="btn btn-sm btn-info" target="_blank"><i class="fa fa-solid fa-download"></i></a>
                    </td>
                    <td>
                        <a href="{{ route('wbss.edit', $wbs->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('wbss.destroy', $wbs->id) }}" method="POST" style="display:inline;">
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
