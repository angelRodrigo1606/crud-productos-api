<?php

namespace App\Services;

use App\Models\Producto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductoService
{
    public function getAll(int $perPage = 15): LengthAwarePaginator
    {
        return Producto::with('tipo')->paginate($perPage);
    }

    public function searchByName(string $nombre, int $perPage = 15): LengthAwarePaginator
    {
        return Producto::with('tipo')
            ->where('nombre', 'like', "%{$nombre}%")
            ->paginate($perPage);
    }

    public function create(array $data): Producto
    {
        return Producto::create($data)->load('tipo');
    }

    public function update(Producto $producto, array $data): Producto
    {
        $producto->update($data);

        return $producto->fresh('tipo');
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

        return $producto->fresh('tipo');
    }
}
