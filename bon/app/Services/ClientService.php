<?php

namespace App\Services;

use App\Models\Client;
use App\Repositories\ClientRepository;
use Illuminate\Database\Eloquent\Collection;

class ClientService
{
    protected $clientRepository;

    public function __construct(ClientRepository $clientRepository)
    {
        $this->clientRepository = $clientRepository;
    }

    public function createClient(array $data, $user)
    {
        $data['user_id'] = $user->id;
        return $this->clientRepository->create($data);
    }

    public function getAllClients($user): Collection
    {
        return $this->clientRepository->getClientsByUser($user->id);
    }

    public function getClientById(int $id, int $userId)
    {
        return $this->clientRepository->findByIdAndUser($id, $userId);
    }

    public function updateClient(int $id, array $data, int $userId)
    {
        $client = $this->getClientById($id, $userId);
        return $this->clientRepository->update($id, $data);
    }

    public function deleteClient(int $id, int $userId): bool
    {
        $client = $this->getClientById($id, $userId);
        return $this->clientRepository->delete($id);
    }

    
}