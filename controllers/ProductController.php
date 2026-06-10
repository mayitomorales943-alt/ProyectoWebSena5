<?php
// Product Controller - CRUD operations for Products

class ProductController {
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

    // 1. GET ALL PRODUCTS
    public function getAll() {
        try {
            $query = "SELECT p.id, p.name, p.description, p.price, p.stock, p.category_id, c.name as category_name, p.created_at 
                      FROM products p 
                      INNER JOIN categories c ON p.category_id = c.id 
                      ORDER BY p.id ASC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $products = $stmt->fetchAll();

            // Convert types appropriately
            foreach ($products as &$product) {
                $product['id'] = (int)$product['id'];
                $product['price'] = (float)$product['price'];
                $product['stock'] = (int)$product['stock'];
                $product['category_id'] = (int)$product['category_id'];
            }

            $this->sendJSON([
                "status" => "success",
                "count" => count($products),
                "data" => $products
            ], 200);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al obtener los productos.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 2. GET SINGLE PRODUCT
    public function getOne($id) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID del producto debe ser un número entero válido."
            ], 400);
        }

        try {
            $query = "SELECT p.id, p.name, p.description, p.price, p.stock, p.category_id, c.name as category_name, p.created_at 
                      FROM products p 
                      INNER JOIN categories c ON p.category_id = c.id 
                      WHERE p.id = :id 
                      LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $product = $stmt->fetch();

            if ($product) {
                $product['id'] = (int)$product['id'];
                $product['price'] = (float)$product['price'];
                $product['stock'] = (int)$product['stock'];
                $product['category_id'] = (int)$product['category_id'];

                $this->sendJSON([
                    "status" => "success",
                    "data" => $product
                ], 200);
            } else {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "Producto no encontrado con el ID proporcionado: $id"
                ], 404);
            }
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al obtener el producto.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 3. CREATE PRODUCT
    public function create($data) {
        $name = isset($data['name']) ? trim($data['name']) : '';
        $description = isset($data['description']) ? trim($data['description']) : '';
        $price = isset($data['price']) ? $data['price'] : null;
        $stock = isset($data['stock']) ? $data['stock'] : null;
        $category_id = isset($data['category_id']) ? $data['category_id'] : null;

        // Validation
        if (empty($name)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre del producto es requerido."
            ], 400);
        }

        if (strlen($name) > 150) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre del producto no puede superar los 150 caracteres."
            ], 400);
        }

        if ($price === null || !is_numeric($price) || (float)$price < 0) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El precio del producto debe ser un número mayor o igual a cero."
            ], 400);
        }

        if ($stock === null || !filter_var($stock, FILTER_VALIDATE_INT) || (int)$stock < 0) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El stock del producto debe ser un número entero mayor o igual a cero."
            ], 400);
        }

        if ($category_id === null || !filter_var($category_id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Se requiere un ID de categoría válido."
            ], 400);
        }

        // Validate that the category exists
        try {
            $catQuery = "SELECT id, name FROM categories WHERE id = :category_id LIMIT 1";
            $catStmt = $this->db->prepare($catQuery);
            $catStmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);
            $catStmt->execute();
            $category = $catStmt->fetch();

            if (!$category) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "La categoría especificada (ID: $category_id) no existe."
                ], 422); // Unprocessable Entity
            }
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error de validación de base de datos.",
                "details" => $e->getMessage()
            ], 500);
        }

        try {
            $query = "INSERT INTO products (name, description, price, stock, category_id) 
                      VALUES (:name, :description, :price, :stock, :category_id)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":name", $name, PDO::PARAM_STR);
            $stmt->bindParam(":price", $price);
            $stmt->bindParam(":stock", $stock, PDO::PARAM_INT);
            $stmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);

            if (empty($description)) {
                $stmt->bindValue(":description", null, PDO::PARAM_NULL);
            } else {
                $stmt->bindParam(":description", $description, PDO::PARAM_STR);
            }

            $stmt->execute();
            $newId = $this->db->lastInsertId();

            $this->sendJSON([
                "status" => "success",
                "message" => "Producto creado exitosamente.",
                "data" => [
                    "id" => (int)$newId,
                    "name" => $name,
                    "description" => $description ?: null,
                    "price" => (float)$price,
                    "stock" => (int)$stock,
                    "category_id" => (int)$category_id,
                    "category_name" => $category['name']
                ]
            ], 201);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al crear el producto.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 4. UPDATE PRODUCT
    public function update($id, $data) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID del producto debe ser un número entero válido."
            ], 400);
        }

        // Check if product exists
        try {
            $checkQuery = "SELECT id FROM products WHERE id = :id LIMIT 1";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":id", $id, PDO::PARAM_INT);
            $checkStmt->execute();
            if (!$checkStmt->fetch()) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "El producto que intenta actualizar no existe."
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
        $price = isset($data['price']) ? $data['price'] : null;
        $stock = isset($data['stock']) ? $data['stock'] : null;
        $category_id = isset($data['category_id']) ? $data['category_id'] : null;

        // Validation
        if (empty($name)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre del producto es requerido."
            ], 400);
        }

        if (strlen($name) > 150) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre del producto no puede superar los 150 caracteres."
            ], 400);
        }

        if ($price === null || !is_numeric($price) || (float)$price < 0) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El precio del producto debe ser un número mayor o igual a cero."
            ], 400);
        }

        if ($stock === null || !filter_var($stock, FILTER_VALIDATE_INT) || (int)$stock < 0) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El stock del producto debe ser un número entero mayor o igual a cero."
            ], 400);
        }

        if ($category_id === null || !filter_var($category_id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Se requiere un ID de categoría válido."
            ], 400);
        }

        // Validate category exists
        try {
            $catQuery = "SELECT id, name FROM categories WHERE id = :category_id LIMIT 1";
            $catStmt = $this->db->prepare($catQuery);
            $catStmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);
            $catStmt->execute();
            $category = $catStmt->fetch();

            if (!$category) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "La categoría especificada (ID: $category_id) no existe."
                ], 422);
            }
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error de base de datos.",
                "details" => $e->getMessage()
            ], 500);
        }

        try {
            $query = "UPDATE products 
                      SET name = :name, description = :description, price = :price, stock = :stock, category_id = :category_id 
                      WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":name", $name, PDO::PARAM_STR);
            $stmt->bindParam(":price", $price);
            $stmt->bindParam(":stock", $stock, PDO::PARAM_INT);
            $stmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);

            if (empty($description)) {
                $stmt->bindValue(":description", null, PDO::PARAM_NULL);
            } else {
                $stmt->bindParam(":description", $description, PDO::PARAM_STR);
            }

            $stmt->execute();

            $this->sendJSON([
                "status" => "success",
                "message" => "Producto actualizado exitosamente.",
                "data" => [
                    "id" => (int)$id,
                    "name" => $name,
                    "description" => $description ?: null,
                    "price" => (float)$price,
                    "stock" => (int)$stock,
                    "category_id" => (int)$category_id,
                    "category_name" => $category['name']
                ]
            ], 200);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al actualizar el producto.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 5. DELETE PRODUCT
    public function delete($id) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID del producto debe ser un número entero válido."
            ], 400);
        }

        try {
            // Check if exists
            $checkQuery = "SELECT id FROM products WHERE id = :id LIMIT 1";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":id", $id, PDO::PARAM_INT);
            $checkStmt->execute();
            if (!$checkStmt->fetch()) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "El producto que intenta eliminar no existe."
                ], 404);
            }

            $query = "DELETE FROM products WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->sendJSON([
                "status" => "success",
                "message" => "Producto eliminado exitosamente."
            ], 200);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al eliminar el producto.",
                "details" => $e->getMessage()
            ], 500);
        }
    }
}
