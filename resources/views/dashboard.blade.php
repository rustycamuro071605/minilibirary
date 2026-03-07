<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center">
            <i class="fas fa-tachometer-alt mr-3 text-blue-600"></i>
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl shadow-xl p-8 mb-8 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h1>
                        <p class="text-blue-100">Here's what's happening in your library today.</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-xl">
                        <i class="fas fa-chart-line text-4xl text-white"></i>
                    </div>
                </div>
            </div>

            <!-- Statistics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Books -->
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover border-l-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Books</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ App\Models\Book::count() }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ App\Models\Book::sum('available_copies') }} available</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-book text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Students -->
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover border-l-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total Students</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ App\Models\Student::count() }}</p>
                            <p class="text-sm text-gray-600 mt-1">Active members</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-user-graduate text-green-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Active Borrowings -->
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover border-l-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Active Borrowings</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ App\Models\Borrowing::where('status', 'borrowed')->count() }}</p>
                            <p class="text-sm text-gray-600 mt-1">Books currently borrowed</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-book-open text-purple-600 text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Overdue Books -->
                <div class="bg-white rounded-xl shadow-lg p-6 card-hover border-l-4 border-red-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Overdue Books</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ App\Models\Borrowing::where('status', 'borrowed')->where('due_date', '<', now())->count() }}</p>
                            <p class="text-sm text-red-600 mt-1">Need attention</p>
                        </div>
                        <div class="bg-red-100 p-3 rounded-lg">
                            <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Quick Actions -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                            Quick Actions
                        </h3>
                        <div class="space-y-3">
                            <a href="{{ route('students.create') }}" class="block w-full text-left px-4 py-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors duration-200 group">
                                <div class="flex items-center">
                                    <i class="fas fa-user-plus text-blue-600 mr-3"></i>
                                    <span class="font-medium text-gray-900 group-hover:text-blue-600">Add New Student</span>
                                </div>
                            </a>
                            <a href="{{ route('books.create') }}" class="block w-full text-left px-4 py-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors duration-200 group">
                                <div class="flex items-center">
                                    <i class="fas fa-plus-circle text-green-600 mr-3"></i>
                                    <span class="font-medium text-gray-900 group-hover:text-green-600">Add New Book</span>
                                </div>
                            </a>
                            <a href="{{ route('borrowings.create') }}" class="block w-full text-left px-4 py-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors duration-200 group">
                                <div class="flex items-center">
                                    <i class="fas fa-hand-holding text-purple-600 mr-3"></i>
                                    <span class="font-medium text-gray-900 group-hover:text-purple-600">Borrow Book</span>
                                </div>
                            </a>
                            <a href="{{ route('borrowings.overdue') }}" class="block w-full text-left px-4 py-3 bg-red-50 hover:bg-red-100 rounded-lg transition-colors duration-200 group">
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-red-600 mr-3"></i>
                                    <span class="font-medium text-gray-900 group-hover:text-red-600">View Overdue Books</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Borrowings -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center justify-between">
                            <span>
                                <i class="fas fa-history text-blue-500 mr-2"></i>
                                Recent Borrowings
                            </span>
                            <a href="{{ route('borrowings.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View All</a>
                        </h3>
                        <div class="space-y-3">
                            @php
                                $recentBorrowings = App\Models\Borrowing::with('student', 'book')->latest()->take(5)->get();
                            @endphp
                            @forelse($recentBorrowings as $borrowing)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                            <i class="fas fa-book text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $borrowing->book->title }}</p>
                                            <p class="text-sm text-gray-500">{{ $borrowing->student->full_name }} • {{ $borrowing->borrow_date->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ $borrowing->status == 'borrowed' ? 'bg-blue-100 text-blue-800' : 
                                               ($borrowing->status == 'returned' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($borrowing->status) }}
                                        </span>
                                        @if($borrowing->is_overdue)
                                            <p class="text-xs text-red-600 mt-1">{{ $borrowing->overdue_days }} days overdue</p>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-500">
                                    <i class="fas fa-book-open text-4xl mb-4 text-gray-300"></i>
                                    <p>No recent borrowings found.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Popular Books & Top Students -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                <!-- Popular Books -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-fire text-orange-500 mr-2"></i>
                        Popular Books
                    </h3>
                    <div class="space-y-3">
                        @php
                            $popularBooks = App\Models\Book::withCount('borrowings')->orderBy('borrowings_count', 'desc')->take(5)->get();
                        @endphp
                        @forelse($popularBooks as $book)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-book text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $book->title }}</p>
                                        <p class="text-sm text-gray-500">{{ $book->authors->pluck('full_name')->first() ?? 'Unknown Author' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-gray-900">{{ $book->borrowings_count }}</p>
                                    <p class="text-xs text-gray-500">borrowings</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <p>No books found.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Top Students -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-trophy text-yellow-500 mr-2"></i>
                        Top Students
                    </h3>
                    <div class="space-y-3">
                        @php
                            $topStudents = App\Models\Student::withCount('borrowings')->orderBy('borrowings_count', 'desc')->take(5)->get();
                        @endphp
                        @forelse($topStudents as $student)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full flex items-center justify-center">
                                        <span class="text-white font-bold">{{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $student->full_name }}</p>
                                        <p class="text-sm text-gray-500">{{ $student->student_id }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-gray-900">{{ $student->borrowings_count }}</p>
                                    <p class="text-xs text-gray-500">books borrowed</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <p>No students found.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
