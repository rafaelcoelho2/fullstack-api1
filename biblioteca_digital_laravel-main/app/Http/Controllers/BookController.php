<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BookController extends Controller {

    public function search(Request $request) {
        $query = $request->get('q');
        $books = [];

        if ($query) {
            $response = Http::get('https://openlibrary.org/search.json', [
                'q'      => $query,
                'limit'  => 12,
                'fields' => 'key,title,author_name,first_publish_year,cover_i',
            ]);

            if ($response->successful()) {
                $books = $response->json('docs', []);
            }
        }

        return view('books.search', compact('books', 'query'));
    }
}