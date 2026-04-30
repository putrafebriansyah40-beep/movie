<?php

namespace App\Interfaces;

interface MovieRepositoryInterface
{
    public function getHomepageMovies($search);
    public function getAllMovies();
    public function getMovieById($id);
    public function storeMovie($data);
    public function updateMovie($data, $id);
    public function deleteMovie($id);
}
