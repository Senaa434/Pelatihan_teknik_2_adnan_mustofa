@extends('layouts.master')

@section('title', 'Halaman Beranda Adnan')

@section('content')
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Selamat Datang di Proyek Laravel Saya</h1>
        <p class="lead">Proyek ini dikembangkan oleh Adnan Mustofa - Teknik Informatika.</p>
        <hr>

<div class="row mt-4">
    <div class="col-md-4 mb-3">
        <div class="card p-3 shadow-sm h-100">
            <h5>Misi 1</h5>
            <p>Dasar HTML</p>
            <div class="mt-auto">
                <a href="{{ asset('Pelatihan_1.html') }}" class="btn btn-outline-primary btn-sm w-100">Buka Misi 1</a>
            </div>
        </div>
    </div> 

    <div class="col-md-4 mb-3">
        <div class="card p-3 shadow-sm h-100">
            <h5>Misi 2</h5>
            <p>Dasar CSS Internal & External</p>
            <div class="mt-auto">
                <a href="{{ asset('pelatihan_2(Lanjutan).html') }}" class="btn btn-outline-primary btn-sm w-100">Buka Misi 2</a>
            </div>
        </div>
    </div> 

    <div class="col-md-4 mb-3">
        <div class="card p-3 shadow-sm h-100">
            <h5>Misi 3</h5>
            <p>Dasar Bootstrap</p>
            <div class="mt-auto">
                <a href="{{ asset('pelatihan_3.html') }}" class="btn btn-outline-primary btn-sm w-100">Buka Misi 3</a>
            </div>
        </div>
    </div> 
</div>

<div class="mt-4 no-print">
    <a href="{{ asset('sistem_kasir.php') }}" class="btn btn-dark btn-lg px-5 shadow fw-bold">
        <i class="bi bi-shop shadow-sm"></i> Buka sistem kasir
    </a>
</div>
@endsection