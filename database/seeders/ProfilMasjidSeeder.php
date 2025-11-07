<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProfilMasjid;

class ProfilMasjidSeeder extends Seeder
{
    public function run()
    {
        ProfilMasjid::create([
            'nama_masjid' => 'Masjid Al-Hikmah',
            'alamat' => 'Jl. Raya Masjid No.10, Kota Contoh',
            'visi' => 'Menjadi masjid yang maju dan bermanfaat bagi masyarakat',
            'misi' => 'Menyelenggarakan ibadah dan pendidikan Islami',
            'deskripsi' => 'Masjid Al-Hikmah berdiri sejak 1990, menjadi pusat kegiatan umat.',
            'no_hp' => '08123456789',
            'email' => 'info@masjid.com',
            'latitude' => '-7.123456',
            'longitude' => '109.123456',
        ]);
    }
}
