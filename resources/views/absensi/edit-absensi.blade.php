@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header bg-warning">
        <h4 class="mb-0">Edit Absensi</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('update-absensi', $absensi->id) }}" method="POST">

            @csrf
            @method('PUT')

            <!-- MAHASISWA -->
            <div class="form-group">
                <label>Mahasiswa</label>
                <select name="mahasiswa_id" class="form-control">
                    @foreach($mahasiswa as $m)
                        <option value="{{ $m->id }}"
                            {{ $absensi->mahasiswa_id == $m->id ? 'selected' : '' }}>
                            {{ $m->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- JADWAL -->
            <div class="form-group">
                <label>Jadwal</label>
                <select name="jadwal_id" class="form-control">
                    @foreach($jadwal as $j)
                        <option value="{{ $j->id }}"
                            {{ $absensi->jadwal_id == $j->id ? 'selected' : '' }}>
                            {{ $j->mata_kuliah }} - {{ $j->hari }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- TANGGAL -->
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal"
                       value="{{ $absensi->tanggal }}"
                       class="form-control">
            </div>

            <!-- STATUS -->
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Hadir" {{ $absensi->status == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="Izin" {{ $absensi->status == 'Izin' ? 'selected' : '' }}>Izin</option>
                    <option value="Sakit" {{ $absensi->status == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="Alpha" {{ $absensi->status == 'Alpha' ? 'selected' : '' }}>Alpha</option>
                </select>
            </div>

            <button class="btn btn-success">
                Update
            </button>

        </form>

    </div>

</div>

@endsection