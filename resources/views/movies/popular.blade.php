<x-app-layout>
    @section('title', 'Popular Movies')

    <div class="py-12 bg-black text-white">
        {{-- -----------Trending movies------------- --}}
        <div class="max-w-7xl mx-auto px-6 lg:px-8 pt-12">
            <h2 class="text-3xl font-bold mb-6">Trending Now</h2>
            <div x-data="{ scrollAmount: 300 }" class="relative">
                <div class="flex space-x-6 overflow-x-auto scrollbar-hide snap-x snap-mandatory" x-ref="scrollContainer">
                    @foreach($trendingMovies as $movie)
                        <a href="{{ route('movies.detail', $movie['id']) }}" class="w-52 bg-gray-900 rounded-lg p-4 shadow-md snap-start flex-shrink-0 block">
                            <div class="relative w-full h-72 bg-gray-700 rounded-lg overflow-hidden">
                                <img src="https://image.tmdb.org/t/p/w300/{{ $movie['poster_path'] ?? '' }}" 
                                    alt="{{ $movie['title'] ?? 'Unknown Title' }}" class="w-full h-full object-cover object-center">
                                <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 p-2 text-sm text-white">
                                    <p class="truncate">{{ $movie['title'] ?? 'Unknown Title' }}</p>
                                </div>
                            </div>
                            <div class="mt-3 text-sm text-gray-300">
                                <div class="flex items-center justify-between">
                                    <span>{{ $movie['runtime'] ?? 'N/A' }} min</span>
                                    <span><i class="fas fa-eye"></i> {{ $movie['popularity'] ?? '0' }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                <!-- Navigation Controls -->
                <div class="absolute top-1/2 transform -translate-y-1/2 w-full flex justify-between px-4">
                    <button @click="$refs.scrollContainer.scrollBy({ left: -scrollAmount, behavior: 'smooth' })"
                            class="bg-gray-800 p-2 rounded-full shadow-md text-white">&larr;</button>
                    <button @click="$refs.scrollContainer.scrollBy({ left: scrollAmount, behavior: 'smooth' })"
                                    class="bg-gray-800 p-2 rounded-full shadow-md text-white">&rarr;</button>
                </div>
            </div>
        </div>
        
        {{-- -----OUR GENRE BOSS------- --}}
        <div class="max-w-7xl mx-auto px-6 lg:px-8 pt-12">
            <h2 class="text-3xl font-bold mb-6">Our Genres</h2>
            <div x-data="{ scrollAmount: 300 }" class="relative">
                <div class="flex space-x-6 overflow-x-auto scrollbar-hide snap-x snap-mandatory" x-ref="scrollContainer">
                    @foreach($moviesByGenre as $genre => $movies)
                        <div class="w-64 min-w-[16rem] bg-gray-900 rounded-lg p-4 shadow-md snap-start">
                            <div class="grid grid-cols-2 gap-2 mb-3">
                                @foreach($movies as $index => $movie)
                                    @if($index < 4)
                                        <div class="relative w-full h-40 bg-gray-700 rounded-lg overflow-hidden">
                                            <img src="https://image.tmdb.org/t/p/w200/{{ $movie['poster_path'] ?? '' }}" 
                                                alt="{{ $movie['title'] ?? 'Unknown Title' }}" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-semibold">{{ $genre }}</h3>
                                <a href="#" class="text-red-500">&rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- Navigation Controls -->
                <div class="absolute top-1/2 transform -translate-y-1/2 w-full flex justify-between px-4">
                    <button @click="$refs.scrollContainer.scrollBy({ left: -scrollAmount, behavior: 'smooth' })"
                            class="bg-gray-800 p-2 rounded-full shadow-md text-white">&larr;</button>
                    <button @click="$refs.scrollContainer.scrollBy({ left: scrollAmount, behavior: 'smooth' })"
                            class="bg-gray-800 p-2 rounded-full shadow-md text-white">&rarr;</button>
                </div>
            </div>
        </div>
        
        {{-- -----------Must-Watch Movies------------- --}}
        <div class="max-w-7xl mx-auto px-6 lg:px-8 pt-12">
            <h2 class="text-3xl font-bold mb-6">Must-Watch Movies</h2>
            <div x-data="{ scrollAmount: 300 }" class="relative">
                <div class="flex space-x-6 overflow-x-auto scrollbar-hide snap-x snap-mandatory" x-ref="scrollContainer">
                    @foreach($mustWatchMovies as $movie)
                        <a href="{{ route('movies.detail', $movie['id']) }}" class="w-52 bg-gray-900 rounded-lg p-4 shadow-md snap-start flex-shrink-0 block">
                            <div class="relative w-full h-72 bg-gray-700 rounded-lg overflow-hidden">
                                <img src="https://image.tmdb.org/t/p/w300/{{ $movie['poster_path'] ?? '' }}" 
                                    alt="{{ $movie['title'] ?? 'Unknown Title' }}" class="w-full h-full object-cover object-center">
                                <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 p-2 text-sm text-white">
                                    <p class="truncate">{{ $movie['title'] ?? 'Unknown Title' }}</p>
                                </div>
                            </div>
                            <div class="mt-3 text-sm text-gray-300">
                                <div class="flex items-center justify-between">
                                    <span>{{ $movie['runtime'] ?? 'N/A' }} min</span>
                                    <span><i class="fas fa-star text-yellow-500"></i> {{ number_format($movie['vote_average'], 1) }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                <!-- Navigation Controls -->
                <div class="absolute top-1/2 transform -translate-y-1/2 w-full flex justify-between px-4">
                    <button @click="$refs.scrollContainer.scrollBy({ left: -scrollAmount, behavior: 'smooth' })"
                            class="bg-gray-800 p-2 rounded-full shadow-md text-white">&larr;</button>
                    <button @click="$refs.scrollContainer.scrollBy({ left: scrollAmount, behavior: 'smooth' })"
                            class="bg-gray-800 p-2 rounded-full shadow-md text-white">&rarr;</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
