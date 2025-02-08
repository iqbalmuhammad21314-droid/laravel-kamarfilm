<x-app-layout>
    @section('title', $person['name'] . ' - Actor Details')

    <div class="container mx-auto p-4 text-white bg-black">
        <h1 class="text-4xl font-semibold text-center mb-8">
            {{ $person['name'] }}
        </h1>

        <!-- Konten Aktor -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <img 
                    src="https://image.tmdb.org/t/p/w500{{ $person['profile_path'] }}" 
                    alt="{{ $person['name'] }}" 
                    class="rounded-lg shadow-lg w-full"
                >
            </div>
            <div class="col-span-2">
                <h2 class="text-2xl font-bold mb-4">Biography</h2>
                <p class="text-lg mb-6">{{ $person['biography'] ?: 'Biography not available.' }}</p>

                <ul class="text-lg space-y-2">
                    <li><strong>Known For:</strong> {{ $person['known_for_department'] }}</li>
                    <li><strong>Birthday:</strong> {{ $person['birthday'] ?? 'N/A' }}</li>
                    <li><strong>Place of Birth:</strong> {{ $person['place_of_birth'] ?? 'N/A' }}</li>
                    <li><strong>Popularity:</strong> {{ $person['popularity'] }}</li>
                </ul>
            </div>
        </div>

        <!-- Tombol Back di Pojok Kanan Bawah -->
        <div class="fixed bottom-4 right-4">
            <button 
                onclick="window.history.back()" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-40 rounded shadow-lg"
            >
                Back
            </button>
        </div>
    </div>
</x-app-layout>
