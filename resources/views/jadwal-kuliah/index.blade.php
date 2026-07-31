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
    <div class="card-header py-3 bg-primary d-flex justify-content-between align-items-center">

        <h4 class="m-0 font-weight-bold text-white">
            Data Jadwal Kuliah
        </h4>

        <a href="{{ route('create-jadwal-kuliah') }}"
           class="btn btn-light btn-sm">

            <i class="fas fa-plus mr-1"></i>
            Tambah Jadwal

        </a>

    </div>

    <!-- BODY -->
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

    <tr>

        <th>No</th>
        <th>Mata Kuliah</th>
        <th>Dosen</th>
        <th>Hari</th>
        <th>Jam Mulai</th>
        <th>Jam Selesai</th>
        <th>Ruangan</th>

        <th class="text-center">
            Aksi
        </th>

    </tr>

</thead>

                <tbody>

    @forelse($jadwal as $key => $j)

    <tr>

        <td>{{ $key + 1 }}</td>

        <td>{{ $j->mata_kuliah }}</td>

        <td>{{ $j->dosen }}</td>

        <td>{{ $j->hari }}</td>

        <td>{{ $j->jam_mulai }}</td>

        <td>{{ $j->jam_selesai }}</td>

        <td>{{ $j->ruangan }}</td>

                        <!-- BUTTON AKSI -->
                        <td class="text-center align-middle"
                            style="min-width: 170px;">

                            <div class="d-flex justify-content-center align-items-center">

                                <!-- EDIT -->
                                <a href="{{ route('edit-jadwal-kuliah', $j->id) }}"
                                   class="btn btn-warning btn-sm mr-1">

                                    <i class="fas fa-edit"></i>
                                    Edit

                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('delete-jadwal-kuliah', $j->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus jadwal ini?')">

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

                        <td colspan="8"
                            class="text-center text-muted">

                            Belum ada data jadwal kuliah.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection