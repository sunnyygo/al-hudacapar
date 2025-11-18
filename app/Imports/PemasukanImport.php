<?php

namespace App\Imports;

use App\Models\Pemasukan;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Illuminate\Validation\ValidationException;

class PemasukanImport implements ToModel, WithHeadingRow
{
    protected $requiredColumns = ['donasi_id', 'tanggal', 'jumlah', 'keterangan'];
    protected static $rowNumber = 1; // untuk tracking baris

    public function model(array $row)
    {
        self::$rowNumber++;

        // ✅ Validasi struktur kolom di baris pertama
        if ($this->isInvalidHeader($row)) {
            throw ValidationException::withMessages([
                'file' => 'Format file Excel tidak sesuai. Pastikan kolom: donasi_id, tanggal, jumlah, dan keterangan ada di baris pertama.',
            ]);
        }

        // ✅ Lewati baris kosong
        if (empty($row['tanggal']) || empty($row['jumlah'])) {
            return null;
        }

        // ✅ Validasi & konversi tanggal
        $tanggal = $this->parseTanggal($row['tanggal']);
        if ($tanggal === null) {
            throw ValidationException::withMessages([
                'file' => 'Format tanggal tidak valid di baris ke-' . self::$rowNumber . '. Gunakan format YYYY-MM-DD.',
            ]);
        }

        // ✅ Pastikan jumlah valid angka
        if (!is_numeric($row['jumlah'])) {
            throw ValidationException::withMessages([
                'file' => 'Nilai jumlah tidak valid di baris ke-' . self::$rowNumber . '. Harus berupa angka.',
            ]);
        }

        return new Pemasukan([
            'donasi_id'  => $row['donasi_id'] ?? null,
            'tanggal'    => $tanggal,
            'jumlah'     => (float) $row['jumlah'],
            'keterangan' => $row['keterangan'] ?? null,
        ]);
    }

    /**
     * ✅ Validasi header (nama kolom harus sesuai)
     */
    protected function isInvalidHeader(array $row)
    {
        $rowKeys = array_keys($row);
        foreach ($this->requiredColumns as $col) {
            if (!in_array($col, $rowKeys)) {
                return true;
            }
        }
        return false;
    }

    /**
     * ✅ Konversi berbagai format tanggal menjadi YYYY-MM-DD
     */
    protected function parseTanggal($value)
    {
        // Jika kosong
        if (empty($value)) {
            return null;
        }

        // Jika Excel format (angka serial)
        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        }

        // Jika string
        $value = trim($value);
        $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y', 'Y/m/d'];
        foreach ($formats as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->format('Y-m-d');
            } catch (\Exception $e) {
                // lanjut format berikutnya
            }
        }

        // Coba parse otomatis Carbon
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
