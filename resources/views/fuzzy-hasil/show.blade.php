@extends('layouts.app')

@section('content')

@php
    $kriteria = $fuzzyHasil->kriteria_input ?? [];
    $fuzifikasi = $kriteria['fuzifikasi'] ?? null;
    $ruleAktif = $kriteria['rule_aktif'] ?? [];
    $defuzifikasi = $kriteria['defuzifikasi'] ?? null;
@endphp

<div class="card shadow mb-4">

    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">
            Detail Hasil Fuzzy - {{ $fuzzyHasil->mahasiswa->nama ?? '-' }}
        </h4>
        <a href="{{ route('fuzzy-hasil.index') }}" class="btn btn-light btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="card-body">

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Kehadiran</h6>
                        <h4>{{ $fuzzyHasil->persentase_kehadiran }}%</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Rata-rata Nilai</h6>
                        <h4>{{ $fuzzyHasil->rata_rata_nilai }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Hasil Fuzzy (Crisp)</h6>
                        <h4>{{ $fuzzyHasil->hasil_fuzzy }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Status</h6>
                        <h4>
                            @php
                                $badge = match($fuzzyHasil->status_kelulusan) {
                                    'Sangat Baik' => 'badge-success',
                                    'Baik' => 'badge-primary',
                                    'Cukup' => 'badge-warning',
                                    default => 'badge-danger',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ $fuzzyHasil->status_kelulusan }}</span>
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        @if($fuzzyHasil->rekomendasi)
        <div class="alert alert-info">
            <strong>Rekomendasi:</strong> {{ $fuzzyHasil->rekomendasi }}
        </div>
        @endif

        @if($fuzifikasi)
        <h5 class="mt-4">1. Fuzifikasi</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Variabel</th>
                        <th>Rendah</th>
                        <th>Sedang</th>
                        <th>Tinggi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Kehadiran</td>
                        <td>{{ $fuzifikasi['kehadiran']['rendah'] ?? '-' }}</td>
                        <td>{{ $fuzifikasi['kehadiran']['sedang'] ?? '-' }}</td>
                        <td>{{ $fuzifikasi['kehadiran']['tinggi'] ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td>Nilai</td>
                        <td>{{ $fuzifikasi['nilai']['rendah'] ?? '-' }}</td>
                        <td>{{ $fuzifikasi['nilai']['sedang'] ?? '-' }}</td>
                        <td>{{ $fuzifikasi['nilai']['tinggi'] ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

        @if(count($ruleAktif))
        <h5 class="mt-4">2. Inferensi (Rule yang Aktif)</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Rule</th>
                        <th>Alpha (Derajat Keaktifan)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ruleAktif as $rule)
                    <tr>
                        <td>{{ $rule['rule'] }}</td>
                        <td>{{ $rule['alpha'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        @if($defuzifikasi)
        <h5 class="mt-4">3. Defuzifikasi</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="width: 250px;">Metode Centroid</th>
                        <td>{{ $defuzifikasi['centroid'] }}</td>
                    </tr>
                    <tr>
                        <th>Metode Mean of Maximum</th>
                        <td>{{ $defuzifikasi['mean_of_maximum'] }}</td>
                    </tr>
                    <tr>
                        <th>Metode yang Digunakan</th>
                        <td>{{ ucfirst($defuzifikasi['metode_digunakan']) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif

    </div>

</div>

@endsection
