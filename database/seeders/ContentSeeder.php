<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Article;
use App\Models\Video;
use App\Models\Book;
use App\Models\Photo;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Buat kategori
        $categories = [
            'Tafsir Al-Qur\'an',
            'Hadis & Sunnah',
            'Aqidah',
            'Fiqih',
            'Akhlak',
            'Sirah Nabawiyah',
            'Kisah Sahabat',
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
        }

        $categoryIds = Category::pluck('id')->toArray();

        // 2️⃣ Buat 10 Artikel Islami
        for ($i = 1; $i <= 10; $i++) {
            $article = Article::create([
                'category_id' => fake()->randomElement($categoryIds),
                'title' => 'Renungan Islami #' . $i,
                'slug' => 'renungan-islami-' . $i,
                'excerpt' => fake()->sentence(12),
                'content' => fake()->paragraph(8),
                'author' => fake()->name(),
            ]);

            Photo::create([
                'path' => 'storage/photos/article' . $i . '.jpg',
                'caption' => 'Cover artikel #' . $i,
                'photoable_id' => $article->id,
                'photoable_type' => Article::class,
            ]);
        }

        // 3️⃣ Buat 5 Video Kajian
        for ($i = 1; $i <= 5; $i++) {
            $video = Video::create([
                'category_id' => fake()->randomElement($categoryIds),
                'title' => 'Kajian Ustadz #' . $i,
                'slug' => 'kajian-ustadz-' . $i,
                'speaker' => fake()->name(),
                'description' => fake()->sentence(20),
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', // contoh URL
            ]);

            Photo::create([
                'path' => 'storage/photos/video' . $i . '.jpg',
                'caption' => 'Thumbnail kajian #' . $i,
                'photoable_id' => $video->id,
                'photoable_type' => Video::class,
            ]);
        }

        // 4️⃣ Buat 5 Buku Open Source
        for ($i = 1; $i <= 5; $i++) {
            $book = Book::create([
                'category_id' => fake()->randomElement($categoryIds),
                'title' => 'Buku Islam Open Source #' . $i,
                'slug' => 'buku-islam-open-source-' . $i,
                'author' => fake()->name(),
                'publisher' => fake()->company(),
                'description' => fake()->sentence(25),
                'file_url' => 'https://example.com/books/open-book-' . $i . '.pdf',
            ]);

            Photo::create([
                'path' => 'storage/photos/book' . $i . '.jpg',
                'caption' => 'Cover buku #' . $i,
                'photoable_id' => $book->id,
                'photoable_type' => Book::class,
            ]);
        }

        // Total: 7 kategori + 10 artikel + 5 video + 5 buku = 27 data utama, 20 foto cover
    }
}
