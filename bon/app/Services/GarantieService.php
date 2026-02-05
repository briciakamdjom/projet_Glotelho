<?php

namespace App\Services;
use App\Models\Garantie;

use App\Repositories\GarantieRepository;
use Illuminate\Database\Eloquent\Collection;

class GarantieService
{
    protected $garantieRepository;

    
    public function __construct(GarantieRepository $garantieRepository)
    {
        $this->garantieRepository = $garantieRepository;
    }

    public function createGarantie(array $data, $user)
    {
        $data['user_id'] = $user->id;
        return $this->garantieRepository->create($data);
    }

    public function getAllGaranties(): Collection
    {
        return $this->garantieRepository->getAllGaranties();
    }

    
    public function getGarantieById(int $id)
    {
        return $this->garantieRepository->findById($id);
    }

    public function updateGarantie(int $id, array $data, int $userId)
    {
        
        $garantie = $this->getGarantieById($id);
        return $this->garantieRepository->update($id, $data);
    }

    public function deleteGarantie(int $id): bool
    {
       
        $garantie = $this->getGarantieById($id);
        return $this->garantieRepository->delete($id);
    }
}
