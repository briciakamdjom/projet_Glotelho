<?php

namespace App\Repositories;

use App\Models\Creance;
use Illuminate\Database\Eloquent\Collection;

class CreanceRepository
{
    protected $model;

    public function __construct(Creance $creance)
    {
        $this->model = $creance;
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function findById(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $creance = $this->findById($id);
        $creance->update($data);
        return $creance;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }
}