<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use App\Imports\PemasukanImport;
use App\Imports\PengeluaranImport;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use SebastianBergmann\Complexity\Exception;
use Illuminate\Validation\ValidationException;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data Pemasukan
        $queryPemasukan = Pemasukan::with('donasi')->orderBy('tanggal', 'desc');
        if ($request->filled('search')) {
            $queryPemasukan->where(function ($q) use ($request) {
                $q->where('tanggal', 'like', '%' . $request->search . '%')
                  ->orWhere('keterangan', 'like', '%' . $request->search . '%');
            });
        }
        $pemasukan = $queryPemasukan->get();

        // Ambil data Pengeluaran
        $queryPengeluaran = Pengeluaran::orderBy('tanggal', 'desc');
        if ($request->filled('search')) {
            $queryPengeluaran->where(function ($q) use ($request) {
                $q->where('tanggal', 'like', '%' . $request->search . '%')
                  ->orWhere('keterangan', 'like', '%' . $request->search . '%');
            });
        }
        $pengeluaran = $queryPengeluaran->get();

        return view('keuangan.index', compact('pemasukan', 'pengeluaran'));
    }



    public function create()
    {
        return view('keuangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'jumlah' => 'required|numeric',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::check() ? Auth::id() : null;

        if ($validated['tipe'] === 'pemasukan') {
            Pemasukan::create($validated);
            $pesan = 'Pemasukan berhasil ditambahkan.';
        } else {
            Pengeluaran::create($validated);
            $pesan = 'Pengeluaran berhasil ditambahkan.';
        }

        return redirect()->route('keuangan-admin.index')->with('success', $pesan);
    }

    public function edit(Pengeluaran $keuangan)
    {
        
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable|string',
        ]);

        if ($validated['tipe'] === 'pemasukan') {
            $data = \App\Models\Pemasukan::findOrFail($id);
            $data->update($validated);
            $pesan = 'Pemasukan berhasil diperbarui.';
        } else {
            $data = \App\Models\Pengeluaran::findOrFail($id);
            $data->update($validated);
            $pesan = 'Pengeluaran berhasil diperbarui.';
        }

        return redirect()->route('keuangan-admin.index')->with('success', $pesan);
    }



    public function destroy(Request $request, $id)
    {
        $jenis = $request->input('jenis');

        if ($jenis == 'pengeluaran') {
            $data = Pengeluaran::findOrFail($id);
        } else {
            $data = Pemasukan::findOrFail($id);
        }

        $data->delete();

        return redirect()->route('keuangan-admin.index')->with('success', 'Data berhasil dihapus.');
    }

    public function upload(Request $request)
{
    try {
        // 1️⃣ Validasi file
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048', // max 2MB
        ]);

        // 2️⃣ Simpan informasi siapa yang upload
        $created_by = Auth::check() ? Auth::id() : null;

        // 3️⃣ Jalankan proses import
        Excel::import(new PemasukanImport($created_by), $request->file('file'));

        // 4️⃣ Berhasil
        return back()->with('success', '✅ Data pemasukan berhasil diupload ke database!');
    } 
    catch (ValidationException $e) {
        // Jika file tidak sesuai format atau ukuran
        return back()->withErrors(['file' => '❌ Format file harus .xlsx, .xls, atau .csv dan ukuran maksimal 2MB.']);
    } 
    catch (Exception $e) {
        // Jika terjadi error saat import (misal struktur Excel tidak sesuai)
        return back()->with('error', '❌ Terjadi kesalahan saat memproses file: ' . $e->getMessage());
    }
}

public function uploadPengeluaran(Request $request)
{
    try {
        // 1️⃣ Validasi file
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048', // max 2MB
        ]);

        // 2️⃣ Simpan informasi siapa yang upload
        $created_by = Auth::check() ? Auth::id() : null;

        // 3️⃣ Jalankan proses import
        Excel::import(new PengeluaranImport($created_by), $request->file('file'));

        // 4️⃣ Berhasil
        return back()->with('success', '✅ Data Pengeluaran berhasil diupload ke database!');
    } 
    catch (ValidationException $e) {
        // Jika file tidak sesuai format atau ukuran
        return back()->withErrors(['file' => '❌ Format file harus .xlsx, .xls, atau .csv dan ukuran maksimal 2MB.']);
    } 
    catch (Exception $e) {
        // Jika terjadi error saat import (misal struktur Excel tidak sesuai)
        return back()->with('error', '❌ Terjadi kesalahan saat memproses file: ' . $e->getMessage());
    }
}

}

