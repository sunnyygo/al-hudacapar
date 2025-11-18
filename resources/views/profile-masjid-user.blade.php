<x-layout-user>

    {{-- Hero Section --}}
    <section class="bg-white dark:bg-gray-900 overflow-hidden relative pt-14 lg:pt-0">
    <div class="absolute inset-0 overflow-hidden">
        <!-- Efek gradasi lembut -->
        <div
            class="absolute inset-0 bg-gradient-to-br from-green-100 via-white to-green-50 dark:from-gray-800 dark:to-gray-900 opacity-70 animate-gradient-move">
        </div>
    </div>

    <div class="grid max-w-5xl px-4 py-12 mx-auto lg:gap-8 xl:gap-0 lg:py-20 lg:grid-cols-12 relative z-10">
        <!-- Text -->
        <div class="mr-auto place-self-center lg:col-span-7 space-y-4">
            <h1 class="max-w-2xl mb-4 text-3xl sm:text-4xl md:text-5xl xl:text-6xl font-extrabold tracking-tight leading-tight md:leading-none 
                   text-gray-900 dark:text-white 
                   opacity-0 translate-y-6 transition-all duration-700 delay-100"
                data-aos="fade-right" data-aos-duration="900">
                Profile <span class="text-green-700 dark:text-green-400">Masjid Al-Huda</span>
            </h1>

            <p class="max-w-2xl mb-6 font-light text-gray-600 lg:mb-8 text-base md:text-lg lg:text-xl 
                  dark:text-gray-400 opacity-0 translate-y-6 transition-all duration-700 delay-500"
                data-aos="fade-right" data-aos-delay="150" data-aos-duration="1000">
                Pusat ibadah, dakwah, dan kegiatan sosial yang berlandaskan iman dan takwa.
                Kami berkomitmen menjadikan masjid sebagai tempat yang makmur, aman, dan membawa keberkahan bagi
                umat.
            </p>
        </div>

        <!-- Image -->
        <div class="hidden lg:flex lg:col-span-5 justify-center relative" data-aos="fade-left" data-aos-delay="150"
            data-aos-duration="1000">
            <div class="relative group w-full max-w-md lg:max-w-full">
                <img src="{{ asset('images/masjid2.webp') }}" alt="Masjid Al-Ikhlas"
                    class="rounded-2xl shadow-xl object-cover w-full max-h-[80vh] transform transition-all duration-700 delay-500 ease-out group-hover:scale-105 group-hover:shadow-2xl">
                <div
                    class="absolute inset-0 bg-black/20 rounded-2xl transition-opacity duration-700 group-hover:bg-black/30">
                </div>
            </div>
        </div>
    </div>

    <!-- Wave Shape bawah -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 320" class="w-full h-auto">
            <path fill="#f3f4f6" fill-opacity="1"
                d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,224C672,245,768,267,864,256C960,245,1056,203,1152,197.3C1248,192,1344,224,1392,240L1440,256L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
            </path>
        </svg>
    </div>
