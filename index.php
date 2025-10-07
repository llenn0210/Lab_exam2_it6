<?php
include 'Student.php';

// Fetch all students with their corresponding course name
$query = "SELECT s.student_id, s.fullname, s.email, c.course_name
          FROM students s
          LEFT JOIN courses c ON s.course_id = c.course_id
          ORDER BY s.student_id ASC";
$stmt = $conn->query($query);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h1 class="mb-4 text-center">Student List</h1>

    <div class="d-flex justify-content-between mb-3">
        <a href="create.php" class="btn btn-primary">Add Student</a>
        <a href="courses.php" class="btn btn-success">Manage Courses</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (count($students) > 0): ?>
            <?php foreach ($students as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['student_id']) ?></td>
                <td><?= htmlspecialchars($s['fullname']) ?></td>
                <td><?= htmlspecialchars($s['email']) ?></td>
                <td><?= htmlspecialchars($s['course_name'] ?? 'Not Enrolled') ?></td>
                <td>
                    <a href="edit_student.php?id=<?= $s['student_id'] ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                    <a href="delete_student.php?id=<?= $s['student_id'] ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to delete this student?');">
                       🗑️ Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No students found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
