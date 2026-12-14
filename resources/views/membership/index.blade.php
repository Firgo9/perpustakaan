@extends('layouts.app')

@section('title', 'Membership')

@section('content')

<h2>Membership Perpustakaan</h2>

<p>Nikmati akses buku khusus membership.</p>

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

<div class="card p-4 mt-4">

    <h4>Membership Siswa</h4>

    <h2 class="text-primary">Rp20.000 / Bulan</h2>

    <p>Bulan pertama GRATIS!</p>

    @if($aktif)

        <div class="alert alert-success">
            Membership kamu AKTIF.
            <br>
            Berlaku sampai:
            {{ $user->membership_expires_at->format('d-m-Y') }}
        </div>

        <form action="{{ route('membership.renew') }}" method="POST">
            @csrf

            <button class="btn btn-success">
                Ajukan Perpanjangan Rp20.000
            </button>
        </form>

    @elseif(!$user->membership_free_used)

        <div class="alert alert-info">
            Kamu belum menggunakan membership gratis.
        </div>

        <form action="{{ route('membership.free') }}" method="POST">
            @csrf

            <button class="btn btn-primary">
                Aktifkan Gratis 1 Bulan
            </button>
        </form>

    @else

        <div class="alert alert-warning">
            Membership kamu sudah tidak aktif.
        </div>

        <form action="{{ route('membership.renew') }}" method="POST">
            @csrf

            <button class="btn btn-success">
                Ajukan Perpanjangan Rp20.000
            </button>
        </form>

    @endif

</div>

<h4 class="mt-4">Riwayat Pembayaran</h4>

<table class="table table-bordered bg-white">

    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Jumlah</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @forelse($payments as $payment)

            <tr>
                <td>{{ $payment->created_at->format('d-m-Y') }}</td>
                <td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td>
                <td>{{ ucfirst($payment->status) }}</td>
            </tr>

        @empty

            <tr>
                <td colspan="3" class="text-center">
                    Belum ada pembayaran.
                </td>
            </tr>

        @endforelse
    </tbody>

</table>

@endsection