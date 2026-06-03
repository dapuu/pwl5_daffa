<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loandetail extends Model
{
    protected $table = 'loan_detail';
 
    protected $fillable = [
        'loan_id',
        'book_id',
        'is_return',
    ];
 
    public function loan()
    {
        return $this->belongsTo(Loans::class, 'loan_id');
    }
 
    public function books()
    {
        return $this->belongsTo(Books::class, 'book_id');
    }
 
    public function return()
    {
        return $this->hasOne(ReturnsModel::class, 'loan_detail_id');
    }
}
