<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KritikSaran extends Model
{
    use HasFactory;

    protected $table = 'kritik_dan_saran';

    protected $fillable = [
        'nama',
        'pesan',
    ];
}
