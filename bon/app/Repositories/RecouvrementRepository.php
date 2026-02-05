<?php

namespace App\Repositories;

use App\Models\Recouvrement;
use Illuminate\Database\Eloquent\Collection;

class RecouvrementRepository
{
    protected $model;

    public function __construct(Recouvrement $recouvrement)
    {
        $this->model = $recouvrement;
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
        $recouvrement = $this->findById($id);
        $recouvrement->update($data);
        return $recouvrement;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    public function getRecouvrementsByUser(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)->get();
    }

    public function findByIdAndUser(int $id, int $userId)
    {
        return $this->model->where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();
    }
}