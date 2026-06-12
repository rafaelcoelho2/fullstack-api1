<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class FavoriteController extends Controller {

    public function index() {
        $favorites = auth()->user()->favoriteBooks()->latest()->get();
        return view('favorites.index', compact('favorites'));
    }

    public function store(Request $request) {
        $book = Book::firstOrCreate(
            ['ol_key' => $request->ol_key],
            [
                'title'     => $request->title,
                'author'    => $request->author,
                'year'      => $request->year,
                'cover_url' => $request->cover_url,
            ]
        );

        auth()->user()->favoriteBooks()->syncWithoutDetaching([$book->id]);

        return back()->with('success', 'Livro adicionado aos favoritos!');
    }

    public function destroy(Book $book) {
        auth()->user()->favoriteBooks()->detach($book->id);
        return back()->with('success', 'Removido dos favoritos.');
    }
}