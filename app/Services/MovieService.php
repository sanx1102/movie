<?php

namespace App\Services;

use App\Interfaces\MovieRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;

class MovieService
{
    protected $movieRepository;

    public function __construct(MovieRepositoryInterface $movieRepository)
    {
        $this->movieRepository = $movieRepository;
    }

    public function getAllPaginated(int $perPage = 10)
    {
        return $this->movieRepository->getAllPaginated($perPage);
    }

    public function searchPaginated(?string $keyword, int $perPage = 6)
    {
        if ($keyword) {
            return $this->movieRepository->searchPaginated($keyword, $perPage);
        }
        return $this->movieRepository->getLatestPaginated($perPage);
    }

    public function findById(string $id)
    {
        return $this->movieRepository->findById($id);
    }

    public function create(array $data, ?UploadedFile $file)
    {
        if ($file) {
            $data['foto_sampul'] = $this->uploadCoverImage($file);
        }

        return $this->movieRepository->create($data);
    }

    public function update(string $id, array $data, ?UploadedFile $file)
    {
        $movie = $this->movieRepository->findById($id);

        if ($file) {
            // Delete old photo if exists
            $this->deleteCoverImage($movie->foto_sampul);
            
            // Upload new photo
            $data['foto_sampul'] = $this->uploadCoverImage($file);
        }

        return $this->movieRepository->update($id, $data);
    }

    public function delete(string $id)
    {
        $movie = $this->movieRepository->findById($id);
        $this->deleteCoverImage($movie->foto_sampul);
        return $this->movieRepository->delete($id);
    }

    private function uploadCoverImage(UploadedFile $file): string
    {
        $randomName = Str::uuid()->toString();
        $fileExtension = $file->getClientOriginalExtension();
        $fileName = $randomName . '.' . $fileExtension;

        $file->move(public_path('images'), $fileName);

        return $fileName;
    }

    private function deleteCoverImage(?string $filename): void
    {
        if ($filename && File::exists(public_path('images/' . $filename))) {
            File::delete(public_path('images/' . $filename));
        }
    }
}
