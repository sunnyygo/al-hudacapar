<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kegiatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5 antialiased">
                        <div class="mx-auto max-w-screen-2xl px-4 lg:px-12">
                            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                                <div
                                    class="flex flex-col md:flex-row items-stretch md:items-center md:space-x-3 space-y-3 md:space-y-0 justify-between mx-4 py-4 border-t dark:border-gray-700">
                                    <div class="w-full md:w-1/2">
                                        <form class="flex items-center space-x-2" action="{{ route('kegiatan-admin.index') }}"
                                            method="GET">
                                            <label for="search" class="sr-only">Cari</label>

                                            <div class="relative w-full">
                                                <div
                                                    class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                    <svg aria-hidden="true"
                                                        class="w-5 h-5 text-gray-500 dark:text-gray-400"
                                                        fill="currentColor" viewBox="0 0 20 20"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" />
                                                    </svg>
                                                </div>
                                                <input type="text" id="search" name="search"
                                                    value="{{ request('search') }}" placeholder="Cari Nama Kegiatan"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-green-500">
                                            </div>

                                            <!-- Tombol Cari -->
                                            <button type="submit"
                                                class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 text-center">
                                                Cari
                                            </button>

                                            <!-- Tombol Reset -->
                                            <a href="{{ route('kegiatan-admin.index') }}"
                                                class="text-gray-700 bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-200 font-medium rounded-lg text-sm px-4 py-2 text-center">
                                                Reset
                                            </a>
                                        </form>
                                    </div>
                                    <div
                                        class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
                                        <button type="button"
                                            class="flex items-center justify-center text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800"
                                            data-modal-target="defaultModal" data-modal-toggle="defaultModal">
                                            <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewBox="0 0 20 20"
                                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path clip-rule="evenodd" fill-rule="evenodd"
                                                    d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                                            </svg>
                                            Tambah Kegiatan
                                        </button>
                                    </div>
                                </div>
                                <div class="overflow-x-auto w-full">
                                    <table
                                        class="min-w-full table-auto text-sm text-left text-gray-500 dark:text-gray-400">
                                        <thead
                                            class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                            <tr>
                                                <th scope="col" class="p-4">Nama Kegiatan</th>
                                                <th scope="col" class="p-4">Tanggal</th>
                                                <th scope="col" class="p-4">Waktu</th>
                                                <th scope="col" class="p-4">Deskripsi</th>
                                                <th scope="col" class="p-4 text-center w-40"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kegiatan as $p)
                                                <tr
                                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    <th scope="row"
                                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                        {{ $p->nama_kegiatan }}
                                                    </th>
                                                    <th scope="row"
                                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                        {{ $p->tanggal }}
                                                    </th>
                                                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                                        {{ $p->waktu }}</td>
                                                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                                        {{Str::limit($p->deskripsi, 60) }}</td>
                                                    <td
                                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                        <div
                                                            class="flex flex-wrap md:flex-nowrap items-center justify-center gap-2">
                                                            <button
                                                                class="edit-button py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                                                                data-id="{{ $p->id }}"
                                                                data-nama_kegiatan="{{ $p->nama_kegiatan }}"
                                                                data-tanggal="{{ $p->tanggal }}"
                                                                data-waktu="{{ $p->waktu }}"
                                                                data-deskripsi="{{ $p->deskripsi }}"
                                                                data-images='@json($p->photos->map(fn($photo) => ['id' => $photo->id, 'image_url' => asset($photo->path)]))'
                                                                data-modal-target="UpdateModal"
                                                                data-modal-toggle="UpdateModal">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="h-4 w-4 mr-2 -ml-0.5" viewBox="0 0 20 20"
                                                                    fill="currentColor">
                                                                    <path
                                                                        d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                                    <path fill-rule="evenodd"
                                                                        d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                                                                        clip-rule="evenodd" />
                                                                </svg>
                                                                Edit
                                                            </button>
                                                            <button type="button" data-modal-target="PreviewModal"
                                                                data-modal-toggle="PreviewModal"
                                                                data-nama_kegiatan="{{ $p->nama_kegiatan }}"
                                                                data-tanggal="{{ $p->tanggal }}"
                                                                data-waktu="{{ $p->waktu }}"
                                                                data-deskripsi="{{ $p->deskripsi }}"
                                                                data-images='@json($p->photos->map(fn($photo) => ['image_url' => $photo->path]))'
                                                                class="btn-preview py-2 px-3 flex items-center text-sm font-medium text-center text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-primary-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" fill="currentColor"
                                                                    class="w-4 h-4 mr-2 -ml-0.5">
                                                                    <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                        d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0z" />
                                                                </svg>
                                                                Preview
                                                            </button>
                                                            <button type="button" data-id="{{ $p->id }}"
                                                                class="btn-delete flex items-center text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    class="h-4 w-4 mr-2 -ml-0.5" viewBox="0 0 20 20"
                                                                    fill="currentColor" aria-hidden="true">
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
                    <!-- Modal Delete -->
                    <div id="delete-modal" tabindex="-1" aria-hidden="true"
                        class="hidden fixed inset-0 z-50 overflow-y-auto overflow-x-hidden bg-black/30 backdrop-blur-sm">
                        <div class="flex justify-center items-center min-h-screen p-4">
                            <div class="relative w-full max-w-md">
                                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                                    <button type="button"
                                        class="close-modal absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white">
                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>

                                    <div class="p-6 text-center">
                                        <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">
                                            Are you sure you want to delete this kegiatan?
                                        </h3>
                                        <div class="flex justify-center gap-2">
                                            <form id="deleteForm" method="POST">
                                                @csrf
                                                @method('DELETE')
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

                    <!-- Modal Tambah Kegiatan -->
                    <div id="defaultModal" tabindex="-1" aria-hidden="true"
                        class="backdrop-blur-md hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
                        <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
                            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                <div
                                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        Tambah Kegiatan
                                    </h3>
                                    <button type="button"
                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                        data-modal-toggle="defaultModal">
                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor"
                                            viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="sr-only">Close modal</span>
                                    </button>
                                </div>
                                <form action="{{ route('kegiatan-admin.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                                        <div>
                                            <label for="nama_kegiatan"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                                Kegiatan</label>
                                            <input type="text" name="nama_kegiatan" id="nama_kegiatan" required
                                                placeholder="Nama Kegiatan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                                        </div>
                                        <div>
                                            <label for="tanggal"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal
                                                Kegiatan</label>
                                            <input type="date" name="tanggal" id="tanggal" required
                                                placeholder="Tanggal Kegiatan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                                        </div>
                                        <div>
                                            <label for="waktu"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Waktu
                                                Kegiatan</label>
                                            <input type="time" name="waktu" id="waktu" required
                                                placeholder="Waktu Kegiatan"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label for="deskripsi"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi
                                            </label>
                                            <textarea name="deskripsi" id="deskripsi" rows="4" required placeholder="Tambah Deskripsi Kegiatan"
                                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"></textarea>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label for="images"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Upload
                                                Gambar</label>
                                            <input type="file" name="images[]" id="images" multiple
                                                accept="image/*"
                                                class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400">
                                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-300">Upload 1 atau
                                                lebih gambar (JPEG, PNG, maksimal 2 MB)</p>
                                        </div>
                                    </div>
                                    <button type="submit"
                                        class="text-white inline-flex items-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                        <svg class="mr-1 -ml-1 w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Tambah Kegiatan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Preview Kegiatan -->
                    <div id="PreviewModal" tabindex="-1" aria-hidden="true"
                        class="backdrop-blur-md hidden  overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
                        <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
                            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                <div class="flex justify-between items-center pb-4 mb-4 border-b dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Preview Kegiatan
                                    </h3>
                                    <button type="button"
                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                        data-modal-toggle="PreviewModal">
                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Gambar Produk -->
                                <div id="preview-images" class="grid grid-cols-2 gap-3 mb-4">
                                    <!-- diisi lewat JS -->
                                </div>

                                <!-- Info Produk -->
                                <div class="mb-2">
                                    <h4 class="text-xl font-bold text-gray-900 dark:text-white" id="preview-name">
                                    </h4>
                                    <p class="text-lg font-semibold text-gray-900" id="preview-tanggal"></p>
                                    <p class="text-lg font-semibold text-gray-900" id="preview-waktu"></p>
                                </div>
                                <p class="text-gray-700 dark:text-gray-300" id="preview-deskripsi"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Update Produk -->
                    <div id="UpdateModal" tabindex="-1" aria-hidden="true"
                        class="backdrop-blur-md hidden  overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">

                        <div class="relative p-4 w-full max-w-2xl max-h-[90vh] ">
                            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                <div
                                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                        Update Kegiatan
                                    </h3>
                                    <button type="button"
                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                        data-modal-toggle="UpdateModal">
                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>

                                <form id="updateForm" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid gap-4 mb-4 sm:grid-cols-2">
                                        <div>
                                            <label for="nama_kegiatan"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                                                Kegiatan</label>
                                            <input type="text" name="nama_kegiatan" id="nama_kegiatan" required
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        </div>
                                        <div>
                                            <label for="tanggal"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal
                                                Kegiatan</label>
                                            <input type="date" name="tanggal" id="tanggal" required
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        </div>
                                        <div>
                                            <label for="waktu"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Waktu
                                                Kegiatan</label>
                                            <input type="text" name="waktu" id="waktu" required
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label for="deskripsi"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi
                                                Kegiatan</label>
                                            <textarea name="deskripsi" id="deskripsi" rows="4"
                                                class="block w-full text-sm p-2.5 text-gray-900 bg-gray-50 rounded-lg border border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Existing
                                                Images</label>
                                            <div id="existing-images" class="flex flex-wrap gap-3">
                                                <img src="{{ asset('foto/test.jpg') }}" width="100">
                                            </div>
                                        </div>

                                        <div class="sm:col-span-2">
                                            <label for="images"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Add
                                                New Images</label>
                                            <input type="file" name="images[]" id="images" multiple
                                                accept="image/*"
                                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400">
                                        </div>

                                        <button type="submit"
                                            class="text-white bg-primary-700 hover:bg-primary-800 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700">
                                            Update Kegiatan
                                        </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const deleteForm = document.getElementById('deleteForm');
            const deleteModalEl = document.getElementById('delete-modal');
            const deleteModal = new Modal(deleteModalEl); // Flowbite modal instance

            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    deleteForm.action = `/kegiatan-admin/${id}`;
                    deleteModal.show(); // pakai Flowbite API
                });
            });

            // Tombol close otomatis via data-modal-hide sudah didukung Flowbite
        });
    </script>





    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const updateForm = document.getElementById('updateForm');
            const imageWrapper = document.getElementById('existing-images');

            document.querySelectorAll('.edit-button').forEach(button => {
                button.addEventListener('click', () => {
                    const id = button.dataset.id;
                    const nama = button.dataset.nama_kegiatan;
                    const tanggal = button.dataset.tanggal;
                    const waktu = button.dataset.waktu;
                    const deskripsi = button.dataset.deskripsi;

                    let images = [];
                    try {
                        if (button.dataset.images) {
                            images = JSON.parse(button.dataset.images);
                        }
                    } catch (e) {
                        console.error("Gagal decode gambar:", e);
                    }

                    // Isi form
                    updateForm.action = `/kegiatan-admin/${id}`;
                    updateForm.querySelector('[name="nama_kegiatan"]').value = nama;
                    updateForm.querySelector('[name="tanggal"]').value = tanggal;
                    updateForm.querySelector('[name="waktu"]').value = waktu;
                    updateForm.querySelector('[name="deskripsi"]').value = deskripsi;

                    // Tampilkan gambar
                    imageWrapper.innerHTML = '';
                    if (images.length === 0) {
                        imageWrapper.innerHTML =
                            '<p class="text-sm text-gray-500">Tidak ada gambar.</p>';
                    } else {
                        images.forEach(img => {
                            const div = document.createElement('div');
                            div.className = 'relative w-24';
                            div.innerHTML = `
                        <img src="${img.image_url}" class="w-24 h-24 object-cover rounded border">
                        <label class="text-xs text-red-600 block mt-1">
                            <input type="checkbox" name="delete_images[]" value="${img.id}"> Hapus
                        </label>
                    `;
                            imageWrapper.appendChild(div);
                        });
                    }
                });
            });
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const previewButtons = document.querySelectorAll('.btn-preview');
            const previewImages = document.getElementById('preview-images');
            const previewName = document.getElementById('preview-name');
            const previewTanggal = document.getElementById('preview-tanggal');
            const previewWaktu = document.getElementById('preview-waktu');
            const previewDeskripsi = document.getElementById('preview-deskripsi');

            previewButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Isi data teks
                    previewName.textContent = button.dataset.nama_kegiatan || '-';
                    previewTanggal.textContent = button.dataset.tanggal || '-';
                    previewWaktu.textContent = button.dataset.waktu || '-';
                    previewDeskripsi.textContent = button.dataset.deskripsi || '-';

                    // Parse data gambar
                    let images = [];
                    try {
                        if (button.dataset.images) {
                            images = JSON.parse(button.dataset.images);
                        }
                    } catch (e) {
                        console.error('Gagal parsing gambar:', e);
                    }

                    // Tampilkan gambar
                    previewImages.innerHTML = '';
                    if (images.length === 0) {
                        previewImages.innerHTML =
                            '<p class="text-sm text-gray-500">Tidak ada gambar.</p>';
                    } else {
                        images.forEach(img => {
                            const el = document.createElement('img');
                            el.src = img.image_url.startsWith('http') ? img.image_url :
                                `/${img.image_url}`;
                            el.className =
                                'w-full aspect-square object-cover rounded border';
                            previewImages.appendChild(el);
                        });
                    }
                });
            });
        });
    </script>
</x-app-layout>
