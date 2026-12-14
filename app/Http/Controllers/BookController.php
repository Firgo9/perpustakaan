<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Throwable;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'stok' => 'required|integer|min:0',
            'membership_only' => 'required|boolean',
        ]);

        Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'stok' => $request->stok,
            'membership_only' => $request->boolean('membership_only'),
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'stok' => 'required|integer|min:0',
            'membership_only' => 'required|boolean',
        ]);

        $book->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'stok' => $request->stok,
            'membership_only' => $request->boolean('membership_only'),
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        try {
            $book->delete();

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