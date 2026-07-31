@extends('layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Tambah Hak Akses</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('store-hak-akses') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Role</label>
                <input type="text" name="role" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" required></textarea>
            </div>

            <button class="btn btn-success">Simpan</button>

            <a href="{{ route('hak-akses') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection