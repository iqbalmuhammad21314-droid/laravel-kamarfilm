<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PeopleService
{
    protected $apiKey;
    protected $accessToken;

    public function __construct()
    {
        $this->accessToken = env('TMDB_ACCESS_TOKEN'); // Ambil Access Token dari .env
    }

    // Method untuk mengambil detail aktor
    public function getPersonDetails($personId)
    {
        $response = Http::withToken($this->accessToken)
            ->get("https://api.themoviedb.org/3/person/{$personId}", [
                'language' => 'en-US',
            ]);

        if ($response->successful()) {
            return $response->json();
        }

        return [
            'error' => 'Failed to fetch person details. Status code: ' . $response->status(),
        ];
    }

    // Method untuk mengambil film yang dimainkan oleh aktor
    public function getPersonMovies($personId)
    {
        $response = Http::withToken($this->accessToken)
            ->get("https://api.themoviedb.org/3/person/{$personId}/movie_credits", [
                'language' => 'en-US',
            ]);

        if ($response->successful()) {
            return $response->json();
        }

        return [
            'error' => 'Failed to fetch person movie credits. Status code: ' . $response->status(),
        ];
    }

    // Method untuk mengambil daftar aktor populer
    public function getPopularPeople($page = 1)
    {
        $response = Http::withToken($this->accessToken)
            ->get("https://api.themoviedb.org/3/person/popular", [
                'api_key' => $this->apiKey,
                'language' => 'en-US',
                'page' => $page,
            ]);

        if ($response->successful()) {
            return $response->json();
        }

        return [
            'error' => 'Failed to fetch popular people. Status code: ' . $response->status(),
        ];
    }
}
