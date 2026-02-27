<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'tipo'        => new TipoResource($this->whenLoaded('tipo')),
            'nombre'      => $this->nombre,
            'descripcion' => $this->descripcion,
            'stock'       => $this->stock,
            'precio'      => (float) $this->precio,
            'created_at'  => $this->created_at?->toISOString(),
            'updated_at'  => $this->updated_at?->toISOString(),
            'deleted_at'  => $this->deleted_at?->toISOString(),
        ];
    }
}
