<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Pemasukan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DonasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $donasi = Donasi::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%");
        })
            ->orderBy('verified_at', 'desc')
            ->get();

        return view('donasi', compact('donasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:1000',
            'keterangan' => 'nullable|string|max:500',
            'metode' => 'nullable|string|max:100',
        ]);

        Donasi::create([
            'nama' => $request->nama,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'metode' => $request->metode ?? '-',
            'status' => 'pending',
            'verified_by' => null,
        ]);

        return redirect()->back()->with('success', 'Donasi berhasil dicatat. Mohon tunggu verifikasi admin.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,verified,rejected',
        ]);

        $donasi = Donasi::findOrFail($id);
        $previousStatus = $donasi->status;

        // Update status donasi
        $donasi->update([
            'status' => $request->status,
            'verified_by' => Auth::check() ? Auth::id() : null,
        ]);

        // Jika status berubah menjadi "verified" dan sebelumnya bukan verified
        if ($request->status === 'verified' && $previousStatus !== 'verified') {
            // Tambahkan ke pemasukan
            Pemasukan::create([
                'donasi_id' => $donasi->id,
                'tanggal' => Carbon::now()->toDateString(),
                'jumlah' => $donasi->jumlah,
                'keterangan' => 'Donasi dari ' . $donasi->nama,
            ]);
        }

        return redirect()->route('donasi-admin.index')->with('success', 'Status donasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $donasi = Donasi::findOrFail($id);
        $donasi->delete();

        return redirect()->route('donasi-admin.index')->with('success', 'Data donasi berhasil dihapus.');
    }
}
