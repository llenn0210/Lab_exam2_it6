<?php
include 'database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h1 class="mb-4">📚 Course List</h1>

    <a href="addcourse.php" class="btn btn-success mb-3"> Add New Course</a>
    <a href="index.php" class="btn btn-secondary mb-3">Back to Students</a>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Description</th>
                <th style="width: 150px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            try {
                $stmt = $conn->query("SELECT * FROM courses ORDER BY course_id ASC");
                if ($stmt->rowCount() === 0): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">No courses found.</td>
                    </tr>
                <?php
                else:
                    while ($course = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?= htmlspecialchars($course['course_id']) ?></td>
                            <td><?= htmlspecialchars($course['course_name']) ?></td>
                            <td><?= htmlspecialchars($course['description']) ?></td>
                            <td>
                                <a href="edit_course.php?id=<?= $course['course_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_course.php?id=<?= $course['course_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this course?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile;
                endif;
            } catch (PDOException $e) {
                echo "<tr><td colspan='4' class='text-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
