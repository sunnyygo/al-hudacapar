<x-layout-user>
    <section class="bg-white">
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Tabs -->
                    <div class="flex space-x-4 border-b mb-6">
                        <button id="tab-pemasukan" class="tab-button text-green-600 font-semibold border-b-2 border-green-600 pb-2">
                            Pemasukan
                        </button>
                        <button id="tab-pengeluaran" class="tab-button text-red-600 font-semibold border-b-2 border-red-600 pb-2">
                            Pengeluaran
                        </button>
                    </div>

                    <!-- Grid 2 Kolom -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kiri: Daftar (2/3) -->
    <div class="lg:col-span-2">
        <!-- Pemasukan Section -->
        <div id="pemasukan-section" class="block">
            <h3 class="text-xl font-semibold text-green-700 mb-4">Daftar Pemasukan</h3>
            @include('donasi.partials.pemasukan', ['pemasukan' => $pemasukan, 'jenis' => 'pemasukan'])
        </div>

        <!-- Pengeluaran Section -->
        <div id="pengeluaran-section" class="hidden">
            <h3 class="text-xl font-semibold text-red-700 mb-4">Daftar Pengeluaran</h3>
            @include('donasi.partials.pengeluaran', ['pengeluaran' => $pengeluaran, 'jenis' => 'pengeluaran'])
        </div>
    </div>

    <!-- Kanan: Form Donasi (1/3) -->
    <div class="lg:col-span-1 bg-white p-6 rounded-lg border">
        <h3 class="text-xl font-semibold text-nu-gold mb-4">Form Donasi</h3>
        <form action="{{ route('donasi.store') }}" method="POST" class="grid grid-cols-1 gap-4">
            @csrf
            <div>
                <label for="nama" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Donatur</label>
                <input type="text" name="nama" id="nama" required
                    class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 focus:outline-none focus:ring-0 focus:border-[#D1A029]">
            </div>
            <!-- Jumlah -->
            <div>
                <label for="jumlah" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah Donasi (Rp)</label>
                <input type="number" name="jumlah" id="jumlah" required min="1000"
                    placeholder="Masukkan jumlah donasi"
                    class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 focus:outline-none focus:ring-0 focus:border-[#D1A029]">
            </div>

            <!-- Metode Pembayaran -->
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Metode Pembayaran</label>
                <div class="flex flex-row gap-4">
                    <label class="inline-flex items-center">
                        <input type="radio" name="metode" value="transfer" class="form-radio text-[#D1A029]" checked>
                        <span class="ml-2">Transfer Bank</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="metode" value="qris" class="form-radio text-[#D1A029]">
                        <span class="ml-2">QRIS</span>
                    </label>
                </div>
            </div>

            <!-- Keterangan -->
            <div>
                <label for="keterangan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Keterangan</label>
                <textarea name="keterangan" id="keterangan" rows="4" placeholder="Tambahkan keterangan donasi"
                    class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 focus:outline-none focus:ring-0 focus:border-[#D1A029]"></textarea>
            </div>

            <!-- Tipe Donasi -->
            <input type="hidden" name="tipe" value="pemasukan">

            <!-- Submit -->
            <button type="submit"
                class="text-white bg-[#D1A029] hover:bg-[#ab8222] focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">
                Donasi Sekarang
            </button>
        </form>
    </div>
</div>


                </div>
            </div>
        </div>
    </div>
    </section>

    <!-- Popup Modal -->
<div id="popup-metode" 
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 
            opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="bg-white p-6 rounded-lg shadow-lg relative max-w-sm w-full transform scale-90 transition-transform duration-300">
        <!-- Close button -->
        <button id="close-popup" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700">&times;</button>
        
        <!-- Image sesuai metode -->
        <img id="popup-image" src="" alt="Metode Pembayaran" class="w-full h-auto rounded mb-4">
        
        <!-- Keterangan -->
        <p id="popup-text" class="text-gray-700 text-sm text-center">
            Silakan lakukan transfer sesuai metode yang dipilih. Setelah transfer selesai, tekan tombol &quot;Tutup&quot;.
        </p>
    </div>
</div>


    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const tabPemasukan = document.getElementById("tab-pemasukan");
            const tabPengeluaran = document.getElementById("tab-pengeluaran");
            const sectionPemasukan = document.getElementById("pemasukan-section");
            const sectionPengeluaran = document.getElementById("pengeluaran-section");

            const activateTab = (activeTabId) => {
                if(activeTabId === 'tab-pengeluaran') {
                    sectionPengeluaran.classList.remove('hidden');
                    sectionPemasukan.classList.add('hidden');
                    tabPengeluaran.classList.add('border-red-600', 'font-semibold');
                    tabPemasukan.classList.remove('border-green-600', 'font-semibold');
                    localStorage.setItem('activeTab', 'tab-pengeluaran');
                } else {
                    sectionPemasukan.classList.remove('hidden');
                    sectionPengeluaran.classList.add('hidden');
                    tabPemasukan.classList.add('border-green-600', 'font-semibold');
                    tabPengeluaran.classList.remove('border-red-600', 'font-semibold');
                    localStorage.setItem('activeTab', 'tab-pemasukan');
                }
            };

            const savedTab = localStorage.getItem('activeTab');
            activateTab(savedTab || 'tab-pemasukan');

            tabPemasukan.addEventListener('click', () => activateTab('tab-pemasukan'));
            tabPengeluaran.addEventListener('click', () => activateTab('tab-pengeluaran'));
        });
    </script>

    <script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form');
    const popup = document.getElementById('popup-metode');
    const popupContent = popup.querySelector('div');
    const popupImg = document.getElementById('popup-image');
    const popupText = document.getElementById('popup-text');
    const closeBtn = document.getElementById('close-popup');

    const showPopup = (metode) => {
        // Ganti gambar sesuai metode
        popupImg.src = metode === 'transfer' ? '/images/bank.png' : '/images/qris.jpg';
        popupText.textContent = metode === 'transfer' 
            ? 'Silakan lakukan transfer bank sesuai nominal yang ditentukan. Setelah transfer selesai, tekan tombol "Tutup".'
            : 'Silakan scan QRIS menggunakan aplikasi pembayaran Anda. Setelah pembayaran berhasil, tekan tombol "Tutup".';
        
        popup.classList.remove('opacity-0', 'pointer-events-none');
        popupContent.classList.remove('scale-90');
    };

    const hidePopup = () => {
        popup.classList.add('opacity-0', 'pointer-events-none');
        popupContent.classList.add('scale-90');
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const metode = form.querySelector('input[name="metode"]:checked').value;
        showPopup(metode);
    });

    closeBtn.addEventListener('click', () => {
        hidePopup();
        setTimeout(() => form.submit(), 300); // submit form setelah animasi
    });

    popup.addEventListener('click', (e) => {
        if (e.target === popup) {
            hidePopup();
            setTimeout(() => form.submit(), 300);
        }
    });
});
</script>

    <x-footer></x-footer>
</x-layout-user>
