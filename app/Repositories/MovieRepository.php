<?php

namespace App\Repositories;

use App\Interfaces\MovieRepositoryInterface;
use App\Models\Movie;

class MovieRepository implements MovieRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10)
    {
        return Movie::paginate($perPage);
    }

    public function searchPaginated(string $keyword, int $perPage = 6)
    {
        return Movie::latest()
            ->where('judul', 'like', '%' . $keyword . '%')
            ->orWhere('sinopsis', 'like', '%' . $keyword . '%')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getLatestPaginated(int $perPage = 10)
    {
        return Movie::latest()->paginate($perPage);
    }

    public function findById(string $id)
    {
        return Movie::findOrFail($id);
    }

    public function create(array $data)
    {
        return Movie::create($data);
    }

    public function update(string $id, array $data)
    {
        $movie = Movie::findOrFail($id);
        $movie->update($data);
        return $movie;
    }

    public function delete(string $id)
    {
        $movie = Movie::findOrFail($id);
        return $movie->delete();
    }
}
