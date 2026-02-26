<?php

use App\Models\Producto;

// --- GET /api/productos ---

test('index retorna lista de productos', function () {
    Producto::factory()->count(3)->create();

    $this->getJson('/api/productos')
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [['id', 'nombre', 'descripcion', 'stock', 'precio', 'created_at', 'updated_at', 'deleted_at']],
        ]);
});

test('index no incluye productos eliminados', function () {
    Producto::factory()->count(2)->create();
    Producto::factory()->create()->delete();

    $this->getJson('/api/productos')
        ->assertOk()
        ->assertJsonCount(2, 'data');
});

// --- GET /api/productos/{id} ---

test('show retorna un producto existente', function () {
    $producto = Producto::factory()->create();

    $this->getJson("/api/productos/{$producto->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $producto->id)
        ->assertJsonPath('data.nombre', $producto->nombre);
});

test('show retorna 404 si el producto no existe', function () {
    $this->getJson('/api/productos/999')
        ->assertNotFound()
        ->assertJsonPath('message', 'Recurso no encontrado.');
});

test('show retorna 404 si el producto está eliminado', function () {
    $producto = Producto::factory()->create();
    $producto->delete();

    $this->getJson("/api/productos/{$producto->id}")
        ->assertNotFound();
});

// --- POST /api/productos ---

test('store crea un producto con datos válidos', function () {
    $payload = [
        'nombre'      => 'Nuevo producto',
        'descripcion' => 'Descripción de prueba',
        'stock'       => 15,
        'precio'      => 99.99,
    ];

    $this->postJson('/api/productos', $payload)
        ->assertCreated()
        ->assertJsonPath('data.nombre', 'Nuevo producto')
        ->assertJsonPath('data.stock', 15);

    $this->assertDatabaseHas('productos', ['nombre' => 'Nuevo producto']);
});

test('store falla si faltan campos requeridos', function () {
    $this->postJson('/api/productos', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['nombre', 'stock', 'precio']);
});

test('store falla con stock negativo', function () {
    $this->postJson('/api/productos', [
        'nombre' => 'Producto',
        'stock'  => -1,
        'precio' => 10.00,
    ])->assertUnprocessable()
      ->assertJsonValidationErrors(['stock']);
});

test('store falla con precio negativo', function () {
    $this->postJson('/api/productos', [
        'nombre' => 'Producto',
        'stock'  => 5,
        'precio' => -10.00,
    ])->assertUnprocessable()
      ->assertJsonValidationErrors(['precio']);
});

// --- PUT/PATCH /api/productos/{id} ---

test('update modifica un producto existente', function () {
    $producto = Producto::factory()->create(['nombre' => 'Viejo']);

    $this->putJson("/api/productos/{$producto->id}", ['nombre' => 'Actualizado'])
        ->assertOk()
        ->assertJsonPath('data.nombre', 'Actualizado');

    $this->assertDatabaseHas('productos', ['id' => $producto->id, 'nombre' => 'Actualizado']);
});

test('update permite actualización parcial con patch', function () {
    $producto = Producto::factory()->create(['stock' => 5]);

    $this->patchJson("/api/productos/{$producto->id}", ['stock' => 50])
        ->assertOk()
        ->assertJsonPath('data.stock', 50);
});

test('update retorna 404 si el producto no existe', function () {
    $this->putJson('/api/productos/999', ['nombre' => 'X'])
        ->assertNotFound();
});

test('update falla con stock negativo', function () {
    $producto = Producto::factory()->create();

    $this->patchJson("/api/productos/{$producto->id}", ['stock' => -5])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['stock']);
});

// --- DELETE /api/productos/{id} ---

test('destroy hace soft delete del producto', function () {
    $producto = Producto::factory()->create();

    $this->deleteJson("/api/productos/{$producto->id}")
        ->assertOk()
        ->assertJsonPath('message', 'Producto eliminado correctamente.');

    $this->assertSoftDeleted('productos', ['id' => $producto->id]);
});

test('destroy retorna 404 si el producto no existe', function () {
    $this->deleteJson('/api/productos/999')
        ->assertNotFound();
});

// --- PATCH /api/productos/{id}/restore ---

test('restore recupera un producto eliminado', function () {
    $producto = Producto::factory()->create();
    $producto->delete();

    $this->patchJson("/api/productos/{$producto->id}/restore")
        ->assertOk()
        ->assertJsonPath('message', 'Producto restaurado correctamente.')
        ->assertJsonPath('data.deleted_at', null);

    $this->assertNotSoftDeleted('productos', ['id' => $producto->id]);
});

test('restore retorna 422 si el producto no está eliminado', function () {
    $producto = Producto::factory()->create();

    $this->patchJson("/api/productos/{$producto->id}/restore")
        ->assertUnprocessable()
        ->assertJsonPath('message', 'El producto no está eliminado.');
});

test('restore retorna 404 si el producto no existe', function () {
    $this->patchJson('/api/productos/999/restore')
        ->assertNotFound();
});
