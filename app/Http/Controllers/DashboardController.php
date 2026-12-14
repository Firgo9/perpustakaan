<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Book::count();

        $totalPeminjaman = Loan::where(
            'status', 'Dipinjam'
        )->count();

        return view('dashboard', compact(
            'totalBuku',
            'totalPeminjaman'
        ));
    }
}