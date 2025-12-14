<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Book;
use App\Http\Controllers\BookController;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Book $book)
    {
        $request->validate([
            'content' => 'required',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // Simpan review
        Review::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'content' => $request->content,
            'rating' => $request->rating,
        ]);

        // Hitung ulang rating rata-rata buku
        $avgRating = Review::where('book_id', $book->id)->avg('rating');

        // Simpan ke tabel books
        $book->update([
            'rating' => $avgRating,
        ]);

        return back()->with('success', 'Review berhasil dikirim!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Review $review)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Review $review)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Review $review)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
        //
    }
}
