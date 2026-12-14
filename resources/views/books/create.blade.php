@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<h2>Tambah Buku</h2>

<div class="card p-4 mt-3">

    <form action="{{ route('books.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="judul"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nama Penulis</label>
            <input type="text" name="penulis"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Stok Buku</label>
            <input type="number" name="stok"
                   class="form-control" min="0" required>
        </div>
            

<div class="mb-3">

    <label class="form-label">
        Jenis Buku
    </label>

    <div class="form-check">
        <input type="hidden"
               name="membership_only"
               value="0">

        <input class="form-check-input"
               type="checkbox"
               name="membership_only"
               value="1"
               id="membership_only">

        <label class="form-check-label"
               for="membership_only">

            Khusus Membership
        </label>
    </div>

</div>

        <button class="btn btn-primary">
            Simpan
        </button>

        <a href="{{ route('books.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection