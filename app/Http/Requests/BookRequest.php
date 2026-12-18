<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        $book = $this->route('book');

        return $book
            ? $this->user()->can('update', $book)
            : $this->user()->can('create', Book::class);
    }

    public function rules(): array
    {
        return [
            'author_id' => ['required', 'exists:authors,id'],
            'isbn' => [
                'required',
                'string',
                'max:13',
                Rule::unique('books', 'isbn')->ignore($this->route('book')),
            ],
            'title' => ['required', 'string', 'max:255'],
            'published_year' => ['required', 'integer', 'between:1450,2026'],
            'is_reference' => ['boolean'],
        ];
    }
}
