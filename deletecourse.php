<?php
include 'database.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        die("Error deleting course: " . $e->getMessage());
    }
}

header("Location: courses.php");
exit();
?>