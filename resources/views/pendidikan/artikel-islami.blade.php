<x-layout-user>
    <section class="bg-white py-16">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-10">
                <!-- Dropdown Kategori -->
                <div class="w-full md:w-1/3">
                    <form action="{{ route('artikel') }}" method="GET" id="categoryForm" class="flex items-center">
                        <select name="category" id="categorySelect"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none bg-white text-gray-700"
                            onchange="document.getElementById('categoryForm').submit()">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <!-- Search Bar -->
                <div class="w-full md:w-1/3">
                    <form action="{{ route('artikel') }}" method="GET" class="flex">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari artikel atau penulis..."
                            class="flex-grow px-4 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-green-500 outline-none">
                        <button type="submit"
                            class="bg-green-600 text-white px-4 rounded-r-lg hover:bg-green-700 transition">
                            Cari
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Artikel -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($articles as $article)
                    <div
                        class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition duration-300 flex flex-col">
                        <!-- Gambar Artikel -->
                        @if ($article->photos && $article->photos->count() > 0)
                            <img src="{{ asset($article->photos->first()->path) }}" alt="{{ $article->title }}"
                                class="w-full h-64 object-cover rounded-lg">
                        @else
                            <img src="{{ asset('images/default.jpg') }}" alt="Default Image"
                                class="w-full h-64 object-cover rounded-lg">
                        @endif


                        <!-- Konten -->
                        <div class="p-5 flex flex-col flex-grow">
                            <h3 class="text-lg font-bold text-gray-800 mb-2 hover:text-green-600 transition">
                                <a href="#">{{ $article->title }}</a>
                            </h3>
                            <p class="text-sm text-gray-500 mb-2">
                                Oleh <span class="font-semibold">{{ $article->author }}</span> •
                                <span class="text-green-600">{{ $article->category->name ?? 'Tanpa Kategori' }}</span>
                            </p>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $article->excerpt }}</p>

                            <div class="mt-auto">
                                <a href="{{ route('artikel.show', $article->slug) }}"
                                    class="inline-block bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 transition">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500 py-10">
                        Tidak ada artikel ditemukan.
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $articles->links() }}
            </div>
        </div>
    </section>

    <x-footer></x-footer>
</x-layout-user>
