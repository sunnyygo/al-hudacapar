<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengurusMasjid extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jabatan',
    ];

    public function photos()
    {
        return $this->morphMany(\App\Models\Photo::class, 'photoable');
    }
}
