# CRUD Productos API

API REST para la gestión de productos construida con **Laravel 12**. Incluye operaciones CRUD completas, soft delete con restauración, validaciones, manejo de errores y tests.

## Tecnologías

- PHP 8.2+
- Laravel 12
- SQLite (testing) / MySQL (producción)
- Pest PHP (testing)
- Bruno (colección de pruebas de API)

## Requisitos previos

- PHP >= 8.2
- Composer
- Una base de datos MySQL configurada (o SQLite para desarrollo rápido)

## Instalación

```bash
# 1. Clonar el repositorio
git clone <url-del-repositorio>
cd crud-productos-api

# 2. Instalar dependencias
composer install

# 3. Copiar el archivo de entorno y configurarlo
cp .env.example .env

# 4. Generar la clave de la aplicación
php artisan key:generate

# 5. Configurar la base de datos en .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_productos
DB_USERNAME=root
DB_PASSWORD=

# 6. Ejecutar migraciones y seeders
php artisan migrate --seed

# 7. Levantar el servidor
php artisan serve
```

La API estará disponible en `http://localhost:8000`.

## Estructura del proyecto

```
app/
├── Http/
│   ├── Controllers/
│   │   └── ProductoController.php    # Manejo de requests y responses HTTP
│   ├── Requests/
│   │   ├── StoreProductoRequest.php  # Validación para creación
│   │   └── UpdateProductoRequest.php # Validación para actualización
│   └── Resources/
│       └── ProductoResource.php      # Formato de respuesta JSON
├── Models/
│   └── Producto.php                  # Modelo con SoftDeletes
└── Services/
    └── ProductoService.php           # Lógica de negocio
```

## Endpoints

Base URL: `http://localhost:8000/api`

| Método   | Endpoint                  | Descripción                       |
|----------|---------------------------|-----------------------------------|
| `GET`    | `/productos`              | Lista todos los productos activos |
| `GET`    | `/productos/{id}`         | Obtiene un producto por ID        |
| `POST`   | `/productos`              | Crea un nuevo producto            |
| `PUT`    | `/productos/{id}`         | Actualiza un producto completo    |
| `PATCH`  | `/productos/{id}`         | Actualiza campos específicos      |
| `DELETE` | `/productos/{id}`         | Elimina un producto (soft delete) |
| `PATCH`  | `/productos/{id}/restore` | Restaura un producto eliminado    |

## Referencia de la API

### Listar productos
```http
GET /api/productos
```

**Respuesta `200`**
```json
{
  "data": [
    {
      "id": 1,
      "nombre": "Laptop Pro 15",
      "descripcion": "Laptop de alto rendimiento con 16GB RAM y SSD 512GB.",
      "stock": 25,
      "precio": 1299.99,
      "created_at": "2026-02-26T15:18:25.000000Z",
      "updated_at": "2026-02-26T15:18:25.000000Z",
      "deleted_at": null
    }
  ]
}
```

### Obtener producto
```http
GET /api/productos/{id}
```

**Respuesta `200`**
```json
{
  "data": {
    "id": 1,
    "nombre": "Laptop Pro 15",
    "descripcion": "Laptop de alto rendimiento con 16GB RAM y SSD 512GB.",
    "stock": 25,
    "precio": 1299.99,
    "created_at": "2026-02-26T15:18:25.000000Z",
    "updated_at": "2026-02-26T15:18:25.000000Z",
    "deleted_at": null
  }
}
```

### Crear producto
```http
POST /api/productos
Content-Type: application/json

{
  "nombre": "Mouse Inalámbrico",
  "descripcion": "Mouse ergonómico Bluetooth",
  "stock": 50,
  "precio": 29.99
}
```

| Campo         | Tipo    | Requerido | Descripción              |
|---------------|---------|-----------|--------------------------|
| `nombre`      | string  | Sí        | Máximo 255 caracteres    |
| `descripcion` | string  | No        | Descripción del producto |
| `stock`       | integer | Sí        | Mínimo 0                 |
| `precio`      | numeric | Sí        | Mínimo 0                 |

**Respuesta `201`**
```json
{
  "data": {
    "id": 6,
    "nombre": "Mouse Inalámbrico",
    "descripcion": "Mouse ergonómico Bluetooth",
    "stock": 50,
    "precio": 29.99,
    "created_at": "2026-02-26T15:18:25.000000Z",
    "updated_at": "2026-02-26T15:18:25.000000Z",
    "deleted_at": null
  }
}
```

### Actualizar producto
```http
PATCH /api/productos/{id}
Content-Type: application/json

{
  "stock": 100
}
```

> Con `PATCH` solo se actualizan los campos enviados. Con `PUT` se deben enviar todos los campos.

**Respuesta `200`**
```json
{
  "data": {
    "id": 6,
    "nombre": "Mouse Inalámbrico",
    "stock": 100,
    ...
  }
}
```

### Eliminar producto (soft delete)
```http
DELETE /api/productos/{id}
```

**Respuesta `200`**
```json
{
  "message": "Producto eliminado correctamente.",
  "data": { ... }
}
```

> El producto no se elimina físicamente de la base de datos. Se puede restaurar con el endpoint `/restore`.

### Restaurar producto
```http
PATCH /api/productos/{id}/restore
```

**Respuesta `200`**
```json
{
  "message": "Producto restaurado correctamente.",
  "data": { ... }
}
```

## Respuestas de error

| Código | Descripción                                   |
|--------|-----------------------------------------------|
| `404`  | Recurso no encontrado                         |
| `404`  | Ruta no encontrada                            |
| `422`  | Datos de validación inválidos                 |
| `422`  | Intento de restaurar un producto no eliminado |

**Ejemplo error de validación `422`**
```json
{
  "message": "Los datos proporcionados no son válidos.",
  "errors": {
    "nombre": ["El nombre del producto es obligatorio."],
    "precio": ["El precio es obligatorio."]
  }
}
```

## Tests

El proyecto usa **Pest PHP** con base de datos SQLite en memoria, sin necesidad de configuración adicional.

```bash
# Ejecutar todos los tests
php artisan test

# Solo tests unitarios
php artisan test --testsuite=Unit

# Solo tests de feature
php artisan test --testsuite=Feature
```

**Cobertura: 30 tests / 76 assertions**

| Suite   | Archivo                  | Tests | Descripción                        |
|---------|--------------------------|-------|------------------------------------|
| Unit    | `ProductoServiceTest`    | 10    | Lógica de negocio del service      |
| Feature | `ProductoControllerTest` | 18    | Endpoints HTTP de extremo a extremo|

## Colección Bruno

En la carpeta `crud-productos-api-laravel/` se encuentra la colección de pruebas para [Bruno](https://www.usebruno.com/).

| Archivo          | Método   | Endpoint                      |
|------------------|----------|-------------------------------|
| `getAllProducts`  | `GET`    | `/api/productos`              |
| `getProductsId`  | `GET`    | `/api/productos/{id}`         |
| `createProducts` | `POST`   | `/api/productos`              |
| `updateProducts` | `PATCH`  | `/api/productos/{id}`         |
| `deleteProducts` | `DELETE` | `/api/productos/{id}`         |
| `restoreProduct` | `PATCH`  | `/api/productos/{id}/restore` |

Para usarla: abrir Bruno → **Open Collection** → seleccionar la carpeta `crud-productos-api-laravel/`.
