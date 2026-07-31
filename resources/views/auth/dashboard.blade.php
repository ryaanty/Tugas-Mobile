@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h3 class="mb-4 font-weight-bold">
        Dashboard
    </h3>

    <div class="row">

        <!-- Mahasiswa -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-0">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Mahasiswa
                            </small>

                            <h2 class="font-weight-bold">
                                {{ \App\Models\Mahasiswa::count() }}
                            </h2>

                        </div>

                        <div class="text-primary" style="font-size:45px;">
                            <i class="fas fa-user-graduate"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- Dosen -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-0">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Dosen
                            </small>

                            <h2 class="font-weight-bold">
                                {{ \App\Models\Dosen::count() }}
                            </h2>

                        </div>

                        <div class="text-success" style="font-size:45px;">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- Mata Kuliah -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-0">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                Mata Kuliah
                            </small>

                            <h2 class="font-weight-bold">
                                {{ \App\Models\MataKuliah::count() }}
                            </h2>

                        </div>

                        <div class="text-warning" style="font-size:45px;">
                            <i class="fas fa-book"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- KRS -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow border-0">
                <div class="card-body">

                    <div class="d-flex justify-content-between">

                        <div>

                            <small class="text-muted">
                                KRS
                            </small>

                            <h2 class="font-weight-bold">
                                {{ \App\Models\Krs::count() }}
                            </h2>

                        </div>

                        <div class="text-danger" style="font-size:45px;">
                            <i class="fas fa-clipboard-list"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="card shadow border-0">

        <div class="card-header bg-white">

            <h5 class="mb-0">
                Selamat Datang
            </h5>

        </div>

        <div class="card-body">

            <h4>

                Halo,

                <b>{{ Auth::user()->name }}</b>

            </h4>

            <p class="text-muted">

                Selamat datang di Sistem Informasi Mahasiswa.

                Gunakan menu di sebelah kiri untuk mengelola data.

            </p>

        </div>

    </div>

</div>

@endsection