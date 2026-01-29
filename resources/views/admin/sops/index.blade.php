@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="mb-4 fw-bold">Daftar Standard Operating Procedure (SOP)</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Form tambah SOP -->
    <form action="{{ route('admin.sops.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="row g-3 align-items-center">
            <div class="col-md-3">
                <input type="text" name="keterangan" class="form-control" placeholder="Keterangan" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="tujuan" class="form-control" placeholder="Tujuan" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="ruang_lingkup" class="form-control" placeholder="Ruang Lingkup" required>
            </div>
            <div class="col-md-3 text-end">
                <button type="submit" class="btn btn-primary">Tambah SOP</button>
            </div>
        </div>
    </form>

    <!-- Tabel Data -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="text-center bg-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Keterangan</th>
                    <th>Tujuan</th>
                    <th>Ruang Lingkup</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sops as $index => $sop)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $sop->keterangan }}</td>
                        <td>{{ $sop->tujuan }}</td>
                        <td>{{ $sop->ruang_lingkup }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.sops.edit', $sop->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ route('admin.sops.destroy', $sop->id) }}" class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin ingin menghapus data ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data SOP.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
