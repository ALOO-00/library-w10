<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;

class BookApiController extends Controller
{
    public function index()
    {
        return BookResource::collection(Book::paginate(10));
    }

    
    public function store(Request $request)
{
    $data = $request->validate([
        'title' => ['required', 'string', 'max:255'],
        'author_id' => ['nullable', 'integer', 'exists:authors,id'],
        'isbn' => ['nullable', 'string', 'max:13'],
        'published_year' => ['nullable', 'integer', 'min:1000', 'max:' . ((int) now()->year + 1)],
    ]);

    $authorId = $data['author_id'] ?? \App\Models\Author::query()->value('id');

    if (! $authorId) {
        return response()->json([
            'message' => 'No author record exists to attach to the book.',
        ], 422);
    }

    $isbn = $data['isbn'] ?? '978' . str_pad((string) random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
    $publishedYear = $data['published_year'] ?? (int) now()->year;

    $book = Book::create([
        'title' => $data['title'],
        'author_id' => $authorId,
        'isbn' => $isbn,
        'published_year' => $publishedYear,
    ]);

    return (new BookResource($book))->response()->setStatusCode(201);
}



    public function show(Book $book)
    {
        return new BookResource($book);
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $book->update($data);

        return new BookResource($book);
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return response()->noContent();
    }
}
