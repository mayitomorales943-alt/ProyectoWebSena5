# Proyecto: Diseño y Desarrollo de API de Inventario

Este proyecto corresponde a las actividades de aprendizaje **GA7-220501096-AA5-EV03 (Diseño y desarrollo de servicios web)** y **GA7-220501096-AA5-EV04 (API del proyecto)** del Servicio Nacional de Aprendizaje (SENA).

Se ha desarrollado una API REST en **PHP nativo** utilizando **PDO** para conectarse a una base de datos **MySQL**. La API gestiona un inventario dividido en dos módulos interconectados:
1. **Categorías (Categories)**
2. **Productos (Products)**

---

## Estructura del Proyecto

La estructura del proyecto es limpia y sigue un patrón de Controlador Frontal (Front Controller):

```text
proyecto diseño API/
│
├── config/
│   └── database.php         # Configuración y conexión PDO a la base de datos MySQL
│
├── controllers/
│   ├── CategoryController.php # Lógica y validaciones del módulo Categorías
│   └── ProductController.php  # Lógica y validaciones del módulo Productos
│
├── .gitignore               # Configuración de archivos ignorados por Git
├── database.sql             # Script SQL para la creación de la base de datos y datos de prueba
├── index.php                # Enrutador principal (Front Controller) y cabeceras CORS
├── API_DOCUMENTATION.md     # Documentación técnica de los endpoints
├── TEST_DOCUMENTATION.md    # Guía detallada para realizar las pruebas con Postman
├── postman_collection.json  # Colección de Postman exportada lista para importar
└── README.md                # Este archivo de instrucciones generales
```

---

## Requisitos Previos

1. Tener instalado un servidor local como **XAMPP** (que provea Apache y MySQL).
2. Tener instalado **Git** para el control de versiones.
3. Tener instalada la herramienta **Postman** (o similar) para probar los servicios web.

---

## Instrucciones de Instalación y Configuración

### 1. Clonación o Copiado del Proyecto
Si vas a colocar el proyecto dentro del servidor local de XAMPP para que funcione a través del puerto de Apache por defecto:
* Copia la carpeta `proyecto diseño API` dentro de `C:\xampp\htdocs\`.
* La URL base local será: `http://localhost/proyecto%20dise%C3%B1o%20API/`

*Nota: Alternativamente, puedes usar el servidor embebido de PHP ejecutando el siguiente comando dentro de esta carpeta:*
```bash
C:\xampp\php\php.exe -S localhost:8000
```
*Si usas el servidor embebido, la URL base será: `http://localhost:8000/`*

### 2. Configuración de la Base de Datos
1. Abre **XAMPP Control Panel** e inicia los servicios de **Apache** y **MySQL**.
2. Ve a PHPMyAdmin (`http://localhost/phpmyadmin/`).
3. Haz clic en la pestaña **SQL**.
4. Copia y pega el contenido del archivo `database.sql` de este proyecto y presiona **Continuar** (o importa el archivo directamente).
5. Esto creará la base de datos `inventory_db`, las tablas `categories` y `products`, y cargará algunos datos iniciales de prueba.

### 3. Verificar Conexión
Para comprobar que la API funciona correctamente, realiza una petición GET desde tu navegador o Postman a:
* Si usas XAMPP Apache: `http://localhost/proyecto%20dise%C3%B1o%20API/`
* Si usas el servidor embebido: `http://localhost:8000/`

Deberías obtener una respuesta JSON de bienvenida:
```json
{
    "status": "success",
    "message": "Bienvenido a la API REST de Inventario (SENA GA7-220501096-AA5-EV03).",
    "endpoints_disponibles": {
        "Categorías": "/api/categories",
        "Productos": "/api/products"
    },
    "autor": "Aprendiz SENA"
}
```

---

## Control de Versiones (Git)

El proyecto ya está inicializado como un repositorio Git. Puedes verificar el estado de los archivos y realizar tus propios commits:

```bash
# Ver el estado
git status

# Añadir cambios
git add .

# Crear un commit
git commit -m "Commit inicial: Estructura de la API REST completada"
```

Consulte el archivo `API_DOCUMENTATION.md` para conocer los detalles de cada endpoint y `TEST_DOCUMENTATION.md` para la guía de pruebas paso a paso en Postman.
