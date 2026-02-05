<?php

namespace App\Repositories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Collection;

class ProduitRepository
{
    protected $model;

    public function __construct(Produit $produit)
    {
        $this->model = $produit;
    }

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function findById(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function getAllProduit(): Collection
    {
        return $this->model->with('type')->get();
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $produit = $this->findById($id);
        $produit->update($data);
        return $produit;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

   

    
}