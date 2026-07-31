@extends('layouts.app')

@section('content')

<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">
Dashboard Dosen
</h1>

<div class="row">

<div class="col-md-4">

<div class="card border-left-success shadow mb-4">

<div class="card-body">

<h5>Total Mahasiswa</h5>

<h2>{{ \App\Models\Mahasiswa::count() }}</h2>

</div>

</div>

</div>

</div>

<div class="card shadow">

<div class="card-header bg-success text-white">

Menu Dosen

</div>

<div class="card-body">

<a href="/transaksi-nilai" class="btn btn-success">
Input Nilai
</a>

<a href="/data-mahasiswa" class="btn btn-primary">
Data Mahasiswa
</a>

</div>

</div>

</div>

@endsection