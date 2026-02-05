<?php

namespace App\Repositories;

use App\Models\Rapport;
use Illuminate\Database\Eloquent\Collection;

class RapportRepository
{
    protected $model;

    public function __construct(Rapport $rapport)
    {
        $this->model = $rapport;
    }

    public function getAllRapports(): Collection
    {
        
        return $this->model->with(['client'])->get();

    }

    public function findById(int $id)
    {
        return $this->model->with(['client'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $rapport = $this->findById($id);
        $rapport->update($data);
        return $rapport;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }
}
