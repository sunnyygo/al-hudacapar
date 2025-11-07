<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'nama',
        'jumlah',
        'keterangan',
        'status',
        'metode',
        'verified_by',
        'verified_at',
    ];

    // Tipe data tanggal otomatis di-cast ke Carbon instance
    protected $dates = ['verified_at', 'created_at', 'updated_at'];

    // Relasi ke user yang memverifikasi
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Accessor untuk format jumlah donasi (misal untuk tampilan)
    public function getFormattedJumlahAttribute()
    {
        return 'Rp ' . number_format($this->jumlah, 2, ',', '.');
    }

    // Scope untuk donasi yang sudah diverifikasi
    public function scopeVerified($query)
    {
        return $query->where('status', 'verified');
    }

    // Scope untuk donasi yang masih pending
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
