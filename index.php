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
require_once __DIR__ . '/controllers/CategoryController.php';
require_once __DIR__ . '/controllers/ProductController.php';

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
        "message" => "Bienvenido a la API REST de Inventario (SENA GA7-220501096-AA5-EV03).",
        "endpoints_disponibles" => [
            "Categorías" => "/api/categories",
            "Productos" => "/api/products"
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
    case 'categories':
        $categoryController = new CategoryController($db);
        
        if ($method === 'GET') {
            if ($id !== null) {
                $categoryController->getOne($id);
            } else {
                $categoryController->getAll();
            }
        } elseif ($method === 'POST') {
            $categoryController->create($data);
        } elseif ($method === 'PUT') {
            if ($id !== null) {
                $categoryController->update($id, $data);
            } else {
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Se requiere especificar el ID de la categoría a actualizar en la URL. Ej: /api/categories/{id}"
                ], JSON_UNESCAPED_UNICODE);
            }
        } elseif ($method === 'DELETE') {
            if ($id !== null) {
                $categoryController->delete($id);
            } else {
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Se requiere especificar el ID de la categoría a eliminar en la URL. Ej: /api/categories/{id}"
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

    case 'products':
        $productController = new ProductController($db);

        if ($method === 'GET') {
            if ($id !== null) {
                $productController->getOne($id);
            } else {
                $productController->getAll();
            }
        } elseif ($method === 'POST') {
            $productController->create($data);
        } elseif ($method === 'PUT') {
            if ($id !== null) {
                $productController->update($id, $data);
            } else {
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Se requiere especificar el ID del producto a actualizar en la URL. Ej: /api/products/{id}"
                ], JSON_UNESCAPED_UNICODE);
            }
        } elseif ($method === 'DELETE') {
            if ($id !== null) {
                $productController->delete($id);
            } else {
                header('Content-Type: application/json; charset=UTF-8');
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Se requiere especificar el ID del producto a eliminar en la URL. Ej: /api/products/{id}"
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
            "message" => "Recurso no encontrado. Los recursos válidos son '/api/categories' y '/api/products'."
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        break;
}
