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
            Data KRS
        </h4>

        <a href="{{ route('create-krs') }}"
           class="btn btn-light btn-sm">

            <i class="fas fa-plus mr-1"></i>
            Tambah KRS

        </a>

    </div>

    <!-- BODY -->
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Tahun Ajaran</th>

                        <th class="text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($krs as $key => $item)

                    <tr>

                        <td>{{ $key + 1 }}</td>

                        <td>{{ $item->mahasiswa->nama }}</td>

                        <td>{{ $item->mata_kuliah }}</td>

                        <td>{{ $item->sks }}</td>

                        <td>{{ $item->semester }}</td>

                        <td>{{ $item->tahun_ajaran }}</td>

                        <!-- BUTTON AKSI -->
                        <td class="text-center align-middle"
                            style="min-width:170px;">

                            <div class="d-flex justify-content-center align-items-center">

                                <!-- EDIT -->
                                <a href="{{ route('edit-krs', $item->id) }}"
                                   class="btn btn-warning btn-sm mr-2">

                                    <i class="fas fa-edit"></i>
                                    Edit

                                </a>

                                <!-- HAPUS -->
                                <form action="{{ route('delete-krs', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus data ini?')">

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

                        <td colspan="7"
                            class="text-center text-muted">

                            Belum ada data KRS

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection