@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h2>Perpustakaan Digital</h2>

<p>
Selamat datang, {{ auth()->user()->name }}!
</p>

<div class="row mt-4">
    <div class="col-md-4 mb-3">
        <div class="card bg-primary text-white p-4">
            <h5>Total Buku</h5>
            <h2>{{ $totalBuku }}</h2>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card bg-success text-white p-4">
            <h5>Sedang Dipinjam</h5>
            <h2>{{ $totalPeminjaman }}</h2>
        </div>
    </div>
</div>

<div class="card p-4 mt-3">
    <h5>Menu Aplikasi</h5>

    @if(auth()->user()->role == 'siswa')
        <a href="{{ route('books.index') }}" class="btn btn-primary mb-2">
            Lihat Data Buku
        </a>

        <a href="{{ route('loans.create') }}" class="btn btn-success mb-2">
            Pinjam Buku
        </a>

        <a href="{{ route('membership.index') }}" class="btn btn-warning mb-2">
            Jangan Lupa Membership ,selagi gratis, ayo daftar membership sekarang!
        </a>
    @elseif(auth()->user()->role == 'petugas')

       <a href="{{ route('loans.index') }}"
       class="btn btn-success mb-2">
        Data Peminjaman
         </a>

         <a href="{{ route('books.index') }}"
         class="btn btn-primary mb-2">
         Data Buku
          </a>

          <a href="{{ route('books.create') }}" class="btn btn-warning mb-2">
            Tambah Buku
        </a>
    @elseif(auth()->user()->role == 'admin')
        <a href="{{ route('books.index') }}" class="btn btn-primary mb-2">
            Data Buku
        </a>

        <a href="{{ route('books.create') }}" class="btn btn-warning mb-2">
            Tambah Buku
        </a>

        <a href="{{ route('loans.index') }}" class="btn btn-success mb-2">
            Data Peminjaman
        </a>

        <a href="{{ route('membership.payments') }}" class="btn btn-warning mb-2">
            Konfirmasi Membership
        </a>
    @endif
</div>

@endsection