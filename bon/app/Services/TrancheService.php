<?php

namespace App\Services;

use App\Models\Tranche;
use App\Repositories\TrancheRepository;
use Illuminate\Database\Eloquent\Collection;

class TrancheService
{
    protected $trancheRepository;

    public function __construct(TrancheRepository $trancheRepository)
    {
        $this->trancheRepository = $trancheRepository;
    }

    public function createTranche(array $data, $user)
    {
        $data['user_id'] = $user->id;
        return $this->trancheRepository->create($data);
    }

    public function getAllTranche($user): Collection
    {
        return $this->trancheRepository->getTrancheByUser($user->id);
    }

    public function getTrancheById(int $id, int $userId)
    {
        return $this->trancheRepository->findByIdAndUser($id, $userId);
    }

    public function updateTranche(int $id, array $data, int $userId)
    {
        $tranche = $this->getTrancheById($id, $userId);
        return $this->trancheRepository->update($id, $data);
    }

    public function deleteTranche(int $id, int $userId): bool
    {
        $tranche = $this->getTrancheById($id, $userId);
        return $this->trancheRepository->delete($id);
    }

    
}