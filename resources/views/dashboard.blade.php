<x-app-layout>
    <div class="relative w-full h-[500px] bg-black">
        <div class="absolute inset-0">
            <img src="https://image.tmdb.org/t/p/original{{ $movies['results'][0]['backdrop_path'] ?? '' }}" 
                alt="Featured Movie" class="w-full h-full object-cover opacity-50">
        </div>
        <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-6">
            <h1 class="text-5xl font-bold text-white drop-shadow-lg">The Best Streaming Experience</h1>
            <p class="text-lg text-gray-300 max-w-2xl mt-4">
                Discover the latest blockbuster movies, classic favorites, and exclusive shows on demand.
            </p>
            <a href="{{ url('/popular') }}" 
                class="mt-6 px-6 py-3 bg-red-600 text-white text-lg font-semibold rounded-lg shadow-lg hover:bg-red-700 transition duration-200">
                Start Watching Now
            </a>
        </div>
    </div>

    <div class="py-12 px-4 sm:px-6 lg:px-8 bg-black">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-4xl font-semibold text-center mb-8 text-white">Popular Movies</h1>
            
            @if (!empty($movies['results']))
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($movies['results'] as $movie)
                        <a href="{{ route('movies.detail', $movie['id']) }}" class="block bg-gray-900 rounded-lg shadow-md overflow-hidden transform hover:scale-105 transition duration-300">
                            <img class="w-full h-80 object-cover" src="https://image.tmdb.org/t/p/w500{{ $movie['poster_path'] }}" alt="{{ $movie['title'] }}">
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-white">{{ $movie['title'] }}</h3>
                                <p class="text-sm text-gray-400"><strong>Overview:</strong> {{ Str::limit($movie['overview'], 100, '...') }}</p>
                                <p class="text-sm text-gray-400"><strong>Release Date:</strong> {{ $movie['release_date'] }}</p>
                                <p class="text-sm text-gray-400"><strong>Rating:</strong> {{ $movie['vote_average'] }}/10</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-red-600 text-center">No movies found.</p>
            @endif

            <!-- Pagination Section -->
            @if (isset($movies['page']) && isset($movies['total_pages']))
                <div class="flex justify-center items-center mt-8 text-white">
                    <p class="text-lg mr-4">Page {{ $movies['page'] }} of {{ $movies['total_pages'] }}</p>
                    @if ($movies['page'] < $movies['total_pages'])
                        <a href="{{ url('/dashboard?page=' . ($movies['page'] + 1)) }}" 
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                            Next Page
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
