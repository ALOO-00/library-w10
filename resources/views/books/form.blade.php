<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ $book->exists ? 'Edit Book' : 'Add Book' }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <form method="POST" class="bg-white shadow rounded p-6 space-y-4"
              action="{{ $book->exists ? route('books.update', $book) : route('books.store') }}">
            @csrf
            @if ($book->exists)
                @method('PUT')
            @endif

            <div>
                <x-input-label for="author_id" value="Author" />
                <select id="author_id" name="author_id" class="mt-1 block w-full border-gray-300 rounded-md">
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id) == $author->id)>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('author_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="isbn" value="ISBN (13 digits)" />
                <x-text-input id="isbn" name="isbn" class="mt-1 block w-full"
                    :value="old('isbn', $book->isbn)" required />
                <x-input-error :messages="$errors->get('isbn')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="title" value="Title" />
                <x-text-input id="title" name="title" class="mt-1 block w-full"
                    :value="old('title', $book->title)" required />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="published_year" value="Published Year" />
                <x-text-input id="published_year" name="published_year" type="number" class="mt-1 block w-32"
                    :value="old('published_year', $book->published_year)" required />
                <x-input-error :messages="$errors->get('published_year')" class="mt-2" />
            </div>

            <div>
                <input type="hidden" name="is_reference" value="0">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="is_reference" value="1"
                        class="rounded border-gray-300"
                        @checked(old('is_reference', $book->is_reference))>
                    Reference book (cannot be borrowed)
                </label>
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>Save</x-primary-button>
                <a href="{{ route('books.index') }}" class="text-gray-600">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
