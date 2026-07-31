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
            Data Mata Kuliah
        </h4>

        <a href="{{ route('create-mata-kuliah') }}"
           class="btn btn-light btn-sm">

            <i class="fas fa-plus mr-1"></i>
            Tambah Mata Kuliah

        </a>

    </div>

    <!-- BODY -->
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>

                        <!-- AKSI -->
                        <th class="text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($matakuliah as $key => $mk)

                    <tr>

                        <td>{{ $key + 1 }}</td>

                        <td>{{ $mk->kode_mk }}</td>

                        <td>{{ $mk->nama_mk }}</td>

                        <td>{{ $mk->sks }}</td>

                        <td>{{ $mk->semester }}</td>

                        <!-- BUTTON AKSI -->
                        <td class="text-center align-middle"
                            style="min-width: 170px;">

                            <div class="d-flex justify-content-center align-items-center gap-1">

                                <!-- BUTTON EDIT -->
                                <a href="{{ route('edit-mata-kuliah', $mk->id) }}"
                                   class="btn btn-warning btn-sm mr-1">

                                    <i class="fas fa-edit"></i>
                                    Edit

                                </a>

                                <!-- BUTTON HAPUS -->
                                <form action="{{ route('delete-mata-kuliah', $mk->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus data mata kuliah ini?')">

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

                            Belum ada data mata kuliah.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection