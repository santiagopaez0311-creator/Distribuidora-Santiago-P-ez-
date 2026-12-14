<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'empresa' => 'Distribuidora Santiago',
            'nombre' => $this->nombre,
            'sku' => $this->sku,
            'precio_cop' => $this->precio_cop,
            'stock' => $this->stock,
            'activo' => $this->activo,
        ];
    }
}