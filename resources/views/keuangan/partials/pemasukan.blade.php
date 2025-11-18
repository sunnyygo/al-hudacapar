<section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5 antialiased">
    <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
        <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
            <div
                class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700">
                <div class="w-full md:w-1/2">
                    <form class="flex items-center space-x-2" action="{{ route('keuangan-admin.index') }}" method="GET">
                        <label for="search" class="sr-only">Cari</label>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817
                                        4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" />
                                </svg>
                            </div>
                            <input type="text" id="search" name="search" value="{{ request('search') }}"
                                placeholder="Cari Pemasukan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                                focus:ring-primary-600 focus:border-primary-600 block w-full pl-10 p-2 
                                dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                        </div>
                        <button type="submit"
                            class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none 
                            focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 text-center">
                            Cari
                        </button>
                        <a href="{{ route('keuangan-admin.index') }}"
                            class="text-gray-700 bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:outline-none 
                            focus:ring-gray-200 font-medium rounded-lg text-sm px-4 py-2 text-center">
                            Reset
                        </a>
                    </form>
                </div>

                <div
                    class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch 
                    md:items-center justify-end md:space-x-3 flex-shrink-0">
                    <button type="button"
                        class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 
                        focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 
                        dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800"
                        data-modal-target="defaultModalPemasukan" data-modal-toggle="defaultModalPemasukan">
                        <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path clip-rule="evenodd" fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110
                                2h-5v5a1 1 0 11-2 0v-5H4a1 1 0
                                110-2h5V4a1 1 0 011-1z" />
                        </svg>
                        Tambah Pemasukan
                    </button>
                    <button type="button"
                        class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 
                        focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 
                        dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800"
                        data-modal-target="defaultModalImportPemasukan" data-modal-toggle="defaultModalImportPemasukan">
                        <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path clip-rule="evenodd" fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110
                                2h-5v5a1 1 0 11-2 0v-5H4a1 1 0
                                110-2h5V4a1 1 0 011-1z" />
                        </svg>
                        Import File
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto w-full">
                <table class="min-w-full table-auto text-sm text-left text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th scope="col" class="p-4">Tanggal</th>
                            <th scope="col" class="p-4">Jumlah</th>
                            <th scope="col" class="p-4">created_by</th>
                            <th scope="col" class="p-4">Deskripsi</th>
                            <th scope="col" class="p-4 text-center w-40"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pemasukan as $p)
                            <tr class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    {{ $p->tanggal }}
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    Rp{{ number_format($p->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    {{ $p->donasi?->verifier?->name ?? 'Tidak diketahui' }}
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    {{ Str::limit($p->keterangan, 60) }}
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900 text-center dark:text-white">
                                    <span
                                        class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full 
                                        bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                                        Pemasukan
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <div class="flex flex-wrap items-center justify-center gap-2">
                                        <button
                                            class="edit-button py-2 px-3 flex items-center text-sm font-medium 
                                            text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 
                                            focus:ring-4 focus:outline-none focus:ring-primary-300 
                                            dark:bg-primary-600 dark:hover:bg-primary-700"
                                            data-id="{{ $p->id }}" data-tanggal="{{ $p->tanggal }}"
                                            data-jumlah="{{ $p->jumlah }}" data-keterangan="{{ $p->keterangan }}"
                                            data-modal-target="UpdateModalPemasukan"
                                            data-modal-toggle="UpdateModalPemasukan">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M17.414 2.586a2 2 0 00-2.828 0L7
                                                    10.172V13h2.828l7.586-7.586a2 2 0
                                                    000-2.828z" />
                                                <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0
                                                    010 2H4v10h10v-4a1 1 0
                                                    112 0v4a2 2 0 01-2
                                                    2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                            </svg>
                                            Edit
                                        </button>

                                        <button type="button" data-id="{{ $p->id }}" data-jenis="pemasukan"
                                            class="btn-delete flex items-center text-red-700 hover:text-white border 
                                            border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none 
                                            focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 text-center 
                                            dark:border-red-500 dark:text-red-500 dark:hover:text-white 
                                            dark:hover:bg-red-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382
                                                    4H4a1 1 0 000 2v10a2 2 0
                                                    002 2h8a2 2 0
                                                    002-2V6a1 1 0
                                                    100-2h-3.382l-.724-1.447A1 1 0
                                                    0011 2H9zM7 8a1 1 0
                                                    012 0v6a1 1 0
                                                    11-2 0V8zm5-1a1 1 0
                                                    00-1 1v6a1 1 0
                                                    102 0V8a1 1 0
                                                    00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- Modal Tambah & Edit bisa disalin dari pengeluaran, hanya ubah teks menjadi "Pemasukan" dan id modalnya --}}
<!-- Modal Delete -->
<div id="delete-modal-pemasukan" tabindex="-1" aria-hidden="true"
    class="hidden fixed inset-0 z-50 overflow-y-auto overflow-x-hidden bg-black/30 backdrop-blur-sm">
    <div class="flex justify-center items-center min-h-screen p-4">
        <div class="relative w-full max-w-md">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <button type="button"
                    class="close-modal absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 
                    hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex items-center dark:hover:bg-gray-800 
                    dark:hover:text-white">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10
                            8.586l4.293-4.293a1 1 0
                            111.414 1.414L11.414 10l4.293
                            4.293a1 1 0 01-1.414
                            1.414L10 11.414l-4.293
                            4.293a1 1 0 01-1.414-1.414L8.586
                            10 4.293 5.707a1 1 0
                            010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div class="p-6 text-center">
                    <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">
                        Apakah Anda yakin ingin menghapus data <b>Pemasukan</b> ini?
                    </h3>
                    <div class="flex justify-center gap-2">
                        <form id="deleteFormPemasukan" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none 
                                focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm 
                                inline-flex items-center px-5 py-2.5 text-center mr-2">
                                Ya, hapus
                            </button>
                        </form>
                        <button type="button"
                            class="close-modal text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 
                            focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 
                            text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 
                            dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white 
                            dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Pemasukan -->
<div id="defaultModalPemasukan" tabindex="-1" aria-hidden="true"
    class="backdrop-blur-md hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 
    justify-center items-center w-full md:inset-0 h-modal md:h-full">
    <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
            <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Tambah Pemasukan
                </h3>
                <button type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg 
                    text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                    data-modal-toggle="defaultModalPemasukan">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414
                            0L10 8.586l4.293-4.293a1 1 0
                            111.414 1.414L11.414 10l4.293
                            4.293a1 1 0 01-1.414
                            1.414L10 11.414l-4.293
                            4.293a1 1 0 01-1.414-1.414L8.586
                            10 4.293 5.707a1 1 0
                            010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('keuangan-admin.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="tipe" value="pemasukan">
                <div class="grid gap-4 mb-4 sm:grid-cols-2">
                    <div>
                        <label for="tanggal" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Tanggal Pemasukan
                        </label>
                        <input type="date" name="tanggal" id="tanggal" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                            focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 
                            dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>

                    <div>
                        <label for="jumlah" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Jumlah Pemasukan
                        </label>
                        <input type="number" name="jumlah" id="jumlah" required
                            placeholder="Masukkan jumlah pemasukan"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                            focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 
                            dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="keterangan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Keterangan
                        </label>
                        <textarea name="keterangan" id="keterangan" rows="4" placeholder="Tambah keterangan pemasukan"
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border 
                            border-gray-300 focus:ring-primary-500 focus:border-primary-500 
                            dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                </div>
                <button type="submit"
                    class="text-white inline-flex items-center bg-primary-700 hover:bg-primary-800 
                    focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg 
                    text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700">
                    <svg class="mr-1 -ml-1 w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0
                            110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0
                            110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Tambah Pemasukan
                </button>
            </form>
        </div>
    </div>
</div>

<div id="defaultModalImportPemasukan" tabindex="-1" aria-hidden="true"
    class="backdrop-blur-md hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 
    justify-center items-center w-full md:inset-0 h-modal md:h-full">
    <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
            <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Import Data Pemasukan
                </h3>
                <button type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg 
                    text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                    data-modal-toggle="defaultModalImportPemasukan">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414
                            0L10 8.586l4.293-4.293a1 1 0
                            111.414 1.414L11.414 10l4.293
                            4.293a1 1 0 01-1.414
                            1.414L10 11.414l-4.293
                            4.293a1 1 0 01-1.414-1.414L8.586
                            10 4.293 5.707a1 1 0
                            010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('pemasukan.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-4 mb-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="file"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Upload File Excel</label>
                        <input type="file" name="file" id="file" accept=".xlsx,.xls,.csv"
                            class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-300">
                            Upload file Excel dengan format .xlsx, .xls, atau .csv
                        </p>
                    </div>
                </div>
                <button type="submit"
                    class="text-white inline-flex items-center bg-primary-700 hover:bg-primary-800 
                    focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg 
                    text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700">
                    <svg class="mr-1 -ml-1 w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0
                            110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0
                            110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Import Excel
                </button>
            </form>
        </div>
    </div>
</div>


<!-- Modal Update Pemasukan -->
<div id="UpdateModalPemasukan" tabindex="-1" aria-hidden="true"
    class="backdrop-blur-md hidden overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center 
    items-center w-full md:inset-0 h-modal md:h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-[90vh]">
        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
            <div
                class="flex justify-between items-center pb-4 mb-4 rounded-t border-b 
                sm:mb-5 dark:border-gray-600">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Update Pemasukan
                </h3>
                <button type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 
                    rounded-lg text-sm p-1.5 ml-auto inline-flex items-center 
                    dark:hover:bg-gray-600 dark:hover:text-white"
                    data-modal-toggle="UpdateModalPemasukan">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0
                            011.414 0L10 8.586l4.293-4.293a1 1 0
                            111.414 1.414L11.414 10l4.293
                            4.293a1 1 0 01-1.414
                            1.414L10 11.414l-4.293
                            4.293a1 1 0 01-1.414-1.414L8.586
                            10 4.293 5.707a1 1 0
                            010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <form id="updateFormPemasukan" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="tipe" value="pemasukan">
                <div class="grid gap-4 mb-4 sm:grid-cols-2">
                    <div>
                        <label for="tanggal" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Tanggal
                        </label>
                        <input type="date" name="tanggal" id="tanggal" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                            w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label for="jumlah" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Jumlah Pemasukan
                        </label>
                        <input type="number" name="jumlah" id="jumlah" required min="1000"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                            w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="keterangan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Keterangan
                        </label>
                        <textarea type="text" name="keterangan" id="keterangan"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                            w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                    <button type="submit"
                        class="text-white bg-primary-700 hover:bg-primary-800 font-medium rounded-lg 
                        text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700">
                        Update Pemasukan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Ganti ke ID form penghapusan yang benar di HTML (deleteFormPemasukan)
        const deleteFormPemasukan = document.getElementById('deleteFormPemasukan');
        // Ganti ke ID modal yang benar di HTML (delete-modal-pemasukan)
        const deleteModalEl = document.getElementById('delete-modal-pemasukan');

        // Inisialisasi modal menggunakan ID yang benar
        const deletePemasukanModal = new Modal(deleteModalEl);

        // ----------------------------------------------------
        // LOGIC PEMBUKAAN MODAL (Disesuaikan untuk Pemasukan)
        // ----------------------------------------------------
        // Menargetkan tombol dengan class 'btn-delete'
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                // const jenis = btn.dataset.jenis; // Tidak perlu lagi jika modal spesifik

                // Mengatur action form: /keuangan-admin/{id}
                // Asumsi: Anda menggunakan rute yang sama untuk menghapus pemasukan
                deleteFormPemasukan.action = `/keuangan-admin/${id}`;
                // Tidak perlu mengatur input jenis karena modal sudah spesifik untuk Pemasukan

                deletePemasukanModal.show(); // Tampilkan modal
            });
        });

        // ----------------------------------------------------
        // LOGIC PENUTUPAN MODAL MANUAL
        // ----------------------------------------------------
        // Targetkan semua tombol yang memiliki class 'close-modal' di dalam modal ini
        document.querySelectorAll('.close-modal').forEach(closeBtn => {
            closeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                deletePemasukanModal.hide(); // Tutup modal menggunakan API Flowbite
            });
        });

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const updateForm = document.getElementById('updateFormPemasukan');
        document.querySelectorAll('.edit-button').forEach(button => {
            button.addEventListener('click', () => {
                const data = button.dataset;
                updateForm.action = `/keuangan-admin/${data.id}`;
                updateForm.querySelector('[name="tanggal"]').value = data.tanggal;
                updateForm.querySelector('[name="jumlah"]').value = data.jumlah;
                updateForm.querySelector('[name="keterangan"]').value = data.keterangan;
            });
        });
    });
</script>