</section>


    {{-- Profil Masjid --}}
    <section id="profil" class="relative py-16 bg-gray-50 overflow-hidden">

        <!-- Background gambar dengan overlay -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/masjid5.webp') }}" alt="Masjid Al-Ikhlas" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-green-900 bg-opacity-60"></div>
        </div>

        <div class="relative max-w-6xl mx-auto px-6 lg:px-8">
            <!-- Judul & Deskripsi -->
            <div class="text-center mb-12" data-aos="zoom-in" data-aos-duration="800">
                <h2 class="text-4xl font-extrabold text-white mb-4 drop-shadow-lg">Profil Masjid Al-Huda</h2>
            </div>
            @foreach ($masjid as $m)
                <!-- Isi Profil -->
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Visi -->
                    <div class="bg-white/90 backdrop-blur-sm p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-500"
                        data-aos="fade-right" data-aos-duration="800">
                        <h3 class="text-2xl font-semibold text-green-800 mb-3">Visi</h3>
                        <p class="text-gray-700 leading-relaxed">
                            {{ $m->visi }}
                        </p>
                    </div>

                    <!-- Misi -->
                    <div class="bg-white/90 backdrop-blur-sm p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-500"
                        data-aos="fade-left" data-aos-duration="800">
                        <h3 class="text-2xl font-semibold text-green-800 mb-3">Misi</h3>
                        <ul class="list-disc list-inside text-gray-700 space-y-2 text-left">
                            <li>Menjadikan Masjid sebagai tempat untuk beribadah kepada Allah semata dan sebagai pusat kebudayaan Islam.</li>
                            <li>Mengisi abad kebangkitan Islam dengan aktivitas yang islami</li>
                            <li>Membina jama’ah Masjid  “Al-Huda” menjadi pribadi muslim yang bertaqwa.</li>
                            <li>Meningkatakan kepedulian masyarakat dibidang pendidikan</li>
                            <li>Menuju masyarakat islami yang sejahtera dan diridlai Allah subhanahu wa ta’ala.</li>
                        </ul>
                    </div>

                    <!-- Sejarah -->
                    <div class="md:col-span-2 bg-white/90 backdrop-blur-sm p-8 rounded-xl shadow-md hover:shadow-xl transition duration-500"
                        data-aos="fade-up" data-aos-duration="1000">
                        <h3 class="text-2xl font-semibold text-green-800 mb-4">Sejarah</h3>
                        <p class="text-gray-700 leading-relaxed text-justify">
                            Masjid dalam sejarahnya mempunyai arti penting dalam kehidupan umat Islam, hal ini karena
                            masjid sejak masa Rasulullah Saw, telah menjadi sentra utama seluruh aktivitas umat Islam
                            generasi awal, bahkan masjid kala itu menjadi “fasilitas” umat Islam mencapai kemajuan
                            peradaban. Sejarah masjid bermula sesaat setelah Rasulullah Saw, hijrah di Madinah. Langkah
                            pertama yang beliau lakukan di Madinah, adalah mengajak pengikutnya, membangun masjid. Allah
                            SWT ternyata menakdirkan masjid yang dibangun Rasulullah Saw, di Madinah (sebelumnya disebut
                            Yatsrib) menjadi rintisan peradaban umat Islam. Bahkan tempat dimana masjid ini dibangun,
                            benar-benar menjadi Madinah (seperti namanya) yang arti harfiahnya adalah “tempat peradaban”
                            atau paling tidak dari tempat tersebut telah lahir benih-benih peradaban. Fungsi masjid
                            dalam sejarah kemunculannya, memang tidak sekedar untuk “tempat sujud” sebagaimana makna
                            harfiahnya, tetapi multifungsi.
                            <br><br>
                            Masjid Al-Huda Dusun Capar Kulon Desa Jlamprang Kecamatan Leksono diperkirakan didirikan
                            pada tahun 1950. Pada awal berdirinya bangunan masjid masih sangat sederhana, dengan dinding
                            kayu dan lantai plester sederhana. Awal pembangunan masjid dilaksanakan oleh masyarakat
                            dusun setempat, dengan anggaran secara swadaya dari warga dan lahan yang digunakan merupakan
                            lahan wakaf yang berasal milik dari warga setempat bernama mbah Amad Jais. Seiring berjalan
                            waktu, dilakukan pemugaran atau rehabilitasi bangunan masjid.
                            <br><br>
                            Pemugaran, rehabilitasi dan perluasan bangunan masjid untuk pertama kali dilaksanakan pada
                            tahun 1980 yang pada saat itu dilakukan pembangunan gedung masjid secara permanen (Beton)
                            begitu juga dengan ukuran bangunan masjid dilakukan perluasan dari lahan wakaf tanah Mbah
                            Keswandi. Pada tahun 2003 kembali dilakukan rehabilitasi yang kedua yaitu dengan melakukan
                            perbaikan dan kelengkapan masjid secara permanen, kemudian proses rehabilitasi dilakukan
                            Kembali belum lama ini yaitu pada tahun 2021 lalu dengan penyempurnaan model serta
                            arsitektur masjid yang lebih bagus dan indah lagi.
                        </p>
                    </div>
            @endforeach
        </div>
        </div>
    </section>

    <!-- Hero Section -->
<section class="bg-gradient-to-br from-green-700 to-emerald-900 text-white py-20 px-4 text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Takmir Masjid Al-Huda</h1>
    <p class="text-lg max-w-2xl mx-auto mb-6">Dusun Capar Kulon, Desa Jlamprang, Kecamatan Leksono, Kabupaten Wonosobo</p>
    <p class="text-xl italic mb-8">"Menebar dakwah, membangun ukhuwah, menuju Islam yang kaffah"</p>
</section>

