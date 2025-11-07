<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Pengumuman;
use App\Models\KritikSaran;
use Illuminate\Http\Request;
use App\Models\PengurusMasjid;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $pengurus = PengurusMasjid::with('photos')
            ->orderByRaw("FIELD(jabatan, 'Penasehat', 'Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara', 'Anggota')")
            ->take(8)
            ->get();
        $pengumuman = Pengumuman::with('photos')
        ->orderBy('tanggal', 'desc')
        ->take(5)
        ->get();
        $kegiatanUtama = Kegiatan::with('photos')->orderBy('tanggal', 'desc')->first();
        $kegiatanLain = Kegiatan::with('photos')
            ->where('id', '!=', $kegiatanUtama->id)
            ->latest()
            ->take(10)
            ->get();

        // Lokasi masjid Jlamprang
        $lat = -7.4179114;
        $lon = 109.8389121;
        $method = 2;

        // Cache agar update otomatis setiap hari
        $cacheKey = 'waktu_sholat_' . now()->format('Y-m-d');
        $waktuSholat = Cache::remember($cacheKey, now()->addDay(), function () use ($lat, $lon, $method) {
            $response = Http::get("https://api.aladhan.com/v1/timings", [
                'latitude' => $lat,
                'longitude' => $lon,
                'method' => $method,
            ]);

            if ($response->successful()) {
                return $response->json()['data']['timings'];
            }

            return [
                'Fajr' => '--:--',
                'Dhuhr' => '--:--',
                'Asr' => '--:--',
                'Maghrib' => '--:--',
                'Isha' => '--:--',
            ];
        });

        return view('home', [
            'pengumuman' => $pengumuman,
            'kegiatanUtama' => $kegiatanUtama,
            'kegiatanLain' => $kegiatanLain,
            'waktuSholat' => $waktuSholat,
            'pengurus' => $pengurus,
        ]);
    }

    public function simpan(Request $request)
    {
        // 1. Validasi Data
        $validatedData = $request->validate([
            // Kolom 'nama' di database
            'nama' => 'nullable|string|max:255',
            // Kolom 'pesan' di database (harus diisi)
            'pesan' => 'required|string',
        ]);

        // 2. Simpan ke Database
        KritikSaran::create($validatedData);

        // 3. Berikan Respon ke Pengguna
        return back()->with('success', 'Terima kasih! Kritik dan saran Anda berhasil kami terima.');
    }
}
