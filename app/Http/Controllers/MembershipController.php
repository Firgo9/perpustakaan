<?php

namespace App\Http\Controllers;

use App\Models\MembershipPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembershipController extends Controller
{
    // Halaman membership siswa
    public function index()
    {
        $user = Auth::user();

        $aktif = $user->membership_expires_at
            && Carbon::parse($user->membership_expires_at)->isFuture();

        $payments = MembershipPayment::where('user_id', $user->id)
            ->latest()
            ->get();

        return view('membership.index', compact(
            'user',
            'aktif',
            'payments'
        ));
    }

    // Aktivasi gratis bulan pertama
    public function activateFree()
    {
        $user = Auth::user();

        if ($user->membership_free_used) {
            return back()->with('error', 'Membership gratis sudah pernah digunakan.');
        }

        $aktif = $user->membership_expires_at
            && Carbon::parse($user->membership_expires_at)->isFuture();

        if ($aktif) {
            return back()->with('error', 'Membership kamu masih aktif.');
        }

        $user->update([
            'membership_free_used' => true,
            'membership_expires_at' => now()->addMonth(),
        ]);

        return back()->with('success', 'Membership gratis 1 bulan berhasil diaktifkan!');
    }

    // Ajukan perpanjangan membership (Rp20.000)
    public function renew()
    {
        $user = Auth::user();

        MembershipPayment::create([
            'user_id' => $user->id,
            'amount' => 20000,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan perpanjangan Rp20.000 berhasil dikirim. Menunggu konfirmasi admin.');
    }

    // Halaman konfirmasi pembayaran membership (Admin)
    public function payments()
    {
        $payments = MembershipPayment::with('user')
            ->latest()
            ->get();

        return view('membership.payments', compact('payments'));
    }

    // Konfirmasi / setujui pembayaran oleh Admin
    public function approvePayment(MembershipPayment $payment)
    {
        if ($payment->status === 'paid') {
            return back()->with('error', 'Pembayaran ini sudah dikonfirmasi.');
        }

        $user = $payment->user;
        $baseDate = ($user->membership_expires_at && Carbon::parse($user->membership_expires_at)->isFuture())
            ? Carbon::parse($user->membership_expires_at)
            : now();

        $payment->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $user->update([
            'membership_expires_at' => $baseDate->addMonth(),
        ]);

        return back()->with('success', 'Pembayaran membership berhasil dikonfirmasi dan masa aktif diperpanjang 1 bulan.');
    }
}