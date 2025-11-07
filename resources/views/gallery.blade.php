<x-layout-user>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4">

            <!-- Grid Gallery -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($photos as $photo)
                    <div class="overflow-hidden rounded-lg shadow hover:scale-105 transform transition duration-300 cursor-pointer">
                        <img src="{{ asset($photo->path) }}" alt="{{ $photo->caption }}" class="w-full h-48 object-cover" onclick="openLightbox('{{ asset($photo->path) }}', '{{ $photo->caption }}')">
                        <div class="p-2 text-center bg-gray-50">
                            <p class="text-sm font-medium text-gray-700">{{ $photo->caption }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $photos->links() }}
            </div>
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="hidden fixed inset-0 bg-black/70 items-center justify-center z-50">
        <span class="absolute top-5 right-5 text-white text-3xl cursor-pointer" onclick="closeLightbox()">&times;</span>
        <div class="text-center">
            <img id="lightbox-img" src="" class="max-h-[80vh] max-w-[80vw] rounded-lg shadow-lg mb-2">
            <p id="lightbox-caption" class="text-white text-lg"></p>
        </div>
    </div>

    <script>
        function openLightbox(src, caption) {
            const lightbox = document.getElementById('lightbox');
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox-caption').textContent = caption || '';
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
        }

        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.classList.remove('flex');
            lightbox.classList.add('hidden');
        }
    </script>
    <x-footer></x-footer>
</x-layout-user>
