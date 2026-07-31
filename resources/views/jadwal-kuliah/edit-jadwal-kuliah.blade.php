@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header bg-warning text-white">
        <h4 class="mb-0">Edit Jadwal Kuliah</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('update-jadwal-kuliah', $jadwal->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Hari</label>
                <input type="text" name="hari" class="form-control"
                       value="{{ $jadwal->hari }}" required>
            </div>

            <div class="form-group">
                <label>Jam Mulai</label>
                <input type="time" name="jam_mulai" class="form-control"
                       value="{{ $jadwal->jam_mulai }}" required>
            </div>

            <div class="form-group">
                <label>Jam Selesai</label>
                <input type="time" name="jam_selesai" class="form-control"
                       value="{{ $jadwal->jam_selesai }}" required>
            </div>

            <div class="form-group">
                <label>Mata Kuliah</label>
                <input type="text" name="mata_kuliah" class="form-control"
                       value="{{ $jadwal->mata_kuliah }}" required>
            </div>

            <div class="form-group">
                <label>Dosen</label>
                <input type="text" name="dosen" class="form-control"
                       value="{{ $jadwal->dosen }}" required>
            </div>

            <div class="form-group">
                <label>Ruangan</label>
                <input type="text" name="ruangan" class="form-control"
                       value="{{ $jadwal->ruangan }}" required>
            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('jadwal-kuliah') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection