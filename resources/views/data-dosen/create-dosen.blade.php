@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header py-3 bg-primary">
        <h6 class="m-0 font-weight-bold text-white">
            Tambah Data Dosen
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

        <form action="{{ route('store-dosen') }}" method="POST">

            @csrf

            <!-- NIDN -->
            <div class="form-group row">

                <label class="col-sm-3 col-form-label font-weight-bold">
                    NIDN
                </label>

                <div class="col-sm-9">

                    <input type="text"
                           name="nidn"
                           class="form-control"
                           value="{{ old('nidn') }}"
                           placeholder="Masukkan NIDN"
                           required>

                </div>

            </div>


            <!-- Nama -->
            <div class="form-group row">

                <label class="col-sm-3 col-form-label font-weight-bold">
                    Nama
                </label>

                <div class="col-sm-9">

                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ old('nama') }}"
                           placeholder="Masukkan nama dosen"
                           required>

                </div>

            </div>


            <!-- Email -->
            <div class="form-group row">

                <label class="col-sm-3 col-form-label font-weight-bold">
                    Email
                </label>

                <div class="col-sm-9">

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email"
                           required>

                </div>

            </div>


            <!-- No HP -->
            <div class="form-group row">

                <label class="col-sm-3 col-form-label font-weight-bold">
                    No HP
                </label>

                <div class="col-sm-9">

                    <input type="text"
                           name="no_hp"
                           class="form-control"
                           value="{{ old('no_hp') }}"
                           placeholder="Masukkan nomor HP"
                           required>

                </div>

            </div>


            <!-- Program Studi -->
            <div class="form-group row">

                <label class="col-sm-3 col-form-label font-weight-bold">
                    Program Studi
                </label>

                <div class="col-sm-9">

                    <input type="text"
                           name="prodi"
                           class="form-control"
                           value="{{ old('prodi') }}"
                           placeholder="Masukkan program studi"
                           required>

                </div>

            </div>


            <!-- Fakultas -->
            <div class="form-group row">

                <label class="col-sm-3 col-form-label font-weight-bold">
                    Fakultas
                </label>

                <div class="col-sm-9">

                    <input type="text"
                           name="fakultas"
                           class="form-control"
                           value="{{ old('fakultas') }}"
                           placeholder="Masukkan fakultas"
                           required>

                </div>

            </div>


            <!-- Status -->
            <div class="form-group row">

                <label class="col-sm-3 col-form-label font-weight-bold">
                    Status
                </label>

                <div class="col-sm-9">

                    <select name="status"
                            class="form-control"
                            required>

                        <option value="">
                            -- Pilih Status --
                        </option>

                        <option value="Aktif"
                            {{ old('status') == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>

                </div>

            </div>


            <!-- Alamat -->
            <div class="form-group row">

                <label class="col-sm-3 col-form-label font-weight-bold">
                    Alamat
                </label>

                <div class="col-sm-9">

                    <textarea name="alamat"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan alamat"
                              required>{{ old('alamat') }}</textarea>

                </div>

            </div>


            <!-- Button -->
            <div class="form-group row">

                <div class="col-sm-9 offset-sm-3">

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fas fa-save mr-1"></i>
                        Simpan

                    </button>

                    <a href="{{ route('data-dosen') }}"
                       class="btn btn-secondary">

                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection