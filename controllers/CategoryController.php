<?php
// Category Controller - CRUD operations for Categories

class CategoryController {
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

    // 1. GET ALL CATEGORIES
    public function getAll() {
        try {
            $query = "SELECT id, name, description, created_at FROM categories ORDER BY id ASC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $categories = $stmt->fetchAll();

            $this->sendJSON([
                "status" => "success",
                "count" => count($categories),
                "data" => $categories
            ], 200);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al obtener las categorías.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 2. GET SINGLE CATEGORY
    public function getOne($id) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID de la categoría debe ser un número entero válido."
            ], 400);
        }

        try {
            $query = "SELECT id, name, description, created_at FROM categories WHERE id = :id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $category = $stmt->fetch();

            if ($category) {
                $this->sendJSON([
                    "status" => "success",
                    "data" => $category
                ], 200);
            } else {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "Categoría no encontrada con el ID proporcionado: $id"
                ], 404);
            }
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al obtener la categoría.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 3. CREATE CATEGORY
    public function create($data) {
        $name = isset($data['name']) ? trim($data['name']) : '';
        $description = isset($data['description']) ? trim($data['description']) : '';

        // Validation
        if (empty($name)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre de la categoría es requerido."
            ], 400);
        }

        if (strlen($name) > 100) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre de la categoría no puede superar los 100 caracteres."
            ], 400);
        }

        try {
            // Check uniqueness
            $checkQuery = "SELECT id FROM categories WHERE name = :name LIMIT 1";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":name", $name, PDO::PARAM_STR);
            $checkStmt->execute();
            if ($checkStmt->fetch()) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "Ya existe una categoría con el nombre: '$name'."
                ], 409); // Conflict
            }

            $query = "INSERT INTO categories (name, description) VALUES (:name, :description)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":name", $name, PDO::PARAM_STR);
            
            if (empty($description)) {
                $stmt->bindValue(":description", null, PDO::PARAM_NULL);
            } else {
                $stmt->bindParam(":description", $description, PDO::PARAM_STR);
            }

            $stmt->execute();
            $newId = $this->db->lastInsertId();

            $this->sendJSON([
                "status" => "success",
                "message" => "Categoría creada exitosamente.",
                "data" => [
                    "id" => (int)$newId,
                    "name" => $name,
                    "description" => $description ?: null
                ]
            ], 201);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al crear la categoría.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 4. UPDATE CATEGORY
    public function update($id, $data) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID de la categoría debe ser un número entero válido."
            ], 400);
        }

        // Check if category exists
        try {
            $checkQuery = "SELECT id FROM categories WHERE id = :id LIMIT 1";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":id", $id, PDO::PARAM_INT);
            $checkStmt->execute();
            if (!$checkStmt->fetch()) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "La categoría que intenta actualizar no existe."
                ], 404);
            }
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error de base de datos.",
                "details" => $e->getMessage()
            ], 500);
        }

        $name = isset($data['name']) ? trim($data['name']) : '';
        $description = isset($data['description']) ? trim($data['description']) : '';

        // Validation
        if (empty($name)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre de la categoría es requerido."
            ], 400);
        }

        if (strlen($name) > 100) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre de la categoría no puede superar los 100 caracteres."
            ], 400);
        }

        try {
            // Check uniqueness except current category
            $uniqQuery = "SELECT id FROM categories WHERE name = :name AND id != :id LIMIT 1";
            $uniqStmt = $this->db->prepare($uniqQuery);
            $uniqStmt->bindParam(":name", $name, PDO::PARAM_STR);
            $uniqStmt->bindParam(":id", $id, PDO::PARAM_INT);
            $uniqStmt->execute();
            if ($uniqStmt->fetch()) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "Ya existe otra categoría con el nombre: '$name'."
                ], 409);
            }

            $query = "UPDATE categories SET name = :name, description = :description WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":name", $name, PDO::PARAM_STR);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);

            if (empty($description)) {
                $stmt->bindValue(":description", null, PDO::PARAM_NULL);
            } else {
                $stmt->bindParam(":description", $description, PDO::PARAM_STR);
            }

            $stmt->execute();

            $this->sendJSON([
                "status" => "success",
                "message" => "Categoría actualizada exitosamente.",
                "data" => [
                    "id" => (int)$id,
                    "name" => $name,
                    "description" => $description ?: null
                ]
            ], 200);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al actualizar la categoría.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 5. DELETE CATEGORY
    public function delete($id) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID de la categoría debe ser un número entero válido."
            ], 400);
        }

        try {
            // Check if exists
            $checkQuery = "SELECT id FROM categories WHERE id = :id LIMIT 1";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":id", $id, PDO::PARAM_INT);
            $checkStmt->execute();
            if (!$checkStmt->fetch()) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "La categoría que intenta eliminar no existe."
                ], 404);
            }

            // Check if there are associated products
            $prodCheck = "SELECT COUNT(*) as total FROM products WHERE category_id = :id";
            $prodStmt = $this->db->prepare($prodCheck);
            $prodStmt->bindParam(":id", $id, PDO::PARAM_INT);
            $prodStmt->execute();
            $res = $prodStmt->fetch();

            if ($res && $res['total'] > 0) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "No se puede eliminar la categoría porque tiene productos asociados. Debe eliminar o reasignar los productos primero."
                ], 400);
            }

            $query = "DELETE FROM categories WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->sendJSON([
                "status" => "success",
                "message" => "Categoría eliminada exitosamente."
            ], 200);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al eliminar la categoría.",
                "details" => $e->getMessage()
            ], 500);
        }
    }
}
