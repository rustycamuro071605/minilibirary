<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Borrowing extends Model
{
    protected $fillable = [
        'student_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'fine',
        'status',
        'notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'fine' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function getIsOverdueAttribute()
    {
        if ($this->status === 'returned') {
            return false;
        }
        return Carbon::now()->greaterThan($this->due_date);
    }

    public function getOverdueDaysAttribute()
    {
        if (!$this->is_overdue) {
            return 0;
        }
        return Carbon::now()->diffInDays($this->due_date);
    }

    public function calculateFine()
    {
        if ($this->is_overdue) {
            $fine_per_day = 10;
            return $this->overdue_days * $fine_per_day;
        }
        return 0;
    }

    public function updateFine()
    {
        $this->fine = $this->calculateFine();
        $this->save();
    }

    public function returnBook()
    {
        $this->return_date = Carbon::now();
        $this->status = 'returned';
        $this->updateFine();
        
        $this->book->available_copies += 1;
        $this->book->save();
        
        $this->save();
    }
}
