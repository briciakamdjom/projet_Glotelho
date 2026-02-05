<?php

namespace App\Repositories;

use App\Models\Paiement;
use Illuminate\Database\Eloquent\Collection;

class PaiementRepository
{
    protected $model;

    public function __construct(Paiement $paiement)
    {
        $this->model = $paiement;
    }

    public function getPaiementByUser(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)->get();
    }

    public function findByIdAndUser(int $id, int $userId)
    {
        return $this->model->where('user_id', $userId)->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $paiement = $this->findByIdAndUser($id, $data['user_id']);
        $paiement->update($data);
        return $paiement;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }
}