<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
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
        $book = $query->get();
        $categories = Category::all();
        return view('books', [
            'books' => $book,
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

        session()->flash('success', 'Buku Berhasil Ditambahkan!');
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
        'publisher' => 'required|string',
        'file_url' => 'required|string',
        'category_id' => 'nullable|exists:categories,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // hanya satu gambar
    ]);

    $book = Book::findOrFail($id);

    // Update data buku
    $book->update([
        'title' => $request->judul,
        'author' => $request->author,
        'publisher' => $request->publisher,
        'category_id' => $request->category_id ?: null,
        'file_url' => $request->file_url
    ]);

    if ($request->has('delete_images')) {
            foreach ($request->delete_images as $photoId) {
                $photo = $book->photos()->find($photoId);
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

                $book->photos()->create([
                    'path' => 'images/' . $filename,
                ]);
            }
        }

    return redirect()->back()->with('success', 'Book berhasil diperbarui!');
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        // Hapus foto-fotonya jika ada
        foreach ($book->photos as $photo) {
            $filePath = public_path('images/' . $photo->path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $photo->delete();
        }

        $book->delete();

        return redirect()->route('book-admin.index')->with('success', 'Kegiatan berhasil dihapus');
    }
}
