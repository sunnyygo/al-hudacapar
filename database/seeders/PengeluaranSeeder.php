<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class PengeluaranSeeder extends Seeder
{
    public function run()
    {
        Pengeluaran::create([
            'tanggal' => Carbon::today(),
            'keterangan' => 'Beli karpet masjid',
            'kategori' => 'renovasi',
            'jumlah' => 800000,
            'sumber_dana' => 'donasi',
        ]);
    }
}
