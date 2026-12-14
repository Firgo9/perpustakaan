@extends('layouts.app')

@section('title', 'Pinjam Buku')

@section('content')

<h2>Form Peminjaman Buku</h2>

<div class="card p-4 mt-3">

    <form action="{{ route('loans.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama Peminjam</label>
            <input type="text" name="nama_peminjam"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Pilih Buku</label>

            <select name="book_id" class="form-select" required>

                <option value="">Pilih Buku</option>

                @foreach($books as $book)

                    <option value="{{ $book->id }}">
                        {{ $book->judul }} - Stok: {{ $book->stok }}
                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali"
                   class="form-control" required>
        </div>

        <button class="btn btn-primary">
            Simpan Peminjaman
        </button>

        <a href="{{ route('loans.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection