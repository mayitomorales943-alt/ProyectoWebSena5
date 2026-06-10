<?php
// User Controller - Registration, Login, and Profile Management

class UserController {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // Response Helper
    private function sendJSON($data, $statusCode = 200) {
        header('Content-Type: application/json; charset=UTF-8');
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit();
    }

    // 1. REGISTER USER
    public function register($data) {
        $name = isset($data['name']) ? trim($data['name']) : '';
        $email = isset($data['email']) ? trim($data['email']) : '';
        $password = isset($data['password']) ? $data['password'] : '';

        // Validation
        if (empty($name)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre es requerido."
            ], 400);
        }

        if (strlen($name) > 100) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre no puede superar los 100 caracteres."
            ], 400);
        }

        if (empty($email)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El correo electrónico es requerido."
            ], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El formato del correo electrónico no es válido."
            ], 400);
        }

        if (strlen($email) > 150) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El correo electrónico no puede superar los 150 caracteres."
            ], 400);
        }

        if (empty($password)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "La contraseña es requerida."
            ], 400);
        }

        if (strlen($password) < 6) {
            $this->sendJSON([
                "status" => "error",
                "message" => "La contraseña debe tener al menos 6 caracteres."
            ], 400);
        }

        try {
            // Check if email already exists
            $checkQuery = "SELECT id FROM users WHERE email = :email LIMIT 1";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":email", $email, PDO::PARAM_STR);
            $checkStmt->execute();
            if ($checkStmt->fetch()) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "El correo electrónico ya está registrado por otro usuario."
                ], 409); // Conflict
            }

            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert
            $query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":name", $name, PDO::PARAM_STR);
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmt->bindParam(":password", $hashedPassword, PDO::PARAM_STR);
            $stmt->execute();
            $newId = $this->db->lastInsertId();

            $this->sendJSON([
                "status" => "success",
                "message" => "Usuario registrado exitosamente.",
                "data" => [
                    "id" => (int)$newId,
                    "name" => $name,
                    "email" => $email
                ]
            ], 201);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al registrar el usuario.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 2. LOGIN USER
    public function login($data) {
        $email = isset($data['email']) ? trim($data['email']) : '';
        $password = isset($data['password']) ? $data['password'] : '';

        // Validation
        if (empty($email) || empty($password)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El correo electrónico y la contraseña son requeridos."
            ], 400);
        }

        try {
            $query = "SELECT id, name, email, password FROM users WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $this->sendJSON([
                    "status" => "success",
                    "message" => "Inicio de sesión exitoso.",
                    "data" => [
                        "id" => (int)$user['id'],
                        "name" => $user['name'],
                        "email" => $user['email']
                    ]
                ], 200);
            } else {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "Credenciales incorrectas. Verifique el correo y la contraseña."
                ], 401); // Unauthorized
            }
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al iniciar sesión.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 3. GET SINGLE USER (PROFILE)
    public function getOne($id) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID del usuario debe ser un número entero válido."
            ], 400);
        }

        try {
            $query = "SELECT id, name, email, created_at FROM users WHERE id = :id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $user = $stmt->fetch();

            if ($user) {
                $user['id'] = (int)$user['id'];
                $this->sendJSON([
                    "status" => "success",
                    "data" => $user
                ], 200);
            } else {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "Usuario no encontrado."
                ], 404);
            }
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al obtener el perfil del usuario.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 4. UPDATE USER PROFILE (NAME AND/OR PASSWORD)
    public function update($id, $data) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID del usuario debe ser un número entero válido."
            ], 400);
        }

        try {
            // Check if user exists
            $checkQuery = "SELECT id, name, email, password FROM users WHERE id = :id LIMIT 1";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":id", $id, PDO::PARAM_INT);
            $checkStmt->execute();
            $user = $checkStmt->fetch();
            if (!$user) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "El usuario especificado no existe."
                ], 404);
            }

            // Extract inputs
            $name = isset($data['name']) ? trim($data['name']) : '';
            $password = isset($data['password']) ? $data['password'] : '';

            if (empty($name) && empty($password)) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "Debe proporcionar al menos un campo para actualizar (nombre o contraseña)."
                ], 400);
            }

            // Build update dynamic query
            $fieldsToUpdate = [];
            $params = [':id' => $id];

            if (!empty($name)) {
                if (strlen($name) > 100) {
                    $this->sendJSON([
                        "status" => "error",
                        "message" => "El nombre no puede superar los 100 caracteres."
                    ], 400);
                }
                $fieldsToUpdate[] = "name = :name";
                $params[':name'] = $name;
            }

            if (!empty($password)) {
                if (strlen($password) < 6) {
                    $this->sendJSON([
                        "status" => "error",
                        "message" => "La nueva contraseña debe tener al menos 6 caracteres."
                    ], 400);
                }
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $fieldsToUpdate[] = "password = :password";
                $params[':password'] = $hashed;
            }

            $query = "UPDATE users SET " . implode(', ', $fieldsToUpdate) . " WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);

            // Fetch updated info
            $updatedName = !empty($name) ? $name : $user['name'];

            $this->sendJSON([
                "status" => "success",
                "message" => "Perfil actualizado exitosamente.",
                "data" => [
                    "id" => (int)$id,
                    "name" => $updatedName,
                    "email" => $user['email']
                ]
            ], 200);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al actualizar el perfil del usuario.",
                "details" => $e->getMessage()
            ], 500);
        }
    }
}
