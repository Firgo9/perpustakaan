
@extends('layouts.app')

@section('title', 'Pembayaran Membership')

@section('content')

<h2>Konfirmasi Membership</h2>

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

<div class="card p-3 mt-4">

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>Email</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($payments as $payment)

                <tr>
                    <td>{{ $payment->user->name }}</td>

                    <td>{{ $payment->user->email }}</td>

                    <td>
                        Rp{{ number_format($payment->amount, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ ucfirst($payment->status) }}
                    </td>

                    <td>
                        @if($payment->status == 'pending')

                            <form action="{{ route('membership.approve', $payment->id) }}"
                                  method="POST">

                                @csrf
                                @method('PATCH')

                                <button class="btn btn-success btn-sm">
                                    Konfirmasi
                                </button>

                            </form>

                        @else

                            <span class="text-success">
                                Sudah dibayar
                            </span>

                        @endif
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        Belum ada permintaan pembayaran.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection
