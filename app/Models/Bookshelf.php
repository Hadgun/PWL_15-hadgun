<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookshelf extends Model
{
    
    protected $fillable = [
        'code',
        'name'
    ];

    public function Book()
    {
        return $this->hasMany(Book::class);
    }
}
