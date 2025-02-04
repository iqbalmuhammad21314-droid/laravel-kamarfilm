<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-4xl font-semibold text-center mb-8 text-white">Popular Movies</h1>
            
            @if (!empty($movies['results']))
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($movies['results'] as $movie)
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                            <img class="w-full h-80 object-cover" src="https://image.tmdb.org/t/p/w500{{ $movie['poster_path'] }}" alt="{{ $movie['title'] }}">
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-red-500">{{ $movie['title'] }}</h3>
                                <p class="text-sm text-gray-600"><strong>Overview:</strong> {{ Str::limit($movie['overview'], 100, '...') }}</p>
                                <p class="text-sm text-gray-600"><strong>Release Date:</strong> {{ $movie['release_date'] }}</p>
                                <p class="text-sm text-gray-600"><strong>Rating:</strong> {{ $movie['vote_average'] }}/10</p>
                            </div>
                        </div>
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
