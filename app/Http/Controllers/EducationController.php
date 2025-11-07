<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Video;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function books(Request $request)
    {
        $query = Book::query();

        // Filter berdasarkan kategori
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Pencarian berdasarkan judul atau penulis
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }

        $books = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('pendidikan.perpustakaan', compact('books', 'categories'));
    }


    // 📰 Halaman Artikel
    public function articles(Request $request)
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

        $articles = $query->latest()->paginate(6);
        $categories = Category::all();

        return view('pendidikan.artikel-islami', compact('articles', 'categories'));
    }

    public function storeBook(Request $request)
    {
        $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'judul' => 'required|string|max:255',
            'author' => 'required|string',
            'publisher' => 'required|string',
            'file_url' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $slug = Str::slug($request->judul);
        $originalSlug = $slug;
        $count = 1;
        while (Book::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        

        $book = Book::create([
            'category_id' => $request->category_id ?? null,
            'title' => $request->judul,
            'slug' => $slug,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'file_url' => $request->file_url
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('images', 'public'); // Simpan ke storage/app/public/images

                // Buat relasi ke tabel photos
                $book->photos()->create([
                    'path' => 'storage/' . $path, // path yang bisa diakses publik
                ]);
            }
        }

        return redirect()->route('perpustakaan')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function showArticle($slug)
    {
        $article = Article::with(['photos', 'category'])->where('slug', $slug)->firstOrFail();
        return view('pendidikan.read-artikel-islami', compact('article'));
    }


    // 🎥 Halaman Kajian Video
    public function videos(Request $request)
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

        $videos = $query->latest()->paginate(9);
        $categories = Category::all();

        return view('pendidikan.kajian-vidio', compact('videos', 'categories'));
    }
}
