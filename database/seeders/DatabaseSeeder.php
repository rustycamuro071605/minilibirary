<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Author;
use App\Models\Book;
use App\Models\Student;
use App\Models\Borrowing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create authors
        $authors = [
            ['first_name' => 'John', 'last_name' => 'Doe', 'nationality' => 'American'],
            ['first_name' => 'Jane', 'last_name' => 'Smith', 'nationality' => 'British'],
            ['first_name' => 'Carlos', 'last_name' => 'Garcia', 'nationality' => 'Spanish'],
            ['first_name' => 'Marie', 'last_name' => 'Dubois', 'nationality' => 'French'],
        ];

        foreach ($authors as $author) {
            Author::create($author);
        }

        // Create students
        $students = [
            ['student_id' => 'STU001', 'first_name' => 'Alice', 'last_name' => 'Johnson', 'email' => 'alice@university.edu'],
            ['student_id' => 'STU002', 'first_name' => 'Bob', 'last_name' => 'Williams', 'email' => 'bob@university.edu'],
            ['student_id' => 'STU003', 'first_name' => 'Charlie', 'last_name' => 'Brown', 'email' => 'charlie@university.edu'],
            ['student_id' => 'STU004', 'first_name' => 'Diana', 'last_name' => 'Miller', 'email' => 'diana@university.edu'],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }

        // Create books
        $books = [
            ['title' => 'Introduction to Programming', 'isbn' => '978-1234567890', 'category' => 'Computer Science', 'total_copies' => 5, 'available_copies' => 3],
            ['title' => 'Advanced Mathematics', 'isbn' => '978-0987654321', 'category' => 'Mathematics', 'total_copies' => 3, 'available_copies' => 2],
            ['title' => 'World History', 'isbn' => '978-1122334455', 'category' => 'History', 'total_copies' => 4, 'available_copies' => 4],
            ['title' => 'Physics Fundamentals', 'isbn' => '978-5566778899', 'category' => 'Science', 'total_copies' => 2, 'available_copies' => 1],
            ['title' => 'Literature Classics', 'isbn' => '978-9988776655', 'category' => 'Literature', 'total_copies' => 6, 'available_copies' => 5],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }

        // Attach authors to books
        $book1 = Book::find(1);
        $book2 = Book::find(2);
        $book3 = Book::find(3);
        $book4 = Book::find(4);
        $book5 = Book::find(5);

        $book1->authors()->attach([1, 2]);
        $book2->authors()->attach([1]);
        $book3->authors()->attach([3, 4]);
        $book4->authors()->attach([2]);
        $book5->authors()->attach([3, 4]);

        // Create some borrowings
        Borrowing::create([
            'student_id' => 1,
            'book_id' => 1,
            'borrow_date' => Carbon::now()->subDays(10),
            'due_date' => Carbon::now()->subDays(3),
            'status' => 'borrowed',
        ]);

        Borrowing::create([
            'student_id' => 2,
            'book_id' => 2,
            'borrow_date' => Carbon::now()->subDays(15),
            'due_date' => Carbon::now()->subDays(8),
            'return_date' => Carbon::now()->subDays(5),
            'status' => 'returned',
        ]);

        Borrowing::create([
            'student_id' => 3,
            'book_id' => 4,
            'borrow_date' => Carbon::now()->subDays(5),
            'due_date' => Carbon::now()->addDays(7),
            'status' => 'borrowed',
        ]);
    }
}
