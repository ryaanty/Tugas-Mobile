@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Proses Fuzzy Mamdani</h4>
    </div>

    <div class="card-body">

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('fuzzy-hasil.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Mahasiswa</label>
                <select name="mahasiswa_id" class="form-control" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach($mahasiswa as $m)
                        <option value="{{ $m->id }}" {{ old('mahasiswa_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->nim }} - {{ $m->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Metode Defuzifikasi</label>
                <select name="metode" class="form-control">
                    <option value="centroid">Centroid</option>
                    <option value="mom">Mean of Maximum</option>
                </select>
            </div>

            <small class="form-text text-muted mb-3 d-block">
                Persentase kehadiran dan rata-rata nilai akan dihitung otomatis
                dari data absensi dan nilai mahasiswa yang dipilih.
            </small>

            <button class="btn btn-primary">
                <i class="fas fa-calculator mr-1"></i> Proses
            </button>

        </form>

    </div>

</div>

@endsection
