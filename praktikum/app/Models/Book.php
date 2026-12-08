<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = ['judul'];

    public function peminjamen()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
