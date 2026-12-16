
@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<div class="container-fluid">

    <h2 class="mb-3">Tambah Buku</h2>

    <p class="text-muted">
        Silakan isi formulir berikut untuk menambahkan buku baru.
    </p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4 mt-3">

        <form action="{{ route('books.store') }}" method="POST">

            @csrf

            <!-- Judul Buku -->
            <div class="mb-3">
                <label class="form-label">Judul Buku</label>

                <input
                    type="text"
                    name="judul"
                    class="form-control"
                    placeholder="Masukkan judul buku"
                    value="{{ old('judul') }}"
                    required>
            </div>

            <!-- Nama Penulis -->
            <div class="mb-3">
                <label class="form-label">Nama Penulis</label>

                <input
                    type="text"
                    name="penulis"
                    class="form-control"
                    placeholder="Masukkan nama penulis"
                    value="{{ old('penulis') }}"
                    required>
            </div>

            <!-- Stok Buku -->
            <div class="mb-3">
                <label class="form-label">Stok Buku</label>

                <input
                    type="number"
                    name="stok"
                    class="form-control"
                    placeholder="Masukkan jumlah stok"
                    min="0"
                    value="{{ old('stok') }}"
                    required>
            </div>

            <!-- Jenis Buku -->
            <div class="mb-4">

                <label class="form-label">
                    Jenis Buku
                </label>

                <div class="form-check">

                    <input
                        type="hidden"
                        name="membership_only"
                        value="0">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="membership_only"
                        value="1"
                        id="membership_only"
                        {{ old('membership_only') == '1' ? 'checked' : '' }}>

                    <label
                        class="form-check-label"
                        for="membership_only">

                        Khusus Membership
                    </label>

                </div>

                <small class="text-muted">
                    Centang jika buku hanya boleh dipinjam oleh anggota Membership.
                </small>

            </div>

            <!-- Tombol -->
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Simpan Buku
            </button>

            <a href="{{ route('books.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection
