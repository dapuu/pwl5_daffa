<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    protected $table = 'books';
 
    protected $fillable = [
        'title',
        'author',
        'year',
        'publisher',
        'city',
        'cover',
        'bookshelf_id',
    ];

    public static function getDataBooks(): array
    {
        $books = self::with('bookshelfs')->get();
        $data  = [];
        $no    = 1;

        foreach ($books as $book) {
            $data[] = [
                $no++,
                $book->title,
                $book->author,
                $book->year,
                $book->publisher,
                $book->city,
                ($book->bookshelfs->code ?? '-') . '-' . ($book->bookshelfs->name ?? '-'),
            ];
        }

        return $data;
    }
    
    public function bookshelfs()
    {
        return $this->belongsTo(Bookshelfs::class, 'bookshelf_id');
    }
 
    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class, 'book_id');
    }
}
