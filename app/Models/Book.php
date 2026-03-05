<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'isbn',
        'description',
        'publisher',
        'published_date',
        'total_copies',
        'available_copies',
        'category',
        'price',
        'cover_image',
    ];

    protected $casts = [
        'published_date' => 'date',
        'price' => 'decimal:2',
    ];

    public function authors()
    {
        return $this->belongsToMany(Author::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function getIsAvailableAttribute()
    {
        return $this->available_copies > 0;
    }

    public function getBorrowedCopiesAttribute()
    {
        return $this->total_copies - $this->available_copies;
    }

    public function getActiveBorrowingsAttribute()
    {
        return $this->borrowings()->where('status', 'borrowed')->count();
    }
}
