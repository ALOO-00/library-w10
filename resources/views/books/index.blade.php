<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Library Catalogue</h2>
            @can('create', App\Models\Book::class)
                <a href="{{ route('books.create') }}" class="text-indigo-600">+ Add Book</a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if (session('status'))
            <p class="mb-4 rounded bg-green-100 px-4 py-2">{{ session('status') }}</p>
        @endif

        <div class="bg-white shadow rounded divide-y">
            @forelse ($books as $book)
                <a href="{{ route('books.show', $book) }}" class="block px-4 py-3 hover:bg-gray-50">
                    <b>{{ $book->title }}</b>
                    <span class="text-sm text-gray-500">by {{ $book->author->name }} ({{ $book->published_year }})</span>
                    @if ($book->is_reference)
                        <span class="ms-2 text-xs bg-amber-100 text-amber-800 px-2 py-0.5 rounded">Reference Only</span>
                    @elseif ($book->isBorrowed())
                        <span class="ms-2 text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded">Checked Out</span>
                    @else
                        <span class="ms-2 text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">Available</span>
                    @endif
                </a>
            @empty
                <p class="px-4 py-3 text-gray-500">No books in the catalogue.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
