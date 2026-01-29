@extends('layouts.app')

@section('title', 'Data Agenda')

@section('content')

<div class="container">
    <a href="/admin/agendas/create" class="btn btn-primary mb-1">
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
                    <th>judul</th>
                    <th>subjudul</th>
                    <th>date</th>
                    <th>agenda</th>
                    <th>tuk</th>
                    <th>date 1</th>
                    <th>agenda 1</th>
                    <th>tuk 1</th>
                    <th>date 2</th>
                    <th>agenda 2</th>
                    <th>tuk 2</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($agendas as $agenda)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $agenda->judul }}</td>
                    <td>{{ $agenda->subjudul }}</td>
                    <td>{{ $agenda->date }}</td>
                    <td>{{ $agenda->agenda }}</td>
                    <td>{{ $agenda->tuk }}</td>
                    <td>{{ $agenda->date_1 }}</td>
                    <td>{{ $agenda->agenda_1 }}</td>
                    <td>{{ $agenda->tuk_1 }}</td>
                    <td>{{ $agenda->date_2 }}</td>
                    <td>{{ $agenda->agenda_2 }}</td>
                    <td>{{ $agenda->tuk_2 }}</td>
                    <td>
                        <a href="{{ route('agendas.edit', $agenda->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('agendas.destroy', $agenda->id) }}" method="POST" style="display:inline;">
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
