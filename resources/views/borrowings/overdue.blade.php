<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Overdue Borrowings') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 bg-gradient-to-r from-blue-50 to-blue-100 border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h1 class="text-3xl font-extrabold text-blue-900">Overdue Borrowings</h1>
                            <p class="text-gray-700 mt-1">Books that are past their due date</p>
                        </div>
                        <a href="{{ route('borrowings.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                            Back to All Borrowings
                        </a>
                    </div>

                    @if ($borrowings->count() > 0)
                        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded shadow">
                            <strong>Notice:</strong> {{ $borrowings->count() }} overdue borrowing(s) found. Fines have been automatically calculated.
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white shadow-md rounded">
                                <thead class="bg-blue-200">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-blue-800 uppercase tracking-wider">Student</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-blue-800 uppercase tracking-wider">Book</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-blue-800 uppercase tracking-wider">Borrow Date</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-blue-800 uppercase tracking-wider">Due Date</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-blue-800 uppercase tracking-wider">Days Overdue</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-blue-800 uppercase tracking-wider">Fine</th>
                                        <th class="px-6 py-3 text-left text-sm font-semibold text-blue-800 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-300">
                                    @foreach ($borrowings as $borrowing)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $borrowing->student->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $borrowing->book->title }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $borrowing->due_date->format('M d, Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">{{ $borrowing->overdue_days }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-red-600">₱{{ number_format($borrowing->fine, 2) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <a href="{{ route('borrowings.return', $borrowing) }}" class="text-blue-600 hover:underline">Return</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-6">
                            <p class="text-gray-600">No overdue borrowings found.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
