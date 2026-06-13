<?php
// Front Controller - API REST (Registro e Inicio de Sesión)

// 1. Cabeceras CORS
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 2. Incluir archivos necesarios
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/UserController.php';

// 3. Conectar a la Base de Datos
$database = new Database();
$db       = $database->getConnection();

// 4. Leer método y ruta
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method     = $_SERVER['REQUEST_METHOD'];

// 4.1 Servir páginas estáticas del sitio cuando se navega al proyecto como web
if ($requestUri === '/' || $requestUri === '/index.php') {
    header('Content-Type: text/html; charset=UTF-8');
    readfile(__DIR__ . '/index.html');
    exit();
}

if ($requestUri === '/login.html' || $requestUri === '/register.html') {
    $pagePath = __DIR__ . $requestUri;
    if (is_file($pagePath)) {
        header('Content-Type: text/html; charset=UTF-8');
        readfile($pagePath);
        exit();
    }
}

// 5. Detectar segmento /api/
$apiPos = strpos($requestUri, '/api/');

if ($apiPos === false) {
    // Respuesta de bienvenida en la raíz
    http_response_code(200);
    echo json_encode([
        "status"  => "success",
        "message" => "API REST - Sistema de Autenticación (SENA GA7-220501096-AA5-EV03)",
        "version" => "2.0",
        "modulos" => [
            "Módulo 1 - Registro"          => "POST /api/register",
            "Módulo 2 - Inicio de Sesión"  => "POST /api/login"
        ],
        "autor" => "Aprendiz SENA"
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}

// 6. Extraer ruta después de /api/
$route = trim(substr($requestUri, $apiPos + 5), '/');

// 7. Leer cuerpo JSON
$data = json_decode(file_get_contents("php://input"), true);

// 8. Enrutamiento
$userController = new UserController($db);

switch ($route) {

    // ── MÓDULO 1: REGISTRO ──────────────────────────────
    case 'register':
        if ($method === 'POST') {
            $userController->register($data);
        } else {
            http_response_code(405);
            echo json_encode([
                "status"  => "error",
                "message" => "Método '$method' no permitido. Use POST."
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    // ── MÓDULO 2: INICIO DE SESIÓN ──────────────────────
    case 'login':
        if ($method === 'POST') {
            $userController->login($data);
        } else {
            http_response_code(405);
            echo json_encode([
                "status"  => "error",
                "message" => "Método '$method' no permitido. Use POST."
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    // ── RUTA NO ENCONTRADA ───────────────────────────────
    default:
        http_response_code(404);
        echo json_encode([
            "status"  => "error",
            "message" => "Ruta no encontrada. Las rutas disponibles son: POST /api/register  |  POST /api/login"
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        break;
}
