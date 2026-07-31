@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header py-3 bg-warning">
        <h6 class="m-0 font-weight-bold text-white">
            Edit Data Dosen
        </h6>
    </div>

    <div class="card-body">

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('update-dosen', $dosen->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">NIDN</label>
                <div class="col-sm-9">
                    <input type="text" name="nidn"
                           class="form-control @error('nidn') is-invalid @enderror"
                           value="{{ old('nidn', $dosen->nidn) }}" required>
                    @error('nidn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Nama</label>
                <div class="col-sm-9">
                    <input type="text" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $dosen->nama) }}" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Email</label>
                <div class="col-sm-9">
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $dosen->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">No HP</label>
                <div class="col-sm-9">
                    <input type="text" name="no_hp"
                           class="form-control @error('no_hp') is-invalid @enderror"
                           value="{{ old('no_hp', $dosen->no_hp) }}">
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Program Studi</label>
                <div class="col-sm-9">
                    <input type="text" name="prodi"
                           class="form-control @error('prodi') is-invalid @enderror"
                           value="{{ old('prodi', $dosen->prodi) }}" required>
                    @error('prodi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Fakultas</label>
                <div class="col-sm-9">
                    <input type="text" name="fakultas"
                           class="form-control @error('fakultas') is-invalid @enderror"
                           value="{{ old('fakultas', $dosen->fakultas) }}" required>
                    @error('fakultas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-3 col-form-label font-weight-bold">Status</label>
                <div class="col-sm-9">
                    <select name="status_dosen" class="form-control @error('status_dosen') is-invalid @enderror" required>

                        <option value="Aktif"
                            {{ old('status_dosen', $dosen->status_dosen) === 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            {{ old('status_dosen', $dosen->status_dosen) === 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-9 offset-sm-3">
                    <button type="submit" class="btn btn-warning mr-2">
                        <i class="fas fa-save mr-1"></i> Update
                    </button>
                    <a href="{{ route('data-dosen') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </div>

        </form>

    </div>

</div>

@endsection
