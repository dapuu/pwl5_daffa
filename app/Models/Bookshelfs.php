<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookshelfs extends Model
{
    protected $table = 'bookshelfs';
 
    public $timestamps = false; 
 
    protected $fillable = [
        'code',
        'name',
    ];
 
    public function books()
    {
        return $this->hasMany(Book::class, 'bookshelf_id');
    }
}
