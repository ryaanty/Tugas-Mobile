@extends('layouts.app')


@section('content')


<div class="container-fluid">


<h1 class="h3 mb-4 text-gray-800">
    Selamat Datang,
    {{ auth()->user()->name }}
    👋
</h1>



<div class="row">


<!-- Mahasiswa -->
<div class="col-xl-3 col-md-6 mb-4">

<div class="card border-left-primary shadow h-100 py-2">

<div class="card-body">

<div class="row no-gutters align-items-center">

<div class="col mr-2">

<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
Mahasiswa
</div>


<div class="h5 mb-0 font-weight-bold text-gray-800">
{{ $jumlahMahasiswa }}
</div>


</div>


<div class="col-auto">

<i class="fas fa-user-graduate fa-2x text-gray-300"></i>

</div>


</div>

</div>

</div>

</div>




<!-- Dosen -->

<div class="col-xl-3 col-md-6 mb-4">

<div class="card border-left-success shadow h-100 py-2">

<div class="card-body">

<div class="row">

<div class="col">

<div class="text-xs font-weight-bold text-success text-uppercase">
Dosen
</div>


<div class="h5 mb-0 font-weight-bold">
{{ $jumlahDosen }}
</div>


</div>


<div class="col-auto">
<i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
</div>


</div>

</div>

</div>

</div>




<!-- Mata Kuliah -->

<div class="col-xl-3 col-md-6 mb-4">

<div class="card border-left-warning shadow h-100 py-2">

<div class="card-body">

<div class="row">

<div class="col">

<div class="text-xs font-weight-bold text-warning text-uppercase">
Mata Kuliah
</div>


<div class="h5 mb-0 font-weight-bold">
{{ $jumlahMatkul }}
</div>


</div>


<div class="col-auto">

<i class="fas fa-book fa-2x text-gray-300"></i>

</div>

</div>

</div>

</div>

</div>


</div>



<div class="card shadow mb-4">

<div class="card-header py-3">

<h6 class="m-0 font-weight-bold text-primary">
Informasi Akademik
</h6>

</div>


<div class="card-body">

Selamat datang di Sistem Informasi Manajemen Mahasiswa.

Gunakan menu di sebelah kiri untuk mengelola data akademik.

</div>


</div>



</div>


@endsection