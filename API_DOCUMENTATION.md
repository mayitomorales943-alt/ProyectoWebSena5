# Documentación Técnica de la API
## SENA GA7-220501096-AA5-EV03 / AA5-EV04

API REST desarrollada en PHP nativo para el manejo de autenticación de usuarios.  
Todas las respuestas son en formato **JSON** y utilizan códigos de estado HTTP estándar.

**Header requerido en todas las peticiones:**
```
Content-Type: application/json
```

---

## Módulo 1 — Registro de Usuario

### Endpoint
```
POST http://localhost:8000/api/register
```

### Campos del Body (JSON)
| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| `name` | string | ✅ Sí | Máximo 100 caracteres |
| `email` | string | ✅ Sí | Formato válido, único en BD |
| `password` | string | ✅ Sí | Mínimo 6 caracteres |

### Caso exitoso → `201 Created`
**Body enviado:**
```json
{
    "name": "Carlos Pérez",
    "email": "carlos@plataforma.com",
    "password": "carlos123"
}
```
**Respuesta:**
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

### Casos de error

**Nombre vacío → `400 Bad Request`**
```json
{ "name": "", "email": "carlos@plataforma.com", "password": "carlos123" }
```
```json
{ "status": "error", "campo": "name", "message": "El nombre es obligatorio." }
```

---

**Email con formato inválido → `400 Bad Request`**
```json
{ "name": "Carlos", "email": "no-es-email", "password": "carlos123" }
```
```json
{ "status": "error", "campo": "email", "message": "El formato del correo electrónico no es válido." }
```

---

**Contraseña vacía → `400 Bad Request`**
```json
{ "name": "Carlos", "email": "carlos@plataforma.com", "password": "" }
```
```json
{ "status": "error", "campo": "password", "message": "La contraseña es obligatoria." }
```

---

**Contraseña menor a 6 caracteres → `400 Bad Request`**
```json
{ "name": "Carlos", "email": "carlos@plataforma.com", "password": "123" }
```
```json
{ "status": "error", "campo": "password", "message": "La contraseña debe tener al menos 6 caracteres." }
```

---

**Email ya registrado → `409 Conflict`**
```json
{ "name": "Otro", "email": "aprendiz@sena.edu.co", "password": "abcdef" }
```
```json
{ "status": "error", "campo": "email", "message": "El correo 'aprendiz@sena.edu.co' ya está registrado por otro usuario." }
```

---

## Módulo 2 — Inicio de Sesión (Login)

### Endpoint
```
POST http://localhost:8000/api/login
```

### Campos del Body (JSON)
| Campo | Tipo | Obligatorio | Reglas |
|---|---|---|---|
| `email` | string | ✅ Sí | Formato válido |
| `password` | string | ✅ Sí | No puede estar vacía |

### Caso exitoso → `200 OK`
**Body enviado:**
```json
{
    "email": "aprendiz@sena.edu.co",
    "password": "123456"
}
```
**Respuesta:**
```json
{
    "status": "success",
    "message": "Inicio de sesión exitoso.",
    "data": {
        "id": 2,
        "name": "Aprendiz SENA",
        "email": "aprendiz@sena.edu.co"
    }
}
```

### Casos de error

**Email vacío → `400 Bad Request`**
```json
{ "email": "", "password": "123456" }
```
```json
{ "status": "error", "campo": "email", "message": "El correo electrónico es obligatorio." }
```

---

**Contraseña vacía → `400 Bad Request`**
```json
{ "email": "aprendiz@sena.edu.co", "password": "" }
```
```json
{ "status": "error", "campo": "password", "message": "La contraseña es obligatoria." }
```

---

**Formato de email inválido → `400 Bad Request`**
```json
{ "email": "esto-no-es-email", "password": "123456" }
```
```json
{ "status": "error", "campo": "email", "message": "El formato del correo electrónico no es válido." }
```

---

**Contraseña incorrecta → `401 Unauthorized`**
```json
{ "email": "aprendiz@sena.edu.co", "password": "claveincorrecta" }
```
```json
{ "status": "error", "message": "Credenciales incorrectas. Verifique su correo y contraseña." }
```

---

**Email no registrado → `401 Unauthorized`**
```json
{ "email": "noexiste@correo.com", "password": "123456" }
```
```json
{ "status": "error", "message": "Credenciales incorrectas. Verifique su correo y contraseña." }
```

---

## Tabla de códigos de respuesta

| Código | Significado | Cuándo ocurre |
|---|---|---|
| `200 OK` | Éxito | Login correcto |
| `201 Created` | Creado | Registro exitoso |
| `400 Bad Request` | Error de validación | Campos vacíos o datos inválidos |
| `401 Unauthorized` | No autorizado | Credenciales de login incorrectas |
| `409 Conflict` | Conflicto | Email ya registrado |
| `500 Internal Server Error` | Error del servidor | Fallo en la base de datos |
