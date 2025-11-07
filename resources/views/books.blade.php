<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Books') }}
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
                                        <form class="flex items-center space-x-2" action="{{ route('book-admin.index') }}"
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
                                                    value="{{ request('search') }}" placeholder="Cari Judul atau Penulis"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-green-500">
                                            </div>

                                            <!-- Tombol Cari -->
                                            <button type="submit"
                                                class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2 text-center">
                                                Cari
                                            </button>

                                            <!-- Tombol Reset -->
                                            <a href="{{ route('book-admin.index') }}"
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
                                            Tambah Buku
                                        </button>
                                    </div>
                                </div>
                                <div class="overflow-x-auto w-full">
                                    <table
                                        class="min-w-full table-auto text-sm text-left text-gray-500 dark:text-gray-400">
                                        <thead
                                            class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                            <tr>
                                                <th scope="col" class="p-4">Judul Buku</th>
                                                <th scope="col" class="p-4">Author</th>
                                                <th scope="col" class="p-4">Publisher</th>
                                                <th scope="col" class="p-4">Link</th>
                                                <th scope="col" class="p-4 text-center w-40"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($books as $p)
                                                <tr
                                                    class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                    <th scope="row"
                                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                        {{ Str::limit($p->title, 20) }}</ </th>
                                                    <th scope="row"
                                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                        {{ Str::limit($p->author, 30) }}
                                                    </th>
                                                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                                        {{ $p->publisher }}</td>
                                                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                                        {{ Str::limit($p->file_url, 20) }}</td>
                                                    <td
                                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                        <div
                                                            class="flex flex-wrap md:flex-nowrap items-center justify-center gap-2">
                                                            <button
                                                                class="edit-button py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                                                                data-id="{{ $p->id }}"
                                                                data-judul="{{ $p->title }}"
                                                                data-author="{{ $p->author }}"
                                                                data-publisher="{{ $p->publisher }}"
                                                                data-file_url="{{ $p->file_url }}"
                                                                data-images='@json(
                                                                    ($p->photos ?? collect())->map(fn($photo) => [
                                                                            'id' => $photo->id,
                                                                            'image_url' => asset($photo->path),
                                                                        ]))'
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
                                                                data-id="{{ $p->id }}"
                                                                data-judul="{{ $p->title }}"
                                                                data-author="{{ $p->author }}"
                                                                data-publisher="{{ $p->publisher }}"
                                                                data-file_url="{{ $p->file_url }}"
                                                                data-images='@json(
                                                                    ($p->photos ?? collect())->map(fn($photo) => [
                                                                            'id' => $photo->id,
                                                                            'image_url' => asset($photo->path),
                                                                        ]))'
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
                                                                data-modal-target="delete-modal"
                                                                data-modal-toggle="delete-modal"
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
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="delete-modal" tabindex="-1"
        class="fixed top-0 left-0 right-0 z-50 hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full h-auto max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="absolute top-3 right-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-800 dark:hover:text-white"
                    data-modal-toggle="delete-modal">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewbox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div class="p-6 text-center">
                    <svg aria-hidden="true" class="mx-auto mb-4 text-gray-400 w-14 h-14 dark:text-gray-200"
                        fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to
                        delete this product?</h3>
                    <div class="flex justify-center gap-2">
                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <button data-modal-toggle="delete-modal" type="submit"
                                class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">Yes,
                                I'm sure</button>
                        </form>
                        <button data-modal-toggle="delete-modal" type="button"
                            class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">No,
                            cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Buku -->
    <div id="defaultModal" tabindex="-1" aria-hidden="true"
        class="backdrop-blur-md hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                <div
                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Tambah Buku
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-toggle="defaultModal">
                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form action="{{ route('book-admin.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid gap-4 mb-4 sm:grid-cols-2">

                        <!-- Kategori -->
                        <div class="sm:col-span-2">
                            <label for="category_id"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kategori</label>
                            <select name="category_id" id="category_id"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Judul -->
                        <div>
                            <label for="judul"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Judul Buku</label>
                            <input type="text" name="judul" id="judul" required placeholder="Judul Buku"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <!-- Author -->
                        <div>
                            <label for="author"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Author</label>
                            <input type="text" name="author" id="author" placeholder="Author"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <!-- Publisher -->
                        <div>
                            <label for="publisher"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Publisher</label>
                            <input type="text" name="publisher" id="publisher" placeholder="Publisher"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <!-- File URL -->
                        <div>
                            <label for="file_url"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Link File</label>
                            <input type="text" name="file_url" id="file_url" required placeholder="URL file"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>

                        <!-- Gambar -->
                        <div class="sm:col-span-2">
                            <label for="images"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Upload
                                Gambar</label>
                            <input type="file" name="images[]" id="images" multiple accept="image/*"
                                class="block w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 cursor-pointer dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400">
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-300">Upload 1 atau lebih gambar (JPEG,
                                PNG, maksimal 2 MB)</p>
                        </div>
                    </div>

                    <button type="submit"
                        class="text-white inline-flex items-center bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                        Tambah Buku
                    </button>
                </form>
            </div>
        </div>
    </div>


    <!-- Modal Preview Buku -->
    <div id="PreviewModal" tabindex="-1" aria-hidden="true"
        class="backdrop-blur-md hidden  overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
        <div class="relative p-4 w-full max-w-2xl h-full md:h-auto">
            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                <div class="flex justify-between items-center pb-4 mb-4 border-b dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Preview Buku
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-toggle="PreviewModal">
                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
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
                    <p class="text-lg font-semibold text-gray-900" id="preview-author"></p>
                    <p class="text-lg font-semibold text-gray-900" id="preview-publisher"></p>
                </div>
                <p class="text-gray-700 dark:text-gray-300" id="preview-file_url"></p>
            </div>
        </div>
    </div>

    <!-- Modal Update Buku -->
    <div id="UpdateModal" tabindex="-1" aria-hidden="true"
        class="backdrop-blur-md hidden  overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">

        <div class="relative p-4 w-full max-w-2xl max-h-[90vh] ">
            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                <div
                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Update Buku
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-toggle="UpdateModal">
                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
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
                        <div class="sm:col-span-2">
                            <label for="category_id"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kategori</label>
                            <select name="category_id" id="category_id"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="judul"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Judul</label>
                            <input type="text" name="judul" id="judul" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label for="author"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Author
                                Kegiatan</label>
                            <input type="text" name="author" id="author" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label for="publisher"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Publisher
                                Kegiatan</label>
                            <input type="text" name="publisher" id="publisher" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label for="file_url"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">file_url
                                Kegiatan</label>
                            <input type="text" name="file_url" id="file_url" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Existing
                                Images</label>
                            <div id="existing-images" class="flex flex-wrap gap-3">
                                <img src="{{ asset('foto/test.jpg') }}" width="100">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="images"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Add
                                New Images</label>
                            <input type="file" name="images[]" id="images" multiple accept="image/*"
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-400">
                        </div>

                        <button type="submit"
                            class="text-white bg-primary-700 hover:bg-primary-800 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700">
                            Update Buku
                        </button>
                </form>
            </div>
        </div>
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.getElementById('deleteForm');

            if (!deleteForm) {
                console.error('Delete form not found');
                return;
            }

            document.querySelectorAll('.btn-delete').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.dataset.id;
                    deleteForm.action = `/book-admin/${productId}`;
                });
            });
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", () => {

            // ===============================================
            // 1. FUNGSI DAN ELEMEN UNTUK MODAL PREVIEW (VANILLA JS)
            // ===============================================

            const previewModalElement = document.getElementById('PreviewModal');
            const previewImages = document.getElementById('preview-images');
            const previewName = document.getElementById('preview-name');
            const previewAuthor = document.getElementById('preview-author');
            const previewPublisher = document.getElementById('preview-publisher');
            const previewFileUrl = document.getElementById('preview-file_url');

            // Fungsi BUKA/TUTUP Vanilla JS
            const openPreviewModal = () => {
                previewModalElement.classList.remove('hidden-modal');
                previewModalElement.classList.add(
                    'active-modal'); // Asumsi CSS Tailwind Anda menangani tampilan
            };
            const closePreviewModal = () => {
                previewModalElement.classList.add('hidden-modal');
                previewModalElement.classList.remove('active-modal');
            };

            // Event Listener Tutup Preview (tombol 'X')
            const closePreviewButton = document.getElementById('close-preview-modal');
            if (closePreviewButton) {
                closePreviewButton.addEventListener('click', closePreviewModal);
            }

            // ===============================================
            // 2. LOGIKA TOMBOL PREVIEW (.btn-preview)
            //    (Hanya isi data, lalu buka modal dengan Vanilla JS)
            // ===============================================
            document.querySelectorAll('.btn-preview').forEach(button => {
                button.addEventListener('click', () => {
                    const data = button.dataset;
                    let images = [];

                    try {
                        images = data.images ? JSON.parse(data.images) : [];
                    } catch (e) {
                        console.error('Gagal parsing gambar Preview:', e);
                    }

                    // Mengisi data teks ke elemen Preview
                    previewName.textContent = data.judul || '-';
                    previewAuthor.textContent = data.author || '-';
                    previewPublisher.textContent = data.publisher || '-';
                    previewFileUrl.textContent = data.file_url || '-';

                    // Menampilkan gambar Preview
                    previewImages.innerHTML = '';
                    if (images.length === 0) {
                        previewImages.innerHTML =
                            '<p class="text-sm text-gray-500">Tidak ada gambar.</p>';
                    } else {
                        images.forEach(img => {
                            const el = document.createElement('img');
                            el.src = img.image_url;
                            el.className =
                                'w-full aspect-square object-cover rounded border';
                            previewImages.appendChild(el);
                        });
                    }

                    // 🌟 MEMBUKA MODAL PREVIEW DENGAN VANILLA JS 🌟
                    openPreviewModal();
                });
            });

            // ===============================================
            // 3. LOGIKA TOMBOL EDIT (.edit-button)
            //    (Hanya isi data, Flowbite yang akan membuka modal)
            // ===============================================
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

                    // Mengisi form (Logika yang Anda berikan)
                    updateForm.action = `/book-admin/${data.id}`;
                    updateForm.querySelector('[name="judul"]').value = data.judul;
                    updateForm.querySelector('[name="author"]').value = data.author;
                    updateForm.querySelector('[name="publisher"]').value = data.publisher;
                    updateForm.querySelector('[name="file_url"]').value = data.file_url;

                    const categorySelect = updateForm.querySelector('[name="category_id"]');
                    if (data.category_id) {
                        categorySelect.value = data.category_id;
                    } else {
                        categorySelect.value = ""; // default kosong jika null
                    }

                    // Menampilkan gambar Edit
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
                            </label>`;
                            imageWrapper.appendChild(div);
                        });
                    }

                    // 🛑 JANGAN PANGGIL openModal/modal.show() DI SINI 🛑
                    // Flowbite akan membuka modal Edit secara otomatis karena atribut data-modal-toggle.
                });
            });

        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const previewModalElement = document.getElementById('PreviewModal');
            const closeButton = document.getElementById('close-preview-modal');

            // Elemen Preview
            const previewButtons = document.querySelectorAll('.btn-preview');
            const previewImages = document.getElementById('preview-images');
            const previewName = document.getElementById('preview-name');
            const previewAuthor = document.getElementById('preview-author');
            const previewPublisher = document.getElementById('preview-publisher');
            const previewFileUrl = document.getElementById('preview-file_url');

            // --- FUNGSI UTAMA UNTUK MEMBUKA MODAL ---
            const openModal = () => {
                previewModalElement.classList.remove('hidden-modal');
                previewModalElement.classList.add('active-modal'); // Atau cukup hapus 'hidden-modal'
            };

            // --- FUNGSI UTAMA UNTUK MENUTUP MODAL ---
            const closeModal = () => {
                previewModalElement.classList.add('hidden-modal');
                previewModalElement.classList.remove('active-modal');
            };


            // 1. EVENT LISTENER UNTUK MEMBUKA MODAL
            previewButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const data = button.dataset;

                    // 1. Parsing JSON gambar yang aman (tetap penting)
                    let images = [];
                    try {
                        images = data.images ? JSON.parse(data.images) : [];
                    } catch (e) {
                        console.error('Gagal parsing gambar Preview:', e);
                    }

                    // 2. Isi data teks ke elemen modal
                    previewName.textContent = data.judul || '-';
                    previewAuthor.textContent = data.author || '-';
                    previewPublisher.textContent = data.publisher || '-';
                    previewFileUrl.textContent = data.file_url || '-';

                    // 3. Tampilkan gambar
                    previewImages.innerHTML = '';
                    if (images.length === 0) {
                        previewImages.innerHTML =
                            '<p class="text-sm text-gray-500">Tidak ada gambar.</p>';
                    } else {
                        images.forEach(img => {
                            const el = document.createElement('img');
                            el.src = img.image_url;
                            el.className =
                                'w-full aspect-square object-cover rounded border';
                            previewImages.appendChild(el);
                        });
                    }

                    // 4. BUKA MODAL SECARA MANUAL
                    openModal();
                });
            });

            // 2. EVENT LISTENER UNTUK MENUTUP MODAL (Tombol X)
            closeButton.addEventListener('click', closeModal);

            // 3. EVENT LISTENER UNTUK MENUTUP MODAL (Tekan tombol ESC)
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !previewModalElement.classList.contains('hidden-modal')) {
                    closeModal();
                }
            });
        });
    </script>

</x-app-layout>
