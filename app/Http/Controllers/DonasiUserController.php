<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class DonasiUserController extends Controller
{
    public function index(Request $request){
        // Ambil data Pemasukan
        $queryPemasukan = Pemasukan::with('donasi')->orderBy('tanggal', 'desc');
        if ($request->filled('search')) {
            $queryPemasukan->where(function ($q) use ($request) {
                $q->where('tanggal', 'like', '%' . $request->search . '%')
                  ->orWhere('keterangan', 'like', '%' . $request->search . '%');
            });
        }
        $pemasukan = $queryPemasukan->paginate(20);

        // Ambil data Pengeluaran
        $queryPengeluaran = Pengeluaran::orderBy('tanggal', 'desc');
        if ($request->filled('search')) {
            $queryPengeluaran->where(function ($q) use ($request) {
                $q->where('tanggal', 'like', '%' . $request->search . '%')
                  ->orWhere('keterangan', 'like', '%' . $request->search . '%');
            });
        }
        $pengeluaran = $queryPengeluaran->paginate(20);

        return view('donasi.index', compact('pemasukan', 'pengeluaran'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'jumlah' => 'required|numeric|min:1000',
        'keterangan' => 'nullable|string',
        'metode' => 'required|string', // <-- tangkap metode pembayaran
    ]);

    // Simpan data ke database
    $donasi = new Donasi();
    $donasi->nama = $validated['nama'];
    $donasi->jumlah = $validated['jumlah'];
    $donasi->keterangan = $validated['keterangan'];
    $donasi->metode = $validated['metode']; // <-- simpan metode
    $donasi->save();

    return redirect()->route('donasi.show')->with('success', 'Donasi akan segera dikonfirmasi Takmir');
}
}
