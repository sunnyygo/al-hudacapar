<?php

namespace App\Imports;

use App\Models\Pemasukan;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PemasukanImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Lewati baris kosong
        if (empty($row['tanggal']) || empty($row['jumlah'])) {
            return null;
        }

        return new Pemasukan([
            'donasi_id'  => $row['donasi_id'] ?? null,
            'tanggal'    => Carbon::parse($row['tanggal'])->format('Y-m-d'),
            'jumlah'     => (float) $row['jumlah'],
            'keterangan' => $row['keterangan'] ?? null,
        ]);
    }
}
