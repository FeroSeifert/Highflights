<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HighFlights - Destinations</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kadwa:wght@400;700&display=swap');

        body {
            background-image: url('../img/parts/background.png');
        }
    </style>
</head>

<body class="kadwa bg-cover bg-center">
    <?php include 'includes/header.php'; ?>

    <main class="px-10 py-10">

        <?php include 'includes/searchbar.php'; ?>

        <section class="mt-10 flex justify-between items-start">

            <div class="flex gap-4">
                <button class="px-4 py-2 bg-white rounded-xl shadow">Price</button>
                <button class="px-4 py-2 bg-white rounded-xl shadow">Popularity</button>
                <button class="px-4 py-2 bg-white rounded-xl shadow">Reviews</button>
                <button class="px-4 py-2 bg-white rounded-xl shadow">Newest</button>
                <button class="px-4 py-2 bg-[#A3C7A7] text-white rounded-xl shadow">Filters</button>
            </div>

        </section>

        <section class="mt-10 space-y-8">

            <div class="bg-white rounded-3xl shadow p-6 flex gap-6 relative">

                <img src="img/plane.png" class="w-64 h-40 object-cover rounded-2xl" alt="Plane">

                <div class="flex flex-col justify-between w-full">
                    <div>
                        <h2 class="text-2xl font-bold">Marroco → Finland</h2>
                        <p class="text-gray-600 mt-1">Departure: 10:25 AM — June 27</p>
                        <p class="text-gray-600">Arrival: 12:45 PM — June 28</p>
                    </div>

                    <div class="flex justify-between items-center mt-4">
                        <div class="flex items-center gap-3">
                            <span class="text-gray-700">1 Stop</span>
                            <span class="text-gray-700">•</span>
                            <span class="text-gray-700">12h 20m</span>
                        </div>

                        <div class="flex items-center gap-4">

                            <p class="text-2xl font-bold">$634</p>

                            <button class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 text-gray-600 hover:text-red-500 transition">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733C11.285 4.876 9.623 3.75 7.688 3.75 5.099 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                            </button>

                            <button class="px-4 py-2 bg-[#A3C7A7] text-white rounded-xl">
                                View details
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow p-6 flex gap-6 relative">

                <img src="img/plane.png" class="w-64 h-40 object-cover rounded-2xl" alt="Plane">

                <div class="flex flex-col justify-between w-full">
                    <div>
                        <h2 class="text-2xl font-bold">Canada → Germany</h2>
                        <p class="text-gray-600 mt-1">Departure: 10:25 AM — June 27</p>
                        <p class="text-gray-600">Arrival: 12:45 PM — June 28</p>
                    </div>

                    <div class="flex justify-between items-center mt-4">
                        <div class="flex items-center gap-3">
                            <span class="text-gray-700">1 Stop</span>
                            <span class="text-gray-700">•</span>
                            <span class="text-gray-700">12h 20m</span>
                        </div>

                        <div class="flex items-center gap-4">

                            <p class="text-2xl font-bold">$634</p>

                            <button class="p-2 rounded-xl bg-gray-100 hover:bg-gray-200 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 text-gray-600 hover:text-red-500 transition">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733C11.285 4.876 9.623 3.75 7.688 3.75 5.099 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                            </button>

                            <button class="px-4 py-2 bg-[#A3C7A7] text-white rounded-xl">
                                View details
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </section>

    </main>
</body>

</html>