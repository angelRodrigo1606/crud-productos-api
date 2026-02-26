<?php

use App\Models\Producto;
use App\Services\ProductoService;

beforeEach(function () {
    $this->service = new ProductoService();
});

// --- getAll ---

test('getAll retorna todos los productos', function () {
    Producto::factory()->count(3)->create();

    $result = $this->service->getAll();

    expect($result)->toHaveCount(3);
});

test('getAll no retorna productos eliminados', function () {
    Producto::factory()->count(2)->create();
    Producto::factory()->create()->delete();

    $result = $this->service->getAll();

    expect($result)->toHaveCount(2);
});

// --- create ---

test('create persiste un producto en la base de datos', function () {
    $data = [
        'nombre'      => 'Teclado',
        'descripcion' => 'Teclado mecánico',
        'stock'       => 10,
        'precio'      => 59.99,
    ];

    $producto = $this->service->create($data);

    expect($producto)->toBeInstanceOf(Producto::class)
        ->and($producto->nombre)->toBe('Teclado')
        ->and($producto->stock)->toBe(10)
        ->and((float) $producto->precio)->toBe(59.99);

    $this->assertDatabaseHas('productos', ['nombre' => 'Teclado']);
});

// --- update ---

test('update modifica los campos del producto', function () {
    $producto = Producto::factory()->create(['nombre' => 'Viejo', 'stock' => 5]);

    $updated = $this->service->update($producto, ['nombre' => 'Nuevo', 'stock' => 20]);

    expect($updated->nombre)->toBe('Nuevo')
        ->and($updated->stock)->toBe(20);

    $this->assertDatabaseHas('productos', ['id' => $producto->id, 'nombre' => 'Nuevo']);
});

test('update solo modifica los campos enviados', function () {
    $producto = Producto::factory()->create(['nombre' => 'Original', 'precio' => 100.00]);

    $updated = $this->service->update($producto, ['precio' => 200.00]);

    expect($updated->nombre)->toBe('Original')
        ->and((float) $updated->precio)->toBe(200.00);
});

// --- delete ---

test('delete hace soft delete del producto', function () {
    $producto = Producto::factory()->create();

    $this->service->delete($producto);

    $this->assertSoftDeleted('productos', ['id' => $producto->id]);
});

test('delete no elimina permanentemente el registro', function () {
    $producto = Producto::factory()->create();

    $this->service->delete($producto);

    $this->assertDatabaseHas('productos', ['id' => $producto->id]);
});

// --- restore ---

test('restore recupera un producto eliminado', function () {
    $producto = Producto::factory()->create();
    $producto->delete();

    $restored = $this->service->restore($producto->id);

    expect($restored->deleted_at)->toBeNull();
    $this->assertNotSoftDeleted('productos', ['id' => $producto->id]);
});

test('restore lanza LogicException si el producto no está eliminado', function () {
    $producto = Producto::factory()->create();

    expect(fn () => $this->service->restore($producto->id))
        ->toThrow(\LogicException::class, 'El producto no está eliminado.');
});

test('restore lanza ModelNotFoundException si el id no existe', function () {
    expect(fn () => $this->service->restore(999))
        ->toThrow(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
});
