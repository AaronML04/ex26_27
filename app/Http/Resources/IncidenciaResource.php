<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;


class IncidenciaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'identificador' => $this->id,
            'titol' => $this->title,
            'descripcio' => $this->description,
            'creacio' => Carbon::parse($this->created_at)->format("d-m-Y h:m:s"),
            'actualitzacio' => Carbon::parse($this->updated_at)->format("d-m-Y h:m:s"),

        ];
    }
}
