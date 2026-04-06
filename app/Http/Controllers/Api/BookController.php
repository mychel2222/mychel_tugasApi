<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();

        return response()->json([
            'success' => true,
            'data' => $books
        ]);
    }

    public function store(Request $request)
    {
        $book = Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'isbn' => $request->isbn,
            'category' => $request->category,
            'publisher' => $request->publisher,
            'year' => $request->year,
            'stock' => $request->stock,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Book berhasil ditambahkan',
            'data' => $book
        ]);
    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book tidak ditemukan'
            ], 404);
        }

        $book->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Book berhasil diupdate',
            'data' => $book
        ]);
    }

    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book tidak ditemukan'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book berhasil dihapus'
        ]);
    }
}