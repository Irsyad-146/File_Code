@extends('layouts.app')

@section('title', $judul . ' — Gudang XYZ')
@section('page-title', $judul)

@section('content')
    <div class="card-gudang p-4">
        <h2 class="h5 fw-bold mb-2">Selamat datang, {{ Auth::user()->nama }}</h2>
        <p class="mb-0 text-muted">
            Autentikasi 4 kredensial dan proteksi peran <strong>{{ strtoupper(Auth::user()->peran_user) }}</strong> sudah aktif.
            Halaman <strong>{{ $judul }}</strong> siap diisi fitur pada tahap berikutnya.
        </p>
    </div>
@endsection