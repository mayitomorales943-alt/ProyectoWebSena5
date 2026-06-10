<?php
// Course Controller - CRUD operations for Courses

class CourseController {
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

    // 1. GET ALL COURSES
    public function getAll() {
        try {
            $query = "SELECT id, title, description, duration_hours, instructor, created_at FROM courses ORDER BY id ASC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            $courses = $stmt->fetchAll();

            // Format data types
            foreach ($courses as &$course) {
                $course['id'] = (int)$course['id'];
                $course['duration_hours'] = (int)$course['duration_hours'];
            }

            $this->sendJSON([
                "status" => "success",
                "count" => count($courses),
                "data" => $courses
            ], 200);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al obtener los cursos.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 2. GET SINGLE COURSE
    public function getOne($id) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID del curso debe ser un número entero válido."
            ], 400);
        }

        try {
            $query = "SELECT id, title, description, duration_hours, instructor, created_at FROM courses WHERE id = :id LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            $course = $stmt->fetch();

            if ($course) {
                $course['id'] = (int)$course['id'];
                $course['duration_hours'] = (int)$course['duration_hours'];

                $this->sendJSON([
                    "status" => "success",
                    "data" => $course
                ], 200);
            } else {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "Curso no encontrado con el ID proporcionado: $id"
                ], 404);
            }
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al obtener el curso.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 3. CREATE COURSE
    public function create($data) {
        $title = isset($data['title']) ? trim($data['title']) : '';
        $description = isset($data['description']) ? trim($data['description']) : '';
        $duration_hours = isset($data['duration_hours']) ? $data['duration_hours'] : null;
        $instructor = isset($data['instructor']) ? trim($data['instructor']) : '';

        // Validation
        if (empty($title)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El título del curso es requerido."
            ], 400);
        }

        if (strlen($title) > 150) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El título del curso no puede superar los 150 caracteres."
            ], 400);
        }

        if ($duration_hours === null || !filter_var($duration_hours, FILTER_VALIDATE_INT) || (int)$duration_hours <= 0) {
            $this->sendJSON([
                "status" => "error",
                "message" => "La duración del curso debe ser un número entero mayor que cero."
            ], 400);
        }

        if (empty($instructor)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre del instructor es requerido."
            ], 400);
        }

        if (strlen($instructor) > 100) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El nombre del instructor no puede superar los 100 caracteres."
            ], 400);
        }

        try {
            // Check uniqueness of title
            $checkQuery = "SELECT id FROM courses WHERE title = :title LIMIT 1";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":title", $title, PDO::PARAM_STR);
            $checkStmt->execute();
            if ($checkStmt->fetch()) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "Ya existe un curso registrado con el título: '$title'."
                ], 409); // Conflict
            }

            $query = "INSERT INTO courses (title, description, duration_hours, instructor) VALUES (:title, :description, :duration_hours, :instructor)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":title", $title, PDO::PARAM_STR);
            $stmt->bindParam(":duration_hours", $duration_hours, PDO::PARAM_INT);
            $stmt->bindParam(":instructor", $instructor, PDO::PARAM_STR);

            if (empty($description)) {
                $stmt->bindValue(":description", null, PDO::PARAM_NULL);
            } else {
                $stmt->bindParam(":description", $description, PDO::PARAM_STR);
            }

            $stmt->execute();
            $newId = $this->db->lastInsertId();

            $this->sendJSON([
                "status" => "success",
                "message" => "Curso creado exitosamente.",
                "data" => [
                    "id" => (int)$newId,
                    "title" => $title,
                    "description" => $description ?: null,
                    "duration_hours" => (int)$duration_hours,
                    "instructor" => $instructor
                ]
            ], 201);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al crear el curso.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 4. UPDATE COURSE
    public function update($id, $data) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID del curso debe ser un número entero válido."
            ], 400);
        }

        try {
            // Check if exists
            $checkQuery = "SELECT id, title, description, duration_hours, instructor FROM courses WHERE id = :id LIMIT 1";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":id", $id, PDO::PARAM_INT);
            $checkStmt->execute();
            $course = $checkStmt->fetch();
            if (!$course) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "El curso que intenta actualizar no existe."
                ], 404);
            }

            $title = isset($data['title']) ? trim($data['title']) : '';
            $description = isset($data['description']) ? trim($data['description']) : '';
            $duration_hours = isset($data['duration_hours']) ? $data['duration_hours'] : null;
            $instructor = isset($data['instructor']) ? trim($data['instructor']) : '';

            // Validation
            if (empty($title)) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "El título del curso es requerido."
                ], 400);
            }

            if (strlen($title) > 150) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "El título del curso no puede superar los 150 caracteres."
                ], 400);
            }

            if ($duration_hours === null || !filter_var($duration_hours, FILTER_VALIDATE_INT) || (int)$duration_hours <= 0) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "La duración del curso debe ser un número entero mayor que cero."
                ], 400);
            }

            if (empty($instructor)) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "El nombre del instructor es requerido."
                ], 400);
            }

            if (strlen($instructor) > 100) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "El nombre del instructor no puede superar los 100 caracteres."
                ], 400);
            }

            // Check title uniqueness except current course
            $uniqQuery = "SELECT id FROM courses WHERE title = :title AND id != :id LIMIT 1";
            $uniqStmt = $this->db->prepare($uniqQuery);
            $uniqStmt->bindParam(":title", $title, PDO::PARAM_STR);
            $uniqStmt->bindParam(":id", $id, PDO::PARAM_INT);
            $uniqStmt->execute();
            if ($uniqStmt->fetch()) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "Ya existe otro curso registrado con el título: '$title'."
                ], 409);
            }

            $query = "UPDATE courses SET title = :title, description = :description, duration_hours = :duration_hours, instructor = :instructor WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":title", $title, PDO::PARAM_STR);
            $stmt->bindParam(":duration_hours", $duration_hours, PDO::PARAM_INT);
            $stmt->bindParam(":instructor", $instructor, PDO::PARAM_STR);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);

            if (empty($description)) {
                $stmt->bindValue(":description", null, PDO::PARAM_NULL);
            } else {
                $stmt->bindParam(":description", $description, PDO::PARAM_STR);
            }

            $stmt->execute();

            $this->sendJSON([
                "status" => "success",
                "message" => "Curso actualizado exitosamente.",
                "data" => [
                    "id" => (int)$id,
                    "title" => $title,
                    "description" => $description ?: null,
                    "duration_hours" => (int)$duration_hours,
                    "instructor" => $instructor
                ]
            ], 200);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al actualizar el curso.",
                "details" => $e->getMessage()
            ], 500);
        }
    }

    // 5. DELETE COURSE
    public function delete($id) {
        if (!filter_var($id, FILTER_VALIDATE_INT)) {
            $this->sendJSON([
                "status" => "error",
                "message" => "El ID del curso debe ser un número entero válido."
            ], 400);
        }

        try {
            // Check if exists
            $checkQuery = "SELECT id FROM courses WHERE id = :id LIMIT 1";
            $checkStmt = $this->db->prepare($checkQuery);
            $checkStmt->bindParam(":id", $id, PDO::PARAM_INT);
            $checkStmt->execute();
            if (!$checkStmt->fetch()) {
                $this->sendJSON([
                    "status" => "error",
                    "message" => "El curso que intenta eliminar no existe."
                ], 404);
            }

            $query = "DELETE FROM courses WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->sendJSON([
                "status" => "success",
                "message" => "Curso eliminado exitosamente."
            ], 200);
        } catch (PDOException $e) {
            $this->sendJSON([
                "status" => "error",
                "message" => "Error al eliminar el curso.",
                "details" => $e->getMessage()
            ], 500);
        }
    }
}
