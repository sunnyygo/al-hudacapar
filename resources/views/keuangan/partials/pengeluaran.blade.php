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
                                    fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" />
                                </svg>
                            </div>
                            <input type="text" id="search" name="search" value="{{ request('search') }}"
                                placeholder="Cari Pengeluaran"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-green-500">
                        </div>

                        <!-- Tombol Cari -->
                        <button type="submit"
                            class="text-white bg-[#1d4ed8] hover:bg-[#1e40af] focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 text-center">
                            Cari
                        </button>

                        <!-- Tombol Reset -->
                        <a href="{{ route('keuangan-admin.index') }}"
                            class="text-gray-700 bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-200 font-medium rounded-lg text-sm px-4 py-2 text-center">
                            Reset
                        </a>
                    </form>
                </div>
                <div
                    class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                    <button type="button"
                        class="flex items-center justify-center text-white bg-[#1d4ed8] hover:bg-[#1e40af] focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-[#1d4ed8] focus:outline-none dark:focus:ring-[#1e40af]"
                        data-modal-target="defaultModal" data-modal-toggle="defaultModal">
                        <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path clip-rule="evenodd" fill-rule="evenodd"
                                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                        </svg>
                        Tambah Pengeluaran
                    </button>
                    <button type="button"
                        class="flex items-center justify-center text-white bg-[#1d4ed8] hover:bg-[#1e40af] 
                        focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 
                        dark:bg-primary-600 dark:hover:bg-[#1d4ed8] focus:outline-none dark:focus:ring-[#1e40af]"
                        data-modal-target="defaultModalImportPengeluaran" data-modal-toggle="defaultModalImportPengeluaran">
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
                        @foreach ($pengeluaran as $k)
                            <tr class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                <th scope="row"
                                    class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ $k->tanggal }}
                                </th>

                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    Rp{{ number_format($k->jumlah, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    {{ $k->creator->name ?? 'Tidak diketahui' }}
                                </td>

                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    {{ Str::limit($k->keterangan, 60) }}
                                </td><td class="px-4 py-3 font-medium text-gray-900 text-center dark:text-white">
                                    <span
                                        class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full 
                                        bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100">
                                        Pengeluaran
                                    </span>
                                </td>

                                <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <div class="flex flex-wrap md:flex-nowrap items-center justify-center gap-2">
                                        <button
                                            class="edit-button py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-[#1d4ed8] rounded-lg hover:bg-[#1e40af] focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-[#1d4ed8] dark:focus:ring-[#1e40af]"
                                            data-id="{{ $k->id }}" data-tanggal="{{ $k->tanggal }}"
                                            data-jumlah="{{ $k->jumlah }}" data-keterangan="{{ $k->keterangan }}"
                                            data-modal-target="UpdateModal" data-modal-toggle="UpdateModal">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 -ml-0.5"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path
                                                    d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd"
                                                    d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Edit
                                        </button>

                                        <button type="button" data-id="{{ $k->id }}" data-jenis="pengeluaran"
                                            class="btn-delete flex items-center text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 -ml-0.5"
                                                viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd"
                                                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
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



<!-- Modal Tambah Pengeluaran -->
<div id="defaultModal" tabindex="-1" aria-hidden="true"
    class="backdrop-blur-md hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
    <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
            <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Tambah Pengeluaran
                </h3>
                <button type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                    data-modal-toggle="defaultModal">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <form action="{{ route('keuangan-admin.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="tipe" value="pengeluaran">
                <div class="grid gap-4 mb-4 sm:grid-cols-2">
                    <div>
                        <label for="tanggal" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Tanggal Pengeluaran
                        </label>
                        <input type="date" name="tanggal" id="tanggal" required
                            placeholder="Tanggal Pengeluaran"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <div>
                        <label for="jumlah" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Jumlah Pengeluaran
                        </label>
                        <input type="number" name="jumlah" id="jumlah" required
                            placeholder="Masukkan jumlah pengeluaran"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="keterangan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Keterangan
                        </label>
                        <textarea name="keterangan" id="keterangan" rows="4" placeholder="Tambah keterangan pengeluaran"
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"></textarea>
                    </div>
                </div>
                <button type="submit"
                    class="text-white inline-flex items-center bg-[#1d4ed8] hover:bg-[#1e40af] focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-[#1d4ed8] dark:focus:ring-[#1e40af]">
                    <svg class="mr-1 -ml-1 w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                            clip-rule="evenodd"></path>
                    </svg>
                    Tambah Pengeluaran
                </button>
            </form>
        </div>
    </div>
</div>

<div id="defaultModalImportPengeluaran" tabindex="-1" aria-hidden="true"
    class="backdrop-blur-md hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 
    justify-center items-center w-full md:inset-0 h-modal md:h-full">
    <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
            <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Import Data Pengeluaran
                </h3>
                <button type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg 
                    text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                    data-modal-toggle="defaultModalImportPengeluaran">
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

            <form action="{{ route('pengeluaran.import') }}" method="POST" enctype="multipart/form-data">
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
                    class="text-white inline-flex items-center bg-[#1d4ed8] hover:bg-[#1e40af] 
                    focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg 
                    text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-[#1d4ed8]">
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

<!-- Modal Delete -->
<div id="delete-modal" tabindex="-1" aria-hidden="true"
    class="hidden fixed inset-0 z-50 overflow-y-auto overflow-x-hidden bg-black/30 backdrop-blur-sm">
    <div class="flex justify-center items-center min-h-screen p-4">
        <div class="relative w-full max-w-md">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <button type="button"
                    class="close-modal absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </button>

                <div class="p-6 text-center">
                    <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">
                        Are you sure you want to delete this Pengeluaran?
                    </h3>
                    <div class="flex justify-center gap-2">
                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="jenis" id="jenisInput">
                            <button type="submit"
                                class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">
                                Yes, I'm sure
                            </button>
                        </form>
                        <button type="button"
                            class="close-modal text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                            No, cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Pengeluaran -->
<div id="UpdateModal" tabindex="-1" aria-hidden="true"
    class="backdrop-blur-md hidden overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">

    <div class="relative p-4 w-full max-w-2xl max-h-[90vh]">
        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
            <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Update Pengeluaran
                </h3>
                <button type="button"
                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                    data-modal-toggle="UpdateModal">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293
                            4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293
                            4.293a1 1 0 01-1.414-1.414L8.586 10
                            4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <form id="updateForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="tipe" value="pengeluaran">
                <div class="grid gap-4 mb-4 sm:grid-cols-2">

                    <!-- Tanggal -->
                    <div>
                        <label for="tanggal"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>

                    <!-- Jumlah Donasi -->
                    <div>
                        <label for="jumlah"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah
                            Pengeluaran</label>
                        <input type="number" name="jumlah" id="jumlah" required min="1000"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>

                    <!-- Keterangan -->
                    <div class="sm:col-span-2">
                        <label for="keterangan"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Keterangan</label>
                        <textarea type="text" name="keterangan" id="keterangan"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                    <button type="submit"
                        class="text-white bg-[#1d4ed8] hover:bg-[#1e40af] font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-[#1d4ed8]">
                        Update Pengeluaran
                    </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const deleteForm = document.getElementById('deleteForm');
        const deleteModalEl = document.getElementById('delete-modal');

        // Inisialisasi modal
        const deleteModal = new Modal(deleteModalEl); 
        
        // ----------------------------------------------------
        // LOGIC PEMBUKAAN MODAL (Tidak Berubah)
        // ----------------------------------------------------
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const jenis = btn.dataset.jenis;

                deleteForm.action = `/keuangan-admin/${id}`;
                document.getElementById('jenisInput').value = jenis;

                deleteModal.show();
            });
        });

        // ----------------------------------------------------
        // LOGIC PENUTUPAN MODAL MANUAL (Mengatasi Aria-Hidden)
        // ----------------------------------------------------
        
        // Targetkan semua tombol yang memiliki class 'close-modal'
        document.querySelectorAll('.close-modal').forEach(closeBtn => {
            closeBtn.addEventListener('click', (e) => {
                e.preventDefault(); 
                
                // Gunakan API Flowbite untuk menutup.
                // Karena kita menghapus data-modal-hide di HTML, Flowbite hanya 
                // akan menjalankan fungsi .hide() melalui script ini.
                deleteModal.hide(); 
                
                // OPTIONAL: Jika peringatan masih muncul, tambahkan jeda singkat 
                // untuk memberi waktu Flowbite memindahkan fokus sebelum modal benar-benar hilang.
                /*
                setTimeout(() => {
                    deleteModal.hide(); 
                }, 50);
                */
            });
        });
        
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const updateForm = document.getElementById('updateForm');
        const imageWrapper = document.getElementById('existing-images');

        document.querySelectorAll('.edit-button').forEach(button => {
            button.addEventListener('click', () => {
                const data = button.dataset;
                let images = [];
                try {
                    images = data.images ? JSON.parse(data.images) : [];
                } catch (e) {
                    console.error("Gagal decode gambar Edit:", e);
                }

                // Mengisi form Update Donasi
                updateForm.action = `/keuangan-admin/${data.id}`;
                updateForm.querySelector('[name="tanggal"]').value = data.tanggal;
                updateForm.querySelector('[name="jumlah"]').value = data.jumlah;
                updateForm.querySelector('[name="keterangan"]').value = data.keterangan;
                // Flowbite handle modal toggle otomatis
            });
        });
    });
</script>