<!-- Tentang Organisasi -->
<section id="tentang" class="py-16 bg-gray-50 px-6 md:px-20">
    <h2 class="text-3xl font-bold text-center text-green-800 mb-10">Tentang Takmir Masjid Al-Huda</h2>
    <div class="max-w-5xl mx-auto text-gray-700 space-y-6 leading-relaxed">
        <p><strong>Nama Organisasi:</strong> Takmir Masjid Al-Huda</p>
        <p><strong>Berdiri:</strong> 16 Agustus 2024</p>
        <p><strong>Kedudukan:</strong> Masjid Al-Huda, Dusun Capar Kulon, Desa Jlamprang, Kecamatan Leksono, Kabupaten Wonosobo</p>
        <p><strong>Asas:</strong> Islam berpedoman pada Al-Qur’an dan As-Sunnah dengan haluan Ahlussunnah wal Jama’ah, berafiliasi pada Nahdlatul Ulama (NU).</p>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-2xl font-semibold text-green-700 mb-3">Visi</h3>
            <p class="italic text-lg">Menuju Islam yang kaffah.</p>

            <h3 class="text-2xl font-semibold text-green-700 mt-6 mb-3">Misi</h3>
            <ul class="list-disc pl-6 space-y-1">
                <li>Menjadikan masjid pusat ibadah dan kebudayaan Islam</li>
                <li>Membina jama’ah agar bertaqwa</li>
                <li>Meningkatkan kepedulian sosial dan pendidikan</li>
                <li>Mewujudkan masyarakat islami yang sejahtera dan diridhai Allah SWT</li>
            </ul>
        </div>
    </div>
</section>

<!-- Tujuan dan Peranan -->
<section class="py-16 bg-green-800 text-white px-6 md:px-20">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-3xl font-bold text-center mb-8">Tujuan & Peranan Organisasi</h2>
        <ul class="list-disc pl-6 space-y-2 text-lg">
            <li>Mewujudkan nilai-nilai Islam di lingkungan Dusun Capar Kulon</li>
            <li>Menjalin ukhuwah islamiyah antarwarga</li>
            <li>Menjadikan masjid sebagai pusat dakwah dan pembinaan umat</li>
            <li>Mendorong profesionalitas dan intelektualitas islami</li>
        </ul>
    </div>
</section>

<!-- Keanggotaan -->
<section class="py-16 bg-gray-50 px-6 md:px-20">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-green-800 mb-10">Keanggotaan</h2>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-semibold text-green-700 mb-2">Jenis Anggota</h3>
                <ul class="list-disc pl-5 space-y-1">
                    <li><strong>Jama’ah Biasa</strong>: warga muslim sekitar masjid</li>
                    <li><strong>Jama’ah Kehormatan</strong>: diangkat oleh pengurus</li>
                </ul>
            </div>
            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-semibold text-green-700 mb-2">Hak & Kewajiban</h3>
                <ul class="list-disc pl-5 space-y-1">
                    <li>Berhak mengikuti kegiatan dan musyawarah</li>
                    <li>Berhak memilih dan dipilih</li>
                    <li>Wajib menjaga nama baik masjid</li>
                    <li>Wajib berpartisipasi aktif dan menaati peraturan</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Struktur dan Tugas -->
<section class="py-16 bg-white px-6 md:px-20">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-green-800 mb-10">Struktur & Tugas Pengurus</h2>
        <p class="text-center mb-8 text-gray-600">Struktur utama Takmir Masjid Al-Huda terdiri dari Musyawarah Jama’ah, Pengurus Inti, dan Majelis Syura.</p>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="border p-5 rounded-xl">
                <h3 class="font-semibold text-lg text-green-700">Pengurus Inti</h3>
                <ul class="list-disc pl-5 text-gray-700">
                    <li>Ketua</li>
                    <li>Wakil Ketua</li>
                    <li>Sekretaris</li>
                    <li>Bendahara</li>
                    <li>Bidang: Idaroh, Riayah, Imaroh, Humas</li>
                </ul>
            </div>
            <div class="border p-5 rounded-xl">
                <h3 class="font-semibold text-lg text-green-700">Majelis Syura</h3>
                <p class="text-gray-700 mt-1">Lembaga pengawas dan penasihat pengurus dalam menjalankan amanah organisasi.</p>
            </div>
        </div>

        <div class="mt-10">
            <h3 class="text-2xl font-semibold text-green-700 mb-4">Tugas Pokok Pengurus</h3>
            <ul class="list-disc pl-6 space-y-1 text-gray-700">
                <li>Ketua memimpin dan mengorganisasi kegiatan masjid</li>
                <li>Wakil Ketua membantu dan menggantikan Ketua bila berhalangan</li>
                <li>Sekretaris mengelola administrasi dan laporan</li>
                <li>Bendahara mengelola keuangan dan laporan rutin</li>
                <li>Humas menjalin koordinasi dengan DMI, masjid, musholla, RT/RW dan Desa</li>
            </ul>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-green-800 text-center text-white">
    <h2 class="text-3xl font-bold mb-4">Ingin Membaca Dokumen Lengkap?</h2>
    <p class="mb-8 text-lg">Unduh atau baca AD/ART Takmir Masjid Al-Huda secara penuh untuk memahami struktur dan peraturan organisasi.</p>
    <a href=\"{{ asset('storage/docs/AD_ART_AlHuda.pdf') }}\" target=\"_blank\" class=\"bg-white text-green-800 font-semibold px-6 py-3 rounded-lg hover:bg-green-100 transition\">
        📄 Unduh Dokumen AD/ART
    </a>
