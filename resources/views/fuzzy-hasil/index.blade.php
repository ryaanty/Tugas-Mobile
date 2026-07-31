@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
</div>
@endif

<div class="card shadow mb-4">

    <div class="card-header py-3 bg-primary text-white">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h4 class="mb-0 font-weight-bold">
                Hasil Analisis Fuzzy Mamdani
            </h4>

            <div>
                <form action="{{ route('fuzzy-hasil.proses-semua') }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Proses ulang fuzzy untuk SEMUA mahasiswa?')">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm shadow-sm">
                        <i class="fas fa-sync mr-1"></i> Proses Semua Mahasiswa
                    </button>
                </form>

                <a href="{{ route('fuzzy-hasil.create') }}" class="btn btn-light btn-sm shadow-sm">
                    <i class="fas fa-plus mr-1"></i> Proses Satu Mahasiswa
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover text-nowrap">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Kehadiran (%)</th>
                        <th>Rata-rata Nilai</th>
                        <th>Hasil Fuzzy</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fuzzyHasil as $no => $f)
                    <tr>
                        <td>{{ $no + 1 }}</td>
                        <td>{{ $f->mahasiswa->nama ?? '-' }}</td>
                        <td>{{ $f->persentase_kehadiran }}</td>
                        <td>{{ $f->rata_rata_nilai }}</td>
                        <td>{{ $f->hasil_fuzzy }}</td>
                        <td class="text-center">
                            @php
                                $badge = match($f->status_kelulusan) {
                                    'Sangat Baik' => 'badge-success',
                                    'Baik' => 'badge-primary',
                                    'Cukup' => 'badge-warning',
                                    default => 'badge-danger',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ $f->status_kelulusan }}</span>
                        </td>
                        <td class="text-center align-middle" style="min-width: 170px;">
                            <div class="d-flex justify-content-center align-items-center">
                                <a href="{{ route('fuzzy-hasil.show', $f->id) }}" class="btn btn-info btn-sm mr-1">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                <form action="{{ route('fuzzy-hasil.destroy', $f->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus hasil fuzzy ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada hasil fuzzy yang diproses.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
