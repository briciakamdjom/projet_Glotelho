<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RappelResource extends JsonResource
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
            'date_rappel' =>  $this->date_rappel,
            'type' =>  $this->type,
            'contenu' =>  $this->contenu,
            'statut' =>  $this->statut
        ];
    }
}
