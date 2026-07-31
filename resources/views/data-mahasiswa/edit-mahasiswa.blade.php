@extends('layouts.app')

@section('content')

<div class="card shadow mb-4">

    <div class="card-header py-3 bg-warning">
        <h4 class="m-0 font-weight-bold text-dark">
            Edit Mahasiswa
        </h4>
    </div>

    <div class="card-body">

        <form action="{{ route('update-mahasiswa', $mahasiswa->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>NIM</label>
                    <input type="text"
                           name="nim"
                           class="form-control"
                           value="{{ $mahasiswa->nim }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Nama</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ $mahasiswa->nama }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Tempat Lahir</label>
                    <input type="text"
                           name="tempat_lahir"
                           class="form-control"
                           value="{{ $mahasiswa->tempat_lahir }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Tanggal Lahir</label>
                    <input type="date"
                           name="tanggal_lahir"
                           class="form-control"
                           value="{{ $mahasiswa->tanggal_lahir }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Jenis Kelamin</label>

                    <select name="jenis_kelamin" class="form-control">

                        <option value="Laki-laki"
                            {{ $mahasiswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            {{ $mahasiswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>

                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Agama</label>
                    <input type="text"
                           name="agama"
                           class="form-control"
                           value="{{ $mahasiswa->agama }}">
                </div>

                <div class="col-md-12 mb-3">
                    <label>Alamat</label>

                    <textarea name="alamat"
                              class="form-control"
                              rows="3">{{ $mahasiswa->alamat }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label>No HP</label>
                    <input type="text"
                           name="no_hp"
                           class="form-control"
                           value="{{ $mahasiswa->no_hp }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ $mahasiswa->email }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Prodi</label>
                    <input type="text"
                           name="prodi"
                           class="form-control"
                           value="{{ $mahasiswa->prodi }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Fakultas</label>
                    <input type="text"
                           name="fakultas"
                           class="form-control"
                           value="{{ $mahasiswa->fakultas }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Angkatan</label>
                    <input type="text"
                           name="angkatan"
                           class="form-control"
                           value="{{ $mahasiswa->angkatan }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Semester</label>
                    <input type="text"
                           name="semester"
                           class="form-control"
                           value="{{ $mahasiswa->semester }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Kelas</label>
                    <input type="text"
                           name="kelas"
                           class="form-control"
                           value="{{ $mahasiswa->kelas }}">
                </div>

                <div class="col-md-12 mb-4">
                    <label>Status Mahasiswa</label>

                    <select name="status_mahasiswa" class="form-control">

                        <option value="Aktif"
                            {{ $mahasiswa->status_mahasiswa == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            {{ $mahasiswa->status_mahasiswa == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>
                </div>

            </div>

            <button type="submit" class="btn btn-success">
                Update
            </button>

            <a href="{{ route('data-mahasiswa') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection