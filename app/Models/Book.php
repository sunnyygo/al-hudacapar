<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['category_id', 'title', 'slug', 'author', 'publisher', 'description', 'file_url'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function photos() {
        return $this->morphMany(Photo::class, 'photoable');
    }
}

