<?php

namespace App\Services;

use App\Models\Paiement;
use App\Repositories\PaiementRepository;
use Illuminate\Database\Eloquent\Collection;

class PaiementService
{
    protected $paiementRepository;

    public function __construct(PaiementRepository $paiementRepository)
    {
        $this->paiementRepository = $paiementRepository;
    }

    public function createPaiement(array $data, $user)
    {
        $data['user_id'] = $user->id;
        return $this->paiementRepository->create($data);
    }

    public function getAllPaiement($user): Collection
    {
        return $this->paiementRepository->getPaiementByUser($user->id);
    }

    public function getPaiementById(int $id, int $userId)
    {
        return $this->paiementRepository->findByIdAndUser($id, $userId);
    }

    public function updatePaiement(int $id, array $data, int $userId)
    {
        $paiement = $this->getPaiementById($id, $userId);
        return $this->paiementRepository->update($id, $data);
    }

    public function deletePaiement(int $id, int $userId): bool
    {
        $paiement = $this->getPaiementById($id, $userId);
        return $this->paiementRepository->delete($id);
    }
}