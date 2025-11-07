<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kegiatan::with('photos')
        ->orderBy('tanggal', 'desc');
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_kegiatan', 'like', '%' . $request->search . '%')
                ->orWhere('tanggal', 'like', '%' . $request->search . '%');
            });
        }
        $kegiatan = $query->get();
        return view('kegiatan', [
            'kegiatan' => $kegiatan
        ]);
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
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'deskripsi' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $kegiatan = Kegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
            'deskripsi' => $request->deskripsi
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('images', 'public'); // Simpan ke storage/app/public/images

                // Buat relasi ke tabel photos
                $kegiatan->photos()->create([
                    'path' => 'storage/' . $path, // path yang bisa diakses publik
                ]);
            }
        }

        session()->flash('success', 'Produk berhasil ditambahkan!');
        return redirect()->back();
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
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'deskripsi' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $kegiatan = Kegiatan::findOrFail($id);

        $kegiatan->update([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
            'deskripsi' => $request->deskripsi
        ]);

        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $photoId) {
                $photo = $kegiatan->photos()->find($photoId);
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
                $kegiatan->photos()->create([
                    'path' => 'images/' . $filename,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Kegiatan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        // Hapus foto-fotonya jika ada
        foreach ($kegiatan->photos as $photo) {
            $filePath = public_path('images/' . $photo->path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $photo->delete();
        }

        $kegiatan->delete();

        return redirect()->route('kegiatan-admin.index')->with('success', 'Kegiatan berhasil dihapus');
    }

    public function kegiatan() 
    {
        $kegiatans = Kegiatan::with('photos')
        ->orderBy('tanggal', 'desc')
        ->paginate(5);
        $recentlyEnded = Kegiatan::with('photos')
                            ->where('tanggal', '<', now())
                            ->where('tanggal', '>=', now()->subDays(7))
                            ->orderBy('tanggal', 'desc')
                            ->take(5)
                            ->get();
        return view('kegiatan-user', [
            'kegiatans' => $kegiatans,
            'recentlyEnded' => $recentlyEnded
        ]);
    }


    public function show(string $id)
    {
        $kegiatan = Kegiatan::with(['photos', 'user'])->findOrFail($id);
        $recentlyEnded = Kegiatan::with('photos')
                            ->where('tanggal', '<', now())
                            ->where('tanggal', '>=', now()->subDays(7))
                            ->orderBy('tanggal', 'desc')
                            ->take(5)
                            ->get();
        return view('read-kegiatan-user', [
        'kegiatan' => $kegiatan,
        'recentlyEnded' => $recentlyEnded
        ]);
    }
}
