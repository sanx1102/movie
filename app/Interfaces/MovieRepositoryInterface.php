<?php

namespace App\Interfaces;

interface MovieRepositoryInterface
{
    public function getAllPaginated(int $perPage = 10);
    public function searchPaginated(string $keyword, int $perPage = 6);
    public function getLatestPaginated(int $perPage = 10);
    public function findById(string $id);
    public function create(array $data);
    public function update(string $id, array $data);
    public function delete(string $id);
}
