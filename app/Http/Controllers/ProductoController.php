<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use App\Services\ProductoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductoController extends Controller
{
    public function __construct(private readonly ProductoService $service) {}

    public function index(Request $request): ResourceCollection
    {
        $validated = $request->validate(['per_page' => 'integer|min:1|max:100']);

        return ProductoResource::collection(
            $this->service->getAll($validated['per_page'] ?? 15)
        );
    }

    public function search(Request $request): ResourceCollection
    {
        $validated = $request->validate([
            'nombre'   => 'required|string|min:1',
            'per_page' => 'integer|min:1|max:100',
        ]);

        return ProductoResource::collection(
            $this->service->searchByName($validated['nombre'], $validated['per_page'] ?? 15)
        );
    }

    public function store(StoreProductoRequest $request): JsonResponse
    {
        $producto = $this->service->create($request->validated());

        return (new ProductoResource($producto))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Producto $producto): ProductoResource
    {
        return new ProductoResource($producto);
    }

    public function update(UpdateProductoRequest $request, Producto $producto): ProductoResource
    {
        return new ProductoResource($this->service->update($producto, $request->validated()));
    }

    public function destroy(Producto $producto): JsonResponse
    {
        $this->service->delete($producto);

        return response()->json([
            'message' => 'Producto eliminado correctamente.',
            'data'    => new ProductoResource($producto),
        ]);
    }

    public function restore(int $id): JsonResponse
    {
        try {
            $producto = $this->service->restore($id);
        } catch (\LogicException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Producto restaurado correctamente.',
            'data'    => new ProductoResource($producto),
        ]);
    }
}
