<?php

namespace App\Repositories;

use App\Models\Tranche;
use Illuminate\Database\Eloquent\Collection;

class TrancheRepository
{
    protected $model;

    public function __construct(Tranche $tranche)
    {
        $this->model = $tranche;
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
        $tranche = $this->findById($id);
        $tranche->update($data);
        return $tranche;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    public function getTrancheByUser(int $userId): Collection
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