<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Student;
use App\Models\Book;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with('student', 'book')->get();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $students = Student::all();
        $books = Book::where('available_copies', '>', 0)->get();
        return view('borrowings.create', compact('students', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        $book = Book::findOrFail($request->book_id);
        
        if ($book->available_copies <= 0) {
            return redirect()->back()->with('error', 'Book is not available for borrowing.');
        }

        $borrowing = Borrowing::create([
            'student_id' => $request->student_id,
            'book_id' => $request->book_id,
            'borrow_date' => Carbon::today(),
            'due_date' => $request->due_date,
            'notes' => $request->notes,
            'status' => 'borrowed',
        ]);

        $book->decrement('available_copies');

        return redirect()->route('borrowings.index')->with('success', 'Book borrowed successfully.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load('student', 'book');
        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        $request->validate([
            'notes' => 'nullable|string',
        ]);

        $borrowing->update($request->only('notes'));
        return redirect()->route('borrowings.index')->with('success', 'Borrowing updated successfully.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->back()->with('error', 'This book has already been returned.');
        }

        $borrowing->returnBook();
        
        $message = 'Book returned successfully!';
        if ($borrowing->fine > 0) {
            $message .= " Fine amount: ₱" . number_format($borrowing->fine, 2);
        }
        
        return redirect()->route('borrowings.index')->with('success', $message);
    }

    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->status === 'borrowed') {
            return redirect()->route('borrowings.index')->with('warning', 'Cannot delete active borrowing. Please return the book first.');
        }

        $borrowing->delete();
        return redirect()->route('borrowings.index')->with('info', 'Borrowing record deleted successfully.');
    }

    public function overdue()
    {
        $borrowings = Borrowing::with('student', 'book')
            ->where('status', 'borrowed')
            ->where('due_date', '<', Carbon::today())
            ->get();

        foreach ($borrowings as $borrowing) {
            $borrowing->updateFine();
        }

        return view('borrowings.overdue', compact('borrowings'));
    }
}
