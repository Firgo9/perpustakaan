<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    // Saat siswa meminjam buku: set due_date misal 7 hari ke depan
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        return DB::transaction(function () use ($request) {
            $book = Book::lockForUpdate()->findOrFail($request->book_id);

            if ($book->stock < 1) {
                return back()->with('error', 'Stok buku sedang habis.');
            }

            $now = now();

            $loan = Loan::create([
                'user_id'     => auth()->id(),
                'book_id'     => $book->id,
                'loan_date'   => $now,
                'due_date'    => $now->copy()->addDays(7),
                'status'      => 'borrowed',
                'fine_amount' => 0,
                'fine_status' => 'none',
            ]);

            $book->decrement('stock');

            return redirect()->route('loans.index')->with('success', 'Buku berhasil dipinjam. Jatuh tempo: ' . $loan->due_date->format('d/m/Y'));
        });
    }

    // Petugas/Admin memproses pengembalian buku (hitung denda telat jika lewat due_date)
    public function returnBook(Loan $loan)
    {
        if ($loan->status !== 'borrowed') {
            return back()->with('error', 'Transaksi ini sudah diproses.');
        }

        return DB::transaction(function () use ($loan) {
            $now = now();
            $lateDays = $loan->calculateLateDays($now);
            $dailyFee = 2000;
            $fineAmount = $lateDays * $dailyFee;

            $loan->update([
                'returned_at' => $now,
                'status'      => 'returned',
                'late_days'   => $lateDays,
                'fine_amount' => $fineAmount,
                'fine_status' => $fineAmount > 0 ? 'unpaid' : 'none',
                'fine_note'   => $fineAmount > 0
                    ? "Terlambat {$lateDays} hari (Rp" . number_format($dailyFee, 0, ',', '.') . "/hari)"
                    : 'Dikembalikan tepat waktu',
            ]);

            $loan->book->increment('stock');

            return back()->with('success', 'Buku dikembalikan.' . ($fineAmount > 0 ? ' Denda telat: Rp' . number_format($fineAmount, 0, ',', '.') : ''));
        });
    }

    // Petugas/Admin menandai buku hilang (stok tidak dikembalikan, denda hilang dikenakan)
    public function markLost(Loan $loan)
    {
        if ($loan->status !== 'borrowed') {
            return back()->with('error', 'Hanya peminjaman aktif yang bisa ditandai hilang.');
        }

        return DB::transaction(function () use ($loan) {
            $fineData = $loan->calculateFine('lost');

            $loan->update([
                'status'      => 'lost',
                'late_days'   => 0,
                'fine_amount' => $fineData['fine_amount'],
                'fine_status' => 'unpaid',
                'fine_note'   => $fineData['fine_note'],
            ]);

            return back()->with('success', 'Buku ditandai hilang. Denda: Rp' . number_format($fineData['fine_amount'], 0, ',', '.'));
        });
    }

    // Petugas/Admin menandai denda sudah dibayar
    public function payFine(Loan $loan)
    {
        if ($loan->fine_amount <= 0 || $loan->fine_status === 'paid') {
            return back()->with('error', 'Tidak ada tagihan denda yang perlu dilunasi.');
        }

        $loan->update([
            'fine_status' => 'paid',
        ]);

        return back()->with('success', 'Pembayaran denda berhasil dicatat sebagai LUNAS.');
    }
}