<x-app-layout>
    @section('title', 'Popular Movies')

    <div class="py-12">
        <div class="max-w-9xl mx-auto sm:px-6 lg:px-8 grid grid-cols-12 gap-6">
            
            <!-- Sidebar Filter & Sort -->
            <div class="col-span-15 md:col-span-3 bg-white dark:bg-gray-800 p-4 rounded-lg shadow-md">
                <h3 class="font-semibold text-white text-lg mb-4">Filter & Sort</h3>
                <!-- Form untuk Filtering & Sorting -->
                <form action="{{ route('movies.search') }}" method="GET" class="space-y-4">
                    <label class="block">
                        <span class="text-gray-700 dark:text-gray-200">Search:</span>
                        <input type="text" name="query" placeholder="Search movie..." class="mt-1 block w-full border rounded p-2 text-black">
                    </label>

                    <label class="block">
                        <span class="text-gray-700 dark:text-gray-200">Country:</span>
                        <select name="certification_country" class="mt-1 block w-full border rounded p-2 text-black">
                            <option value="">All Countries</option>
                            <option value="US">United States</option>
                            <option value="GB">United Kingdom</option>
                        </select>
                    </label>

                    <label class="block">
                        <span class="text-gray-700 dark:text-gray-200">Rating:</span>
                        <select name="certification" class="mt-1 block w-full border rounded p-2 text-black">
                            <option value="">All Ratings</option>
                            <option value="G">G</option>
                            <option value="PG">PG</option>
                            <option value="PG-13">PG-13</option>
                            <option value="R">R</option>
                        </select>
                    </label>

                    <label class="inline-flex items-center">
                        <input type="checkbox" name="include_adult" value="true" class="mr-2"> 
                        <span class="text-gray-700 dark:text-gray-200">Include Adult</span>
                    </label>

                    <label class="block">
                        <span class="text-gray-700 dark:text-gray-200">Sort By:</span>
                        <select name="sort_by" class="mt-1 block w-full border rounded p-2 text-black">
                            <option value="popularity.desc">Popularity</option>
                            <option value="vote_average.desc">Rating</option>
                            <option value="release_date.desc">Release Date</option>
                        </select>
                    </label>

                    <button type="submit" class="w-full bg-blue-500 text-white px-4 py-2 rounded">Apply Filters</button>
                </form>
            </div>

            <!-- Konten Film -->
            <div class="col-span-12 md:col-span-9 ">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        
                        <!-- Carousel Film Trending -->
                        <div class="relative">
                        <div class="flex items-end gap-1">
                             <div class="w-3 h-2 bg-red-600 rounded-full"></div> <!-- Aktif -->
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
    </div>
                            <h3 class="text-lg font-semibold mb-4">Trending Movies</h3>
                            <div class="overflow-x-auto flex space-x-5 scrollbar-hide snap-x snap-mandatory">
                                @if(isset($topRatedMovies) && count($topRatedMovies) > 0) 
                                    @foreach ($topRatedMovies as $movie)
                                        <div class="min-w-[200px] bg-gray-700 text-white rounded-lg shadow-md overflow-hidden snap-start">
                                            <img src="https://image.tmdb.org/t/p/w200/{{ $movie['poster_path'] ?? '' }}" 
                                                alt="{{ $movie['title'] ?? 'No Title' }}" class="w-full h-64 object-cover">
                                            <div class="p-4">
                                                <h4 class="font-bold text-md truncate">{{ $movie['title'] ?? 'Unknown Title' }}</h4>
                                                <p class="text-sm text-gray-300">Release: {{ $movie['release_date'] ?? 'Unknown' }}</p>
                                                <p class="text-sm text-yellow-400">Rating: {{ $movie['vote_average'] ?? 'N/A' }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-red-500">No trending movies available at the moment.</p>
                                @endif
                            </div>
                            
                        </div>
                    </div>
                </div>
                
                
            </div>
            <div class="col-span-12 items-center">

                <div class="bg-blue-400 rounded-lg  dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-full px-12  ">
                <div class="font-semibold text-xl p-5">
                    Our Genres
                </div>
                <div class="flex gap-1">
                             <div class="w-3 h-2 bg-red-600 rounded-full "></div> <!-- Aktif -->
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
    </div>
                    
                <div class="flex space-x-6 overflow-x-auto scrollbar-hide">
            @foreach(['Action', 'Adventure', 'Comedy', 'Drama'] as $genre)
                <div class="w-64 bg-transparent p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-2">{{ $genre }}</h3>
                    <div class="space-y-2">
                        <div class="relative w-full h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="absolute top-2 left-2 bg-red-600 text-white text-xs px-2 py-1 rounded">Top 10 In</span>
                            <p class="text-gray-400">Movie 1</p>
                        </div>
                        <div class="relative w-full h-32 bg-gray-300 rounded-lg flex items-center justify-center">
                            <p class="text-gray-400">Movie 2</p>
                        </div>
                    </div>
                </div>
            @endforeach
                            
                        </div>
            </div>

        </div>
        <div class="col-span-12 items-center">

                <div class="bg-blue-400 rounded-lg  dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-full px-12  ">
                <div class="font-semibold text-xl p-5">
                    Popular Top 10 In Genres
                </div>
                <div class="flex gap-1">
                             <div class="w-3 h-2 bg-red-600 rounded-full "></div> <!-- Aktif -->
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
    </div>
                    
                <div class="flex space-x-6 overflow-x-auto scrollbar-hide">
            @foreach(['Action', 'Adventure', 'Comedy', 'Drama', 'semi',] as $genre)
                <div class="w-64 bg-transparent p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-2">{{ $genre }}</h3>
                    <div class="space-y-2">
                        <div class="relative w-full h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="absolute top-2 left-2 bg-red-600 text-white text-xs px-2 py-1 rounded">Top 10 In</span>
                            <p class="text-gray-400">Movie 1</p>
                        </div>
                        <div class="relative w-full h-32 bg-gray-300 rounded-lg flex items-center justify-center">
                            <p class="text-gray-400">Movie 2</p>
                        </div>
                        
                    </div>
                </div>
            @endforeach
                            
                        </div>
            </div>
        </div>
        <div class="col-span-12 items-center">

                <div class="bg-blue-400 rounded-lg  dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-full px-12  ">
                <div class="font-semibold text-xl p-5">
                    New Realeases
                </div>
                <div class="flex gap-1">
                             <div class="w-3 h-2 bg-red-600 rounded-full "></div> <!-- Aktif -->
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
    </div>
                    
                <div class="flex space-x-6 overflow-x-auto scrollbar-hide">
            @foreach(['Action', 'Adventure', 'Comedy', 'Drama', 'semi',] as $genre)
                <div class="w-64 bg-transparent p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-2">{{ $genre }}</h3>
                    <div class="space-y-2">
                        <div class="relative w-full h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="absolute top-2 left-2 bg-red-600 text-white text-xs px-2 py-1 rounded">Top 10 In</span>
                            <p class="text-gray-400">Movie 1</p>
                        </div>
                        <div class="relative w-full h-32 bg-gray-300 rounded-lg flex items-center justify-center">
                            <p class="text-gray-400">Movie 2</p>
                        </div>
                        
                    </div>
                </div>
            @endforeach          
                        </div>
            </div>
            </div>
        <div class="col-span-12 items-center">

                <div class="bg-blue-400 rounded-lg  dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-full px-12  ">
                <div class="font-semibold text-xl p-5">
                    Trending Now
                </div>
                <div class="flex gap-1">
                             <div class="w-3 h-2 bg-red-600 rounded-full "></div> <!-- Aktif -->
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
    </div>
                    
                <div class="flex space-x-6 overflow-x-auto scrollbar-hide">
            @foreach(['Action', 'Adventure', 'Comedy', 'Drama', 'semi',] as $genre)
                <div class="w-64 bg-transparent p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-2">{{ $genre }}</h3>
                    <div class="space-y-2">
                        <div class="relative w-full h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="absolute top-2 left-2 bg-red-600 text-white text-xs px-2 py-1 rounded">Top 10 In</span>
                            <p class="text-gray-400">Movie 1</p>
                        </div>
                        <div class="relative w-full h-32 bg-gray-300 rounded-lg flex items-center justify-center">
                            <p class="text-gray-400">Movie 2</p>
                        </div>  
                    </div>
                </div>
            @endforeach
                            
                        </div>
            </div>
        </div>
        <div class="col-span-12 items-center">

                <div class="bg-blue-400 rounded-lg  dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-full px-12  ">
                <div class="font-semibold text-xl p-5">
                    Must - Watch Movies
                </div>
                <div class="flex gap-1">
                             <div class="w-3 h-2 bg-red-600 rounded-full "></div> <!-- Aktif -->
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
    </div>
                    
                <div class="flex space-x-6 overflow-x-auto scrollbar-hide">
            @foreach(['Action', 'Adventure', 'Comedy', 'Drama', 'semi',] as $genre)
                <div class="w-64 bg-transparent p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-2">{{ $genre }}</h3>
                    <div class="space-y-2">
                        <div class="relative w-full h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="absolute top-2 left-2 bg-red-600 text-white text-xs px-2 py-1 rounded">Top 10 In</span>
                            <p class="text-gray-400">Movie 1</p>
                        </div>
                        <div class="relative w-full h-32 bg-gray-300 rounded-lg flex items-center justify-center">
                            <p class="text-gray-400">Movie 2</p>
                        </div>
                        
                    </div>
                </div>
            @endforeach          
                        </div>
            </div>
        </div>
        <div class="col-span-12 items-center">

                <div class="bg-blue-400 rounded-lg  dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-full px-12  ">
                <div class="font-semibold text-xl p-5">
                    Must Watch Show 
                </div>
                <div class="flex gap-1">
                             <div class="w-3 h-2 bg-red-600 rounded-full "></div> <!-- Aktif -->
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
                            <div class="w-3 h-2 bg-gray-700 rounded-full"></div>
                            </div>     
                <div class="flex space-x-6 overflow-x-auto scrollbar-hide">
            @foreach(['Action', 'Adventure', 'Comedy', 'Drama', 'semi',] as $genre)
                <div class="w-64 bg-transparent p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-2">{{ $genre }}</h3>
                    <div class="space-y-2">
                        <div class="relative w-full h-32 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="absolute top-2 left-2 bg-red-600 text-white text-xs px-2 py-1 rounded">Top 10 In</span>
                            <p class="text-gray-400">Movie 1</p>
                        </div>
                        <div class="relative w-full h-32 bg-gray-300 rounded-lg flex items-center justify-center">
                            <p class="text-gray-400">Movie 2</p>
                        </div> 
                    </div>
                </div>
            @endforeach                
                </div>
            </div>   
        </div>
        </div>

    </div>

</x-app-layout>
