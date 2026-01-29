@extends('layouts.app')

@section('title', 'Data Tabel')

@section('content')

<div class="container">
    <a href="/admin/tabels/create" class="btn btn-primary mb-1">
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
                    <th>angka 1</th>
                    <th>angka 2</th>
                    <th>angka 3</th>
                    <th>angka 4</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($tabels as $tabel)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $tabel->angka_1 }}</td>
                    <td>{{ $tabel->angka_2 }}</td>
                    <td>{{ $tabel->angka_3 }}</td>
                    <td>{{ $tabel->angka_4 }}</td>
                    <td>
                        <a href="{{ route('tabels.edit', $tabel->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('tabels.destroy', $tabel->id) }}" method="POST" style="display:inline;">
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
