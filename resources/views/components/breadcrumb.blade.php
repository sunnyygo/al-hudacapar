@php
    $segments = request()->segments();

    // Ambil segmen terakhir untuk judul
    $title = count($segments) > 0 ? ucwords(str_replace('-', ' ', end($segments))) : '';

    // Dapatkan path saat ini
    $currentPath = request()->path();
@endphp

{{-- Sembunyikan breadcrumb di halaman Beranda dan Profil --}}
@if ($currentPath !== '/' && $currentPath !== 'profil-masjid' && $currentPath !== 'profil-masjid')
<section class="w-full bg-transparent pt-16">
  <div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-24 py-6">
    <!-- Judul Halaman -->
    <h2 class="text-3xl font-bold text-gray-900 mb-2">
      {{ $title }}
    </h2>

    <!-- Breadcrumb -->
    <nav class="flex items-center text-sm font-medium space-x-1 mb-3">
      <a href="/" class="text-gray-600 transition">
        Beranda
      </a>

      @foreach ($segments as $index => $segment)
        <span>/</span>

        @php
            $url = url(implode('/', array_slice($segments, 0, $index + 1)));
            $name = ucwords(str_replace('-', ' ', $segment));
        @endphp

        @if ($index + 1 < count($segments))
          <a href="{{ $url }}" class="text-gray-600 hover:text-green-500 transition">{{ $name }}</a>
        @else
          <span class="text-green-700 font-semibold">{{ $name }}</span>
        @endif
      @endforeach
    </nav>

    <!-- Garis bawah -->
    <div class="relative w-full h-[2px] bg-gray-200">
      <div class="absolute top-0 left-0 h-[2px] bg-green-600 w-1/4 transition-all duration-700"></div>
    </div>
  </div>
</section>
@endif
