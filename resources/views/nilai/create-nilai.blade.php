@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        Tambah Nilai
    </div>

    <div class="card-body">

        <form action="{{ route('store-nilai') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Mahasiswa</label>
                <select name="mahasiswa_id" class="form-control">
                    @foreach($mahasiswa as $m)
                        <option value="{{ $m->id }}">{{ $m->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Mata Kuliah</label>
                <input type="text" name="mata_kuliah" class="form-control">
            </div>

            <div class="form-group">
                <label>Tugas</label>
                <input type="number" name="tugas" class="form-control">
            </div>

            <div class="form-group">
                <label>UTS</label>
                <input type="number" name="uts" class="form-control">
            </div>

            <div class="form-group">
                <label>UAS</label>
                <input type="number" name="uas" class="form-control">
            </div>

            <button class="btn btn-success">Simpan</button>

        </form>

    </div>
</div>

@endsection