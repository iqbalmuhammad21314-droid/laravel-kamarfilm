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

    public function getMoviesByGenre($genreId, $limit = 10)
    {
        $response = Http::get("https://api.themoviedb.org/3/discover/movie", [
            'api_key' => $this->apiKey,
            'language' => 'en-US',
            'with_genres' => $genreId,
            'page' => 1,
        ]);
    
        if ($response->successful()) {
            return array_slice($response->json()['results'], 0, $limit);
        }
    
        return [];
    }

    public function getTrendingMovies($page = 1)
{
    $response = Http::get("https://api.themoviedb.org/3/trending/movie/day", [
        'api_key' => $this->apiKey,
        'language' => 'en-US',
        'page' => $page,
    ]);

    if ($response->successful()) {
        return $response->json();
    }

    return [
        'error' => 'Failed to fetch trending movies from TMDb API. Status code: ' . $response->status(),
    ];
}
    
}
