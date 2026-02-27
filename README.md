# CRUD Productos API

API REST para la gestión de productos y tipos construida con **Laravel 12**. Incluye operaciones CRUD completas, soft delete con restauración, paginación, búsqueda por nombre, validaciones, manejo de errores y tests.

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
│   │   ├── ProductoController.php       # Manejo de requests y responses HTTP
│   │   └── TipoController.php
│   ├── Requests/
│   │   ├── StoreProductoRequest.php     # Validación para creación
│   │   ├── UpdateProductoRequest.php    # Validación para actualización
│   │   ├── StoreTipoRequest.php
│   │   └── UpdateTipoRequest.php
│   └── Resources/
│       ├── ProductoResource.php         # Formato de respuesta JSON
│       └── TipoResource.php
├── Models/
│   ├── Producto.php                     # Modelo con SoftDeletes
│   └── Tipo.php
└── Services/
    ├── ProductoService.php              # Lógica de negocio
    └── TipoService.php
```

## Endpoints

Base URL: `http://localhost:8000/api`

### Productos

| Método   | Endpoint                        | Descripción                        |
|----------|---------------------------------|------------------------------------|
| `GET`    | `/productos`                    | Lista productos (paginado)         |
| `GET`    | `/productos/search?nombre=...`  | Busca productos por nombre         |
| `GET`    | `/productos/{id}`               | Obtiene un producto por ID         |
| `POST`   | `/productos`                    | Crea un nuevo producto             |
| `PUT`    | `/productos/{id}`               | Actualiza un producto completo     |
| `PATCH`  | `/productos/{id}`               | Actualiza campos específicos       |
| `DELETE` | `/productos/{id}`               | Elimina un producto (soft delete)  |
| `PATCH`  | `/productos/{id}/restore`       | Restaura un producto eliminado     |

### Tipos

| Método   | Endpoint                  | Descripción                      |
|----------|---------------------------|----------------------------------|
| `GET`    | `/tipos`                  | Lista tipos (paginado)           |
| `GET`    | `/tipos/{id}`             | Obtiene un tipo por ID           |
| `POST`   | `/tipos`                  | Crea un nuevo tipo               |
| `PUT`    | `/tipos/{id}`             | Actualiza un tipo completo       |
| `PATCH`  | `/tipos/{id}`             | Actualiza campos específicos     |
| `DELETE` | `/tipos/{id}`             | Elimina un tipo (soft delete)    |
| `PATCH`  | `/tipos/{id}/restore`     | Restaura un tipo eliminado       |

---

## Paginación

Los endpoints de listado (`GET /productos` y `GET /tipos`) y el de búsqueda (`GET /productos/search`) aceptan los siguientes query params:

| Parámetro  | Tipo    | Descripción                          | Default |
|------------|---------|--------------------------------------|---------|
| `page`     | integer | Número de página                     | `1`     |
| `per_page` | integer | Resultados por página (máx. 100)     | `15`    |

La respuesta incluye metadatos de paginación:

```json
{
  "data": [...],
  "links": {
    "first": "http://localhost:8000/api/productos?page=1",
    "last":  "http://localhost:8000/api/productos?page=4",
    "prev":  null,
    "next":  "http://localhost:8000/api/productos?page=2"
  },
  "meta": {
    "current_page": 1,
    "last_page":    4,
    "per_page":     15,
    "total":        52
  }
}
```

---

## Referencia de la API

### Productos

#### Listar productos
```http
GET /api/productos?page=1&per_page=15
```

**Respuesta `200`**
```json
{
  "data": [
    {
      "id": 1,
      "tipo": {
        "id": 2,
        "nombre": "Electrónica",
        "descripcion": null,
        "created_at": "2026-02-26T20:00:00.000000Z",
        "updated_at": "2026-02-26T20:00:00.000000Z",
        "deleted_at": null
      },
      "nombre": "Laptop Pro 15",
      "descripcion": "Laptop de alto rendimiento con 16GB RAM y SSD 512GB.",
      "stock": 25,
      "precio": 1299.99,
      "created_at": "2026-02-26T20:00:00.000000Z",
      "updated_at": "2026-02-26T20:00:00.000000Z",
      "deleted_at": null
    }
  ],
  "links": { ... },
  "meta": { ... }
}
```

---

#### Buscar productos por nombre
```http
GET /api/productos/search?nombre=laptop&page=1&per_page=10
```

| Parámetro  | Requerido | Descripción                              |
|------------|-----------|------------------------------------------|
| `nombre`   | Sí        | Texto a buscar (búsqueda parcial `LIKE`) |
| `page`     | No        | Número de página (default `1`)           |
| `per_page` | No        | Resultados por página (default `15`)     |

**Respuesta `200`**
```json
{
  "data": [ ... ],
  "links": { ... },
  "meta": { ... }
}
```

