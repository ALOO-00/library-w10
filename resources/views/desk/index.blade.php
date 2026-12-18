<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Librarian Circulation Desk</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if (session('status'))
            <p class="mb-4 rounded bg-green-100 px-4 py-2">{{ session('status') }}</p>
        @endif

        <table class="w-full bg-white shadow rounded text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2">Book</th>
                    <th class="px-4 py-2">Member</th>
                    <th class="px-4 py-2">Borrowed</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($loans as $loan)
                    <tr>
                        <td class="px-4 py-2">{{ $loan->book->title }}</td>
                        <td class="px-4 py-2">{{ $loan->member->name }}</td>
                        <td class="px-4 py-2">{{ $loan->borrowed_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-2">
                            @if ($loan->returned_at)
                                <span class="text-sm text-gray-500">Returned {{ $loan->returned_at->format('Y-m-d') }}</span>
                            @else
                                <form method="POST" action="{{ route('loans.return', $loan) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-primary-button>Mark Returned</x-primary-button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
