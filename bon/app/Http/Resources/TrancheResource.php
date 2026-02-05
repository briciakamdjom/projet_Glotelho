<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrancheResource extends JsonResource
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
            'somme' =>  $this->somme,
            'numero_tranche' =>  $this->numero_tranche,
            'date_echeance' =>  $this->echeance
        ];
    }
}
