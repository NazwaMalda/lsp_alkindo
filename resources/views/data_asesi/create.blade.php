@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Tambah Data Asesi</div>
        <div class="card-body">
            <form action="{{ route('asesi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Klasifikasi</label>
                        <input type="text" name="klasifikasi" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Subklasifikasi</label>
                        <input type="text" name="subklasifikasi" class="form-control" required>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label>Skema (Jabatan Kerja)</label>
                    <input type="text" name="skema_jabker" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Jenjang</label>
                        <input type="number" name="jenjang" class="form-coltrol" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Masa Berlaku</label>
                        <input type="date" name="masa_berlaku" class="form-control" required>
                    </div>
                </div>
                {{-- <div class="form-group mb-3">
                    <label>File Sertifikat (PDF)</label>
                    <input type="file" name="file_dokumen" class="form-control">
                </div> --}}
                <a href="{{ route('asesi.index') }}" class="btn btn-danger">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan Data</button>
            </form>
        </div>
    </div>
</div>
@endsection