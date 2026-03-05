<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'birth_date',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getActiveBorrowingsAttribute()
    {
        return $this->borrowings()->where('status', 'borrowed')->count();
    }

    public function getTotalFineAttribute()
    {
        return $this->borrowings()->where('status', '!=', 'returned')->sum('fine');
    }
}
