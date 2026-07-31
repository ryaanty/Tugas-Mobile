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
                Data Mahasiswa
            </h4>

            <a href="{{ route('create-mahasiswa') }}"
               class="btn btn-light btn-sm shadow-sm">

                <i class="fas fa-plus mr-1"></i>
                Tambah Mahasiswa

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
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>Agama</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Email</th>
                        <th>Prodi</th>
                        <th>Fakultas</th>
                        <th>Angkatan</th>
                        <th>Semester</th>
                        <th>Kelas</th>
                        <th>Status</th>

                        <!-- AKSI -->
                        <th class="text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($mahasiswa as $no => $m)

                    <tr>

                        <td>{{ $no + 1 }}</td>
                        <td>{{ $m->nim }}</td>
                        <td>{{ $m->nama }}</td>
                        <td>{{ $m->tempat_lahir }}</td>
                        <td>{{ $m->tanggal_lahir }}</td>
                        <td>{{ $m->jenis_kelamin }}</td>
                        <td>{{ $m->agama }}</td>
                        <td>{{ $m->alamat }}</td>
                        <td>{{ $m->no_hp }}</td>
                        <td>{{ $m->email }}</td>
                        <td>{{ $m->prodi }}</td>
                        <td>{{ $m->fakultas }}</td>
                        <td>{{ $m->angkatan }}</td>
                        <td>{{ $m->semester }}</td>
                        <td>{{ $m->kelas }}</td>

                        <!-- STATUS (FIX RAPI + KONSISTEN) -->
                        <td class="text-center">

                            @if($m->status_mahasiswa == 'Aktif')

                                <span class="badge badge-success">
                                    Aktif
                                </span>

                            @else

                                <span class="badge badge-secondary">
                                    Tidak Aktif
                                </span>

                            @endif

                        </td>

                        <!-- AKSI (FIX KONSISTEN SB ADMIN) -->
                        <td class="text-center align-middle"
                            style="min-width: 170px;">

                            <div class="d-flex justify-content-center align-items-center">

                                <!-- EDIT -->
                                <a href="{{ route('edit-mahasiswa', $m->id) }}"
                                   class="btn btn-warning btn-sm mr-1">

                                    <i class="fas fa-edit"></i>
                                    Edit

                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('delete-mahasiswa', $m->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus data mahasiswa ini?')">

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

                        <td colspan="17"
                            class="text-center text-muted">

                            Belum ada data mahasiswa.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection