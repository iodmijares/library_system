<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'isActive', 'date_added'];

    protected $casts = [
        'isActive' => 'boolean',
        'date_added' => 'datetime',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
