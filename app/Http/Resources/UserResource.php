<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Resources\IncidenciaResource;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'identificador' => $this->id,
            'nom' => $this->first_name . ' ' . $this->last_name,  // CORRECCIÓ: canviat 'first_name' i 'last_name' per 'name'
            'email' => $this->email,
            'role' => $this->role->name,
            'creacio' => Carbon::parse($this->created_at)->format("d-m-Y h:m:s"),
            'incidencies' => IncidenciaResource::collection($this->whenLoaded('incidencies')), // utilitza 'IncidenciaResource' per a cada incidència
        ];
    }
}
