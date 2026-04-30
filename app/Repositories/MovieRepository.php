<?php

namespace App\Repositories;

use App\Models\Movie;
use App\Interfaces\MovieRepositoryInterface;

class MovieRepository implements MovieRepositoryInterface
{
    public function getHomepageMovies($search)
    {
        $query = Movie::latest();

        if ($search) {
            $query->where('judul', 'like', "%$search%")
                  ->orWhere('sinopsis', 'like', "%$search%");
        }

        return $query->paginate(6)->withQueryString();
    }

    public function getAllMovies()
    {
        return Movie::latest()->paginate(10);
    }

    public function getMovieById($id)
    {
        return Movie::findOrFail($id);
    }

    public function storeMovie($data)
    {
        return Movie::create($data);
    }

    public function updateMovie($data, $id)
    {
        $movie = Movie::findOrFail($id);
        return $movie->update($data);
    }

    public function deleteMovie($id)
    {
        $movie = Movie::findOrFail($id);
        return $movie->delete();
    }
}
