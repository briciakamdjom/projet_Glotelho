<?php

namespace App\Repositories;

use App\Models\Garantie;
use Illuminate\Database\Eloquent\Collection;

class GarantieRepository
{
    protected $model;

    public function __construct(Garantie $garantie)
    {
        $this->model = $garantie;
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

    public function getAllGaranties(): Collection
    {
        return $this->model->with(['client'])->get();
    }


    public function update(int $id, array $data)
    {
        $garantie = $this->findById($id);
        $garantie->update($data);
        return $garantie;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    public function getGarantiesById(int $Id): Collection
    {
        return $this->model->whereHas('creances', function($query)  {
            $query->whereHas('client', function($q)  {
                
            });
        })->get();
    }

    
}