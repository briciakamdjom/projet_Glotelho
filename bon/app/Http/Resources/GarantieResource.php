<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GarantieResource extends JsonResource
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
            'type' =>  $this->type,
            'montant' =>  $this->montant,
            'temps_de_validite' =>  $this->temps_de_validite,
            'statut' => $this->statut
        ];
    }
}
