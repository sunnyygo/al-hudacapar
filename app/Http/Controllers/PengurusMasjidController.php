<?php

namespace App\Http\Controllers;

use App\Models\PengurusMasjid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengurusMasjidController extends Controller
{
    public function index(Request $request)
    {
        // Mulai query dulu, belum diambil datanya
        $query = PengurusMasjid::orderByRaw("FIELD(jabatan, 'Penasehat', 'Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara', 'Anggota')");

        // Jika ada parameter pencarian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                ->orWhere('jabatan', 'like', '%' . $request->search . '%');
            });
        }

        // Ambil data setelah query selesai disusun
        $pengurus = $query->get();

        return view('pengurus-masjid', compact('pengurus'));
    }


    public function create()
    {
        
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
        ]);

        $pengurus = PengurusMasjid::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('images', 'public'); // Simpan ke storage/app/public/images

                // Buat relasi ke tabel photos
                $pengurus->photos()->create([
                    'path' => 'storage/' . $path, // path yang bisa diakses publik
                ]);
            }
        }

        return redirect()->route('pengurus.index')->with('success', 'Pengurus berhasil ditambahkan.');
    }

    public function edit(PengurusMasjid $penguru)
    {
        
    }

    public function update(Request $request, PengurusMasjid $penguru)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'periode' => 'nullable|string|max:255',
        ]);

        $penguru->update([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'periode' => $request->periode,
        ]);

        if ($request->has('delete_images')) {
        foreach ($request->delete_images as $photoId) {
                $photo = $penguru->photos()->find($photoId);
                if ($photo) {
                    
                    $path = public_path($photo->path);
                    if (file_exists($path)) {
                        unlink($path);
                    }
                    $photo->delete();
                }
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images'), $filename);

                // Simpan path ke database (relasi morphOne/morphMany)
                $penguru->photos()->create([
                    'path' => 'images/' . $filename,
                ]);
            }
        }

        return redirect()->route('pengurus.index')->with('success', 'Data pengurus diperbarui.');
    }

    public function destroy(string $id)
{
    $pengurus = PengurusMasjid::findOrFail($id);

        // Hapus foto-fotonya jika ada
        foreach ($pengurus->photos as $photo) {
            $filePath = public_path('images/' . $photo->path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $photo->delete();
        }

        $pengurus->delete();

        return redirect()->back()->with('success', 'Kegiatan berhasil dihapus');
}

}
