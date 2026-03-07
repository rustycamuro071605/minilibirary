<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book Details') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="mb-6">
                        <a href="{{ route('books.index') }}" class="text-blue-600 hover:text-blue-800">&larr; Back to Books</a>
                    </div>

                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold text-gray-900">{{ $book->title }}</h1>
                        <div>
                            <a href="{{ route('books.edit', $book) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">
                                Edit
                            </a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-gray-900 mb-3">Book Information</h3>
                            <div class="space-y-2">
                                <div><strong>Title:</strong> {{ $book->title }}</div>
                                <div><strong>ISBN:</strong> {{ $book->isbn }}</div>
                                <div><strong>Publisher:</strong> {{ $book->publisher ?? 'N/A' }}</div>
                                <div><strong>Category:</strong> {{ $book->category ?? 'N/A' }}</div>
                                <div><strong>Published Date:</strong> {{ $book->published_date ? $book->published_date->format('F d, Y') : 'N/A' }}</div>
                                <div><strong>Price:</strong> {{ $book->price ? '₱' . number_format($book->price, 2) : 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-gray-900 mb-3">Inventory Status</h3>
                            <div class="space-y-2">
                                <div><strong>Total Copies:</strong> {{ $book->total_copies }}</div>
                                <div><strong>Available Copies:</strong> {{ $book->available_copies }}</div>
                                <div><strong>Borrowed Copies:</strong> {{ $book->borrowed_copies }}</div>
                                <div>
                                    <strong>Status:</strong> 
                                    <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $book->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $book->is_available ? 'Available' : 'Unavailable' }}
                                    </span>
                                </div>
                                <div><strong>Active Borrowings:</strong> {{ $book->active_borrowings }}</div>
                            </div>
                        </div>
                    </div>

                    @if ($book->description)
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold text-gray-900 mb-4">Description</h3>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-gray-700">{{ $book->description }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">Authors</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            @if ($book->authors->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach ($book->authors as $author)
                                        <div class="flex items-center justify-between p-3 bg-white rounded border">
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $author->full_name }}</div>
                                                <div class="text-sm text-gray-500">{{ $author->nationality ?? 'Nationality not specified' }}</div>
                                            </div>
                                            <a href="{{ route('authors.show', $author) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                                View
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center text-gray-500">
                                    No authors assigned to this book.
                                </div>
                            @endif
                        </div>
                    </div>

                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Borrowing History</h3>
                    
                    @if ($book->borrowings->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Return Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fine</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($book->borrowings as $borrowing)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $borrowing->student->full_name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $borrowing->due_date->format('M d, Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : 'Not returned' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">₱{{ number_format($borrowing->fine, 2) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    {{ $borrowing->status == 'borrowed' ? 'bg-blue-100 text-blue-800' : 
                                                       ($borrowing->status == 'returned' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ ucfirst($borrowing->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-gray-500 py-8">
                            No borrowing history found for this book.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
