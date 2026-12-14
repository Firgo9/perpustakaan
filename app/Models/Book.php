<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'judul',
        'penulis',
        'stok',
        'membership_only',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}