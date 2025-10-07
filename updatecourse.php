<?php
include 'database.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: courses.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM courses WHERE course_id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die("Course not found!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_name = trim($_POST['course_name']);
    $description = trim($_POST['description']);

    if (empty($course_name)) {
        $error = "Course name is required!";
    } else {
        try {
            $update = $conn->prepare("UPDATE courses SET course_name = ?, description = ? WHERE course_id = ?");
            $update->execute([$course_name, $description, $id]);
            header("Location: courses.php");
            exit();
        } catch (PDOException $e) {
            $error = "Error updating course: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1 class="mb-4">✏️ Edit Course</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="course_name" class="form-label">Course Name</label>
            <input type="text" class="form-control" id="course_name" name="course_name" 
                   value="<?= htmlspecialchars($course['course_name']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description"><?= htmlspecialchars($course['description']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Course</button>
        <a href="courses.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
