
@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<div class="container-fluid">

    <h2>Edit Buku</h2>

    <p class="text-muted">
        Ubah informasi buku sesuai data yang ingin diperbarui.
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

        <form action="{{ route('books.update', $book->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <!-- Judul Buku -->
            <div class="mb-3">
                <label class="form-label">Judul Buku</label>

                <input
                    type="text"
                    name="judul"
                    class="form-control"
                    value="{{ old('judul', $book->judul) }}"
                    placeholder="Masukkan judul buku"
                    required>
            </div>

            <!-- Nama Penulis -->
            <div class="mb-3">
                <label class="form-label">Nama Penulis</label>

                <input
                    type="text"
                    name="penulis"
                    class="form-control"
                    value="{{ old('penulis', $book->penulis) }}"
                    placeholder="Masukkan nama penulis"
                    required>
            </div>

            <!-- Stok Buku -->
            <div class="mb-3">
                <label class="form-label">Stok Buku</label>

                <input
                    type="number"
                    name="stok"
                    class="form-control"
                    value="{{ old('stok', $book->stok) }}"
                    min="0"
                    placeholder="Masukkan jumlah stok"
                    required>
            </div>

            <!-- Jenis Buku -->
            <div class="mb-4">

                <label class="form-label">Jenis Buku</label>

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
                        {{ old('membership_only', $book->membership_only) ? 'checked' : '' }}>

                    <label
                        class="form-check-label"
                        for="membership_only">

                        Khusus Membership
                    </label>

                </div>

                <small class="text-muted">
                    Centang jika buku hanya dapat dipinjam oleh anggota Membership.
                </small>

            </div>

            <!-- Tombol -->
            <button type="submit" class="btn btn-primary">
                Update Buku
            </button>

            <a href="{{ route('books.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection
