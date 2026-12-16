<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    // Daftar peminjaman (siswa melihat miliknya, petugas/admin melihat semua)
    public function index()
    {
        $user = auth()->user();

        $query = Loan::with(['book', 'user'])->latest();

        if ($user && $user->role === 'siswa') {
            $query->where('user_id', $user->id);
        }

        $loans = $query->get();

        return view('loans.index', compact('loans'));
    }

    // Form peminjaman buku untuk siswa
    public function create()
    {
        $books = Book::where('stok', '>', 0)->get();

        return view('loans.create', compact('books'));
    }

    // Saat siswa meminjam buku: set due_date 7 hari ke depan
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        return DB::transaction(function () use ($request) {
            $book = Book::lockForUpdate()->findOrFail($request->book_id);

            if ($book->stok < 1) {
                return back()->with('error', 'Stok buku sedang habis.');
            }

            $now = now();
            $dueDate = $now->copy()->addDays(7);
            $user = auth()->user();

            $loan = Loan::create([
                'user_id'         => $user?->id,
                'nama_peminjam'   => $user?->name ?? 'Siswa',
                'book_id'         => $book->id,
                'tanggal_pinjam'  => $now->toDateString(),
                'tanggal_kembali' => $dueDate->toDateString(),
                'loan_date'       => $now,
                'due_date'        => $dueDate,
                'status'          => 'borrowed',
                'fine_amount'     => 0,
                'fine_status'     => 'none',
            ]);

            $book->decrement('stok');

            return redirect()->route('loans.index')
                ->with('success', 'Buku berhasil dipinjam. Jatuh tempo: ' . $loan->due_date->format('d/m/Y'));
        });
    }

    // Khusus siswa mengembalikan buku pinjamannya (hitung denda telat jika lewat due_date)
    public function kembali(Loan $loan)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'siswa') {
            abort(403, 'Hanya siswa yang dapat mengembalikan buku.');
        }

        if ($loan->user_id && (int) $loan->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak berhak memproses peminjaman milik pengguna lain.');
        }

        if ($loan->status !== 'borrowed') {
            return back()->with('error', 'Transaksi ini sudah diproses.');
        }

        return DB::transaction(function () use ($loan) {
            $now = now();
            $lateDays = $this->hitungHariTerlambat($loan, $now);
            $dailyFee = 2000;
            $fineAmount = $lateDays * $dailyFee;

            $loan->update([
                'tanggal_kembali' => $now->toDateString(),
                'returned_at'     => $now,
                'status'          => 'returned',
                'late_days'       => $lateDays,
                'fine_amount'     => $fineAmount,
                'fine_status'     => $fineAmount > 0 ? 'unpaid' : 'none',
                'fine_note'       => $fineAmount > 0
                    ? "Terlambat {$lateDays} hari (Rp" . number_format($dailyFee, 0, ',', '.') . "/hari)"
                    : 'Dikembalikan tepat waktu',
            ]);

            $loan->book->increment('stok');

            return back()->with(
                'success',
                'Buku dikembalikan.' . ($fineAmount > 0 ? ' Denda telat: Rp' . number_format($fineAmount, 0, ',', '.') : '')
            );
        });
    }

    // Khusus siswa menandai buku pinjamannya sebagai hilang
    public function hilang(Loan $loan)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'siswa') {
            abort(403, 'Hanya siswa yang dapat menandai buku sebagai hilang.');
        }

        if ($loan->user_id && (int) $loan->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak berhak memproses peminjaman milik pengguna lain.');
        }

        if ($loan->status !== 'borrowed') {
            return back()->with('error', 'Transaksi ini sudah diproses.');
        }

        return DB::transaction(function () use ($loan) {
            $now = now();
            $lostFine = 50000;

            $loan->update([
                'tanggal_kembali' => $now->toDateString(),
                'status'          => 'lost',
                'fine_amount'     => $lostFine,
                'fine_status'     => 'unpaid',
                'fine_note'       => 'Buku hilang (denda Rp' . number_format($lostFine, 0, ',', '.') . ')',
            ]);

            return back()->with(
                'success',
                'Buku ditandai hilang. Denda: Rp' . number_format($lostFine, 0, ',', '.')
            );
        });
    }

    // Dinonaktifkan untuk admin dan petugas
    public function bayarDenda(Loan $loan)
    {
        $role = auth()->user()->role ?? null;

        if (in_array($role, ['admin', 'petugas'])) {
            abort(403, 'Admin dan petugas tidak diizinkan memproses pembayaran denda.');
        }

        return back()->with('error', 'Aksi pembayaran denda tidak diizinkan.');
    }

    private function hitungHariTerlambat(Loan $loan, $now): int
    {
        if (method_exists($loan, 'calculateLateDays')) {
            return (int) $loan->calculateLateDays($now);
        }

        if (!$loan->due_date) {
            return 0;
        }

        $dueDate = Carbon::parse($loan->due_date)->startOfDay();
        $returnDate = Carbon::parse($now)->startOfDay();

        return $returnDate->greaterThan($dueDate)
            ? $dueDate->diffInDays($returnDate)
            : 0;
    }
}