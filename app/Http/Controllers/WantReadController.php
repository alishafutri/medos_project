<?php

namespace App\Http\Controllers;
use App\Models\Book;

use Illuminate\Http\Request;

class WantReadController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $books = $user->wantToRead;

        return view('wantread.index', compact('books'));
    }

    public function toggle($id)
{
    $book = Book::findOrFail($id);
    $user = auth()->user();

    // cek apakah sudah ada di want to read
    $exists = $user->wantToRead()->where('book_id', $book->id)->exists();

    if ($exists) {
        // kalau sudah, hapus
        $user->wantToRead()->detach($book->id);
        return back()->with('success', 'Dihapus dari Want to Read');
    }

    // kalau belum, tambah
    $user->wantToRead()->attach($book->id);
    return back()->with('success', 'Ditambahkan ke Want to Read');
}

}
