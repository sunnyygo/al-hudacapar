<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilMasjid extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_masjid',
        'alamat',
        'visi',
        'misi',
        'deskripsi',
        'no_hp',
        'email',
        'latitude',
        'longitude',
        'foto',
    ];

    public function photos()
    {
        return $this->morphMany(\App\Models\Photo::class, 'photoable');
    }
}
