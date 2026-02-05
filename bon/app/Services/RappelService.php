<?php

namespace App\Services;

use App\Models\Rappel;
use App\Repositories\RappelRepository;
use Illuminate\Database\Eloquent\Collection;

class RappelService
{
    protected $rappelRepository;

    public function __construct(RappelRepository $rappelRepository)
    {
        $this->rappelRepository = $rappelRepository;
    }

    public function createRappel(array $data)
    {
        
        $data['statut'] = 'envoyé';
        return $this->rappelRepository->create($data);
    }

    public function getAllRappels(): Collection
    {
        return $this->rappelRepository->getAllRappels();
    }

    public function getRappelById(int $id)
    {
        return $this->rappelRepository->findById($id);
    }

    public function updateRappel(int $id, array $data)
    {
        $rappel = $this->getRappelById($id);
        return $this->rappelRepository->update($id, $data);
    }

    public function deleteRappel(int $id): bool
    {
        $rappel = $this->getRappelById($id);
        return $this->rappelRepository->delete($id);
    }
}