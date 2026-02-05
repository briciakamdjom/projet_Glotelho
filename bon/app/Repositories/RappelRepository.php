<?php

namespace App\Repositories;

use App\Models\Rappel;
use Illuminate\Database\Eloquent\Collection;

class RappelRepository
{
    protected $model;

    public function __construct(Rappel $rappel)
    {
        $this->model = $rappel;
    }

    public function getRappelsById(int $Id): Collection
    {
        return $this->model->whereHas('creance', function($query)  {
           
        })->with(['creance'])->latest()->get();
    }

    public function findById(int $id)
    {
        return $this->model->whereHas('creance', function($query) {
            
        })->with(['type'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $rappel = $this->findById($id);
        $rappel->update($data);
        return $rappel;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }
}