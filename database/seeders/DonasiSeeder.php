<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donasi;
use Carbon\Carbon;

class DonasiSeeder extends Seeder
{
    public function run()
    {
        Donasi::create([
            'nama_donatur' => 'Ali',
            'kategori' => 'zakat',
            'jumlah' => 500000,
            'tanggal' => Carbon::today(),
            'keterangan' => 'Zakat Fitrah',
        ]);

        Donasi::create([
            'nama_donatur' => 'Fatimah',
            'kategori' => 'anakyatim',
            'jumlah' => 200000,
            'tanggal' => Carbon::today(),
            'keterangan' => 'Infaq kegiatan anak',
        ]);
    }
}
