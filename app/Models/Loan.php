<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'nama_peminjam',
        'book_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'loan_date',
        'due_date',
        'returned_at',
        'status',
        'late_days',
        'fine_amount',
        'fine_status',
        'fine_note',
    ];

    protected $casts = [
        'tanggal_pinjam'  => 'date',
        'tanggal_kembali' => 'date',
        'loan_date'       => 'datetime',
        'due_date'        => 'datetime',
        'returned_at'     => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Hitung hari keterlambatan dari due_date sampai tanggal acuan (returned_at atau sekarang).
     */
    public function calculateLateDays(?Carbon $referenceDate = null): int
    {
        if (!$this->due_date) {
            return 0;
        }

        $endDate = $referenceDate ?? ($this->returned_at ?? now());

        if ($endDate->lte($this->due_date)) {
            return 0;
        }

        return (int) $this->due_date->copy()->startOfDay()->diffInDays($endDate->copy()->startOfDay());
    }

    /**
     * Hitung estimasi atau denda final berdasarkan status.
     * Tarif telat default: Rp2.000 / hari.
     * Tarif hilang default: harga buku (fallback Rp50.000 jika harga buku kosong).
     */
    public function calculateFine(?string $targetStatus = null, int $dailyLateFee = 2000, int $lostFallbackFee = 50000): array
    {
        $status = $targetStatus ?? $this->status;

        if ($status === 'lost') {
            $bookPrice = (int) ($this->book->price ?? 0);
            $amount = $bookPrice > 0 ? $bookPrice : $lostFallbackFee;

            return [
                'late_days'   => 0,
                'fine_amount' => $amount,
                'fine_note'   => 'Denda kehilangan buku (Rp' . number_format($amount, 0, ',', '.') . ')',
            ];
        }

        $lateDays = $this->calculateLateDays();
        $amount = $lateDays * $dailyLateFee;

        return [
            'late_days'   => $lateDays,
            'fine_amount' => $amount,
            'fine_note'   => $lateDays > 0
                ? "Denda telat {$lateDays} hari x Rp" . number_format($dailyLateFee, 0, ',', '.')
                : 'Tidak ada denda',
        ];
    }
}