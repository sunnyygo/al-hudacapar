<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kegiatan;
use Carbon\Carbon;

class KegiatanSeeder extends Seeder
{
    public function run()
    {
        Kegiatan::create([
            'nama_kegiatan' => 'Pengajian Anak',
            'tanggal' => Carbon::today()->addDays(2),
            'waktu' => '16:00:00',
            'deskripsi' => 'Pengajian rutin untuk anak-anak sekitar masjid',
        ]);

        Kegiatan::create([
            'nama_kegiatan' => 'Buka Bersama',
            'tanggal' => Carbon::today()->addDays(5),
            'waktu' => '18:30:00',
            'deskripsi' => 'Acara buka puasa bersama jamaah',
        ]);
    }
}
