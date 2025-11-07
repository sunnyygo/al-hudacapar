<x-layout-user>
    <section class="bg-white py-16 pt-0">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- KIRI: Daftar Semua Kegiatan -->
                <div class="md:col-span-2 space-y-4">

                    @forelse ($kegiatans as $kegiatan)
                        @php
                            $photos = $kegiatan->photos->map(
                                fn($photo) => [
                                    'id' => $photo->id,
                                    'image_url' => asset($photo->path),
                                ],
                            );
                        @endphp

                        <div
                            class="flex flex-col sm:flex-row gap-4 items-start hover:bg-gray-50 p-3 rounded-lg transition w-full"
                            data-images='@json($photos)'>

                            <!-- Gambar -->
                            <div class="w-full sm:w-64 h-48 sm:h-40 overflow-hidden rounded-md flex-shrink-0">
                                <a href="{{ route('kegiatan.show', $kegiatan->id) }}">
                                    <img src="{{ $photos->first()['image_url'] ?? asset('images/default.jpg') }}"
                                        alt="{{ $kegiatan->nama_kegiatan }}"
                                        class="w-full h-full object-cover rounded-md">
                                </a>
                            </div>

                            <!-- Konten -->
                            <div class="flex flex-col justify-between h-full w-full">
                                <a href="{{ route('kegiatan.show', $kegiatan->id) }}"
                                    class="text-lg sm:text-2xl font-semibold text-gray-800 leading-snug mb-1">
                                    {{ $kegiatan->nama_kegiatan }}
                                </a>
                                <p class="text-sm text-nu-gray line-clamp-2 flex-grow mb-2">
                                    {{ $kegiatan->deskripsi }}
                                </p>
                                <p class="text-xs sm:text-sm text-nu-green font-semibold mt-auto">
                                    {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y') }}
                                    @if ($kegiatan->waktu)
                                        | {{ \Carbon\Carbon::parse($kegiatan->waktu)->format('H:i') }} WIB
                                    @endif
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Belum ada kegiatan.</p>
                    @endforelse

                    <!-- Pagination -->
                    <div class="flex justify-center mt-8">
                        {{ $kegiatans->links('vendor.pagination.tailwind') }}
                    </div>

                </div>

                <!-- KANAN: Sidebar Kegiatan yang Baru Saja Berakhir -->
                <div class="space-y-6 border p-4 h-fit">
                    <div class="bg-white flex flex-col items-center w-full">
                        <h4 class="font-semibold text-gray-700 border-b pb-2 mb-4 w-full text-center">
                            Kegiatan yang Baru Saja Berakhir
                        </h4>

                        @forelse ($recentlyEnded as $kegiatan)
                            @php
                                $photosUtama = $kegiatan->photos->map(
                                    fn($photo) => [
                                        'id' => $photo->id,
                                        'image_url' => asset($photo->path),
                                    ],
                                );
                            @endphp

                            <div
                                class="rounded-md overflow-hidden transition bg-white mb-6 w-full border border-gray-100">
                                <a href="{{ route('kegiatan.show', $kegiatan->id) }}">
                                    <img src="{{ $photosUtama->first()['image_url'] ?? asset('images/default.jpg') }}"
                                        alt="{{ $kegiatan->nama_kegiatan }}"
                                        class="w-full h-56 object-cover rounded-t-md sm:h-48">
                                </a>

                                <div class="p-4 flex flex-col justify-between h-full">
                                    <a href="{{ route('kegiatan.show', $kegiatan->id) }}"
                                        class="text-base sm:text-lg font-semibold text-gray-800 mb-2 leading-snug">
                                        {{ $kegiatan->nama_kegiatan }}
                                    </a>

                                    <p class="text-sm text-nu-gray mb-3 line-clamp-3">
                                        {{ $kegiatan->deskripsi ?? 'Tidak ada deskripsi.' }}
                                    </p>

                                    <p class="text-xs text-nu-green font-semibold">
                                        {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y') }}
                                        @if ($kegiatan->waktu)
                                            | {{ \Carbon\Carbon::parse($kegiatan->waktu)->format('H:i') }} WIB
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center">Belum ada kegiatan yang baru berakhir.</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </section>

    <x-footer />
</x-layout-user>
