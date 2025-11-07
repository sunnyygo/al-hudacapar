<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\Pendidikan\StoreArticlesRequest;
use App\Http\Requests\Pendidikan\UpdateArticlesRequest;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Article::with(['category', 'photos']);

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }
        $article = $query->latest()->get();
        $categories = Category::all();
        return view('articles', [
            'articles' => $article,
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
            'author' => 'required|string',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $slug = Str::slug($request->judul);
        $originalSlug = $slug;
        $count = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }


        $article = Article::create([
            'category_id' => $request->category_id ?? null,
            'title' => $request->judul,
            'slug' => $slug,
            'author' => $request->author,
            'excerpt' => $request->excerpt,
            'content' => $request->content
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('images', 'public'); // Simpan ke storage/app/public/images

                // Buat relasi ke tabel photos
                $article->photos()->create([
                    'path' => 'storage/' . $path, // path yang bisa diakses publik
                ]);
            }
        }

        session()->flash('success', 'Article Berhasil Ditambahkan!');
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
            'author' => 'required|string',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // boleh banyak gambar
        ]);

        $article = Article::findOrFail($id);

        // Update data artikel
        $article->update([
            'title'   => $request->judul,
            'author'  => $request->author,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'category_id' => $request->category_id ?: null,
        ]);

        // --- HAPUS GAMBAR YANG DICENTANG ---
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $photoId) {
                $photo = $article->photos()->find($photoId);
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

                $article->photos()->create([
                    'path' => 'images/' . $filename,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Artikel berhasil diperbarui!');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);

        // Hapus foto-fotonya jika ada
        if ($article->photos && $article->photos->count() > 0) {
            foreach ($article->photos as $photo) {
                $filePath = public_path('images/' . $photo->path);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $photo->delete();
            }
        }


        $article->delete();

        return redirect()->route('article-admin.index')->with('success', 'Kegiatan berhasil dihapus');
    }
}
