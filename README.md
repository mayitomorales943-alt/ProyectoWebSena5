# Proyecto: API REST de Plataforma Educativa

Este proyecto corresponde a las actividades de aprendizaje **GA7-220501096-AA5-EV03 (Diseño y desarrollo de servicios web)** y **GA7-220501096-AA5-EV04 (API del proyecto)** del Servicio Nacional de Aprendizaje (SENA).

Se ha desarrollado una API REST en **PHP nativo** utilizando **PDO** para conectarse a una base de datos **MySQL**. La API gestiona una plataforma educativa dividida en dos módulos principales e interconectados:
1. **Usuarios (Users y Autenticación)**: Permite el registro de usuarios, el inicio de sesión y la personalización/actualización de perfil (cambio de nombre y contraseña con cifrado seguro).
2. **Cursos (Courses)**: Permite la administración (CRUD completo) de los cursos disponibles en la plataforma.

---

## Estructura del Proyecto

La estructura del proyecto sigue un patrón de Controlador Frontal (Front Controller) limpio y estructurado:

```text
proyecto diseño API/
│
├── config/
│   └── database.php         # Configuración y conexión PDO a la base de datos MySQL
│
├── controllers/
│   ├── UserController.php   # Lógica, validaciones y cifrado del módulo de Usuarios
│   └── CourseController.php # Lógica y validaciones CRUD del módulo de Cursos
│
├── .htaccess                # Reescritura de URL automática para Apache (XAMPP)
├── .gitignore               # Configuración de archivos ignorados por Git
├── database.sql             # Script SQL para la creación de la base de datos y datos de prueba
├── index.php                # Enrutador principal (Front Controller) y cabeceras CORS
├── API_DOCUMENTATION.md     # Documentación técnica detallada de los endpoints
├── TEST_DOCUMENTATION.md    # Guía detallada para realizar las pruebas con Postman
├── postman_collection.json  # Colección de Postman lista para importar y probar
└── README.md                # Este archivo de instrucciones generales
```

---

## Requisitos Previos

1. Servidor local como **XAMPP** (con Apache y MySQL habilitados).
2. **Git** para el control de versiones.
3. Herramienta **Postman** para probar los servicios web.

---

## Instrucciones de Instalación y Configuración

### 1. Clonación o Copiado del Proyecto
Si vas a colocar el proyecto dentro del servidor local de XAMPP para que funcione de forma nativa a través de Apache:
* Copia la carpeta `proyecto diseño API` dentro de `C:\xampp\htdocs\`.
* Gracias al archivo `.htaccess` incluido, la URL base local en Apache será de forma directa:
  `http://localhost/proyecto%20diseño%20API/api/`

*Nota: Alternativamente, puedes usar el servidor web embebido de PHP ejecutando el siguiente comando desde la terminal dentro de esta carpeta:*
```bash
C:\xampp\php\php.exe -S localhost:8000 index.php
```
*Si utilizas el servidor embebido, la URL base será: `http://localhost:8000/api/`*

### 2. Configuración de la Base de Datos
1. Abre **XAMPP Control Panel** e inicia los servicios de **Apache** y **MySQL**.
2. Ve a phpMyAdmin (`http://localhost/phpmyadmin/`).
3. Haz clic en la pestaña **SQL**.
4. Copia y pega el contenido del archivo `database.sql` de este proyecto y presiona **Continuar** (o importa el archivo directamente).
5. Esto creará la base de datos `educational_db`, las tablas `users` y `courses`, y cargará algunos datos iniciales de prueba (incluyendo contraseñas cifradas con `password_hash`).

### 3. Verificar Funcionamiento
Para comprobar que la API funciona correctamente y el servidor está respondiendo, realiza una petición GET desde tu navegador o Postman a:
* Si usas XAMPP Apache: `http://localhost/proyecto%20diseño%20API/`
* Si usas el servidor embebido: `http://localhost:8000/`

Deberías obtener la respuesta JSON de bienvenida:
```json
{
    "status": "success",
    "message": "Bienvenido a la API REST de la Plataforma Educativa (SENA GA7-220501096-AA5-EV03).",
    "endpoints_disponibles": {
        "Autenticación y Usuarios": {
            "Registro (POST)": "/api/users/register",
            "Inicio de sesión (POST)": "/api/users/login",
            "Actualizar Perfil (PUT)": "/api/users/{id}",
            "Ver Perfil (GET)": "/api/users/{id}"
        },
        "Cursos": {
            "Listar todos (GET)": "/api/courses",
            "Ver detalle (GET)": "/api/courses/{id}",
            "Crear (POST)": "/api/courses",
            "Actualizar (PUT)": "/api/courses/{id}",
            "Eliminar (DELETE)": "/api/courses/{id}"
        }
    },
    "autor": "Aprendiz SENA"
}
```

---

## Control de Versiones (Git)

El proyecto ya está inicializado como un repositorio Git. Puedes verificar el estado de los archivos y realizar tus propios commits:

```bash
# Ver el estado de los archivos
git status

# Agregar todos los cambios realizados
git add .

# Registrar un commit explicativo
git commit -m "Corrección de ejecución: Reescritura con .htaccess y adaptación de API a Plataforma Educativa"
```

Consulte el archivo `API_DOCUMENTATION.md` para conocer las especificaciones de cada recurso y `TEST_DOCUMENTATION.md` para la guía detallada de pruebas.
