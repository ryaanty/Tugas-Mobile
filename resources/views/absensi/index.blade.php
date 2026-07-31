@extends('layouts.app')

@section('content')

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show" role="alert">

    {{ session('success') }}

    <button type="button"
            class="close"
            data-dismiss="alert">

        <span>&times;</span>

    </button>

</div>

@endif

<div class="card shadow mb-4">

    <!-- HEADER -->
    <div class="card-header py-3 bg-primary text-white">

        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <h4 class="mb-0 font-weight-bold">
                Data Absensi
            </h4>

            <a href="{{ route('create-absensi') }}"
               class="btn btn-light btn-sm shadow-sm">

                <i class="fas fa-plus mr-1"></i>
                Tambah Absensi

            </a>

        </div>

    </div>

    <!-- BODY -->
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover text-nowrap">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Jadwal</th>
                        <th>Tanggal</th>
                        <th>Status</th>

                        <th class="text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($absensi as $no => $a)

                    <tr>

                        <td>{{ $no + 1 }}</td>

                        <!-- FIX -->
                        <td>{{ $a->mahasiswa->nama }}</td>

                        <!-- FIX -->
                        <td>
                            {{ $a->jadwal->mata_kuliah }} - {{ $a->jadwal->hari }}
                        </td>

                        <td>{{ $a->tanggal }}</td>

                        <td class="text-center">

                            @if($a->status == 'Hadir')

                                <span class="badge badge-success">
                                    Hadir
                                </span>

                            @elseif($a->status == 'Izin')

                                <span class="badge badge-warning">
                                    Izin
                                </span>

                            @elseif($a->status == 'Sakit')

                                <span class="badge badge-info">
                                    Sakit
                                </span>

                            @else

                                <span class="badge badge-danger">
                                    Alfa
                                </span>

                            @endif

                        </td>

                        <td class="text-center align-middle"
                            style="min-width: 170px;">

                            <div class="d-flex justify-content-center align-items-center">

                                <a href="{{ route('edit-absensi', $a->id) }}"
                                   class="btn btn-warning btn-sm mr-1">

                                    <i class="fas fa-edit"></i>
                                    Edit

                                </a>

                                <form action="{{ route('delete-absensi', $a->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus data absensi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">

                                        <i class="fas fa-trash"></i>
                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6"
                            class="text-center text-muted">

                            Belum ada data absensi.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection