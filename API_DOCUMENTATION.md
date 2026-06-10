# Documentación Técnica de la API de Inventario

Esta API REST responde utilizando el formato JSON estándar y maneja los códigos de estado HTTP para indicar el éxito o fracaso de las operaciones.

## Configuración de Cabeceras (Headers)
Para todas las solicitudes de escritura (`POST`, `PUT`), debe enviar la siguiente cabecera:
* `Content-Type: application/json`

---

## 1. Módulo: Categorías (`/api/categories`)

### 1.1 Obtener todas las categorías
* **Método:** `GET`
* **URL:** `/api/categories`
* **Descripción:** Retorna una lista con todas las categorías registradas.
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "count": 3,
    "data": [
        {
            "id": 1,
            "name": "Tecnología",
            "description": "Dispositivos electrónicos, computadoras, celulares y accesorios.",
            "created_at": "2026-06-10 18:00:00"
        }
    ]
}
```

### 1.2 Obtener una categoría por ID
* **Método:** `GET`
* **URL:** `/api/categories/{id}`
* **Descripción:** Retorna la categoría correspondiente al ID.
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "data": {
        "id": 1,
        "name": "Tecnología",
        "description": "Dispositivos electrónicos, computadoras, celulares y accesorios.",
        "created_at": "2026-06-10 18:00:00"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** ID no es entero.
  * **404 Not Found:** Categoría no existe.

### 1.3 Crear una categoría
* **Método:** `POST`
* **URL:** `/api/categories`
* **Cuerpo de la Petición (JSON):**
```json
{
    "name": "Deportes",
    "description": "Artículos deportivos, ropa para ejercicio y accesorios."
}
```
* **Reglas de Validación:**
  * `name`: Obligatorio, texto, máx. 100 caracteres. Debe ser único.
* **Respuesta Exitosa (201 Created):**
```json
{
    "status": "success",
    "message": "Categoría creada exitosamente.",
    "data": {
        "id": 4,
        "name": "Deportes",
        "description": "Artículos deportivos, ropa para ejercicio y accesorios."
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** Nombre vacío o demasiado largo.
  * **409 Conflict:** Ya existe una categoría con ese nombre.

### 1.4 Actualizar una categoría
* **Método:** `PUT`
* **URL:** `/api/categories/{id}`
* **Cuerpo de la Petición (JSON):**
```json
{
    "name": "Deportes y Recreación",
    "description": "Artículos para deportes y actividades al aire libre."
}
```
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "message": "Categoría actualizada exitosamente.",
    "data": {
        "id": 4,
        "name": "Deportes y Recreación",
        "description": "Artículos para deportes y actividades al aire libre."
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** Validaciones fallidas o falta ID.
  * **404 Not Found:** Categoría no existe.
  * **409 Conflict:** El nuevo nombre ya está en uso por otra categoría.

### 1.5 Eliminar una categoría
* **Método:** `DELETE`
* **URL:** `/api/categories/{id}`
* **Descripción:** Elimina una categoría si no tiene productos asociados.
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "message": "Categoría eliminada exitosamente."
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** La categoría tiene productos asociados (restricción por clave foránea).
  * **404 Not Found:** Categoría no existe.

---

## 2. Módulo: Productos (`/api/products`)

### 2.1 Obtener todos los productos
* **Método:** `GET`
* **URL:** `/api/products`
* **Descripción:** Retorna una lista con todos los productos e incluye el nombre de su categoría correspondiente.
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "count": 4,
    "data": [
        {
            "id": 1,
            "name": "Smartphone Samsung Galaxy S23",
            "description": "Teléfono inteligente con 256GB de almacenamiento y cámara de 50MP.",
            "price": 3499900,
            "stock": 15,
            "category_id": 1,
            "category_name": "Tecnología",
            "created_at": "2026-06-10 18:00:00"
        }
    ]
}
```

### 2.2 Obtener un producto por ID
* **Método:** `GET`
* **URL:** `/api/products/{id}`
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "data": {
        "id": 1,
        "name": "Smartphone Samsung Galaxy S23",
        "description": "Teléfono inteligente con 256GB de almacenamiento y cámara de 50MP.",
        "price": 3499900,
        "stock": 15,
        "category_id": 1,
        "category_name": "Tecnología",
        "created_at": "2026-06-10 18:00:00"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** ID inválido.
  * **404 Not Found:** Producto no existe.

### 2.3 Crear un producto
* **Método:** `POST`
* **URL:** `/api/products`
* **Cuerpo de la Petición (JSON):**
```json
{
    "name": "Balón de Fútbol N°5",
    "description": "Balón de fútbol profesional de cuero sintético.",
    "price": 120000.00,
    "stock": 30,
    "category_id": 3
}
```
* **Reglas de Validación:**
  * `name`: Obligatorio, máx. 150 caracteres.
  * `price`: Obligatorio, numérico, mayor o igual a 0.
  * `stock`: Obligatorio, entero, mayor o igual a 0.
  * `category_id`: Obligatorio, debe pertenecer a una categoría existente.
* **Respuesta Exitosa (201 Created):**
```json
{
    "status": "success",
    "message": "Producto creado exitosamente.",
    "data": {
        "id": 5,
        "name": "Balón de Fútbol N°5",
        "description": "Balón de fútbol profesional de cuero sintético.",
        "price": 120000,
        "stock": 30,
        "category_id": 3,
        "category_name": "Ropa y Calzado"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** Campos requeridos vacíos, precio o stock negativos, tipos de datos inválidos.
  * **422 Unprocessable Entity:** La categoría asignada (`category_id`) no existe en la base de datos.

### 2.4 Actualizar un producto
* **Método:** `PUT`
* **URL:** `/api/products/{id}`
* **Cuerpo de la Petición (JSON):**
```json
{
    "name": "Balón de Fútbol N°5 Oficial",
    "description": "Balón de fútbol profesional reglamentario.",
    "price": 125000.00,
    "stock": 25,
    "category_id": 3
}
```
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "message": "Producto actualizado exitosamente.",
    "data": {
        "id": 5,
        "name": "Balón de Fútbol N°5 Oficial",
        "description": "Balón de fútbol profesional reglamentario.",
        "price": 125000,
        "stock": 25,
        "category_id": 3,
        "category_name": "Ropa y Calzado"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request / 404 Not Found / 422 Unprocessable Entity:** Mismas validaciones que en la creación.

### 2.5 Eliminar un producto
* **Método:** `DELETE`
* **URL:** `/api/products/{id}`
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "message": "Producto eliminado exitosamente."
}
```
* **Respuestas de Error:**
  * **404 Not Found:** El producto no existe.
