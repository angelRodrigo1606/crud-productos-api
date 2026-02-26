<?php

namespace App\Services;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;

class ProductoService
{
    public function getAll(): Collection
    {
        return Producto::all();
    }

    public function create(array $data): Producto
    {
        return Producto::create($data);
    }

    public function update(Producto $producto, array $data): Producto
    {
        $producto->update($data);

        return $producto->fresh();
    }

    public function delete(Producto $producto): void
    {
        $producto->delete();
    }

    public function restore(int $id): Producto
    {
        $producto = Producto::withTrashed()->findOrFail($id);

        if (! $producto->trashed()) {
            throw new \LogicException('El producto no está eliminado.');
        }

        $producto->restore();

        return $producto->fresh();
    }
}
