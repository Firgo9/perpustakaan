@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')

<div class="d-flex justify-content-between mb-4">

    <h2>Data Peminjaman</h2>

    <a href="{{ route('loans.create') }}"
       class="btn btn-primary">
        + Pinjam Buku
    </a>

</div>

<div class="card p-3">

    <table class="table table-bordered">

        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @foreach($loans as $loan)

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $loan->nama_peminjam }}</td>
                <td>{{ $loan->book->judul }}</td>
                <td>{{ $loan->tanggal_pinjam }}</td>
                <td>{{ $loan->tanggal_kembali }}</td>
                <td>{{ $loan->status }}</td>

                <td>

                    @if($loan->status == 'Dipinjam')

                    <form action="{{ route('loans.kembali', $loan->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <button class="btn btn-success btn-sm">
                            Kembalikan
                        </button>

                    </form>

                    @else

                    <span class="badge bg-success">
                        Selesai
                    </span>

                    @endif

                </td>
            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection