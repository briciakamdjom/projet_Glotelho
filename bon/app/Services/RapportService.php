<?php

namespace App\Services;

use App\Models\Rapport;
use App\Repositories\RapportRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RapportService
{
    protected $rapportRepository;

    public function __construct(RapportRepository $rapportRepository)
    {
        $this->rapportRepository = $rapportRepository;
    }

    public function createRapport(array $data)
    {
      
        return $this->rapportRepository->create($data);
    }

    public function getAllRapports(): Collection
    {
        return $this->rapportRepository->getAllRapports();
    }

    public function getRapportById(int $id)
    {
        return $this->rapportRepository->findById($id);
    }

    public function updateRapport(int $id, array $data)
    {
        $rapport = $this->getRapportById($id);
        return $this->rapportRepository->update($id, $data);
    }

    public function deleteRapport(int $id): bool
    {
        $rapport = $this->getRapportById($id);
        return $this->rapportRepository->delete($id);
    }

    
}