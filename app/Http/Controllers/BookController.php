<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class BookController extends Controller
{
    // Menampilkan semua data buku
    public function index()
    {
        $books = Book::latest()->get();

        return view('books.index', compact('books'));
    }

    // Menampilkan halaman tambah buku
    public function create()
    {
        return view('books.create');
    }

    // Menyimpan buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'stok' => 'required|integer|min:0',
            'membership_only' => 'nullable|boolean',
        ]);

        Book::create([
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'stok' => $validated['stok'],
            'membership_only' => $request->boolean('membership_only'),
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    // Menampilkan halaman edit buku
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Memperbarui data buku
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'stok' => 'required|integer|min:0',
            'membership_only' => 'nullable|boolean',
        ]);

        $book->update([
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'stok' => $validated['stok'],
            'membership_only' => $request->boolean('membership_only'),
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    // Menghapus buku
    public function destroy(Book $book)
    {
        if ($book->loans()->where('status', 'borrowed')->exists()) {
            return redirect()->route('books.index')
                ->with('error', 'Buku tidak dapat dihapus karena sedang dipinjam.');
        }

        try {
            DB::transaction(function () use ($book) {
                $book->loans()->delete();
                $book->delete();
            });

            return redirect()->route('books.index')
                ->with('success', 'Buku berhasil dihapus!');

        } catch (QueryException $e) {

            return redirect()->route('books.index')
                ->with('error', 'Buku tidak dapat dihapus karena masih memiliki data peminjaman.');

        } catch (Throwable $e) {

            return redirect()->route('books.index')
                ->with('error', 'Terjadi kesalahan saat menghapus buku.');
        }
    }
}