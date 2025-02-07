<x-app-layout>
    @section('title', $movie['title'])

    <!-- Alpine.js untuk modal trailer -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Background Banner -->
    <div class="relative w-full h-[500px] bg-black">
        <div class="absolute inset-0">
            <img src="https://image.tmdb.org/t/p/original{{ $movie['backdrop_path'] ?? '' }}" 
                alt="{{ $movie['title'] }}" 
                class="w-full h-full object-cover opacity-60">
        </div>
    </div>

    <div class="bg-black text-white min-h-screen">
        <div class="container mx-auto max-w-7xl p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Poster & Basic Info -->
                <div class="md:col-span-1" x-data="{ showTrailer: false }">
                    <img src="https://image.tmdb.org/t/p/w500/{{ $movie['poster_path'] }}" 
                        alt="{{ $movie['title'] }}" 
                        class="w-full h-auto object-cover rounded-lg shadow-lg">
                    
                    <!-- Button Play Now -->
                    <button @click="showTrailer = true" 
                        class="mt-4 w-full bg-red-600 py-2 rounded text-white font-semibold">
                        ▶ Play Now
                    </button>

                    <!-- Modal Trailer -->
                    <div x-show="showTrailer" 
                        x-data="{ trailerSrc: 'https://www.youtube.com/embed/{{ $trailerKey }}' }"
                        class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center p-4 z-50" 
                        x-cloak>
                                    
                        <div class="bg-gray-900 p-6 rounded-lg shadow-lg max-w-2xl w-full relative">
                            <!-- Tombol Close -->
                            <button @click="showTrailer = false; trailerSrc = ''" 
                                class="absolute top-2 right-2 text-white text-2xl">
                                &times;
                            </button>
                        
                            <!-- Iframe Trailer -->
                            @if (!empty($trailerKey))
                                <iframe class="w-full h-64 md:h-96 rounded-lg" 
                                    x-bind:src="trailerSrc"
                                    frameborder="0" allowfullscreen>
                                </iframe>
                            @else
                                <p class="text-center text-white">Trailer tidak tersedia.</p>
                            @endif
                        </div>
                    </div>

                </div>
                
                <!-- Movie Details -->
                <div class="md:col-span-2">
                    <h1 class="text-4xl font-bold">{{ $movie['title'] }}</h1>
                    <p class="mt-4 text-lg">{{ $movie['overview'] }}</p>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h2 class="text-xl font-semibold">Release Date</h2>
                            <p class="mt-2">{{ $movie['release_date'] }}</p>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold">Ratings</h2>
                            <p class="mt-2">IMDb: {{ number_format($movie['vote_average'], 1) }} / 10</p>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold">Genres</h2>
                            <p class="mt-2">
                                @if(is_array($movie['genres']) && count($movie['genres']) > 0)
                                    {{ implode(', ', array_column($movie['genres'], 'name')) }}
                                @else
                                    Tidak ada genre yang tersedia.
                                @endif
                            </p>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold">Available Languages</h2>
                            <p class="mt-2">English, Hindi, Tamil, Telugu, Kannada</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cast Section -->
            <div class="mt-8">
                <h2 class="text-2xl font-semibold">Cast</h2>
                
                <div class="relative mt-4">
                    <div id="castCarousel" class="flex gap-4 overflow-x-auto scrollbar-hide p-2">
                        @foreach ($cast as $actor)
                            <div class="flex flex-col items-center min-w-[100px]">
                                <div class="w-20 h-20 bg-gray-800 rounded-full overflow-hidden">
                                    <img src="https://image.tmdb.org/t/p/w200/{{ $actor['profile_path'] ?? 'default.jpg' }}" 
                                        alt="{{ $actor['name'] }}" class="w-full h-full object-cover">
                                </div>
                                <p class="mt-2 text-sm text-center w-20 truncate">{{ $actor['name'] }}</p>
                            </div>
                        @endforeach
                    </div>
                    
                    @if (count($cast) > 10)
                        <button id="prevBtn" class="absolute left-0 top-1/2 transform -translate-y-1/2 bg-gray-900 text-white p-2 rounded-full">&#9664;</button>
                        <button id="nextBtn" class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-gray-900 text-white p-2 rounded-full">&#9654;</button>
                    @endif
                </div>
            </div>
            
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const castCarousel = document.getElementById("castCarousel");
                    const prevBtn = document.getElementById("prevBtn");
                    const nextBtn = document.getElementById("nextBtn");
            
                    if (castCarousel && prevBtn && nextBtn) {
                        prevBtn.addEventListener("click", function () {
                            castCarousel.scrollBy({ left: -200, behavior: "smooth" });
                        });
                        nextBtn.addEventListener("click", function () {
                            castCarousel.scrollBy({ left: 200, behavior: "smooth" });
                        });
                    }
                });
            </script>

            <!-- Reviews Section -->
            {{-- <div class="mt-8">
                <h2 class="text-2xl font-semibold">Reviews</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    @foreach ($reviews as $review)
                        <div class="p-4 bg-gray-900 rounded-lg shadow-md">
                            <h3 class="font-semibold">{{ $review['name'] }}</h3>
                            <p class="text-sm text-gray-400">From {{ $review['location'] }}</p>
                            <p class="mt-2">{{ $review['content'] }}</p>
                            <p class="mt-2 text-yellow-400">{{ str_repeat('★', $review['rating']) }}</p>
                        </div>
                    @endforeach
                </div>
            </div> --}}
        </div>
    </div>
</x-app-layout>
