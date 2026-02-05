<?php

namespace App\Services;

use App\Models\Produit;
use App\Repositories\ProduitRepository;
use Illuminate\Database\Eloquent\Collection;

class ProduitService
{
    protected $produitRepository;

    public function __construct(ProduitRepository $produitRepository)
    {
        $this->produitRepository = $produitRepository;
    }

    public function createProduit(array $data)
    {
        return $this->produitRepository->create($data);
    }

    public function getAllProduit(): Collection
    {
        return $this->produitRepository->getAllProduit();
    }

    public function getProduitById(int $id)
    {
        return $this->produitRepository->findById($id);
    }

    public function updateProduit(int $id, array $data)
    {
        return $this->produitRepository->update($id, $data);
    }

    public function deleteProduit(int $id): bool
    {
        return $this->produitRepository->delete($id);
    }
}