**Respuesta `422`** — Parámetro `nombre` ausente o inválido
```json
{
  "message": "The nombre field is required.",
  "errors": {
    "nombre": ["The nombre field is required."]
  }
}
```

---

#### Obtener producto
```http
GET /api/productos/{id}
```

**Respuesta `200`**
```json
{
  "data": {
    "id": 1,
    "tipo": { ... },
    "nombre": "Laptop Pro 15",
    "descripcion": "Laptop de alto rendimiento con 16GB RAM y SSD 512GB.",
    "stock": 25,
    "precio": 1299.99,
    "created_at": "2026-02-26T20:00:00.000000Z",
    "updated_at": "2026-02-26T20:00:00.000000Z",
    "deleted_at": null
  }
}
```

---

#### Crear producto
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
  "data": { ... }
}
```

---

#### Actualizar producto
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
  "data": { ... }
}
```

---

#### Eliminar producto (soft delete)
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

---

#### Restaurar producto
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

**Respuesta `422`** — El producto no está eliminado
```json
{
  "message": "El producto no está eliminado."
}
```

---

### Tipos

#### Listar tipos
```http
GET /api/tipos?page=1&per_page=15
```

**Respuesta `200`**
```json
{
  "data": [
    {
      "id": 1,
      "nombre": "Electrónica",
      "descripcion": "Dispositivos electrónicos",
      "created_at": "2026-02-26T20:00:00.000000Z",
      "updated_at": "2026-02-26T20:00:00.000000Z",
      "deleted_at": null
    }
  ],
  "links": { ... },
  "meta": { ... }
}
```

---

#### Obtener tipo
```http
GET /api/tipos/{id}
```

**Respuesta `200`**
```json
{
  "data": { ... }
}
```

---

#### Crear tipo
```http
POST /api/tipos
Content-Type: application/json

{
  "nombre": "Ropa",
  "descripcion": "Prendas de vestir"
}
```

| Campo         | Tipo   | Requerido | Descripción           |
|---------------|--------|-----------|-----------------------|
| `nombre`      | string | Sí        | Máximo 255 caracteres |
| `descripcion` | string | No        |                       |

**Respuesta `201`**
```json
{
  "data": { ... }
}
```

---

#### Actualizar tipo
```http
PATCH /api/tipos/{id}
Content-Type: application/json

{
  "nombre": "Accesorios"
}
```

**Respuesta `200`**
```json
{
  "data": { ... }
}
```

---

#### Eliminar tipo (soft delete)
```http
DELETE /api/tipos/{id}
```

**Respuesta `200`**
```json
{
  "message": "Tipo eliminado correctamente.",
  "data": { ... }
}
```

---

#### Restaurar tipo
```http
PATCH /api/tipos/{id}/restore
```

**Respuesta `200`**
```json
{
  "message": "Tipo restaurado correctamente.",
  "data": { ... }
}
```

**Respuesta `422`** — El tipo no está eliminado
```json
{
  "message": "El tipo no está eliminado."
}
```

---

## Respuestas de error

| Código | Descripción                                   |
|--------|-----------------------------------------------|
| `404`  | Recurso no encontrado                         |
| `422`  | Datos de validación inválidos                 |
| `422`  | Intento de restaurar un recurso no eliminado  |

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

---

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

---

## Colección Bruno

En la carpeta `crud-productos-api-laravel/` se encuentra la colección de pruebas para [Bruno](https://www.usebruno.com/).

### Productos

| Archivo           | Método   | Endpoint                        |
|-------------------|----------|---------------------------------|
| `getAllProducts`   | `GET`    | `/api/productos`                |
| `searchProducts`  | `GET`    | `/api/productos/search?nombre=` |
| `getProductsId`   | `GET`    | `/api/productos/{id}`           |
| `createProducts`  | `POST`   | `/api/productos`                |
| `updateProducts`  | `PATCH`  | `/api/productos/{id}`           |
| `deleteProducts`  | `DELETE` | `/api/productos/{id}`           |
| `restoreProduct`  | `PATCH`  | `/api/productos/{id}/restore`   |

### Tipos

| Archivo        | Método   | Endpoint               |
|----------------|----------|------------------------|
| `getAllTipos`   | `GET`    | `/api/tipos`           |
| `getTipoId`    | `GET`    | `/api/tipos/{id}`      |
| `createTipo`   | `POST`   | `/api/tipos`           |
| `updateTipo`   | `PATCH`  | `/api/tipos/{id}`      |
| `deleteTipo`   | `DELETE` | `/api/tipos/{id}`      |
| `restoreTipo`  | `PATCH`  | `/api/tipos/{id}/restore` |

Para usarla: abrir Bruno → **Open Collection** → seleccionar la carpeta `crud-productos-api-laravel/`.
