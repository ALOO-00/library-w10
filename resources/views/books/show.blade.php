<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $book->title }}</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        @if (session('status'))
            <p class="mb-4 rounded bg-green-100 px-4 py-2">{{ session('status') }}</p>
        @endif

        <div class="bg-white shadow rounded p-6 space-y-2">
            <p><b>Author:</b> {{ $book->author->name }}</p>
            <p><b>ISBN:</b> {{ $book->isbn }}</p>
            <p><b>Published:</b> {{ $book->published_year }}</p>
            <p><b>Type:</b> {{ $book->is_reference ? 'Reference (In-Library Use Only)' : 'Circulating' }}</p>
            <p><b>Availability:</b> {{ $book->isBorrowed() ? 'Checked Out' : 'Available' }}</p>

            <div class="flex items-center gap-4 pt-4">
                @auth
                    @if (auth()->user()->member && ! $book->is_reference && ! $book->isBorrowed())
                        <form method="POST" action="{{ route('books.borrow', $book) }}">
                            @csrf
                            <x-primary-button>Borrow Book</x-primary-button>
                        </form>
                    @elseif ($book->is_reference)
                        <span class="text-sm text-amber-700">Reference books cannot be borrowed.</span>
                    @endif
                @endauth

                @can('update', $book)
                    <a href="{{ route('books.edit', $book) }}" class="text-indigo-600">Edit</a>
                @endcan

                @can('delete', $book)
                    <form method="POST" action="{{ route('books.destroy', $book) }}">
                        @csrf
                        @method('DELETE')
                        <x-danger-button>Delete</x-danger-button>
                    </form>
                @endcan

                <a href="{{ route('books.index') }}" class="text-gray-600">Back to catalogue</a>
            </div>
        </div>
    </div>
</x-app-layout>
