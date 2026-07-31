@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    <div class="card shadow mb-4">

        <!-- HEADER -->
        <div class="card-header py-3 bg-primary d-flex justify-content-between align-items-center">

            <h4 class="m-0 font-weight-bold text-white">
                Data Dosen
            </h4>

            <a href="{{ route('create-dosen') }}"
               class="btn btn-light btn-sm">

                <i class="fas fa-plus mr-1"></i>
                Tambah Dosen

            </a>

        </div>

        <!-- BODY -->
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover text-center">

                    <thead class="table-dark">

                        <tr>
                            <th>No</th>
                            <th>NIDN</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Prodi</th>
                            <th>Fakultas</th>
                            <th>Status</th>

                            <!-- AKSI -->
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($dosen as $no => $d)

                        <tr>

                            <td>{{ $no + 1 }}</td>
                            <td>{{ $d->nidn }}</td>
                            <td>{{ $d->nama }}</td>
                            <td>{{ $d->email }}</td>
                            <td>{{ $d->no_hp }}</td>
                            <td>{{ $d->prodi }}</td>
                            <td>{{ $d->fakultas }}</td>

                            <td>
                                <span class="badge badge-success">
                                    Aktif
                                </span>
                            </td>

                            <!-- AKSI (FIXED) -->
                            <td class="text-center align-middle"
                                style="min-width: 170px;">

                                <div class="d-flex justify-content-center align-items-center">

                                    <!-- EDIT -->
                                    <a href="{{ route('edit-dosen', $d->id) }}"
                                       class="btn btn-warning btn-sm mr-1">

                                        <i class="fas fa-edit"></i>
                                        Edit

                                    </a>

                                    <!-- DELETE -->
                                    <form action="{{ route('delete-dosen', $d->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus data dosen ini?')">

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
                            <td colspan="9" class="text-muted">
                                Data dosen belum ada
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection