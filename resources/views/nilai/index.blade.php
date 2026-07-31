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
            Data Nilai
        </h4>

        <a href="{{ route('create-nilai') }}"
           class="btn btn-light btn-sm">

            <i class="fas fa-plus mr-1"></i>
            Tambah Nilai

        </a>

    </div>

    <!-- BODY -->
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th>No</th>
                        <th>Nama Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                        <th class="text-center">Grade</th>

                        <!-- AKSI -->
                        <th class="text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($nilai as $key => $n)

                    <tr>

                        <td>{{ $key + 1 }}</td>

                        <td>{{ $n->mahasiswa->nama }}</td>

                        <td>{{ $n->mata_kuliah }}</td>

                        <td>{{ $n->tugas }}</td>

                        <td>{{ $n->uts }}</td>

                        <td>{{ $n->uas }}</td>

                        <td>{{ $n->nilai_akhir }}</td>

                        <!-- GRADE -->
                        <td class="text-center align-middle">

                            @if($n->grade == 'A')
                                <span class="badge badge-success">{{ $n->grade }}</span>

                            @elseif($n->grade == 'B')
                                <span class="badge badge-primary">{{ $n->grade }}</span>

                            @elseif($n->grade == 'C')
                                <span class="badge badge-warning">{{ $n->grade }}</span>

                            @else
                                <span class="badge badge-danger">{{ $n->grade }}</span>
                            @endif

                        </td>

                        <!-- AKSI -->
                        <td class="text-center align-middle"
                            style="min-width: 170px;">

                            <div class="d-flex justify-content-center align-items-center">

                                <!-- EDIT -->
                                <a href="{{ route('edit-nilai', $n->id) }}"
                                   class="btn btn-warning btn-sm mr-1">

                                    <i class="fas fa-edit"></i>
                                    Edit

                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('delete-nilai', $n->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus data nilai ini?')">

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

                        <td colspan="9"
                            class="text-center text-muted">

                            Belum ada data nilai

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection