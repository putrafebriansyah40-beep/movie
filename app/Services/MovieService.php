<?php

namespace App\Services;

use App\Interfaces\MovieRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MovieService
{
    protected $movieRepository;

    public function __construct(MovieRepositoryInterface $movieRepository)
    {
        $this->movieRepository = $movieRepository;
    }

    public function getHomepageMovies($search)
    {
        return $this->movieRepository->getHomepageMovies($search);
    }

    public function getAllMovies()
    {
        return $this->movieRepository->getAllMovies();
    }

    public function getMovieById($id)
    {
        return $this->movieRepository->getMovieById($id);
    }

    public function storeMovie($request)
    {
        $randomName = Str::uuid()->toString();
        $fileName = $randomName . '.jpg';

        $request->file('foto_sampul')->move(public_path('images'), $fileName);

        $data = [
            'id' => $request->id,
            'judul' => $request->judul,
            'category_id' => $request->category_id,
            'sinopsis' => $request->sinopsis,
            'tahun' => $request->tahun,
            'pemain' => $request->pemain,
            'foto_sampul' => $fileName,
        ];

        $this->movieRepository->storeMovie($data);
    }

    public function updateMovie($request, $id)
    {
        $movie = $this->movieRepository->getMovieById($id);

        if ($request->hasFile('foto_sampul')) {
            $randomName = Str::uuid()->toString();
            $fileExtension = $request->file('foto_sampul')->getClientOriginalExtension();
            $fileName = $randomName . '.' . $fileExtension;

            $request->file('foto_sampul')->move(public_path('images'), $fileName);

            if (File::exists(public_path('images/' . $movie->foto_sampul))) {
                File::delete(public_path('images/' . $movie->foto_sampul));
            }

            $data = [
                'judul' => $request->judul,
                'sinopsis' => $request->sinopsis,
                'category_id' => $request->category_id,
                'tahun' => $request->tahun,
                'pemain' => $request->pemain,
                'foto_sampul' => $fileName,
            ];
        } else {
            $data = [
                'judul' => $request->judul,
                'sinopsis' => $request->sinopsis,
                'category_id' => $request->category_id,
                'tahun' => $request->tahun,
                'pemain' => $request->pemain,
            ];
        }

        $this->movieRepository->updateMovie($data, $id);
    }

    public function deleteMovie($id)
    {
        $movie = $this->movieRepository->getMovieById($id);

        if (File::exists(public_path('images/' . $movie->foto_sampul))) {
            File::delete(public_path('images/' . $movie->foto_sampul));
        }

        $this->movieRepository->deleteMovie($id);
    }
}
