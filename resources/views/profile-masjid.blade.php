<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profil Masjid') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-md sm:rounded-lg p-6">

                @forelse ($masjid as $data)
                    <div
                        class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-start md:space-x-3 flex-shrink-0 lg:mb-5">
                        <button
                            class="edit-button py-2 px-3 flex items-center text-sm font-medium text-center text-white bg-primary-700 rounded-lg hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800"
                            data-id="{{ $data->id }}" data-nama_masjid="{{ $data->nama_masjid }}"
                            data-alamat="{{ $data->alamat }}" data-visi="{{ $data->visi }}"
                            data-misi="{{ $data->misi }}" data-deskripsi="{{ $data->deskripsi }}"
                            data-no_hp="{{ $data->no_hp }}" data-email="{{ $data->email }}"
                            data-latitude="{{ $data->latitude }}" data-longitude="{{ $data->longitude }}"
                            data-modal-target="UpdateModal" data-modal-toggle="UpdateModal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 -ml-0.5" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path
                                    d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                <path fill-rule="evenodd"
                                    d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                                    clip-rule="evenodd" />
                            </svg>
                            Edit Profile Masjid
                        </button>
                    </div>
                    <div class="divide-y divide-gray-200 dark:divide-gray-700 space-y-2">
                        @php
                            $fields = [
                                'Nama Masjid' => $data->nama_masjid,
                                'Alamat' => $data->alamat,
                                'Visi' => $data->visi,
                                'Misi' => $data->misi,
                                'Deskripsi' => $data->deskripsi,
                                'No. HP' => $data->no_hp,
                                'Email' => $data->email,
                                'Koordinat' => $data->latitude . ', ' . $data->longitude,
                            ];
                        @endphp

                        @foreach ($fields as $label => $value)
                            <div class="flex items-center justify-between py-2">
                                <div class="flex w-full">
                                    <div
                                        class="w-1/3 bg-gray-50 dark:bg-gray-700 px-4 py-3 font-semibold text-gray-700 dark:text-gray-300">
                                        {{ $label }}
                                    </div>
                                    <div class="w-2/3 px-4 py-3 text-gray-600 dark:text-gray-200">
                                        {{ $value }}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if ($data->foto)
                            <div class="flex items-center justify-between py-2">
                                <div class="flex w-full">
                                    <div
                                        class="w-1/3 bg-gray-50 dark:bg-gray-700 px-4 py-3 font-semibold text-gray-700 dark:text-gray-300">
                                        Foto
                                    </div>
                                    <div class="w-2/3 px-4 py-3">
                                        <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto Masjid"
                                            class="rounded-lg w-48 h-48 object-cover">
                                    </div>
                                </div>

                                {{-- Dropdown untuk foto --}}
                                <div class="relative pr-4">
                                    <button id="dropdownButtonFoto{{ $data->id }}"
                                        data-dropdown-toggle="dropdownMenuFoto{{ $data->id }}"
                                        class="inline-flex items-center p-2 text-sm font-medium text-gray-600 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white focus:outline-none"
                                        type="button">
                                        <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM18 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </button>

                                    <div id="dropdownMenuFoto{{ $data->id }}"
                                        class="hidden z-10 w-44 bg-white rounded divide-y divide-gray-100 shadow dark:bg-gray-700 dark:divide-gray-600">
                                        <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
                                            <li>
                                                <a href="{{ route('profile-masjid-admin.show', $data->id) }}"
                                                    class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Show</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('profile-masjid-admin.edit', $data->id) }}"
                                                    class="block py-2 px-4 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Edit</a>
                                            </li>
                                        </ul>
                                        <div class="py-1">
                                            <form action="{{ route('profile-masjid-admin.destroy', $data->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-full text-left py-2 px-4 text-sm text-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-200 dark:hover:text-white">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-600 dark:text-gray-300">Belum ada data profil masjid.</p>
                @endforelse
            </div>
        </div>
    </div>
    <!-- Modal Update Profile Masjid -->
    <div id="UpdateModal" tabindex="-1" aria-hidden="true"
        class="backdrop-blur-md hidden  overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">

        <div class="relative p-4 w-full max-w-2xl max-h-[90vh] ">
            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                <div
                    class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Update Profile Masjid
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
                        <div>
                            <label for="nama_masjid"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Masjid</label>
                            <input type="text" name="nama_masjid" id="nama_masjid" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="alamat"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Alamat</label>
                            <textarea name="alamat" id="alamat" rows="4"
                                class="block w-full text-sm p-2.5 text-gray-900 bg-gray-50 rounded-lg border border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="visi"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Visi</label>
                            <textarea name="visi" id="visi" rows="4"
                                class="block w-full text-sm p-2.5 text-gray-900 bg-gray-50 rounded-lg border border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="misi"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Misi</label>
                            <textarea name="misi" id="misi" rows="4"
                                class="block w-full text-sm p-2.5 text-gray-900 bg-gray-50 rounded-lg border border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="deskripsi"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" rows="4"
                                class="block w-full text-sm p-2.5 text-gray-900 bg-gray-50 rounded-lg border border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                        </div>
                        <div>
                            <label for="no_hp"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">No.Hp</label>
                            <input type="text" name="no_hp" id="no_hp" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label for="email"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
                            <input type="text" name="email" id="email" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label for="latitude"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Latitude</label>
                            <input type="text" name="latitude" id="latitude" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label for="longitude"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Longitude</label>
                            <input type="text" name="longitude" id="longitude" required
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
                            Update Profil Masjid
                        </button>
                </form>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const updateForm = document.getElementById('updateForm');
            const imageWrapper = document.getElementById('existing-images');

            document.querySelectorAll('.edit-button').forEach(button => {
                button.addEventListener('click', () => {
                    const id = button.dataset.id;
                    const nama_masjid = button.dataset.nama_masjid;
                    const alamat = button.dataset.alamat;
                    const visi = button.dataset.visi;
                    const misi = button.dataset.misi;
                    const deskripsi = button.dataset.deskripsi;
                    const no_hp = button.dataset.no_hp;
                    const email = button.dataset.email;
                    const latitude = button.dataset.latitude;
                    const longitude = button.dataset.longitude;

                    let images = [];
                    try {
                        if (button.dataset.images) {
                            images = JSON.parse(button.dataset.images);
                        }
                    } catch (e) {
                        console.error("Gagal decode gambar:", e);
                    }

                    // Isi form
                    updateForm.action = `/profile-masjid-admin/${id}`;
                    updateForm.querySelector('[name="nama_masjid"]').value = nama_masjid;
                    updateForm.querySelector('[name="alamat"]').value = alamat;
                    updateForm.querySelector('[name="visi"]').value = visi;
                    updateForm.querySelector('[name="misi"]').value = misi;
                    updateForm.querySelector('[name="deskripsi"]').value = deskripsi;
                    updateForm.querySelector('[name="no_hp"]').value = no_hp;
                    updateForm.querySelector('[name="email"]').value = email;
                    updateForm.querySelector('[name="latitude"]').value = latitude;
                    updateForm.querySelector('[name="longitude"]').value = longitude;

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
</x-app-layout>
