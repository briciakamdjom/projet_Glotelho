<?php

namespace App\Repositories;

use App\Models\Marque;
use Illuminate\Database\Eloquent\Collection;

class MarqueRepository
{
    protected $model;

    public function __construct(Marque $marque)
    {
        $this->model = $marque;
    }

    public function getAllMarques(): Collection
    {
        return $this->model->with(['type'])->get();
    }

    public function findById(int $id)
    {
        return $this->model->with(['type'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }



    public function update(int $id, array $data)
    {
        $marque = $this->findById($id);
        $marque->update($data);
        return $marque;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }
}
