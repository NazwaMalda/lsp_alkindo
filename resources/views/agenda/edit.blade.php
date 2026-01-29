@extends('layouts.app')

@section('title', 'Edit Data Agenda')

@section('content')

<div class="container">
    <a href="/admin/agendas" class="btn btn-primary mb-1">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="row">
        <div class="col-md-12">
            <form action="{{ route('agendas.update', $agenda->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
                <div class="form-group">
                    <label for="">judul</label>
                    <textarea name="judul" id="" cols="30" rows="5" class="form-control" placeholder="judul">{{ $agenda->judul }}</textarea>
                </div>
                @error('judul')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Subjudul</label>
                    <textarea name="subjudul" id="" cols="30" rows="5" class="form-control" placeholder="Subjudul">{{ $agenda->subjudul }}</textarea>
                </div>
                @error('email')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Date</label>
                    <textarea name="date" id="" cols="30" rows="5" class="form-control" placeholder="Date">{{ $agenda->date }}</textarea>
                </div>
                @error('date')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Agenda</label>
                    <textarea name="agenda" id="" cols="30" rows="5" class="form-control" placeholder="Agenda">{{ $agenda->agenda }}</textarea>
                </div>
                @error('agenda')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Tuk</label>
                    <textarea name="tuk" id="" cols="30" rows="5" class="form-control" placeholder="Tuk">{{ $agenda->tuk }}</textarea>
                </div>
                @error('tuk')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Date 1</label>
                    <textarea name="date_1" id="" cols="30" rows="5" class="form-control" placeholder="Date 1">{{ $agenda->date_1 }}</textarea>
                </div>
                @error('date_1')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Agenda 1</label>
                    <textarea name="agenda_1" id="" cols="30" rows="5" class="form-control" placeholder="Agenda 1">{{ $agenda->agenda_1 }}</textarea>
                </div>
                @error('agenda_1')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Tuk 1</label>
                    <textarea name="tuk_1" id="" cols="30" rows="5" class="form-control" placeholder="Tuk 1">{{ $agenda->tuk_1 }}</textarea>
                </div>
                @error('tuk_1')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Date 2</label>
                    <textarea name="date_2" id="" cols="30" rows="5" class="form-control" placeholder="Date 2">{{ $agenda->date_2 }}</textarea>
                </div>
                @error('date_2')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Agenda 2</label>
                    <textarea name="agenda_2" id="" cols="30" rows="5" class="form-control" placeholder="Agenda 2">{{ $agenda->agenda_2 }}</textarea>
                </div>
                @error('agenda_2')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <label for="">Tuk 2</label>
                    <textarea name="tuk_2" id="" cols="30" rows="5" class="form-control" placeholder="Tuk 2">{{ $agenda->tuk_2 }}</textarea>
                </div>
                @error('tuk_2')
                <small style="color:red">{{ $message }}</small>
                @enderror

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
