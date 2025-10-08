<?php
include 'database.php'; // must define $conn (PDO connection)

// ✅ Get the student to edit
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found!");
}

// ✅ Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $course_id = $_POST['course_id'] ?: null;

    if (empty($fullname) || empty($email)) {
        $error = " All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = " Invalid email format!";
    } else {
        try {
            $stmt = $conn->prepare("UPDATE students SET fullname = ?, email = ?, course_id = ? WHERE student_id = ?");
            $stmt->execute([$fullname, $email, $course_id, $id]);
            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            $error = " Database error: " . $e->getMessage();
        }
    }
}

// ✅ Get all courses for dropdown
$courses = $conn->query("SELECT * FROM courses")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h1 class="mb-4">Edit Student</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="fullname" class="form-label">Full Name:</label>
            <input type="text" class="form-control" name="fullname" id="fullname" value="<?= htmlspecialchars($student['fullname']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" class="form-control" name="email" id="email" value="<?= htmlspecialchars($student['email']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="course_id" class="form-label">Course:</label>
            <select class="form-select" name="course_id" id="course_id">
                <option value="">Select Course</option>
                <?php foreach ($courses as $course): ?>
                    <option value="<?= $course['course_id'] ?>" 
                        <?= $course['course_id'] == $student['course_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($course['course_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary mt-2">Update Student</button>
        <a href="index.php" class="btn btn-secondary mt-2">Cancel</a>
    </form>

</body>
</html>
