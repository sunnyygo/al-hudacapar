<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = ['category_id', 'title', 'slug', 'speaker', 'description', 'video_url'];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function photos() {
        return $this->morphMany(Photo::class, 'photoable');
    }
}

