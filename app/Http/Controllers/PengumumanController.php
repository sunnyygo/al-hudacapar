<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pengumuman::orderBy('tanggal', 'desc');
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                ->orWhere('tanggal', 'like', '%' . $request->search . '%');
            });
        }
        $pengumuman = $query->get();
        return view('pengumuman',[
            'pengumuman' => $pengumuman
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
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal' => 'required|date',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $pengumuman = Pengumuman::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => $request->tanggal,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('images', 'public'); // Simpan ke storage/app/public/images

                
                $pengumuman->photos()->create([
                    'path' => 'storage/' . $path,
                ]);
            }
        }

        session()->flash('success', 'Produk berhasil ditambahkan!');
        return redirect()->back();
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
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'tanggal' => 'required|date',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $pengumuman = Pengumuman::findOrFail($id);

        $pengumuman->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => $request->tanggal,
        ]);

        if ($request->has('delete_images')) {
        foreach ($request->delete_images as $photoId) {
                $photo = $pengumuman->photos()->find($photoId);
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
                $pengumuman->photos()->create([
                    'path' => 'images/' . $filename,
                ]);
            }
        }

         return redirect()->back()->with('success', 'Pengumuman berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        // Hapus foto-fotonya jika ada
        foreach ($pengumuman->photos as $photo) {
            $filePath = public_path('images/' . $photo->path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $photo->delete();
        }

        $pengumuman->delete();

        return redirect()->back()->with('success', 'Kegiatan berhasil dihapus');
    }

    public function search(Request $request)
{
    $query = $request->input('query');

    if ($query) {
        $pengumuman = Pengumuman::where('judul', 'like', "%$query%")
            ->orWhere('deskripsi', 'like', "%$query%")
            ->get();
    } else {
        $pengumuman = Pengumuman::all(); // kalau kosong, tampilkan semua data
    }

    return response()->json($pengumuman);
}






}