</section>

    <section id="pengurus" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-10 text-center" data-aos="fade-up">
            Struktur Pengurus Masjid Al-Huda
        </h2>

        <div class="grid grid-cols-4 md:grid-cols-6 gap-4 justify-center relative auto-rows-min">

            <!-- Penasehat -->
            @foreach ($grouped['penasehat']->take(2) as $p)
                <div data-aos="zoom-in"
                    class="row-span-2 col-span-1 
                           bg-white rounded-lg shadow overflow-hidden transform transition 
                           duration-300 hover:scale-105 hover:shadow-lg hover:-translate-y-1">
                    @php $photo = $p->photos->first(); @endphp
                    <img src="{{ $photo ? asset($photo->path) : asset('images/default.jpg') }}"
                        alt="{{ $p->nama }}" 
                        class="aspect-square w-full max-w-[70px] md:max-w-full mx-auto object-cover">
                    <div class="p-2 text-center">
                        <h4 class="text-xs md:text-sm font-semibold text-gray-800">{{ $p->nama }}</h4>
                        <p class="text-[10px] md:text-xs text-gray-500">{{ $p->jabatan }}</p>
                    </div>
                </div>
            @endforeach

            <!-- Ketua & Wakil Ketua -->
            @foreach (collect([$grouped['ketua']->first(), $grouped['wakil_ketua']->first()])->filter() as $p)
                <div data-aos="zoom-in"
                    class="row-span-2 col-span-1 
                           bg-white rounded-lg shadow overflow-hidden transform transition 
                           duration-300 hover:scale-105 hover:shadow-lg hover:-translate-y-1">
                    @php $photo = $p->photos->first(); @endphp
                    <img src="{{ $photo ? asset($photo->path) : asset('images/default.jpg') }}"
                        alt="{{ $p->nama }}" 
                        class="aspect-square w-full max-w-[70px] md:max-w-full mx-auto object-cover">
                    <div class="p-2 text-center">
                        <h4 class="text-xs md:text-sm font-semibold text-gray-800">{{ $p->nama }}</h4>
                        <p class="text-[10px] md:text-xs text-gray-500">{{ $p->jabatan }}</p>
                    </div>
                </div>
            @endforeach

            <!-- Sekretaris -->
            @foreach (collect($grouped['sekretaris'])->merge($grouped['wakil_sekretaris']) as $p)
                <div data-aos="zoom-in"
                    class="row-span-2 col-span-1 
                           bg-white rounded-lg shadow overflow-hidden transform transition 
                           duration-300 hover:scale-105 hover:shadow-lg hover:-translate-y-1">
                    @php $photo = $p->photos->first(); @endphp
                    <img src="{{ $photo ? asset($photo->path) : asset('images/default.jpg') }}"
                        alt="{{ $p->nama }}" 
                        class="aspect-square w-full max-w-[70px] md:max-w-full mx-auto object-cover">
                    <div class="p-2 text-center">
                        <h4 class="text-xs md:text-sm font-semibold text-gray-800">{{ $p->nama }}</h4>
                        <p class="text-[10px] md:text-xs text-gray-500">{{ $p->jabatan }}</p>
                    </div>
                </div>
            @endforeach

            <!-- Bendahara -->
            @foreach (collect($grouped['bendahara'])->merge($grouped['wakil_bendahara']) as $p)
                <div data-aos="zoom-in"
                    class="row-span-2 col-span-1 
                           bg-white rounded-lg shadow overflow-hidden transform transition 
                           duration-300 hover:scale-105 hover:shadow-lg hover:-translate-y-1">
                    @php $photo = $p->photos->first(); @endphp
                    <img src="{{ $photo ? asset($photo->path) : asset('images/default.jpg') }}"
                        alt="{{ $p->nama }}" 
                        class="aspect-square w-full max-w-[70px] md:max-w-full mx-auto object-cover">
                    <div class="p-2 text-center">
                        <h4 class="text-xs md:text-sm font-semibold text-gray-800">{{ $p->nama }}</h4>
                        <p class="text-[10px] md:text-xs text-gray-500">{{ $p->jabatan }}</p>
                    </div>
                </div>
            @endforeach

            <!-- Anggota -->
            @foreach ($grouped['anggota']->take(7) as $p)
                <div data-aos="zoom-in"
                    class="row-span-2 col-span-1 
                           bg-white rounded-lg shadow overflow-hidden transform transition 
                           duration-300 hover:scale-105 hover:shadow-lg hover:-translate-y-1">
                    @php $photo = $p->photos->first(); @endphp
                    <img src="{{ $photo ? asset($photo->path) : asset('images/default.jpg') }}"
                        alt="{{ $p->nama }}" 
                        class="aspect-square w-full max-w-[70px] md:max-w-full mx-auto object-cover">
                    <div class="p-2 text-center">
                        <h4 class="text-xs md:text-sm font-semibold text-gray-800">{{ $p->nama }}</h4>
                        <p class="text-[10px] md:text-xs text-gray-500">{{ $p->jabatan }}</p>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>



    <section class="bg-gray-50 dark:bg-gray-900 py-16" id="alamat">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

            <!-- Kiri: Informasi Alamat -->
            <div>
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-4">Alamat Masjid Al-Huda</h2>
                <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                    Masjid Al-Huda Jlamprang berlokasi di pusat Desa Jlamprang,
                    menjadi tempat utama kegiatan ibadah dan dakwah masyarakat sekitar.
                    Datang dan bergabunglah dalam kegiatan kami setiap hari.
                </p>

                <div class="space-y-2 text-gray-700 dark:text-gray-300">
                    <p class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-gray-800 dark:text-gray-300" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M11.906 1.994a8.002 8.002 0 0 1 8.09 8.421 7.996 7.996 0 0 1-1.297 3.957.996.996 0 0 1-.133.204l-.108.129c-.178.243-.37.477-.573.699l-5.112 6.224a1 1 0 0 1-1.545 0L5.982 15.26l-.002-.002a18.146 18.146 0 0 1-.309-.38l-.133-.163a.999.999 0 0 1-.13-.202 7.995 7.995 0 0 1 6.498-12.518ZM15 9.997a3 3 0 1 1-5.999 0 3 3 0 0 1 5.999 0Z"
                                clip-rule="evenodd" />
                        </svg>
                        Caparkulon, Jlamprang, Kec. Leksono, Kab. Wonosobo
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-gray-800 dark:text-gray-300" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M7.978 4a2.553 2.553 0 0 0-1.926.877C4.233 6.7 3.699 8.751 4.153 10.814c.44 1.995 1.778 3.893 3.456 5.572 1.68 1.679 3.577 3.018 5.57 3.459 2.062.456 4.115-.073 5.94-1.885a2.556 2.556 0 0 0 .001-3.861l-1.21-1.21a2.689 2.689 0 0 0-3.802 0l-.617.618a.806.806 0 0 1-1.14 0l-1.854-1.855a.807.807 0 0 1 0-1.14l.618-.62a2.692 2.692 0 0 0 0-3.803l-1.21-1.211A2.555 2.555 0 0 0 7.978 4Z" />
                        </svg>

                        082310822974 (Kadus Jlamprang)
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-gray-800 dark:text-gray-300" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                d="M2.038 5.61A2.01 2.01 0 0 0 2 6v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6c0-.12-.01-.238-.03-.352l-.866.65-7.89 6.032a2 2 0 0 1-2.429 0L2.884 6.288l-.846-.677Z" />
                            <path
                                d="M20.677 4.117A1.996 1.996 0 0 0 20 4H4c-.225 0-.44.037-.642.105l.758.607L12 10.742 19.9 4.7l.777-.583Z" />
                        </svg>

                        info@alhudajlamprang.or.id
                    </p>
                </div>
            </div>

            <!-- Kanan: Google Maps Embed -->
            <div class="rounded-xl overflow-hidden shadow-lg h-80 md:h-96">
                <iframe src="https://www.google.com/maps?q=-7.41799,109.839253&hl=id&z=15&output=embed"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </div>
</section>





    <x-footer></x-footer>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({
                once: true,
                duration: 800,
                offset: 100,
                easing: 'ease-in-out'
            });
        });
    </script>

    <!-- Tambahkan animasi AOS & gradient -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .animate-gradient-move {
            background-size: 200% 200%;
            animation: gradientMove 10s ease infinite;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({
                duration: 900,
                once: true,
                offset: 120,
                easing: 'ease-in-out',
            });
        });
    </script>
</x-layout-user>
