<x-layout-user>
    <section class="bg-white py-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- KIRI: Detail Kegiatan -->
                <div class="md:col-span-2 space-y-4">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">
                        {{ $kegiatan->nama_kegiatan }}
                    </h1>
                    <p class="text-sm text-nu-gray mb-4">
                        {{ $kegiatan->user->name ?? 'Administrator' }} |
                        {{ \Carbon\Carbon::parse($kegiatan->tanggal)->translatedFormat('d F Y') }}
                        @if ($kegiatan->waktu)
                            | {{ \Carbon\Carbon::parse($kegiatan->waktu)->format('H:i') }} WIB
                        @endif
                    </p>


                    @php
                        $photos = $kegiatan->photos->map(
                            fn($photo) => [
                                'id' => $photo->id,
                                'image_url' => asset($photo->path),
                            ],
                        );
                    @endphp

                    <div>
                        <img src="{{ $photos->first()['image_url'] ?? asset('images/default.jpg') }}"
                            alt="{{ $kegiatan->nama_kegiatan }}" class="w-full h-80 object-cover rounded-md shadow">
                        <p class="text-gray-700 mt-4 leading-relaxed">
                            {{ $kegiatan->deskripsi ?? 'Tidak ada deskripsi kegiatan.' }}
                        </p>
                    </div>
                </div>

                <!-- KANAN: Sidebar Kegiatan yang Baru Saja Berakhir -->
                <div class="space-y-6 border p-4 h-fit">
                    <div class="bg-white flex flex-col items-center w-full">
                        <h4 class="font-semibold text-gray-700 border-b pb-2 mb-4 w-full text-center">
                            Kegiatan yang Baru Saja Berakhir
                        </h4>

                        @forelse ($recentlyEnded as $item)
                            @php
                                $photosUtama = $item->photos->map(
                                    fn($photo) => [
                                        'id' => $photo->id,
                                        'image_url' => asset($photo->path),
                                    ],
                                );
                            @endphp

                            <div
                                class="rounded-md overflow-hidden hover:shadow-lg transition bg-white mb-6 w-full border border-gray-100">
                                <a href="{{ route('kegiatan.show', $item->id) }}">
                                    <img src="{{ $photosUtama->first()['image_url'] ?? asset('images/default.jpg') }}"
                                        alt="{{ $item->nama_kegiatan }}"
                                        class="w-full h-56 object-cover rounded-t-md sm:h-48">
                                </a>

                                <div class="p-4 flex flex-col justify-between h-full">
                                    <a href="{{ route('kegiatan.show', $item->id) }}"
                                        class="text-base sm:text-lg font-semibold text-gray-800 mb-2 leading-snug">
                                        {{ $item->nama_kegiatan }}
                                    </a>

                                    <p class="text-sm text-nu-gray mb-3 line-clamp-3">
                                        {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                                    </p>

                                    <p class="text-xs text-nu-green font-semibold">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                        @if ($item->waktu)
                                            | {{ \Carbon\Carbon::parse($item->waktu)->format('H:i') }} WIB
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
