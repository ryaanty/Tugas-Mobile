@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Dashboard Operator
    </h1>

    <div class="row">

        <div class="col-md-4">
            <div class="card border-left-primary shadow mb-4">
                <div class="card-body">
                    <h5>Total Mahasiswa</h5>
                    <h2>{{ \App\Models\Mahasiswa::count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-left-success shadow mb-4">
                <div class="card-body">
                    <h5>Total Dosen</h5>
                    <h2>{{ \App\Models\Dosen::count() }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            Menu Operator
        </div>

        <div class="card-body">

            <a href="/data-mahasiswa" class="btn btn-primary">
                Data Mahasiswa
            </a>

            <a href="/dosen" class="btn btn-success">
                Data Dosen
            </a>

            <a href="/mata-kuliah" class="btn btn-warning">
                Mata Kuliah
            </a>

        </div>
    </div>

</div>

@endsection