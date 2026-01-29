@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h3 class="mb-4 text-center">Edit Data Undangan</h3>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.undangans.update', $undangan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" value="{{ old('judul', $undangan->judul) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis</label>
            <input type="text" name="jenis" value="{{ old('jenis', $undangan->jenis) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">File (kosongkan jika tidak diganti)</label>
            <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx">
            @if ($undangan->file)
                <p class="mt-2">
                    File saat ini: 
                    <a href="{{ asset('storage/' . $undangan->file) }}" target="_blank" class="text-danger fw-bold">
                        Lihat File
                    </a>
                </p>
            @endif
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="{{ route('admin.undangans.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
