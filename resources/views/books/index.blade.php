@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="d-flex justify-content-between mb-4">

    <h2>Data Buku</h2>

    <a href="{{ route('books.create') }}"
       class="btn btn-primary">
        + Tambah Buku
    </a>

</div>

<div class="card p-3">

    <table class="table table-bordered table-hover">

        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach($books as $book)

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $book->judul }}</td>
                <td>{{ $book->penulis }}</td>
                <td>{{ $book->stok }}</td>

                <td>

                    <a href="{{ route('books.edit', $book->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('books.destroy', $book->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Hapus buku ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm">
                            Hapus
                        </button>

                    </form>

                </td>
            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection