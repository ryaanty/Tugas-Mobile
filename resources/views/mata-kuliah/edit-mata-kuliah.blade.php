@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">

        <!-- HEADER -->
        <div class="card-header bg-warning text-dark">

            <h4 class="m-0 font-weight-bold">
                Edit Mata Kuliah
            </h4>

        </div>

        <!-- BODY -->
        <div class="card-body">

            <form action="{{ route('update-mata-kuliah', $matakuliah->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <!-- KODE MK -->
                <div class="mb-3">

                    <label class="form-label">
                        Kode Mata Kuliah
                    </label>

                    <input type="text"
                           name="kode_mk"
                           class="form-control"
                           value="{{ $matakuliah->kode_mk }}"
                           required>

                </div>

                <!-- NAMA MK -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama Mata Kuliah
                    </label>

                    <input type="text"
                           name="nama_mk"
                           class="form-control"
                           value="{{ $matakuliah->nama_mk }}"
                           required>

                </div>

                <!-- SKS -->
                <div class="mb-3">

                    <label class="form-label">
                        SKS
                    </label>

                    <input type="number"
                           name="sks"
                           class="form-control"
                           value="{{ $matakuliah->sks }}"
                           required>

                </div>

                <!-- SEMESTER -->
                <div class="mb-3">

                    <label class="form-label">
                        Semester
                    </label>

                    <input type="number"
                           name="semester"
                           class="form-control"
                           value="{{ $matakuliah->semester }}"
                           required>

                </div>

                <!-- BUTTON -->
                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-success">

                        <i class="fas fa-save mr-1"></i>
                        Update

                    </button>

                    <a href="{{ route('mata-kuliah') }}"
                       class="btn btn-secondary">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection