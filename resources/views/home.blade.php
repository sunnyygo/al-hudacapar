<x-layout-user>
    <section class="relative h-screen bg-center bg-cover flex items-center justify-center overflow-hidden">

        <!-- Background Gambar -->
        <div class="absolute inset-0 bg-center bg-cover animate-zoomOut"
            style="background-image: url('{{ asset('images/jlamprang.webp') }}');"></div>

        <!-- Overlay Hitam -->
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Teks -->
        <div class="relative z-10 text-center text-white px-6 md:px-12">
            <h1
                class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight opacity-0 translate-y-8 animate-fadeSlideUp">
                Selamat Datang Di Website<br>
                <span class="text-white">Masjid AL-Huda</span>
            </h1>
            <p
                class="text-gray-200 text-base sm:text-lg md:text-xl mt-4 max-w-2xl mx-auto opacity-0 translate-y-8 animate-fadeSlideUp delay-300">
                "Percayalah kepada Allah ketika segala sesuatunya tidak berjalan sesuai keinginanmu. Allah memiliki
                rencana yang lebih baik untuk kamu"
            </p>
        </div>
    </section>

    <section class="py-12 bg-white relative overflow-hidden">
        <div class="max-w-5xl mx-auto text-center mb-8">
            <h2 class="section-title text-2xl font-bold text-nu-black fade-in-up">Pengumuman Terbaru</h2>
            <p class="section-subtitle text-nu-gray text-sm fade-in-up delay-200">
                Menampilkan pengumuman terbaru masjid Al-Huda Jlamprang
            </p>
        </div>

        <!-- Scroll Container -->
        <div class="relative w-full overflow-hidden">
            <div id="scrollContainer"
                class="flex space-x-4 overflow-x-auto scrollbar-hide px-3 pb-6 scroll-smooth snap-x snap-mandatory justify-start max-w-5xl mx-auto">

                @foreach ($pengumuman as $item)
                    @php
                        $photos = $item->photos->map(
                            fn($photo) => [
                                'id' => $photo->id,
                                'image_url' => asset($photo->path),
                            ],
                        );
                    @endphp

                    <a href="#"
                        class="readProductButton block w-[85%] sm:w-[180px] md:w-[220px] lg:w-[250px] bg-white shadow-md rounded-md flex-shrink-0 snap-center transition-all duration-500 transform hover:scale-[1.03] hover:shadow-lg opacity-0 translate-y-8 card-animate"
                        data-modal-target="readProductModal" data-modal-toggle="readProductModal"
                        data-judul="{{ $item->judul }}" data-isi="{{ $item->isi }}"
                        data-tanggal="{{ $item->tanggal }}" data-images='@json($photos)'>

                        <img src="{{ $photos->first()['image_url'] ?? asset('images/default.jpg') }}"
                            alt="{{ $item->judul }}" class="w-full h-36 sm:h-32 object-cover rounded-t-md">

                        <div class="p-3 text-left">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 mb-1 truncate">
                                {{ $item->judul }}
                            </h3>
                            <div class="flex justify-between items-center text-[10px] sm:text-xs text-nu-gray">
                                <p><span class="text-nu-green font-semibold">{{ $item->tanggal }}</span></p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Modal -->
        <div id="readProductModal" tabindex="-1" aria-hidden="true"
            class="hidden fixed inset-0 z-50 justify-center items-center bg-black/60 backdrop-blur-sm transition-opacity duration-300">
            <div
                class="relative p-4 w-full max-w-xl h-full md:h-auto scale-90 opacity-0 modal-content transition-all duration-300">
                <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                    <div class="flex justify-between mb-4">
                        <div>
                            <h3 id="modalJudul" class="font-semibold text-lg md:text-xl text-gray-900 dark:text-white">
                                Judul Pengumuman
                            </h3>
                            <p id="modalTanggal" class="text-xs text-gray-400"></p>
                        </div>
                        <button type="button"
                            class="text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-lg p-1.5"
                            data-modal-toggle="readProductModal">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>

                    <div id="modalImage" class="mb-4">
                        <img src="{{ asset('images/default.jpg') }}" alt="Gambar Pengumuman"
                            class="rounded-lg w-full h-48 object-cover">
                    </div>

                    <p id="modalIsi" class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed">
                        Isi pengumuman akan tampil di sini.
                    </p>
                </div>
            </div>
        </div>
    </section>


    <section class="relative py-16 bg-white bg-prayer-pattern bg-repeat bg-[length:100px_100px] overflow-hidden">
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 rounded-xl">
            <!-- Kiri: Welcome to Masjid -->
            <div style="background-image: url('{{ asset('images/praying.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;"
                class="lg:col-span-5 flex flex-col justify-center p-8 shadow-md rounded-tl-xl rounded-bl-xl min-h-[400px]">
            </div>


            <!-- Kanan: Tabel Waktu Sholat -->
            <div class="lg:col-span-7 bg-white rounded-tr-xl rounded-br-xl shadow-md p-6">
                <div class="flex justify-center text-center items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">Waktu Shalat Masjid Al-Huda</h3>
                </div>

                <div class="grid grid-cols-2 text-center font-semibold text-gray-700 border-b pb-3 mb-4">
                    <div>Shalat</div>
                    <div>Waktu Shalat</div>
                </div>

                <!-- Baris-baris waktu sholat -->
                <div class="space-y-3">
                    <!-- Subuh -->
                    <div class="grid grid-cols-2 text-center bg-gray-50 p-3 rounded-lg shadow">
                        <div class="font-semibold">Subuh</div>
                        <div>{{ $waktuSholat['Fajr'] ?? '--:--' }}</div>
                    </div>
                    <div class="grid grid-cols-2 text-center bg-gray-50 p-3 rounded-lg shadow">
                        <div class="font-semibold">Dzuhur</div>
                        <div>{{ $waktuSholat['Dhuhr'] ?? '--:--' }}</div>
                    </div>
                    <div class="grid grid-cols-2 text-center bg-gray-50 p-3 rounded-lg shadow">
                        <div class="font-semibold">Ashar</div>
                        <div>{{ $waktuSholat['Asr'] ?? '--:--' }}</div>
                    </div>
                    <div class="grid grid-cols-2 text-center bg-gray-50 p-3 rounded-lg shadow">
                        <div class="font-semibold">Maghrib</div>
                        <div>{{ $waktuSholat['Maghrib'] ?? '--:--' }}</div>
                    </div>
                    <div class="grid grid-cols-2 text-center bg-gray-50 p-3 rounded-lg shadow">
                        <div class="font-semibold">Isya</div>
                        <div>{{ $waktuSholat['Isha'] ?? '--:--' }}</div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Bungkus keseluruhan -->
        <div class="relative max-w-5xl mx-auto lg:mt-36">

            <!-- Card utama -->
            <div
                class="relative grid grid-cols-1 lg:grid-cols-2 gap-8 px-10 items-center bg-[#e9f7f4] p-16 rounded-xl shadow-lg overflow-visible">

                <!-- Pattern SVG -->
                <div class="absolute bottom-0 left-0 w-full h-full opacity-40 pointer-events-none">
                    <svg class="w-32 h-32" viewBox="0 0 100 100">
                        <defs>
                            <pattern id="bg_pattern" width="80" height="80" patternUnits="userSpaceOnUse">
                                <circle cx="0" cy="0" r="50" stroke="#4cb64f" stroke-width="5"
                                    fill="none" opacity="0.7"></circle>
                                <circle cx="0" cy="80" r="50" stroke="#4cb64f" stroke-width="5"
                                    fill="none" opacity="0.7"></circle>
                                <circle cx="80" cy="0" r="50" stroke="#4cb64f" stroke-width="5"
                                    fill="none" opacity="0.7"></circle>
                                <circle cx="80" cy="80" r="50" stroke="#4cb64f" stroke-width="5"
                                    fill="none" opacity="0.7"></circle>
                                <circle cx="0" cy="0" r="12" fill="#019147" opacity="0.7"></circle>
                                <circle cx="0" cy="80" r="12" fill="#019147" opacity="0.7"></circle>
                                <circle cx="80" cy="0" r="12" fill="#019147" opacity="0.7"></circle>
                                <circle cx="80" cy="80" r="12" fill="#019147" opacity="0.7"></circle>
                            </pattern>
                        </defs>
                        <rect x="0" y="0" width="100%" height="100%" fill="url(#bg_pattern)" opacity="0.7">
                        </rect>
                    </svg>
                </div>

                <!-- Kiri: Gambar -->
                <div
                    class="relative lg:absolute top-0 lg:-top-14 left-1/2 lg:left-32 transform -translate-x-1/2 lg:translate-x-0 w-[80%] sm:w-[70%] lg:w-[40%] rounded-xl overflow-hidden shadow-2xl z-20">
                    <img src="{{ asset('images/masjid3.webp') }}" alt="Masjid"
                        class="w-full h-64 sm:h-72 lg:h-80 object-cover rounded-xl">

                    <!-- Tombol Play -->
                    <button id="openVideo"
                        class="absolute inset-0 flex items-center justify-center bg-black/30 hover:bg-black/40 transition">
                        <div class="bg-nu-gold hover:bg-orange-500 transition rounded-full p-4 sm:p-5 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24"
                                class="w-6 h-6">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                        </div>
                    </button>
                </div>

                <!-- Kanan: Teks -->
                <div class="lg:col-start-2 space-y-5 lg:pl-10 z-10 text-center lg:text-left">
                    <h2 class="text-3xl font-bold text-nu-black">
                        Sambutan singkat Imam Masjid Al-Huda
                    </h2>
                    <p class="text-nu-gray">
                        Masjid Al-Huda merupakan rumah bagi umat untuk beribadah dan mempererat ukhuwah. Mari bersama
                        menjaga kekhusyukan, memakmurkan masjid, serta menjadikannya pusat kebaikan dan pembinaan umat.
                        <br>-Imam Masjid Al-Huda
                    </p>
                </div>
            </div>
        </div>

        <!-- Modal Video -->
        <div id="videoModal"
            class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 opacity-0 pointer-events-none transition-opacity duration-300">
            <div class="relative w-[90%] md:w-[70%] lg:w-[60%] bg-black rounded-xl overflow-hidden shadow-2xl">
                <!-- Tombol Close -->
                <button id="closeVideo" class="absolute top-3 right-3 bg-white/30 hover:bg-white/50 rounded-full p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Embed Video -->
                <iframe id="videoFrame" class="w-full h-[300px] md:h-[400px] lg:h-[450px]" src=""
                    frameborder="0" allowfullscreen></iframe>
            </div>
        </div>




    </section>
    <section class="bg-white py-10 relative overflow-hidden">
        <div
            class="rounded-3xl py-10 px-8 md:px-14 bg-nu-green max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

            <!-- Left Content -->
            <div class="text-white">
                <h2 class="text-2xl md:text-3xl font-bold mb-3">Fasilitas Online Masjid Al-Huda</h2>
                <p class="text-white/90 mb-3 text-sm leading-relaxed">
                    Masjid Al-Huda kini hadir dengan layanan digital yang memudahkan jamaah dalam beribadah dan
                    berinteraksi. Melalui platform online, jamaah dapat mengakses jadwal shalat, mengikuti kajian
                    daring, membaca pengumuman terbaru, serta menyalurkan donasi dengan lebih mudah dan aman.
                </p>
                <p class="text-white/90 mb-5 text-sm leading-relaxed">
                    Setiap fitur dirancang untuk mendekatkan umat dengan kegiatan masjid, di mana pun mereka berada.
                    Dengan teknologi ini, semoga semangat kebersamaan dan kepedulian tetap terjaga di era modern.
                </p>
            </div>

            <!-- Right Cards -->
            <div class="grid grid-cols-2 gap-4">
                @php
                    $services = [
                        [
                            'icon' =>
                                '<svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.03v13m0-13c-2.819-.831-4.715-1.076-8.029-1.023A.99.99 0 0 0 3 6v11c0 .563.466 1.014 1.03 1.007 3.122-.043 5.018.212 7.97 1.023m0-13c2.819-.831 4.715-1.076 8.029-1.023A.99.99 0 0 1 21 6v11c0 .563-.466 1.014-1.03 1.007-3.122-.043-5.018.212-7.97 1.023"/></svg>',
                            'title' => 'Perpustakaan Online',
                            'desc' => 'Koleksi buku Islami digital untuk menambah wawasan dan keimanan.',
                            'link' => route('perpustakaan'),
                        ],
                        [
                            'icon' =>
                                '<svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>',
                            'title' => 'Artikel Islami',
                            'desc' => 'Kumpulan tulisan inspiratif tentang ajaran dan kehidupan Islami.',
                            'link' => route('artikel'),
                        ],
                        [
                            'icon' =>
                                '<svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553 2.276a1 1 0 010 1.448L15 16M4 6h12a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2z"/></svg>',
                            'title' => 'Kajian Video',
                            'desc' => 'Tonton kajian Islam dan ceramah inspiratif dari para ustadz terpercaya.',
                            'link' => route('kajian'),
                        ],
                        [
                            'icon' =>
                                '<svg class="w-8 h-8 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21C12 21 5 13.5 5 8.5C5 5.462 7.462 3 10.5 3C11.992 3 13.405 3.672 14.334 4.751C15.263 3.672 16.676 3 18.168 3C21.206 3 23.668 5.462 23.668 8.5C23.668 13.5 17 21 17 21H12Z"/></svg>',
                            'title' => 'Bantuan Sosial',
                            'desc' => 'Program kepedulian umat dalam membantu masyarakat yang membutuhkan.',
                            'link' => '#',
                        ],
                    ];
                @endphp

                @foreach ($services as $service)
                    <div
                        class="service-card text-white bg-nu-green p-5 rounded-xl transition duration-300 hover:scale-[1.02] cursor-pointer">
                        <div class="mb-3">{!! $service['icon'] !!}</div>
                        <h3 class="font-semibold text-base mb-1">{{ $service['title'] }}</h3>
                        <p class="text-xs mb-2 leading-snug">{{ $service['desc'] }}</p>
                        <a href="{{ $service['link'] }}"
                            class="text-orange-200 hover:text-orange-400 text-xs font-semibold underline">
                            Read more
                        </a>
                    </div>
                @endforeach
            </div>


        </div>
    </section>
    <section class="bg-white py-10 relative overflow-hidden">
        <div class="rounded-3xl pt-8 pb-16 px-5 md:px-8 bg-nu-gold max-w-5xl mx-auto items-center">
            <!-- Header -->
            <div class="flex justify-between items-start mb-6 lg:px-10">
                <div class="max-w-sm">
                    <h2 class="text-xl font-bold text-white mb-1.5">Pengurus Masjid Al-Huda</h2>
                    <p class="text-white/90 text-[11px] leading-relaxed">
                        Tim pengurus yang berdedikasi dalam menjaga kenyamanan ibadah dan memperkuat ukhuwah di
                        lingkungan Masjid Al-Huda.
                    </p>
                </div>
                <a href="{{ route('profil.masjid.user') }}#pengurus"
                    class="bg-white text-gray-800 hover:bg-gray-100 text-[11px] font-semibold py-1 px-3 rounded-lg transition shadow">
                    Lainnya
                </a>
            </div>

            <!-- Team Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-y-8 gap-x-4 justify-items-center">
                @foreach ($pengurus as $team)
                    @php
                        $photo = $team->photos->first();
                    @endphp

                    <div class="relative w-32 h-32">
                        <img src="{{ $photo ? asset($photo->path) : asset('images/default.jpg') }}"
                            alt="{{ $team->nama }}" class="w-full h-full object-cover rounded-xl shadow-md">


                        <!-- Label bawah kanan -->
                        <div
                            class="absolute bottom-[-16px] right-[-50px] bg-white px-2 py-1 rounded-lg rounded-tl-none shadow w-28">
                            <h4 class="text-[10px] font-semibold text-gray-800 leading-tight">{{ $team->nama }}</h4>
                            <p class="text-[8px] text-gray-500 leading-tight">{{ $team->jabatan }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-16">
        <div class="max-w-5xl mx-auto px-6">
            <!-- Header -->
            <div class="text-center mb-10">
                <h2 class="text-2xl md:text-3xl font-bold text-nu-black">Kegiatan Terbaru</h2>
                <p class="text-gray-500 text-sm max-w-md mx-auto mt-2">
                    Lihat kegiatan terbaru kami, dokumentasi, dan update menarik dari komunitas.
                </p>
            </div>

            <!-- Grid -->
            <div class="grid md:grid-cols-2 gap-8 items-start">
                <!-- Kegiatan Utama -->
                @if ($kegiatanUtama)
                    @php
                        $photosUtama = $kegiatanUtama->photos->map(
                            fn($photo) => [
                                'id' => $photo->id,
                                'image_url' => asset($photo->path),
                            ],
                        );
                    @endphp

                    <div class="rounded-xl overflow-hidden shadow-md hover:shadow-lg transition bg-white"
                        data-images='@json($photosUtama)'>
                        <img src="{{ $photosUtama->first()['image_url'] ?? asset('images/default.jpg') }}"
                            alt="{{ $kegiatanUtama->nama_kegiatan }}" class="w-full h-64 object-cover rounded-xl">

                        <div class="p-5">
                            <p class="text-xs text-nu-green font-semibold mb-1">
                                {{ $kegiatanUtama->tanggal }}
                            </p>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">
                                {{ $kegiatanUtama->nama_kegiatan }}
                            </h3>
                            <p class="text-sm text-nu-gray mb-3 line-clamp-3">
                                {{ $kegiatanUtama->deskripsi }}
                            </p>
                            <a href="{{ route('kegiatan.show', $kegiatanUtama->id) }}"
                                class="text-sm font-semibold text-nu-gray hover:underline hover:text-nu-black">
                                Read more
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Daftar Kegiatan Lain -->
                <div
                    class="flex flex-col gap-5 max-h-[480px] overflow-y-auto pr-2 scroll-smooth scrollbar-thin scrollbar-thumb-gray-300 scrollbar-thumb-rounded-lg hover:scrollbar-thumb-gray-400 scrollbar-hide">
                    @foreach ($kegiatanLain as $kegiatan)
                        @php
                            $photos = $kegiatan->photos->map(
                                fn($photo) => [
                                    'id' => $photo->id,
                                    'image_url' => asset($photo->path),
                                ],
                            );
                        @endphp

                        <div class="flex gap-4 items-start hover:bg-gray-50 p-2 rounded-lg transition"
                            data-images='@json($photos)'>

                            <!-- Wrapper gambar -->
                            <div class="w-28 h-24 overflow-hidden rounded-md flex-shrink-0">
                                <img src="{{ $photos->first()['image_url'] ?? asset('images/default.jpg') }}"
                                    alt="{{ $kegiatan->nama_kegiatan }}" class="w-full h-full object-cover">
                            </div>

                            <!-- Konten teks -->
                            <div class="flex flex-col justify-between">
                                <p class="text-xs text-nu-green font-semibold mb-0.5">
                                    {{ $kegiatan->tanggal }}
                                </p>
                                <h4 class="text-sm font-semibold text-gray-800 mb-1">
                                    {{ $kegiatan->nama_kegiatan }}
                                </h4>
                                <p class="text-xs text-nu-gray line-clamp-2 mb-1">
                                    {{ $kegiatan->deskripsi }}
                                </p>
                                <a href="{{ route('kegiatan.show', $kegiatan->id) }}"
                                    class="text-xs font-semibold text-nu-gray hover:underline hover:text-nu-black">
                                    Read more
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
            <!-- Tombol Lihat Selengkapnya -->
            <div class="max-w-5xl mt-8 mx-auto">
                <a href="{{ route('kegiatan.user') }}"
                    class="w-full flex items-center justify-center gap-2 bg-gray-200 text-nu-black font-semibold py-4 rounded-xl 
        transition-all duration-300 hover:bg-white hover:border hover:border-black">
                    <div class="flex items-center justify-center gap-2">
                        <span>Lihat Kegiatan Lainnya</span>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m14 0-4 4m4-4-4-4" />
                        </svg>
                    </div>
                </a>
            </div>
        </div>

    </section>

    <section class="p-4 bg-[#e9f7f4] bg-prayer-pattern bg-repeat bg-[length:100px_100px]">
        <div class="mx-auto max-w-screen-xl">
            <div class="md:grid md:grid-cols-2 md:gap-8 max-w-5xl mx-auto">
                <div class="mb-6 md:mb-0 flex justify-center items-center flex-col">
                    <div>
                        <h2 class="mb-4 text-xl font-bold text-slate-700 dark:text-slate-700">Kritik dan Saran</h2>
                        <p class="text-slate-700 dark:text-gray-400 max-w-md">
                            Kami sangat menghargai masukan Anda. Berikan kritik dan saran Anda untuk membantu kami
                            meningkatkan kualitas layanan dan produk. Setiap umpan balik sangat berarti bagi kami.
                        </p>
                    </div>
                </div>

                <div class="mt-8 md:mt-0">
                    <h2 class="mb-6 text-xl font-bold text-slate-700 uppercase dark:text-slate-700">Kirim Masukan Anda
                    </h2>
                    <form action="{{ route('masukan.simpan') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label for="nama"
            class="block mb-2 text-sm font-medium text-slate-700 dark:text-gray-300">Nama
            (Opsional)</label>
        <input type="text" id="nama" name="nama" 
            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-slate-700 dark:focus:ring-blue-500 dark:focus:border-blue-500"
            placeholder="Masukkan nama Anda">
    </div>

    <div>
        <label for="pesan"
            class="block mb-2 text-sm font-medium text-slate-700 dark:text-gray-300">Pesan
            (Kritik/Saran)</label>
        <textarea id="pesan" name="pesan" rows="4"
            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-slate-700 dark:focus:ring-blue-500 dark:focus:border-blue-500"
            placeholder="Tuliskan kritik atau saran Anda di sini..." required></textarea>
    </div>

    <button type="submit"
        class="text-white bg-black hover:bg-slate-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
        Kirim
    </button>
</form>
                </div>
            </div>
        </div>
    </section>
    <x-footer></x-footer>
    <script>
        const container = document.getElementById('scrollContainer');
        let autoScrollInterval;
        let isUserInteracting = false;

        function scrollLeft() {
            container.scrollBy({
                left: -340,
                behavior: 'smooth'
            });
        }

        function scrollRight() {
            container.scrollBy({
                left: 340,
                behavior: 'smooth'
            });
        }

        // Auto-scroll logic
        function startAutoScroll() {
            stopAutoScroll();
            autoScrollInterval = setInterval(() => {
                if (!isUserInteracting) {
                    const maxScroll = container.scrollWidth - container.clientWidth;
                    if (container.scrollLeft >= maxScroll - 5) {
                        container.scrollTo({
                            left: 0,
                            behavior: 'smooth'
                        });
                    } else {
                        scrollRight();
                    }
                }
            }, 4000);
        }

        function stopAutoScroll() {
            clearInterval(autoScrollInterval);
        }

        // Pause auto-scroll saat user interaksi
        container.addEventListener('touchstart', () => isUserInteracting = true);
        container.addEventListener('touchend', () => {
            isUserInteracting = false;
            startAutoScroll();
        });
        container.addEventListener('mouseenter', stopAutoScroll);
        container.addEventListener('mouseleave', startAutoScroll);

        // Mulai auto-scroll saat halaman load
        startAutoScroll();
    </script>


    <!-- Script Modal -->
    <script>
        const openVideo = document.getElementById('openVideo');
        const closeVideo = document.getElementById('closeVideo');
        const videoModal = document.getElementById('videoModal');
        const videoFrame = document.getElementById('videoFrame');

        const videoSrc = "{{ asset('images/vidio.mp4') }}";

        openVideo.addEventListener('click', (e) => {
            e.preventDefault();
            videoModal.classList.remove('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                videoFrame.src = videoSrc;
            }, 300);
        });

        const closeModal = () => {
            videoModal.classList.add('opacity-0', 'pointer-events-none');
            videoFrame.src = "";
        };

        closeVideo.addEventListener('click', closeModal);
        videoModal.addEventListener('click', (e) => {
            if (e.target === videoModal) closeModal();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.readProductButton');

            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    const judul = this.dataset.judul;
                    const isi = this.dataset.isi;
                    const tanggal = this.dataset.tanggal;
                    const images = JSON.parse(this.dataset.images);


                    document.getElementById('modalJudul').textContent = judul;
                    document.getElementById('modalIsi').textContent = isi;
                    document.getElementById('modalTanggal').textContent = tanggal;

                    const modalImage = document.querySelector('#modalImage img');
                    modalImage.src = images.length ? images[0].image_url :
                        "{{ asset('images/default.jpg') }}";
                });
            });
        });
    </script>



    <script>
        const cards = document.querySelectorAll('.card-animate');
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('opacity-0', 'translate-y-8');
                }
            });
        }, {
            threshold: 0.2
        });

        cards.forEach(card => observer.observe(card));
        const modal = document.getElementById('readProductModal');
        const modalContent = modal.querySelector('.modal-content');

        document.querySelectorAll('[data-modal-toggle="readProductModal"]').forEach(btn => {
            btn.addEventListener('click', () => {
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.classList.add('flex');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 50);
            });
        });

        modal.addEventListener('click', e => {
            if (e.target === modal) {
                modalContent.classList.remove('scale-100', 'opacity-100');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }, 200);
            }
        });
    </script>

    <script>
        const scrollContainer = document.getElementById('scrollContainer');

        function scrollLeft() {
            scrollContainer.scrollBy({
                left: -250,
                behavior: 'smooth'
            });
        }

        function scrollRight() {
            scrollContainer.scrollBy({
                left: 250,
                behavior: 'smooth'
            });
        }
    </script>

</x-layout-user>
