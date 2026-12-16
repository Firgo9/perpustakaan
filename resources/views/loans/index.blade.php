@extends('layouts.app')

@section('title', 'Data Peminjaman - Perpustakaan')

@section('content')
@php
    $user = auth()->user();
    $role = $user->role ?? null;
    $isStudent = $user && $role === 'siswa';
    $isStaff = $user && in_array($role, ['admin', 'petugas']);

    $statusLabels = [
        'borrowed' => 'Dipinjam',
        'returned' => 'Dikembalikan',
        'lost'     => 'Hilang',
    ];

    $statusBadges = [
        'borrowed' => 'bg-success text-white',
        'returned' => 'bg-secondary text-white',
        'lost'     => 'bg-danger text-white',
    ];
@endphp

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="mb-0">Data Peminjaman</h2>
            @if ($isStaff)
                <small class="text-muted">
                    Mode {{ ucfirst($role) }}: hanya dapat melihat data peminjaman.
                </small>
            @endif
        </div>

        @if ($isStudent)
            <a href="{{ route('loans.create') }}" class="btn btn-success">
                + Pinjam Buku
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $index => $loan)
                        @php
                            $borrowDate = $loan->tanggal_pinjam
                                ? \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('Y-m-d')
                                : ($loan->loan_date ? $loan->loan_date->format('Y-m-d H:i') : '-');

                            $returnDate = $loan->status === 'returned' && $loan->returned_at
                                ? $loan->returned_at->format('Y-m-d H:i')
                                : ($loan->tanggal_kembali
                                    ? \Carbon\Carbon::parse($loan->tanggal_kembali)->format('Y-m-d')
                                    : ($loan->due_date ? $loan->due_date->format('Y-m-d H:i') : '-'));

                            $fineAmount = (int) ($loan->fine_amount ?? 0);
                            $fineStatus = $loan->fine_status ?? 'none';
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $loan->nama_peminjam ?? ($loan->user->name ?? 'Siswa') }}</td>
                            <td>{{ $loan->book->judul ?? ($loan->book->title ?? '-') }}</td>
                            <td>{{ $borrowDate }}</td>
                            <td>{{ $returnDate }}</td>
                            <td>
                                <span class="badge {{ $statusBadges[$loan->status] ?? 'bg-secondary text-white' }}">
                                    {{ $statusLabels[$loan->status] ?? $loan->status }}
                                </span>
                            </td>
                            <td>
                                @if ($fineAmount > 0)
                                    <div>Rp{{ number_format($fineAmount, 0, ',', '.') }}</div>
                                    <small class="text-muted">
                                        {{ $fineStatus === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                                    </small>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($isStudent && $loan->status === 'borrowed')
                                    <div class="d-flex flex-wrap gap-1">
                                        <form action="{{ route('loans.kembali', $loan) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                Kembalikan
                                            </button>
                                        </form>

                                        <form action="{{ route('loans.hilang', $loan) }}" method="POST" class="d-inline" onsubmit="return confirm('Tandai buku ini sebagai hilang?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-warning">
                                                Hilang
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span>{{ $statusLabels[$loan->status] ?? '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">Belum ada data peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection