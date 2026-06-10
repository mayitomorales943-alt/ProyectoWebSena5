# Guía de Pruebas de la API con Postman (Evidencia: GA7-220501096-AA5-EV04)

Este documento contiene la guía paso a paso para realizar las pruebas de la API REST utilizando **Postman**, registrar las evidencias con capturas de pantalla y preparar el video de sustentación.

---

## 1. Preparación del Entorno
1. Asegúrate de tener **XAMPP** (Apache y MySQL) activo y de haber importado la base de datos `database.sql`.
2. Inicia tu servidor local:
   * **Opción A (Recomendada - Servidor Embebido):** Inicia el servidor de desarrollo indicando el archivo enrutador principal en PowerShell:
     ```bash
     C:\xampp\php\php.exe -S localhost:8000 index.php
     ```
     *(La URL base de la API será: `http://localhost:8000/api/`)*
   * **Opción B (XAMPP Apache):** Copia la carpeta `proyecto diseño API` dentro de `C:\xampp\htdocs\`. Gracias al archivo `.htaccess` provisto, la reescritura de URL funcionará de manera automática.
     *(La URL base de la API será: `http://localhost/proyecto%20diseño%20API/api/`)*

---

## 2. Importar la Colección en Postman
1. Abre **Postman**.
2. Haz clic en el botón **Import** (esquina superior izquierda).
3. Selecciona el archivo `postman_collection.json` ubicado en la raíz del proyecto.
4. Verás aparecer una nueva colección llamada **`Plataforma Educativa API - SENA`** con todas las peticiones listas para los módulos de Usuarios y Cursos.

*Nota: Por defecto, las peticiones usan la URL `http://localhost:8000/api/`. Si ejecutas la API en Apache, edita la variable `base_url` en la pestaña **Variables** de la colección en Postman cambiándola a `http://localhost/proyecto%20diseño%20API/api`.*

---

## 3. Pruebas Requeridas para Capturas de Pantalla (Evidencia)

Para el documento de evidencias de la actividad **AA5-EV04**, debes documentar con capturas de pantalla las siguientes solicitudes y respuestas:

### Caso 1: Registrar un Nuevo Usuario (Módulo 1)
* **Método:** `POST`
* **URL:** `{{base_url}}/users/register`
* **Cuerpo (JSON):**
  ```json
  {
      "name": "Carlos Pérez",
      "email": "carlos@plataforma.com",
      "password": "carlos123"
  }
  ```
* **Acción:** Ejecuta la petición y toma captura del JSON con código `201 Created` que confirma el registro del usuario.

### Caso 2: Iniciar Sesión Exitosamente
* **Método:** `POST`
* **URL:** `{{base_url}}/users/login`
* **Cuerpo (JSON):**
  ```json
  {
      "email": "carlos@plataforma.com",
      "password": "carlos123"
  }
  ```
* **Acción:** Envía la petición, toma captura de la respuesta exitosa `200 OK` con los datos del usuario.

### Caso 3: Personalizar Perfil (Cambio de Nombre y Nueva Contraseña)
* **Método:** `PUT`
* **URL:** `{{base_url}}/users/3` (o el ID que se haya generado)
* **Cuerpo (JSON):**
  ```json
  {
      "name": "Carlos Pérez Modificado",
      "password": "nuevaclave123"
  }
  ```
* **Acción:** Envía la petición para cambiar el nombre y clave. Captura el código `200 OK` que confirma los cambios.

### Caso 4: Iniciar Sesión con Nueva Contraseña
* **Método:** `POST`
* **URL:** `{{base_url}}/users/login`
* **Cuerpo (JSON):**
  ```json
  {
      "email": "carlos@plataforma.com",
      "password": "nuevaclave123"
  }
  ```
* **Acción:** Envía la petición con la nueva clave. Captura la respuesta exitosa `200 OK`, demostrando que el hash del password se actualizó de forma correcta.

### Caso 5: Listar Todos los Cursos (Módulo 2)
* **Método:** `GET`
* **URL:** `{{base_url}}/courses`
* **Acción:** Ejecuta la petición y toma captura del JSON con código `200 OK` que muestra el listado inicial de cursos disponibles.

### Caso 6: Crear un Nuevo Curso (Validación Exitosa)
* **Método:** `POST`
* **URL:** `{{base_url}}/courses`
* **Cuerpo (JSON):**
  ```json
  {
      "title": "Patrones de Diseño de Software",
      "description": "Curso sobre patrones estructurales y creacionales.",
      "duration_hours": 35,
      "instructor": "Juan Pérez"
  }
  ```
* **Acción:** Envía la petición y toma captura de la respuesta exitosa `201 Created`.

---

## 4. Estructura del Video de Sustentación

Para grabar tu video de sustentación (máximo 3-5 minutos), te sugerimos seguir el siguiente orden:

1. **Introducción:** Muestra brevemente la base de datos `educational_db` en phpMyAdmin con las tablas `users` y `courses` creadas.
2. **Servidor Activo:** Muestra el terminal ejecutando `php -S localhost:8000 index.php` o la carpeta en XAMPP `htdocs` evidenciando el archivo `.htaccess`.
3. **Registro y Login:**
   * Registra un usuario nuevo en `/api/users/register`.
   * Inicia sesión con credenciales correctas en `/api/users/login`.
   * Simula un fallo de login enviando una contraseña errónea para mostrar la validación (`401 Unauthorized`).
4. **Personalización del Perfil:**
   * Haz una petición `PUT` a `/api/users/{id}` para cambiar el nombre de usuario y su clave.
   * Vuelve a iniciar sesión utilizando la nueva clave para demostrar el correcto funcionamiento del cifrado y actualización de datos.
5. **Gestión de Cursos (CRUD):**
   * Muestra el listado de cursos con `GET /api/courses`.
   * Crea un curso enviando datos en `POST /api/courses`.
   * Actualiza el curso con `PUT /api/courses/{id}`.
   * Elimina un curso enviando una solicitud `DELETE /api/courses/{id}`.
6. **Conclusión:** Breve cierre explicando que la API cumple con el diseño de base de datos relacional, validaciones de entrada, control de errores y modularidad requerida.
