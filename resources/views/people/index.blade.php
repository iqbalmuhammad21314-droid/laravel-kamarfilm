<x-app-layout>
    @section('title', 'Popular People')

    <div class="container mx-auto p-4 text-white bg-black">
        <h1 class="text-4xl font-semibold text-center mb-8">Popular People</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach ($people['results'] as $person)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <img class="w-full object-cover" src="https://image.tmdb.org/t/p/w500{{ $person['profile_path'] }}" alt="{{ $person['name'] }}">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-red-500">{{ $person['name'] }}</h3>
                        <p class="text-sm text-gray-600">Known for: {{ $person['known_for_department'] }}</p>
                        <a href="{{ route('people.details', $person['id']) }}" class="text-blue-500 hover:underline">View Details</a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center items-center mt-8">
            <p class="text-lg mr-4">Page {{ $people['page'] }} of {{ $people['total_pages'] }}</p>

            @if ($people['page'] > 1)
                <a href="{{ route('people', ['page' => $people['page'] - 1]) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">Previous</a>
            @endif

            @if ($people['page'] < $people['total_pages'])
                <a href="{{ route('people', ['page' => $people['page'] + 1]) }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">Next</a>
            @endif
        </div>
    </div>
</x-app-layout>
