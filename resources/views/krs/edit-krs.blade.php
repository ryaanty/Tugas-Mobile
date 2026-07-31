@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Edit KRS</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('update-krs',$krs->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Mata Kuliah</label>
                <input type="text"
                       name="mata_kuliah"
                       class="form-control"
                       value="{{ $krs->mata_kuliah }}"
                       required>
            </div>

            <div class="mb-3">
                <label>SKS</label>
                <input type="number"
                       name="sks"
                       class="form-control"
                       value="{{ $krs->sks }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Semester</label>
                <input type="text"
                       name="semester"
                       class="form-control"
                       value="{{ $krs->semester }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Tahun Ajaran</label>
                <input type="text"
                       name="tahun_ajaran"
                       class="form-control"
                       value="{{ $krs->tahun_ajaran }}"
                       required>
            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('krs') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection