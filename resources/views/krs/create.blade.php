@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Tambah KRS</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('store-krs') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Mahasiswa</label>

                <select name="mahasiswa_id"
                        class="form-control"
                        required>

                    <option value="">
                        Pilih Mahasiswa
                    </option>

                    @foreach($mahasiswa as $mhs)

                    <option value="{{ $mhs->id }}">
                        {{ $mhs->nama }}
                    </option>

                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label>Mata Kuliah</label>
                <input type="text"
                       name="mata_kuliah"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>SKS</label>
                <input type="number"
                       name="sks"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Semester</label>
                <input type="text"
                       name="semester"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Tahun Ajaran</label>
                <input type="text"
                       name="tahun_ajaran"
                       class="form-control"
                       placeholder="2025/2026"
                       required>
            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('krs') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection