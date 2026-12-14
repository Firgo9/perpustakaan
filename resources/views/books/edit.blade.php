@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<h2>Edit Buku</h2>

<div class="card p-4 mt-3">

    <form action="{{ route('books.update', $book->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="judul"
                   class="form-control"
                   value="{{ $book->judul }}" required>
        </div>

        <div class="mb-3">
            <label>Nama Penulis</label>
            <input type="text" name="penulis"
                   class="form-control"
                   value="{{ $book->penulis }}" required>
        </div>

        <div class="mb-3">
            <label>Stok Buku</label>
            <input type="number" name="stok"
                   class="form-control"
                   value="{{ $book->stok }}"
                   min="0" required>
        </div>

        <button class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('books.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection