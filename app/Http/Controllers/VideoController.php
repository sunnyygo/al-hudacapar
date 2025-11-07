<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Video::with('category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('speaker', 'like', '%' . $request->search . '%');
            });
        }

        $vidio = $query->latest()->get();
        $categories = Category::all();
        return view('vidios', [
            'videos' => $vidio,
            'categories' => $categories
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
            'category_id' => 'nullable|exists:categories,id',
            'judul' => 'required|string|max:255',
            'speaker' => 'required|string',
            'description' => 'required|string',
            'video_url' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $slug = Str::slug($request->judul);
        $originalSlug = $slug;
        $count = 1;
        while (Video::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }


        $video = Video::create([
            'category_id' => $request->category_id ?? null,
            'title' => $request->judul,
            'slug' => $slug,
            'speaker' => $request->speaker,
            'description' => $request->description,
            'video_url' => $request->video_url,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('images', 'public'); // Simpan ke storage/app/public/images

                // Buat relasi ke tabel photos
                $video->photos()->create([
                    'path' => 'storage/' . $path, // path yang bisa diakses publik
                ]);
            }
        }

        session()->flash('success', 'Video Berhasil Ditambahkan!');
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
            'speaker' => 'required|string',
            'video_url' => 'required|string',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // boleh banyak gambar
        ]);

        $video = Video::findOrFail($id);

        // Update data artikel
        $video->update([
            'title'   => $request->judul,
            'speaker'  => $request->speaker,
            'video_url' => $request->video_url,
            'description' => $request->description,
            'category_id' => $request->category_id ?: null,
        ]);

        return redirect()->back()->with('success', 'Video berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $video = Video::findOrFail($id);

        // Hapus foto-fotonya jika ada
        if ($video->photos && $video->photos->count() > 0) {
            foreach ($video->photos as $photo) {
                $filePath = public_path('images/' . $photo->path);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $photo->delete();
            }
        }


        $video->delete();

        return redirect()->route('video-admin.index')->with('success', 'Kegiatan berhasil dihapus');
    }
}
