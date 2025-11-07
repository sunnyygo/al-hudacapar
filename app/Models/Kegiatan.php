<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kegiatan',
        'tanggal',
        'waktu',
        'deskripsi',
        'gambar',
    ];

    public function photos()
    {
        return $this->morphMany(\App\Models\Photo::class, 'photoable');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }

}
