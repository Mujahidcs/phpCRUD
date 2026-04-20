<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Get all students
 * @return array
 */
function get_all_students(): array {
    try {
        $pdo = get_database_connection();
        $stmt = $pdo->query("SELECT student_id, student_name, student_email, student_course FROM students");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error in get_all_students: " . $e->getMessage());
        return [];
    }
}

/**
 * Get single student by ID
 */
function get_student_by_id(int $student_id): array {
    try {
        $pdo = get_database_connection();
        $stmt = $pdo->prepare("SELECT student_id, student_name, student_email, student_course FROM students WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $student = $stmt->fetch();
        return $student ? $student : [];
    } catch (PDOException $e) {
        error_log("Error in get_student_by_id: " . $e->getMessage());
        return [];
    }
}

/**
 * Insert new student
 */
function insert_student(string $name, string $email, string $course): bool {
    try {
        $pdo = get_database_connection();
        $stmt = $pdo->prepare("INSERT INTO students (student_name, student_email, student_course) VALUES (:name, :email, :course)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':course', $course);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error in insert_student: " . $e->getMessage());
        return false;
    }
}

/**
 * Update student by ID
 */
function update_student(int $id, string $name, string $email, string $course): bool {
    try {
        $pdo = get_database_connection();
        $stmt = $pdo->prepare("UPDATE students SET name=:name, email=:email, course=:course WHERE id=:id");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':course', $course);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error in update_student: " . $e->getMessage());
        return false;
    }
}

/**
 * Delete student by ID
 */
function delete_student(int $id): bool {
    try {
        $pdo = get_database_connection();
        $stmt = $pdo->prepare("DELETE FROM students WHERE id=:id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error in delete_student: " . $e->getMessage());
        return false;
    }
}
?>