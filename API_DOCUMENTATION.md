# Documentación Técnica de la API de la Plataforma Educativa

Esta API REST responde utilizando el formato JSON estándar y maneja los códigos de estado HTTP para indicar el éxito o fracaso de las operaciones.

## Configuración de Cabeceras (Headers)
Para todas las solicitudes de escritura (`POST`, `PUT`), debe enviar la siguiente cabecera:
* `Content-Type: application/json`

---

## 1. Módulo: Usuarios y Autenticación (`/api/users`)

### 1.1 Registro de Usuario
* **Método:** `POST`
* **URL:** `/api/users/register`
* **Descripción:** Registra un nuevo usuario en la plataforma con la contraseña cifrada.
* **Cuerpo de la Petición (JSON):**
```json
{
    "name": "Carlos Pérez",
    "email": "carlos@plataforma.com",
    "password": "carlos123"
}
```
* **Reglas de Validación:**
  * `name`: Obligatorio, texto, máx. 100 caracteres.
  * `email`: Obligatorio, formato de correo válido, único en la base de datos, máx. 150 caracteres.
  * `password`: Obligatorio, mínimo 6 caracteres.
* **Respuesta Exitosa (201 Created):**
```json
{
    "status": "success",
    "message": "Usuario registrado exitosamente.",
    "data": {
        "id": 3,
        "name": "Carlos Pérez",
        "email": "carlos@plataforma.com"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** Campos vacíos, contraseñas cortas o formato de correo inválido.
  * **409 Conflict:** El correo electrónico ya se encuentra registrado por otro usuario.

### 1.2 Inicio de Sesión (Login)
* **Método:** `POST`
* **URL:** `/api/users/login`
* **Descripción:** Inicia sesión validando las credenciales contra la base de datos.
* **Cuerpo de la Petición (JSON):**
```json
{
    "email": "carlos@plataforma.com",
    "password": "carlos123"
}
```
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "message": "Inicio de sesión exitoso.",
    "data": {
        "id": 3,
        "name": "Carlos Pérez",
        "email": "carlos@plataforma.com"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** Falta enviar correo o contraseña.
  * **401 Unauthorized:** Correo o contraseña incorrectos.

### 1.3 Obtener Perfil por ID
* **Método:** `GET`
* **URL:** `/api/users/{id}`
* **Descripción:** Retorna la información pública del perfil del usuario.
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "data": {
        "id": 3,
        "name": "Carlos Pérez",
        "email": "carlos@plataforma.com",
        "created_at": "2026-06-10 18:50:00"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** ID no es un número entero válido.
  * **404 Not Found:** Usuario no encontrado.

### 1.4 Actualizar Perfil (Personalización de Nombre y Contraseña)
* **Método:** `PUT`
* **URL:** `/api/users/{id}`
* **Descripción:** Permite al usuario actualizar su nombre y/o establecer una nueva contraseña (que se cifrará automáticamente).
* **Cuerpo de la Petición (JSON):** *(Puede enviar uno o ambos campos)*
```json
{
    "name": "Carlos Pérez Modificado",
    "password": "nuevaclave123"
}
```
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "message": "Perfil actualizado exitosamente.",
    "data": {
        "id": 3,
        "name": "Carlos Pérez Modificado",
        "email": "carlos@plataforma.com"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** Cuerpo vacío, contraseña menor a 6 caracteres o nombre excesivamente largo.
  * **404 Not Found:** Usuario no existe.

---

## 2. Módulo: Cursos (`/api/courses`)

### 2.1 Obtener todos los cursos
* **Método:** `GET`
* **URL:** `/api/courses`
* **Descripción:** Retorna una lista con todos los cursos registrados en la plataforma.
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "count": 3,
    "data": [
        {
            "id": 1,
            "title": "Desarrollo de APIs con PHP",
            "description": "Aprende a diseñar y construir APIs REST robustas utilizando PHP nativo, PDO y arquitectura limpia.",
            "duration_hours": 40,
            "instructor": "Instructor SENA",
            "created_at": "2026-06-10 18:00:00"
        }
    ]
}
```

### 2.2 Obtener un curso por ID
* **Método:** `GET`
* **URL:** `/api/courses/{id}`
* **Descripción:** Retorna los detalles de un único curso.
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "data": {
        "id": 1,
        "title": "Desarrollo de APIs con PHP",
        "description": "Aprende a diseñar y construir APIs REST robustas utilizando PHP nativo, PDO y arquitectura limpia.",
        "duration_hours": 40,
        "instructor": "Instructor SENA",
        "created_at": "2026-06-10 18:00:00"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** ID no es entero.
  * **404 Not Found:** Curso no existe.

### 2.3 Crear un curso
* **Método:** `POST`
* **URL:** `/api/courses`
* **Cuerpo de la Petición (JSON):**
```json
{
    "title": "Patrones de Diseño de Software",
    "description": "Curso sobre patrones de diseño creacionales, estructurales y de comportamiento.",
    "duration_hours": 35,
    "instructor": "Juan Pérez"
}
```
* **Reglas de Validación:**
  * `title`: Obligatorio, texto, máx. 150 caracteres. Debe ser único.
  * `duration_hours`: Obligatorio, número entero mayor a 0.
  * `instructor`: Obligatorio, texto, máx. 100 caracteres.
* **Respuesta Exitosa (201 Created):**
```json
{
    "status": "success",
    "message": "Curso creado exitosamente.",
    "data": {
        "id": 4,
        "title": "Patrones de Diseño de Software",
        "description": "Curso sobre patrones de diseño creacionales, estructurales y de comportamiento.",
        "duration_hours": 35,
        "instructor": "Juan Pérez"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request:** Campos requeridos vacíos, duración no válida o datos excesivamente largos.
  * **409 Conflict:** Ya existe un curso registrado con ese mismo título.

### 2.4 Actualizar un curso
* **Método:** `PUT`
* **URL:** `/api/courses/{id}`
* **Cuerpo de la Petición (JSON):**
```json
{
    "title": "Patrones de Diseño de Software Avanzado",
    "description": "Curso detallado de patrones de diseño avanzados.",
    "duration_hours": 40,
    "instructor": "Juan Pérez"
}
```
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "message": "Curso actualizado exitosamente.",
    "data": {
        "id": 4,
        "title": "Patrones de Diseño de Software Avanzado",
        "description": "Curso detallado de patrones de diseño avanzados.",
        "duration_hours": 40,
        "instructor": "Juan Pérez"
    }
}
```
* **Respuestas de Error:**
  * **400 Bad Request / 404 Not Found / 409 Conflict:** Mismas validaciones que en la creación.

### 2.5 Eliminar un curso
* **Método:** `DELETE`
* **URL:** `/api/courses/{id}`
* **Descripción:** Elimina permanentemente un curso del sistema.
* **Respuesta Exitosa (200 OK):**
```json
{
    "status": "success",
    "message": "Curso eliminado exitosamente."
}
```
* **Respuestas de Error:**
  * **404 Not Found:** Curso no existe.
