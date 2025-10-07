<?php
include 'Student.php'; // must define $conn

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

try {
    $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit();
} catch (PDOException $e) {
    die("❌ Error deleting student: " . $e->getMessage());
}
?>
