<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Overdue Borrowings') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Overdue Borrowings</h1>
                            <p class="text-gray-600 mt-1">Books that are past their due date</p>
                        </div>
                        <a href="{{ route('borrowings.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to All Borrowings
                        </a>
                    </div>

                    @if ($borrowings->count() > 0)
                        <div class="mb-4 bg-orange-50 border border-orange-200 text-orange-800 px-4 py-3 rounded">
                            <strong>Notice:</strong> {{ $borrowings->count() }} overdue borrowing(s) found. Fines have been automatically calculated.
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days Overdue</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fine</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($borrowings as $borrowing)
                                        <tr class="bg-orange-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $borrowing->student->full_name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $borrowing->book->title }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-red-600">{{ $borrowing->due_date->format('M d, Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-red-600">{{ $borrowing->overdue_days }} days</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-red-600">₱{{ number_format($borrowing->fine, 2) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('borrowings.show', $borrowing) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">View</a>
                                                <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline" onsubmit="return confirm('Mark this book as returned?')">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-900 mr-3">Return</button>
                                                </form>
                                                <a href="{{ route('borrowings.edit', $borrowing) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-gray-900 mb-2">Summary</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                <div>
                                    <strong>Total Overdue:</strong> {{ $borrowings->count() }} books
                                </div>
                                <div>
                                    <strong>Total Fine Amount:</strong> ₱{{ number_format($borrowings->sum('fine'), 2) }}
                                </div>
                                <div>
                                    <strong>Average Overdue Days:</strong> {{ round($borrowings->avg(function($b) { return $b->overdue_days; }), 1) }} days
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-green-600 text-5xl mb-4">✓</div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Overdue Books</h3>
                            <p class="text-gray-500">All borrowed books have been returned on time!</p>
                            <div class="mt-6">
                                <a href="{{ route('borrowings.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    View All Borrowings
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
