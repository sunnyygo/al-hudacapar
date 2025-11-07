<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    public function articles() {
        return $this->hasMany(Article::class);
    }

    public function videos() {
        return $this->hasMany(Video::class);
    }

    public function books() {
        return $this->hasMany(Book::class);
    }
}

