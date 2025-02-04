<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TMDbService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('TMDB_API_KEY'); 
    }

    public function getTopRatedMovies($page = 1)
    {
        $response = Http::get("https://api.themoviedb.org/3/movie/top_rated", [
            'api_key' => $this->apiKey,
            'language' => 'en-US',
            'page' => $page,  
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return [];
    }
    
    public function getPopularMovies($page = 1)
    {
        $response = Http::get("https://api.themoviedb.org/3/movie/popular", [
            'api_key' => env('TMDB_API_KEY'), // Pastikan TMDB_API_KEY ada di .env
            'language' => 'en-US',
            'page' => $page,
        ]);

        $data = $response->json();

        if ($response->failed() || !isset($data['results'])) {
            return ['error' => 'Failed to fetch data from TMDb'];
        }

        return $data;
    }


    public function searchMovies($query, $page = 1, $certificationCountry = null, $certification = null, $includeAdult = false)
    {
        $params = [
            'api_key' => $this->apiKey,
            'query' => $query,
            'language' => 'en-US',
            'page' => $page,
            'include_adult' => false,
        ];

        if ($certificationCountry) {
            $params['certification_country'] = $certificationCountry;
        }

        if ($certification) {
            $params['certification'] = $certification;
        }

        $response = Http::get("https://api.themoviedb.org/3/search/movie", $params);

        if ($response->successful()) {
            return $response->json();
        }

        return [
            'error' => 'Failed to search movies from TMDb API. Status code: ' . $response->status(),
        ];
    }



}
