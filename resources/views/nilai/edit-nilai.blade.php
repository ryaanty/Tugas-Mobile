@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Nilai</h4>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <form action="{{ route('update-nilai', $nilai->id) }}" method="POST">

                @csrf
                @method('PUT')

                <!-- MAHASISWA -->
                <div class="mb-3">

                    <label>Mahasiswa</label>

                    <select name="mahasiswa_id" class="form-control" required>

                        @foreach($mahasiswa as $m)

                            <option value="{{ $m->id }}"
                                {{ $nilai->mahasiswa_id == $m->id ? 'selected' : '' }}>

                                {{ $m->nama }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- MATA KULIAH -->
                <div class="mb-3">

                    <label>Mata Kuliah</label>

                    <input type="text"
                           name="mata_kuliah"
                           class="form-control"
                           value="{{ $nilai->mata_kuliah }}"
                           required>

                </div>

                <!-- TUGAS -->
                <div class="mb-3">

                    <label>Tugas</label>

                    <input type="number"
                           name="tugas"
                           class="form-control"
                           value="{{ $nilai->tugas }}"
                           required>

                </div>

                <!-- UTS -->
                <div class="mb-3">

                    <label>UTS</label>

                    <input type="number"
                           name="uts"
                           class="form-control"
                           value="{{ $nilai->uts }}"
                           required>

                </div>

                <!-- UAS -->
                <div class="mb-3">

                    <label>UAS</label>

                    <input type="number"
                           name="uas"
                           class="form-control"
                           value="{{ $nilai->uas }}"
                           required>

                </div>

                <!-- NILAI AKHIR -->
                <div class="mb-3">

                    <label>Nilai Akhir</label>

                    <input type="number"
                           name="nilai_akhir"
                           class="form-control"
                           value="{{ $nilai->nilai_akhir }}"
                           required>

                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn btn-success">
                    Update
                </button>

                <a href="{{ route('nilai') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

@endsection