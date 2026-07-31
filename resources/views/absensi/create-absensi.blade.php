@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Tambah Absensi</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('store-absensi') }}" method="POST">

            @csrf

            <!-- MAHASISWA -->
            <div class="form-group">
                <label>Mahasiswa</label>
                <select name="mahasiswa_id" class="form-control" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach($mahasiswa as $m)
                        <option value="{{ $m->id }}">
                            {{ $m->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- JADWAL -->
            <div class="form-group">
                <label>Jadwal Kuliah</label>
                <select name="jadwal_id" class="form-control" required>
                    <option value="">-- Pilih Jadwal --</option>
                    @foreach($jadwal as $j)
                        <option value="{{ $j->id }}">
                            {{ $j->mata_kuliah }} - {{ $j->hari }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- TANGGAL -->
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <!-- STATUS -->
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpha">Alpha</option>
                </select>
            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

        </form>

    </div>

</div>

@endsection