<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Book::class);
        $books = Book::with('author')->orderBy('title')->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        Gate::authorize('create', Book::class);
        $book = new Book(['published_year' => date('Y'), 'is_reference' => false]);
        $authors = Author::orderBy('name')->get();

        return view('books.form', compact('book', 'authors'));
    }

    public function store(BookRequest $request)
    {
        Gate::authorize('create', Book::class);
        $book = Book::create($request->validated());

        return redirect()->route('books.show', $book)
            ->with('status', 'Book added to catalogue.');
    }

    public function show(Book $book)
    {
        Gate::authorize('view', $book);
        $book->load('author');

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        Gate::authorize('update', $book);
        $authors = Author::orderBy('name')->get();

        return view('books.form', compact('book', 'authors'));
    }

    public function update(BookRequest $request, Book $book)
    {
        Gate::authorize('update', $book);
        $book->update($request->validated());

        return redirect()->route('books.show', $book)
            ->with('status', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        Gate::authorize('delete', $book);
        $book->delete();

        return redirect()->route('books.index')
            ->with('status', 'Book deleted.');
    }

    public function borrow(Request $request, Book $book)
    {
        $member = $request->user()->member;

        if (! $member || $book->is_reference || $book->isBorrowed()) {
            abort(403, 'This book cannot be borrowed.');
        }

        $book->members()->attach($member->id, [
            'borrowed_at' => now(),
        ]);

        return redirect()->route('loans.my')
            ->with('status', 'Book borrowed successfully.');
    }
}
