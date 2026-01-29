@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h3 class="mb-4 text-center">Daftar Undangan</h3>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Tambah --}}
    <form action="{{ route('admin.undangans.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" name="judul" class="form-control" placeholder="Judul Undangan" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="jenis" class="form-control" placeholder="Jenis Undangan" required>
            </div>
            <div class="col-md-3">
                <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tambah</button>
            </div>
        </div>
    </form>

    {{-- Tabel Data --}}
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-primary text-center">
            <tr>
                <th width="60">No</th>
                <th>Judul</th>
                <th>Jenis</th>
                <th width="150">File</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($undangans as $key => $undangan)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td>{{ $undangan->judul }}</td>
                    <td>{{ $undangan->jenis }}</td>
                    <td class="text-center">
                        <a href="{{ asset('storage/'.$undangan->file) }}" target="_blank" class="text-danger fw-bold">
                            Download
                        </a>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.undangans.edit', $undangan->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.undangans.destroy', $undangan->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data undangan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
