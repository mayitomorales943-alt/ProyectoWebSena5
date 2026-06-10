# Guía de Pruebas de la API con Postman (Evidencia: GA7-220501096-AA5-EV04)

Este documento contiene la guía paso a paso para realizar las pruebas de la API REST utilizando **Postman**, registrar las evidencias con capturas de pantalla y preparar el video solicitado para la entrega.

---

## 1. Preparación del Entorno
1. Asegúrate de tener **XAMPP** (Apache y MySQL) activo y de haber importado la base de datos `database.sql`.
2. Inicia tu servidor PHP local:
   * **Opción A (Recomendada):** Inicia el servidor embebido ejecutando en PowerShell:
     ```bash
     C:\xampp\php\php.exe -S localhost:8000 -t "C:\Users\Usuario\Documents\proyecto diseño API"
     ```
     *(La URL base de la API será: `http://localhost:8000/api/`)*
   * **Opción B:** Copia el proyecto a `C:\xampp\htdocs\` y usa la URL de Apache.
     *(La URL base de la API será: `http://localhost/proyecto%20diseño%20API/api/`)*

---

## 2. Importar la Colección en Postman
1. Abre **Postman**.
2. Haz clic en el botón **Import** (esquina superior izquierda).
3. Selecciona el archivo `postman_collection.json` ubicado en la raíz del proyecto.
4. Verás aparecer una nueva colección llamada **`Inventario API - SENA`** con todas las peticiones listas para Categorías y Productos.

*Nota: Por defecto, las peticiones usan la URL `http://localhost:8000/api/`. Si ejecutas la API en un puerto u host diferente, edita la variable `base_url` en la pestaña **Variables** de la colección en Postman.*

---

## 3. Pruebas Requeridas para Capturas de Pantalla

Para el documento de evidencias de la actividad **AA5-EV04**, debes documentar con capturas de pantalla las siguientes solicitudes y respuestas:

### Caso 1: Obtener Todas las Categorías (Módulo 1)
* **Método:** `GET`
* **URL:** `{{base_url}}/categories`
* **Acción:** Ejecuta la petición y toma captura del JSON con código `200 OK` que muestra la lista inicial.

### Caso 2: Crear una Nueva Categoría (Validación Exitosa)
* **Método:** `POST`
* **URL:** `{{base_url}}/categories`
* **Cuerpo (JSON):**
  ```json
  {
      "name": "Deportes",
      "description": "Artículos y ropa deportiva."
  }
  ```
* **Acción:** Envía la petición, toma captura de la respuesta exitosa `201 Created` y el ID asignado.

### Caso 3: Error de Validación en Categorías (Duplicidad)
* **Método:** `POST`
* **URL:** `{{base_url}}/categories`
* **Cuerpo (JSON):** *(Usa el mismo nombre "Deportes" de nuevo)*
  ```json
  {
      "name": "Deportes",
      "description": "Otra descripción."
  }
  ```
* **Acción:** Envía la petición, toma captura de la respuesta de conflicto `409 Conflict`.

### Caso 4: Obtener Todos los Productos (Módulo 2)
* **Método:** `GET`
* **URL:** `{{base_url}}/products`
* **Acción:** Ejecuta la petición y toma captura del JSON con código `200 OK` que incluye la lista de productos con su respectivo campo `category_name`.

### Caso 5: Crear un Nuevo Producto (Validación Exitosa)
* **Método:** `POST`
* **URL:** `{{base_url}}/products`
* **Cuerpo (JSON):** *(Asegúrate de que `category_id` coincida con la categoría creada "Deportes")*
  ```json
  {
      "name": "Balón de Baloncesto Spalding",
      "description": "Balón oficial de cuero sintético número 7.",
      "price": 145000.00,
      "stock": 15,
      "category_id": 4
  }
  ```
* **Acción:** Envía la petición y toma captura de la respuesta exitosa `201 Created`.

### Caso 6: Error de Validación en Productos (Precio Negativo)
* **Método:** `POST`
* **URL:** `{{base_url}}/products`
* **Cuerpo (JSON):**
  ```json
  {
      "name": "Balón de Baloncesto Spalding",
      "price": -100,
      "stock": 15,
      "category_id": 4
  }
  ```
* **Acción:** Envía la petición, toma captura de la respuesta de error `400 Bad Request`.

---

## 4. Estructura del Video Solicitado

La lista de chequeo exige grabar un video corto mostrando las pruebas de funcionamiento de la API. Te recomendamos el siguiente orden para tu video (máximo 3-5 minutos):

1. **Introducción:** Muestra brevemente la base de datos en PHPMyAdmin con las tablas creadas.
2. **Servidor:** Muestra que el servidor local está activo (ya sea Apache en XAMPP o el comando de terminal ejecutando PHP).
3. **Prueba de Categorías en Postman:**
   * Haz un `GET` a `/api/categories` para mostrar el listado inicial.
   * Haz un `POST` a `/api/categories` para crear una categoría nueva (por ejemplo, "Herramientas").
   * Muestra la base de datos o ejecuta otro `GET` para comprobar que se ha guardado.
4. **Prueba de Productos en Postman:**
   * Haz un `GET` a `/api/products` para mostrar el listado de productos.
   * Haz un `POST` a `/api/products` asignándole la categoría creada en el paso anterior.
   * Haz un `PUT` a `/api/products/{id}` para actualizar el precio de uno de los productos existentes.
5. **Prueba de Validaciones:** Muestra que el sistema rechaza productos con precios negativos o sin campos obligatorios (`400 Bad Request`).
6. **Eliminación:** Haz un `DELETE` a un producto para mostrar que se puede borrar sin problemas.
7. **Cierre:** Conclusión rápida sobre el cumplimiento de la modularidad y las pruebas.
