<?php
// Front Controller / Router for the Inventory REST API

// 1. CORS Headers - Allow cross-origin requests (essential for APIs)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 2. Include required files
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/CourseController.php';

// 3. Connect to Database
$database = new Database();
$db = $database->getConnection();

// 4. Parse request URI and method
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Locate the /api/ marker in URL path
$apiPos = strpos($requestUri, '/api/');
if ($apiPos === false) {
    // Root landing response with basic information
    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "message" => "Bienvenido a la API REST de la Plataforma Educativa (SENA GA7-220501096-AA5-EV03).",
        "endpoints_disponibles" => [
            "Autenticación y Usuarios" => [
                "Registro (POST)" => "/api/users/register",
                "Inicio de sesión (POST)" => "/api/users/login",
                "Actualizar Perfil (PUT)" => "/api/users/{id}",
                "Ver Perfil (GET)" => "/api/users/{id}"
            ],
            "Cursos" => [
                "Listar todos (GET)" => "/api/courses",
                "Ver detalle (GET)" => "/api/courses/{id}",
                "Crear (POST)" => "/api/courses",
                "Actualizar (PUT)" => "/api/courses/{id}",
                "Eliminar (DELETE)" => "/api/courses/{id}"
            ]
        ],
        "autor" => "Aprendiz SENA"
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}

// Extract route parts after '/api/'
$route = substr($requestUri, $apiPos + 5); // Skip '/api/'
$routeParts = explode('/', filter_var(rtrim($route, '/'), FILTER_SANITIZE_URL));

$resource = isset($routeParts[0]) ? $routeParts[0] : '';
$id = (isset($routeParts[1]) && $routeParts[1] !== '') ? $routeParts[1] : null;

// Read JSON input body
$data = json_decode(file_get_contents("php://input"), true);

// 5. Routing Logic
switch ($resource) {
    case 'users':
        $userController = new UserController($db);
        
        if ($method === 'POST') {
            if ($id === 'register') {
                $userController->register($data);
            } elseif ($id === 'login') {
                $userController->login($data);
            } else {
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Acción no válida para usuarios. Use '/api/users/register' o '/api/users/login'."
                ], JSON_UNESCAPED_UNICODE);
            }
        } elseif ($method === 'GET') {
            if ($id !== null && is_numeric($id)) {
                $userController->getOne((int)$id);
            } else {
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Se requiere especificar el ID del usuario en la URL. Ej: /api/users/{id}"
                ], JSON_UNESCAPED_UNICODE);
            }
        } elseif ($method === 'PUT') {
            if ($id !== null && is_numeric($id)) {
                $userController->update((int)$id, $data);
            } else {
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Se requiere especificar el ID del usuario a actualizar en la URL. Ej: /api/users/{id}"
                ], JSON_UNESCAPED_UNICODE);
            }
        } else {
            header('Content-Type: application/json; charset=UTF-8');
            http_response_code(405);
            echo json_encode([
                "status" => "error",
                "message" => "Método HTTP '$method' no permitido para este recurso."
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    case 'courses':
        $courseController = new CourseController($db);

        if ($method === 'GET') {
            if ($id !== null) {
                $courseController->getOne($id);
            } else {
                $courseController->getAll();
            }
        } elseif ($method === 'POST') {
            $courseController->create($data);
        } elseif ($method === 'PUT') {
            if ($id !== null) {
                $courseController->update($id, $data);
            } else {
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Se requiere especificar el ID del curso a actualizar en la URL. Ej: /api/courses/{id}"
                ], JSON_UNESCAPED_UNICODE);
            }
        } elseif ($method === 'DELETE') {
            if ($id !== null) {
                $courseController->delete($id);
            } else {
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Se requiere especificar el ID del curso a eliminar en la URL. Ej: /api/courses/{id}"
                ], JSON_UNESCAPED_UNICODE);
            }
        } else {
            header('Content-Type: application/json; charset=UTF-8');
            http_response_code(405);
            echo json_encode([
                "status" => "error",
                "message" => "Método HTTP '$method' no permitido para este recurso."
            ], JSON_UNESCAPED_UNICODE);
        }
        break;

    default:
        // Endpoint Not Found
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "Recurso no encontrado. Los recursos válidos son '/api/users' y '/api/courses'."
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        break;
}
