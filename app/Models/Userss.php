<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Userss extends Authenticatable
{
    protected $table = 'users'; 

    protected $primaryKey = 'npm';
    public $incrementing = false; 
    protected $keyType = 'int';

    protected $fillable = [
        'npm',
        'username',
        'first_name',
        'last_name',
        'email',
        'email_verified_at',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class, 'user_npm', 'npm');
    }
}