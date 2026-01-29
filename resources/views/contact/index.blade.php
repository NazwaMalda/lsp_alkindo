@extends('layouts.app')

@section('title', 'Data Kontak Kami')

@section('content')

<div class="container">
    <a href="/admin/contacts/create" class="btn btn-primary mb-1">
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
                    <th>alamat</th>
                    <th>email</th>
                    <th>telepon</th>
                    <th>maps</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1
                @endphp
                @foreach ($contacts as $contact)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $contact->alamat }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->telepon }}</td>
                    <td>{{ $contact->maps }}</td>
                    <td>
                        <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" style="display:inline;">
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
