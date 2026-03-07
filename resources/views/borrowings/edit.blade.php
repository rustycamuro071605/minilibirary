<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Borrowing') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="{{ route('borrowings.index') }}" class="text-blue-600 hover:text-blue-800">&larr; Back to Borrowings</a>
                    </div>

                    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Borrowing #{{ $borrowing->id }}</h1>

                    <div class="bg-gray-50 p-4 rounded-lg mb-6">
                        <h3 class="font-semibold text-gray-900 mb-3">Borrowing Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div><strong>Student:</strong> {{ $borrowing->student->full_name }} ({{ $borrowing->student->student_id }})</div>
                            <div><strong>Book:</strong> {{ $borrowing->book->title }}</div>
                            <div><strong>Borrow Date:</strong> {{ $borrowing->borrow_date->format('F d, Y') }}</div>
                            <div><strong>Due Date:</strong> {{ $borrowing->due_date->format('F d, Y') }}</div>
                            <div><strong>Return Date:</strong> {{ $borrowing->return_date ? $borrowing->return_date->format('F d, Y') : 'Not returned' }}</div>
                            <div><strong>Status:</strong> {{ ucfirst($borrowing->status) }}</div>
                        </div>
                    </div>

                    <form action="{{ route('borrowings.update', $borrowing) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                            <textarea name="notes" id="notes" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notes', $borrowing->notes) }}</textarea>
                            @error('notes')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">Add any additional notes or comments about this borrowing.</p>
                        </div>

                        @if ($borrowing->is_overdue)
                            <div class="mb-6 bg-orange-50 p-4 rounded-lg">
                                <h3 class="font-semibold text-orange-900 mb-2">Fine Information</h3>
                                <div class="text-sm text-orange-800">
                                    <div><strong>Days Overdue:</strong> {{ $borrowing->overdue_days }} days</div>
                                    <div><strong>Current Fine:</strong> ₱{{ number_format($borrowing->fine, 2) }}</div>
                                    <div><strong>Fine Rate:</strong> ₱10 per day</div>
                                </div>
                            </div>
                        @endif

                        <div class="flex justify-end">
                            <a href="{{ route('borrowings.show', $borrowing) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-4">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Borrowing
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
