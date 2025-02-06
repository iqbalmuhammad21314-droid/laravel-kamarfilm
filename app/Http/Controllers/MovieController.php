<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Services\TMDbService;

class MovieController extends Controller
{
    protected $tmdbService;

    public function __construct(TMDbService $tmdbService)
    {
        $this->tmdbService = $tmdbService;
    }

    public function index(Request $request)
    {
        $page = $request->input('page', 1);
        $movies = $this->tmdbService->getTopRatedMovies($page);

        return view('dashboard', compact('movies'));
    }   

    public function showGenreMovies(Request $request)
    {
        $page = $request->input('page', 1); 
        $genres = [
            'Action' => 28, 'Adventure' => 12, 'Animation' => 16, 'Comedy' => 35,
            'Crime' => 80, 'Documentary' => 99, 'Drama' => 18, 'Family' => 10751,
            'Fantasy' => 14, 'History' => 36, 'Horror' => 27, 'Music' => 10402,
            'Mystery' => 9648, 'Romance' => 10749, 'Science Fiction' => 878,
            'TV Movie' => 10770, 'Thriller' => 53, 'War' => 10752, 'Western' => 37
        ];
    
        $moviesByGenre = [];
    
        foreach ($genres as $genreName => $genreId) {
            $moviesByGenre[$genreName] = $this->tmdbService->getMoviesByGenre($genreId, 10);
        }
        
        
        $trendingMovies = $this->tmdbService->getTrendingMovies($page)['results'] ?? [];
        
        $mustWatchMovies = $this->tmdbService->getTopRatedMovies($page)['results'] ?? [];

        return view('movies.popular', compact('moviesByGenre', 'trendingMovies', 'mustWatchMovies'));
    }

    public function searchMovies(Request $request)
    {
        $query = $request->input('query'); 
        // $page = $request->input('page', 1); 
        $certificationCountry = $request->input('certification_country'); 
        $certification = $request->input('certification'); 
        $includeAdult = $request->input('include_adult', false); 
    
        $movies = $this->tmdbService->searchMovies($query, $certificationCountry, $certification, $includeAdult);

        if (isset($movies['error'])) {
            return view('movies.error', ['message' => $movies['error']]);
        }
    
        return view('movies.search', compact('movies', 'query'));
    }
}
