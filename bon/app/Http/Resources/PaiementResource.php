<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaiementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' =>  $this->id,
            'montant_paye' =>  $this->montant_paye,
            'date_paiement' =>  $this->date_paiement,
            'methode_paiement' =>  $this->methode_paiement
        ];
    }
}
