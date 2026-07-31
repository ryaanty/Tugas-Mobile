@extends('layouts.app')

@section('content')

<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">
Dashboard Mahasiswa
</h1>

<div class="row">

<div class="col-md-4">

<div class="card border-left-info shadow mb-4">

<div class="card-body">

<h5>Status</h5>

<h2>Aktif</h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card border-left-warning shadow mb-4">

<div class="card-body">

<h5>Semester</h5>

<h2>4</h2>

</div>

</div>

</div>

</div>

<div class="card shadow">

<div class="card-header bg-info text-white">

Menu Mahasiswa

</div>

<div class="card-body">

<a href="#" class="btn btn-primary">
Profil
</a>

<a href="#" class="btn btn-success">
KRS
</a>

<a href="#" class="btn btn-warning">
Nilai
</a>

</div>

</div>

</div>

@endsection