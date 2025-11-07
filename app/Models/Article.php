<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['category_id', 'title', 'slug', 'excerpt', 'content', 'author'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function photos() {
        return $this->morphMany(Photo::class, 'photoable');
    }
}

