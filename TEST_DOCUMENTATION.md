# Guía de Pruebas con Postman
## SENA GA7-220501096-AA5-EV04

---

## 1. Preparación antes de probar

### Iniciar MySQL
1. Abre **XAMPP Control Panel**.
2. Haz clic en **Start** junto a **MySQL**.

### Iniciar el servidor PHP
Abre **PowerShell** o **CMD** en la carpeta del proyecto y ejecuta:
```bash
C:\xampp\php\php.exe -S localhost:8000 index.php
```
Deja esa ventana abierta.

### Verificar que el servidor responde
Abre el navegador y ve a `http://localhost:8000/`. Debes ver:
```json
{
    "status": "success",
    "message": "API REST - Sistema de Autenticación (SENA GA7-220501096-AA5-EV03)"
}
```

---

## 2. Importar la colección en Postman

1. Abre **Postman**.
2. Clic en **Import** (botón arriba a la izquierda).
3. Selecciona el archivo `postman_collection.json` de la carpeta del proyecto.
4. Aparecerá la colección **"API Autenticación - SENA GA7-220501096-AA5-EV04"** con 12 peticiones.

---

## 3. Pruebas del Módulo 1 — Registro (`/api/register`)

Ejecuta cada petición en orden y verifica el código de respuesta:

| Petición | Resultado esperado |
|---|---|
| ✅ Registro Exitoso | `201 Created` |
| ❌ Error - Nombre vacío | `400 Bad Request` |
| ❌ Error - Email con formato inválido | `400 Bad Request` |
| ❌ Error - Contraseña menor a 6 caracteres | `400 Bad Request` |
| ❌ Error - Contraseña vacía | `400 Bad Request` |
| ❌ Error - Email ya registrado | `409 Conflict` |

---

## 4. Pruebas del Módulo 2 — Login (`/api/login`)

| Petición | Resultado esperado |
|---|---|
| ✅ Login Exitoso | `200 OK` |
| ❌ Error - Contraseña incorrecta | `401 Unauthorized` |
| ❌ Error - Email no registrado | `401 Unauthorized` |
| ❌ Error - Email vacío | `400 Bad Request` |
| ❌ Error - Contraseña vacía | `400 Bad Request` |
| ❌ Error - Formato de email inválido | `400 Bad Request` |

---

## 5. Datos de prueba disponibles en la BD

Estos usuarios ya están creados en la base de datos para hacer login:

| Email | Contraseña |
|---|---|
| `admin@plataforma.com` | `123456` |
| `aprendiz@sena.edu.co` | `123456` |

---

## 6. Dónde ver el código de respuesta en Postman

Después de ejecutar cada petición, el código de respuesta aparece en la parte inferior derecha:

```
Status: 200 OK       ← Login exitoso
Status: 201 Created  ← Registro exitoso
Status: 400 Bad Request  ← Campo inválido o vacío
Status: 401 Unauthorized ← Credenciales incorrectas
Status: 409 Conflict     ← Email duplicado
```
