<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengumuman;
use Carbon\Carbon;

class PengumumanSeeder extends Seeder
{
    public function run()
    {
        Pengumuman::create([
            'judul' => 'Jadwal Shalat Jumat',
            'isi' => 'Shalat Jumat mulai pukul 12:15 WIB. Mohon hadir tepat waktu.',
            'tanggal' => Carbon::today(),
        ]);

        Pengumuman::create([
            'judul' => 'Buka Puasa Bersama',
            'isi' => 'Acara buka puasa bersama di masjid, semua jamaah diundang.',
            'tanggal' => Carbon::today(),
        ]);
    }
}
