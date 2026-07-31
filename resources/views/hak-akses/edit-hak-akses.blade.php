@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header bg-warning text-white">
        <h4 class="mb-0">Edit Hak Akses</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('update-hak-akses', $hakakses->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label>Role</label>
                <input type="text"
                       name="role"
                       value="{{ $hakakses->role }}"
                       class="form-control"
                       required>
            </div>

            <div class="form-group mb-3">
                <label>Deskripsi</label>
                <input type="text"
                       name="deskripsi"
                       value="{{ $hakakses->deskripsi }}"
                       class="form-control"
                       required>
            </div>

            <div class="form-group mb-3">

                <label class="fw-bold">Hak Akses</label>

                <div class="form-check">
                    <input type="checkbox"
                           name="view"
                           class="form-check-input"
                           {{ $hakakses->view ? 'checked' : '' }}>

                    <label class="form-check-label">
                        View
                    </label>
                </div>

                <div class="form-check">
                    <input type="checkbox"
                           name="create"
                           class="form-check-input"
                           {{ $hakakses->create ? 'checked' : '' }}>

                    <label class="form-check-label">
                        Create
                    </label>
                </div>

                <div class="form-check">
                    <input type="checkbox"
                           name="update"
                           class="form-check-input"
                           {{ $hakakses->update ? 'checked' : '' }}>

                    <label class="form-check-label">
                        Update
                    </label>
                </div>

                <div class="form-check">
                    <input type="checkbox"
                           name="delete"
                           class="form-check-input"
                           {{ $hakakses->delete ? 'checked' : '' }}>

                    <label class="form-check-label">
                        Delete
                    </label>
                </div>

                <div class="form-check">
                    <input type="checkbox"
                           name="manage_user"
                           class="form-check-input"
                           {{ $hakakses->manage_user ? 'checked' : '' }}>

                    <label class="form-check-label">
                        Manage User
                    </label>
                </div>

            </div>

            <div class="form-group mb-3">

                <label>Status</label>

                <select name="status" class="form-control">

                    <option value="Aktif"
                        {{ $hakakses->status == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="Nonaktif"
                        {{ $hakakses->status == 'Nonaktif' ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>

            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('hak-akses') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection