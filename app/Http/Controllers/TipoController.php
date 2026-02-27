<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTipoRequest;
use App\Http\Requests\UpdateTipoRequest;
use App\Http\Resources\TipoResource;
use App\Models\Tipo;
use App\Services\TipoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TipoController extends Controller
{
    public function __construct(private readonly TipoService $service) {}

    public function index(Request $request): ResourceCollection
    {
        $validated = $request->validate(['per_page' => 'integer|min:1|max:100']);

        return TipoResource::collection(
            $this->service->getAll($validated['per_page'] ?? 15)
        );
    }

    public function store(StoreTipoRequest $request): JsonResponse
    {
        $tipo = $this->service->create($request->validated());

        return (new TipoResource($tipo))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Tipo $tipo): TipoResource
    {
        return new TipoResource($tipo);
    }

    public function update(UpdateTipoRequest $request, Tipo $tipo): TipoResource
    {
        return new TipoResource($this->service->update($tipo, $request->validated()));
    }

    public function destroy(Tipo $tipo): JsonResponse
    {
        $this->service->delete($tipo);

        return response()->json([
            'message' => 'Tipo eliminado correctamente.',
            'data'    => new TipoResource($tipo),
        ]);
    }

    public function restore(int $id): JsonResponse
    {
        try {
            $tipo = $this->service->restore($id);
        } catch (\LogicException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Tipo restaurado correctamente.',
            'data'    => new TipoResource($tipo),
        ]);
    }
}
