<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="referrer" content="origin" />
    <script type="text/javascript"
		src="https://app.stg.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')
    <script src="https://unpkg.com/flowbite@latest/dist/flowbite.min.js"></script>
    <link rel="icon" type="image/png" href="/images/kubah.png">
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">
    <title>Masjid Al-Huda</title>
</head>
<body class="h-full bg-white">
<div id="preloader" class="fixed inset-0 bg-white flex items-center justify-center z-50">
    <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-nu-green"></div>
</div>
<div class="min-h-full">
  
    <x-navbar-user></x-navbar-user>
    <x-breadcrumb></x-breadcrumb>
  <main>
    <div class="mx-auto w-full">
      {{ $slot }}
    </div>
  </main>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 z-50 flex justify-center items-center bg-black/50 opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full text-center transform scale-95 transition-transform duration-300">
        <!-- Close Button -->
        <button id="closeSuccessModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700">&times;</button>

        <!-- Icon -->
        <div class="w-12 h-12 rounded-full bg-green-100 p-2 flex items-center justify-center mx-auto mb-3.5">
            <svg class="w-8 h-8 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
            </svg>
        </div>

        <!-- Dynamic Text -->
        <p id="successModalText" class="mb-4 text-lg font-semibold text-gray-900"></p>

        <!-- Continue Button -->
        <button id="successModalContinue" class="py-2 px-4 text-white rounded-lg bg-green-600 hover:bg-green-700 focus:outline-none">
            Continue
        </button>
    </div>
</div>
<script>document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('successModal');
    const modalText = document.getElementById('successModalText');
    const closeBtn = document.getElementById('closeSuccessModal');
    const continueBtn = document.getElementById('successModalContinue');

    const successMessage = "{{ session('success') ?? '' }}";

    const openModal = () => {
        modalText.textContent = successMessage;
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100');
        modal.querySelector('div').classList.remove('scale-95');
        modal.querySelector('div').classList.add('scale-100');
    };

    const closeModal = () => {
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0', 'pointer-events-none');
        modal.querySelector('div').classList.remove('scale-100');
        modal.querySelector('div').classList.add('scale-95');
    };

    if (successMessage.trim() !== '') openModal();

    closeBtn.addEventListener('click', closeModal);
    continueBtn.addEventListener('click', closeModal);
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const preloader = document.getElementById('preloader');
        preloader.style.opacity = '0';
        preloader.style.transition = 'opacity 0.5s ease';
        setTimeout(() => {
            preloader.style.display = 'none';
        }, 1000);
    });
</script>


<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</body>
</html>