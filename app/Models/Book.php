<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'author_name', 'isbn', 'price', 'description', 'cover_image'];

    //relasi
    public function reviews() {
        return $this->hasMany(Review::class);
    }

    public function transactions() {
        return $this->hasMany(Trasnaction::class);
    }

    public function wantToReadUsers()
    {
        return $this->belongsToMany(User::class, 'want_reads');
    }

}

//
