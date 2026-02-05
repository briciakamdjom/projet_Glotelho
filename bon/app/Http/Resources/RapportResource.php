<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RapportResource extends JsonResource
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
            'montant_impaye' =>  $this->montant_impaye,
           'nombre_paiement_retard' =>  $this->nombre_paiement_retard,
            'date_dernier_paiement' =>  $this->date_dernier_paiement
        ];
    }
}
