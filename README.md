# API REST - Sistema de Autenticación de Usuarios
## Proyecto SENA: GA7-220501096-AA5-EV03 / AA5-EV04

API REST desarrollada en **PHP nativo** con **PDO** y **MySQL**, que implementa dos módulos:

1. **Módulo 1 — Registro**: Permite crear una cuenta de usuario con validación de datos y cifrado de contraseña.
2. **Módulo 2 — Inicio de Sesión (Login)**: Verifica las credenciales del usuario contra la base de datos con cifrado seguro.

---

## Estructura del Proyecto

```text
proyecto diseño API/
│
├── config/
│   └── database.php        # Conexión PDO a MySQL
│
├── controllers/
│   └── UserController.php  # Lógica de Registro y Login con validaciones
│
├── .htaccess               # Reescritura de URL para Apache (XAMPP)
├── database.sql            # Script para crear la base de datos y datos de prueba
├── index.php               # Enrutador principal (Front Controller)
├── postman_collection.json # Colección de Postman con 12 casos de prueba
├── API_DOCUMENTATION.md    # Documentación técnica de los endpoints
├── TEST_DOCUMENTATION.md   # Guía de pruebas con Postman
└── README.md               # Este archivo
```

---

## Requisitos para ejecutar el proyecto

- **XAMPP** instalado (con MySQL activo)
- **Postman** para probar los endpoints
- No se requiere ninguna dependencia adicional (sin Composer, sin frameworks)

---

## Pasos de instalación

### PASO 1 — Extraer el proyecto

Descomprime el archivo `.rar` en cualquier carpeta. Por ejemplo:
```
C:\Users\TuNombre\Documents\proyecto diseño API\
```

---

### PASO 2 — Importar la base de datos

1. Abre **XAMPP Control Panel** e inicia **MySQL** (botón `Start`).
2. Abre el navegador y ve a: `http://localhost/phpmyadmin`
3. Haz clic en la pestaña **SQL** (parte superior).
4. Abre el archivo `database.sql` con el Bloc de notas, **copia todo el contenido** y pégalo en phpMyAdmin.
5. Haz clic en **Continuar** (o **Go**).
6. Verás que se crea la base de datos `educational_db` con la tabla `users` y 2 usuarios de prueba.

---

### PASO 3 — Iniciar el servidor PHP

Abre una ventana de **PowerShell** o **Símbolo del sistema (CMD)** dentro de la carpeta del proyecto y ejecuta:

```bash
C:\xampp\php\php.exe -S localhost:8000 index.php
```

Dejarás esa ventana abierta mientras haces las pruebas. Verás:
```
PHP 8.x Development Server started at http://localhost:8000
```

> **Alternativa con Apache:** Copia la carpeta dentro de `C:\xampp\htdocs\` y usa la URL:
> `http://localhost/proyecto diseño API/api/`

---

### PASO 4 — Verificar que funciona

Abre el navegador y ve a:
```
http://localhost:8000/
```

Debes ver esta respuesta JSON:
```json
{
    "status": "success",
    "message": "API REST - Sistema de Autenticación (SENA GA7-220501096-AA5-EV03)",
    "modulos": {
        "Módulo 1 - Registro": "POST /api/register",
        "Módulo 2 - Inicio de Sesión": "POST /api/login"
    }
}
```

---

### PASO 5 — Importar y probar en Postman

1. Abre **Postman**.
2. Clic en **Import** (esquina superior izquierda).
3. Selecciona el archivo `postman_collection.json` de la carpeta del proyecto.
4. Aparecerá la colección **"API Autenticación - SENA GA7-220501096-AA5-EV04"** con 12 peticiones listas.
5. Ejecuta cada petición en orden para ver los resultados.

---

## Endpoints disponibles

| Módulo | Método | URL |
|---|---|---|
| Registro | `POST` | `http://localhost:8000/api/register` |
| Login | `POST` | `http://localhost:8000/api/login` |

---

## Usuarios de prueba (ya cargados en la BD)

| Nombre | Email | Contraseña |
|---|---|---|
| Administrador | `admin@plataforma.com` | `123456` |
| Aprendiz SENA | `aprendiz@sena.edu.co` | `123456` |
