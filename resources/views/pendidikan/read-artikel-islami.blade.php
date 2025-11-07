<x-layout-user>
    <section class="bg-white py-16">
        <div class="max-w-5xl mx-auto px-4">
            
            <!-- Kategori -->
            @if ($article->category)
                <div class="mb-4">
                    <a href="#"
                        class="inline-block bg-green-100 text-green-700 text-sm px-3 py-1 rounded-full hover:bg-green-200 transition">
                        {{ $article->category->name }}
                    </a>
                </div>
            @endif

            <!-- Judul -->
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">
                {{ $article->title }}
            </h1>

            <!-- Penulis dan Tanggal -->
            <p class="text-sm text-gray-500 mb-6">
                Oleh <span class="font-semibold text-green-600">{{ $article->author }}</span> · 
                {{ $article->created_at->translatedFormat('d F Y') }}
            </p>

            <!-- Gambar Utama -->
            <div class="mb-8">
                @if ($article->photos && $article->photos->count() > 0)
                    <img src="{{ asset($article->photos->first()->path) }}" 
                        alt="{{ $article->title }}"
                        class="w-full max-h-[500px] object-cover rounded-lg shadow">
                @else
                    <img src="{{ asset('images/default.jpg') }}" 
                        alt="Default Image"
                        class="w-full max-h-[500px] object-cover rounded-lg shadow">
                @endif
            </div>

            <!-- Konten Artikel -->
            <article class="prose prose-green max-w-none text-gray-800">
                {!! nl2br(e($article->content)) !!}
            </article>

            <!-- Galeri Tambahan -->
            @if ($article->photos && $article->photos->count() > 1)
                <div class="mt-10">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Galeri Kegiatan</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach ($article->photos->skip(1) as $photo)
                            <img src="{{ asset($photo->path) }}" 
                                 alt="Foto kegiatan {{ $loop->iteration }}" 
                                 class="w-full h-40 object-cover rounded-lg shadow hover:scale-105 transition">
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Tombol Kembali -->
            <div class="mt-12">
                <a href="{{ route('artikel') }}"
                   class="inline-flex items-center text-green-700 font-medium hover:text-green-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke daftar artikel
                </a>
            </div>

        </div>
    </section>

    <x-footer />
</x-layout-user>
