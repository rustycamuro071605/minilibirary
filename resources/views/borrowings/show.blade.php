<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Borrowing Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="{{ route('borrowings.index') }}" class="text-blue-600 hover:text-blue-800">&larr; Back to Borrowings</a>
                    </div>

                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-900">Borrowing #{{ $borrowing->id }}</h1>
                        <div>
                            @if ($borrowing->status == 'borrowed')
                                <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline" onsubmit="return confirm('Mark this book as returned?')">
                                    @csrf
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mr-2">
                                        Return Book
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('borrowings.edit', $borrowing) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Edit
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-gray-900 mb-3">Borrowing Information</h3>
                            <div class="space-y-2">
                                <div><strong>Student:</strong> {{ $borrowing->student->full_name }} ({{ $borrowing->student->student_id }})</div>
                                <div><strong>Book:</strong> {{ $borrowing->book->title }}</div>
                                <div><strong>ISBN:</strong> {{ $borrowing->book->isbn }}</div>
                                <div><strong>Borrow Date:</strong> {{ $borrowing->borrow_date->format('F d, Y') }}</div>
                                <div><strong>Due Date:</strong> {{ $borrowing->due_date->format('F d, Y') }}</div>
                                <div><strong>Return Date:</strong> {{ $borrowing->return_date ? $borrowing->return_date->format('F d, Y') : 'Not returned' }}</div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-gray-900 mb-3">Status & Fine</h3>
                            <div class="space-y-2">
                                <div>
                                    <strong>Status:</strong> 
                                    <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $borrowing->status == 'borrowed' ? 'bg-blue-100 text-blue-800' : 
                                           ($borrowing->status == 'returned' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($borrowing->status) }}
                                    </span>
                                    @if ($borrowing->is_overdue)
                                        <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">
                                            Overdue ({{ $borrowing->overdue_days }} days)
                                        </span>
                                    @endif
                                </div>
                                <div><strong>Fine Amount:</strong> ₱{{ number_format($borrowing->fine, 2) }}</div>
                                @if ($borrowing->notes)
                                    <div><strong>Notes:</strong> {{ $borrowing->notes }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 p-4 rounded-lg">
                        <h3 class="font-semibold text-blue-900 mb-2">Fine Calculation Details</h3>
                        @if ($borrowing->is_overdue)
                            <div class="text-sm text-blue-800">
                                <div><strong>Days Overdue:</strong> {{ $borrowing->overdue_days }} days</div>
                                <div><strong>Fine Rate:</strong> ₱10 per day</div>
                                <div><strong>Total Fine:</strong> ₱{{ number_format($borrowing->fine, 2) }}</div>
                            </div>
                        @else
                            <div class="text-sm text-blue-800">
                                <div>No fine applicable. Book is {{ $borrowing->status == 'returned' ? 'returned' : 'not overdue yet' }}.</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
