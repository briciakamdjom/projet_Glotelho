<?php


namespace App\Services;
use App\Models\Creance;
use App\Events\CreanceCreate;
use App\Repositories\CreanceRepository;
use Illuminate\Database\Eloquent\Collection;

class CreanceService
{
    protected $CreanceRepository;

    public function __construct(CreanceRepository $creanceRepository)
    {
        $this->CreanceRepository = $creanceRepository;
    }

    public function createCreance(array $data)
    {
        $data['statut'] = $data['statut'] ?? 'en cours';
        $creance = $this->CreanceRepository->create($data);
        event(new CreanceCreate($creance));
        return $creance;
    }

    public function getAllCreances(): Collection
    {
        return $this->CreanceRepository->all();
    }

    public function getCreanceById(int $id)
    {
        return $this->CreanceRepository->findById($id);
    }

    public function updateCreance(int $id, array $data)
    {
        return $this->CreanceRepository->update($id, $data);
    }

    public function deleteCreance(int $id): bool
    {
        return $this->CreanceRepository->delete($id);
    }
}