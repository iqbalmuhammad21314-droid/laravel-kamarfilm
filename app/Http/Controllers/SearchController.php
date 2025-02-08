<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TMDbService;

class SearchController extends Controller
{
    protected $tmdbService;

    public function __construct(TMDbService $tmdbService)
    {
        $this->tmdbService = $tmdbService;
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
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
