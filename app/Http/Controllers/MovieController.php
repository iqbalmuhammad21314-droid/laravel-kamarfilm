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

    public function showPopularMovies(Request $request)
    {
        $page = $request->input('page', 1); 
        $topRatedMovies = $this->tmdbService->getPopularMovies($page);

        if (isset($topRatedMovies['error'])) {
            return view('movies.error', ['message' => $topRatedMovies['error']]);
        }

        return view('movies.popular', compact('topRatedMovies'));
    }

    public function searchMovies(Request $request)
    {
        $query = $request->input('query'); 
        $page = $request->input('page', 1); 
        $certificationCountry = $request->input('certification_country'); 
        $certification = $request->input('certification'); 
        $includeAdult = $request->input('include_adult', false); 
    
        $movies = $this->tmdbService->searchMovies($query, $page, $certificationCountry, $certification, $includeAdult);

        if (isset($movies['error'])) {
            return view('movies.error', ['message' => $movies['error']]);
        }
    
        return view('movies.search', compact('movies', 'query'));
    }

    public function show()
    {
        // Data untuk tampilan
        $cast = [
            ['name' => 'Actor 1', 'image' => '/images/actor1.jpg'],
            ['name' => 'Actor 2', 'image' => '/images/actor2.jpg'],
            ['name' => 'Actor 3', 'image' => '/images/actor3.jpg'],
        ];
    
        $reviews = [
            ['name' => 'John Doe', 'location' => 'USA', 'content' => 'Amazing movie!', 'rating' => 5],
            ['name' => 'Jane Smith', 'location' => 'India', 'content' => 'Loved the action scenes!', 'rating' => 4],
            ['name' => 'Mark Lee', 'location' => 'UK', 'content' => 'Great storytelling and performances.', 'rating' => 5],
        ];
    
        return view('movies.openpage', compact('cast', 'reviews'));
    }
    
}