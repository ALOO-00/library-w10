<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">My Loans</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if (session('status'))
            <p class="mb-4 rounded bg-green-100 px-4 py-2">{{ session('status') }}</p>
        @endif

        @if (! $member)
            <p class="bg-white shadow rounded p-4 text-gray-600">No library member profile is linked to your account.</p>
        @else
            <table class="w-full bg-white shadow rounded text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2">Book</th>
                        <th class="px-4 py-2">Borrowed At</th>
                        <th class="px-4 py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($loans as $loan)
                        <tr>
                            <td class="px-4 py-2">{{ $loan->book->title }}</td>
                            <td class="px-4 py-2">{{ $loan->borrowed_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-2">
                                {{ $loan->returned_at ? 'Returned (' . $loan->returned_at->format('Y-m-d') . ')' : 'Active Loan' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-gray-500">You have no loans yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>
</x-app-layout>
