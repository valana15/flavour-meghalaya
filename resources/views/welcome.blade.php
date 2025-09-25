<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flowbite + Tailwind Test</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">

    <!-- Button -->
    <button data-modal-target="defaultModal" data-modal-toggle="defaultModal"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg">
        Open modal
    </button>

    <!-- Modal -->
    <div id="defaultModal" tabindex="-1" aria-hidden="true"
        class="hidden fixed top-0 right-0 left-0 z-50 w-full p-4 overflow-x-hidden overflow-y-auto
               md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-2xl max-h-full">
            <div class="bg-white rounded-lg shadow">
                <div class="p-6">
                    <h3 class="text-xl font-bold">Hello from Flowbite!</h3>
                    <p class="mt-2 text-gray-600">If you can see this, Tailwind and Flowbite are working ✅</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
