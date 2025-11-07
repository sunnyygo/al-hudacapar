<x-layout-user>
<section class="bg-gray-50 py-16">
  <div class="max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-10">
                <!-- Dropdown Kategori -->
                <div class="w-full md:w-1/3">
                    <form action="{{ route('kajian') }}" method="GET" id="categoryForm" class="flex items-center">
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
                    <form action="{{ route('kajian') }}" method="GET" class="flex">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari Judul atau Pembicara..."
                            class="flex-grow px-4 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-green-500 outline-none">
                        <button type="submit"
                            class="bg-green-600 text-white px-4 rounded-r-lg hover:bg-green-700 transition">
                            Cari
                        </button>
                    </form>
                </div>
            </div>
    <!-- Grid Video -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
      @forelse ($videos as $video)
        <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">
          <div class="aspect-w-16 aspect-h-9">
            @php
              // Ubah link jadi format embed
              $embedUrl = preg_replace(
                  '/(?:https?:\/\/)?(?:www\.)?youtu(?:\.be\/|be\.com\/watch\?v=)([^\s&]+)/',
                  'https://www.youtube.com/embed/$1',
                  $video->video_url
              );
            @endphp
            <iframe
              src="{{ $embedUrl }}"
              title="{{ $video->title }}"
              allowfullscreen
              class="w-full h-56"
            ></iframe>
          </div>
          <div class="p-4">
            <h3 class="font-semibold text-gray-800 mb-1">{{ $video->title }}</h3>
            <p class="text-sm text-gray-500 mb-2">{{ $video->speaker }}</p>
          </div>
        </div>
      @empty
        <p class="text-center text-gray-500 col-span-full">Belum ada video yang tersedia.</p>
      @endforelse
    </div>
    <!-- Pagination -->
                    <div class="flex justify-center mt-8 items-center">
                        {{ $videos->links('vendor.pagination.tailwind') }}
                    </div>

  </div>
</section>

<x-footer></x-footer>
</x-layout-user>
