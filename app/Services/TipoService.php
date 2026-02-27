<?php

namespace App\Services;

use App\Models\Tipo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TipoService
{
    public function getAll(int $perPage = 15): LengthAwarePaginator
    {
        return Tipo::paginate($perPage);
    }

    public function create(array $data): Tipo
    {
        return Tipo::create($data);
    }

    public function update(Tipo $tipo, array $data): Tipo
    {
        $tipo->update($data);

        return $tipo->fresh();
    }

    public function delete(Tipo $tipo): void
    {
        $tipo->delete();
    }

    public function restore(int $id): Tipo
    {
        $tipo = Tipo::withTrashed()->findOrFail($id);

        if (! $tipo->trashed()) {
            throw new \LogicException('El tipo no está eliminado.');
        }

        $tipo->restore();

        return $tipo->fresh();
    }
}
