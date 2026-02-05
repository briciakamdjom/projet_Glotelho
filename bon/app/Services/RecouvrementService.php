<?php

namespace App\Services;
use App\Models\Recouvrement;

use App\Repositories\RecouvrementRepository;
use Illuminate\Database\Eloquent\Collection;

class RecouvrementService
{
    protected $RecouvrementRepository;

    
    public function __construct(RecouvrementRepository $recouvrementRepository)
    {
        $this->recouvrementRepository = $recouvrementRepository;
    }

    public function createRecouvrement(array $data, $user)
    {
        $data['user_id'] = $user->id;
        return $this->RecouvrementRepository->create($data);
    }

    public function getAllRecouvrement($user): Collection
    {
        return $this->RecouvrementRepository->getRecouvrementByUser($user->id);
    }

    
    public function getRecouvrementById(int $id, int $userId)
    {
        return $this->RecouvrementRepository->findByIdAndUser($id, $userId);
    }

    public function updateRecouvrement(int $id, array $data, int $userId)
    {
        
        $garantie = $this->getRecouvrementById($id, $userId);
        return $this->RecouvrementRepository->update($id, $data);
    }

    public function deleteRecouvrement(int $id, int $userId): bool
    {
       
        $garantie = $this->getRecouvrementById($id, $userId);
        return $this->RecouvrementRepository->delete($id);
    }
}
