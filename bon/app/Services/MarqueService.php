<?php

namespace App\Services;

use App\Models\Marque;
use App\Repositories\MarqueRepository;
use Illuminate\Database\Eloquent\Collection;

class MarqueService
{
    protected $marqueRepository;

    public function __construct(MarqueRepository $marqueRepository)
    {
        $this->marqueRepository = $marqueRepository;
    }

    public function createMarque(array $data)
    {
        return $this->marqueRepository->create($data);
    }

    public function getAllMarques(): Collection
    {
        return $this->marqueRepository->getAllMarques();
    }

    public function getMarqueById(int $id)
    {
        return $this->marqueRepository->findById($id);
    }

    public function updateMarque(int $id, array $data)
    {
        return $this->marqueRepository->update($id, $data);
    }

    public function deleteMarque(int $id): bool
    {
        return $this->marqueRepository->delete($id);
    }
}
