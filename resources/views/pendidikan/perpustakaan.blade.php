<x-layout-user>
    <section class="bg-white py-10">
        <div class="max-w-5xl mx-auto">
            <!-- Bar Atas: Dropdown Kategori & Search Bar -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">

                <div class="flex flex-col md:flex-row items-start md:items-center gap-4 mb-6">

                    <!-- Tombol Tambah Buku -->
                    <div class="w-full md:w-auto flex justify-start md:justify-center">
                        <button type="button"
                            class="flex items-center justify-center text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2 h-10"
                            data-modal-target="defaultModal" data-modal-toggle="defaultModal">
                            <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path clip-rule="evenodd" fill-rule="evenodd"
                                    d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                            </svg>
                            Tambah Buku
                        </button>
                    </div>

                    <!-- Dropdown Kategori -->
                    <div class="w-full md:w-1/3">
                        <form action="{{ route('perpustakaan') }}" method="GET" id="categoryForm">
                            <select name="category" id="categorySelect"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none bg-white text-gray-700 h-10">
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
                </div>

                <!-- Search Bar -->
                <div class="w-full md:w-1/3">
                    <form action="{{ route('perpustakaan') }}" method="GET" class="flex">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari buku atau penulis..."
                            class="flex-grow px-4 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-green-500 outline-none h-10">
                        <button type="submit"
                            class="bg-green-600 text-white px-4 rounded-r-lg hover:bg-green-700 h-10">
                            Cari
                        </button>
                    </form>
                </div>

            </div>



            <!-- Grid Buku -->
            @if ($books->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    @foreach ($books as $book)
                        @php
                            $photos = $book->photos ?? collect();
                            $link = $book->file_url ?? '#';
                        @endphp

                        <a href="{{ $link }}" target="_blank" rel="noopener noreferrer"
                            class="bg-white border border-gray-200 hover:shadow-lg transition rounded-lg overflow-hidden block">
                            <img src="{{ optional($photos->first())->path ? asset($photos->first()->path) : asset('images/default.jpg') }}"
                                alt="{{ $book->title ?? 'Buku' }}" class="w-full h-52 object-cover">
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-800 text-sm mb-1">
                                    {{ $book->title ?? 'Tidak diketahui' }}</h3>
                                <p class="text-xs text-gray-500 mb-1">{{ $book->author ?? 'Tidak diketahui' }}</p>
                                <p class="text-xs text-gray-400">{{ $book->publisher ?? 'Tidak diketahui' }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-500 mt-10">📭 Tidak ada buku ditemukan.</p>
            @endif

            <div class="flex justify-center mt-8">
                {{ $books->links('vendor.pagination.tailwind') }}
            </div>
        </div>
    </section>

    <!-- Modal Tambah Buku -->
    <div id="defaultModal" tabindex="-1" aria-hidden="true"
        class="backdrop-blur-md hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                <div
                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Tambah Buku
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-toggle="defaultModal">
                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form action="{{ route('perpustakaan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid gap-4 mb-4 sm:grid-cols-2">

                        <!-- Kategori -->
                        <div class="sm:col-span-2">
                            <label for="category_id"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kategori</label>
                            <select name="category_id" id="category_id"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-300">Kosongkan Kategori jika masuk ke kategori Umum</p>
                        </div>

                        <!-- Judul -->
                        <div>
                            <label for="judul"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Judul Buku</label>
                            <input type="text" name="judul" id="judul" required placeholder="Judul Buku"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <!-- Author -->
                        <div>
                            <label for="author"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Penulis</label>
                            <input type="text" name="author" id="author" placeholder="Penulis"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <!-- Publisher -->
                        <div>
                            <label for="publisher"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Publisher</label>
                            <input type="text" name="publisher" id="publisher" placeholder="Publisher"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <!-- File URL -->
                        <div>
                            <label for="file_url"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Link File</label>
                            <input type="text" name="file_url" id="file_url" required placeholder="URL file"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-300">Link File Pdf, Gdrive, atau sejenisnya</p>
                        </div>

                        <!-- Gambar -->
                        <div class="sm:col-span-2">
                            <label for="images"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Upload
                                Gambar</label>
                            <input type="file" name="images[]" id="images" multiple accept="image/*"
                                class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400">
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-300">Upload 1 atau lebih gambar (JPEG,
                                PNG, maksimal 2 MB)</p>
                        </div>
                    </div>

                    <button type="submit"
                        class="text-white inline-flex items-center bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                        Tambah Buku
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Script: Submit otomatis saat pilih kategori -->
    <script>
        document.getElementById('categorySelect').addEventListener('change', function() {
            document.getElementById('categoryForm').submit();
        });
    </script>

    <x-footer />
</x-layout-user>
