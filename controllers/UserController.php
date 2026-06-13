<?php
// User Controller - Módulo de Registro e Inicio de Sesión

class UserController {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // Helper: Respuesta JSON
    private function sendJSON($data, $statusCode = 200) {
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit();
    }

    // =====================================================
    // MÓDULO 1: REGISTRO DE USUARIO
    // POST /api/register
    // =====================================================
    public function register($data) {
        $name     = isset($data['name'])     ? trim($data['name'])     : '';
        if ($name === '' && isset($data['nombre'])) {
            $name = trim($data['nombre']);
        }
        $email    = isset($data['email'])    ? trim($data['email'])    : '';
        $password = isset($data['password']) ? $data['password']       : '';

        // --- Validaciones ---

        // 1. Nombre obligatorio
        if (empty($name)) {
            $this->sendJSON([
                "status"  => "error",
                "campo"   => "name",
                "message" => "El nombre es obligatorio."
            ], 400);
        }

        // 2. Nombre máximo 100 caracteres
        if (strlen($name) > 100) {
            $this->sendJSON([
                "status"  => "error",
                "campo"   => "name",
                "message" => "El nombre no puede superar los 100 caracteres."
            ], 400);
        }

        // 3. Email obligatorio
        if (empty($email)) {
            $this->sendJSON([
                "status"  => "error",
                "campo"   => "email",
                "message" => "El correo electrónico es obligatorio."
            ], 400);
        }

        // 4. Email con formato válido
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->sendJSON([
                "status"  => "error",
                "campo"   => "email",
                "message" => "El formato del correo electrónico no es válido."
            ], 400);
        }

        // 5. Contraseña obligatoria
        if (empty($password)) {
            $this->sendJSON([
                "status"  => "error",
                "campo"   => "password",
                "message" => "La contraseña es obligatoria."
            ], 400);
        }

        // 6. Contraseña mínimo 6 caracteres
        if (strlen($password) < 6) {
            $this->sendJSON([
                "status"  => "error",
                "campo"   => "password",
                "message" => "La contraseña debe tener al menos 6 caracteres."
            ], 400);
        }

        // 7. Email único en la base de datos
        try {
            $checkQuery = "SELECT id FROM users WHERE email = :email LIMIT 1";
            $checkStmt  = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":email", $email, PDO::PARAM_STR);
            $checkStmt->execute();
            if ($checkStmt->fetch()) {
                $this->sendJSON([
                    "status"  => "error",
                    "campo"   => "email",
                    "message" => "El correo '$email' ya está registrado por otro usuario."
                ], 409);
            }

            // --- Inserción ---
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
            $stmt  = $this->db->prepare($query);
            $stmt->bindParam(":name",     $name,           PDO::PARAM_STR);
            $stmt->bindParam(":email",    $email,          PDO::PARAM_STR);
            $stmt->bindParam(":password", $hashedPassword, PDO::PARAM_STR);
            $stmt->execute();
            $newId = $this->db->lastInsertId();

            $this->sendJSON([
                "status"  => "success",
                "message" => "Usuario registrado exitosamente.",
                "data"    => [
                    "id"    => (int)$newId,
                    "name"  => $name,
                    "email" => $email
                ]
            ], 201);

        } catch (PDOException $e) {
            $this->sendJSON([
                "status"  => "error",
                "message" => "Error interno al registrar el usuario.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // =====================================================
    // MÓDULO 2: INICIO DE SESIÓN (LOGIN)
    // POST /api/login
    // =====================================================
    public function login($data) {
        $email    = isset($data['email'])    ? trim($data['email']) : '';
        $password = isset($data['password']) ? $data['password']    : '';

        // --- Validaciones ---

        // 1. Email obligatorio
        if (empty($email)) {
            $this->sendJSON([
                "status"  => "error",
                "campo"   => "email",
                "message" => "El correo electrónico es obligatorio."
            ], 400);
        }

        // 2. Contraseña obligatoria
        if (empty($password)) {
            $this->sendJSON([
                "status"  => "error",
                "campo"   => "password",
                "message" => "La contraseña es obligatoria."
            ], 400);
        }

        // 3. Formato de email válido
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->sendJSON([
                "status"  => "error",
                "campo"   => "email",
                "message" => "El formato del correo electrónico no es válido."
            ], 400);
        }

        // --- Verificación de credenciales ---
        try {
            $query = "SELECT id, name, email, password FROM users WHERE email = :email LIMIT 1";
            $stmt  = $this->db->prepare($query);
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Credenciales correctas
                $this->sendJSON([
                    "status"  => "success",
                    "message" => "Inicio de sesión exitoso.",
                    "data"    => [
                        "id"    => (int)$user['id'],
                        "name"  => $user['name'],
                        "email" => $user['email']
                    ]
                ], 200);
            } else {
                // Credenciales incorrectas
                $this->sendJSON([
                    "status"  => "error",
                    "message" => "Credenciales incorrectas. Verifique su correo y contraseña."
                ], 401);
            }

        } catch (PDOException $e) {
            $this->sendJSON([
                "status"  => "error",
                "message" => "Error interno al iniciar sesión.",
                "details" => $e->getMessage()
            ], 500);
        }
    }
}
