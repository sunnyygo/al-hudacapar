<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex space-x-4 border-b mb-6">
    <button id="tab-pemasukan" class="tab-button text-green-600 font-semibold border-b-2 border-green-600 pb-2">
        Pemasukan
    </button>
    <button id="tab-pengeluaran" class="tab-button text-red-600 font-semibold border-b-2 border-red-600 pb-2">
        Pengeluaran
    </button>
</div>
<div id="pemasukan-section" class="block">
    @include('keuangan.partials.pemasukan', ['pemasukan' => $pemasukan, 'jenis' => 'pemasukan'])
</div>

<div id="pengeluaran-section" class="hidden">
    @include('keuangan.partials.pengeluaran', ['pengeluaran' => $pengeluaran, 'jenis' => 'pengeluaran'])
</div>

                </div>
            </div>
        </div>
    </div>

    <script>
document.addEventListener("DOMContentLoaded", () => {
    const tabPemasukan = document.getElementById("tab-pemasukan");
    const tabPengeluaran = document.getElementById("tab-pengeluaran");
    const sectionPemasukan = document.getElementById("pemasukan-section");
    const sectionPengeluaran = document.getElementById("pengeluaran-section");

    tabPemasukan.addEventListener("click", () => {
        sectionPemasukan.classList.remove("hidden");
        sectionPengeluaran.classList.add("hidden");
        tabPemasukan.classList.add("border-green-600", "font-semibold");
        tabPengeluaran.classList.remove("border-red-600", "font-semibold");
    });

    tabPengeluaran.addEventListener("click", () => {
        sectionPengeluaran.classList.remove("hidden");
        sectionPemasukan.classList.add("hidden");
        tabPengeluaran.classList.add("border-red-600", "font-semibold");
        tabPemasukan.classList.remove("border-green-600", "font-semibold");
    });
});
</script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const tabPemasukan = document.getElementById("tab-pemasukan");
        const tabPengeluaran = document.getElementById("tab-pengeluaran");
        const sectionPemasukan = document.getElementById("pemasukan-section");
        const sectionPengeluaran = document.getElementById("pengeluaran-section");
        
        // --- 1. Fungsi untuk mengatur tampilan tab ---
        const activateTab = (activeTabId) => {
            if (activeTabId === 'tab-pengeluaran') {
                // Aktifkan Pengeluaran
                sectionPengeluaran.classList.remove("hidden");
                sectionPemasukan.classList.add("hidden");
                tabPengeluaran.classList.add("border-red-600", "font-semibold");
                tabPemasukan.classList.remove("border-green-600", "font-semibold");
                
                // Simpan status di LocalStorage
                localStorage.setItem('activeTab', 'tab-pengeluaran');
                
            } else {
                // Aktifkan Pemasukan (Default)
                sectionPemasukan.classList.remove("hidden");
                sectionPengeluaran.classList.add("hidden");
                tabPemasukan.classList.add("border-green-600", "font-semibold");
                tabPengeluaran.classList.remove("border-red-600", "font-semibold");
                
                // Simpan status di LocalStorage
                localStorage.setItem('activeTab', 'tab-pemasukan');
            }
        };

        // --- 2. Muat status tab yang tersimpan saat DOM siap ---
        const savedTab = localStorage.getItem('activeTab');
        
        // Jika ada tab yang tersimpan, aktifkan tab tersebut. Jika tidak, default ke Pemasukan.
        if (savedTab) {
            activateTab(savedTab);
        } else {
            // Aktifkan tab Pemasukan sebagai default awal
            activateTab('tab-pemasukan'); 
        }

        // --- 3. Tambahkan Event Listeners untuk menyimpan status saat diklik ---
        tabPemasukan.addEventListener("click", () => {
            activateTab('tab-pemasukan');
        });

        tabPengeluaran.addEventListener("click", () => {
            activateTab('tab-pengeluaran');
        });
    });
</script>

</x-app-layout>
