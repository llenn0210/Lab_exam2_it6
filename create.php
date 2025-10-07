<?php

include 'Student.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $course_id = $_POST['course_id'] ?: null;

    if (empty($fullname) || empty($email)) {
        echo "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (fullname, email, course_id) VALUES (?, ?, ?)");
        $stmt->execute([$fullname, $email, $course_id]);
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student</title>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class = "container mt-4">
    <h1> Create Student</h1>
    <form method = "POST">
        <div class = "mb-3">
           
            <label for = "fullname" class = "form-label"> Full Name: </label>
            <input type = "text" class = "form-control" name = "fullname" id = "fullname" required>

            <label for = "email" class = 'form-label'> Email: </label>
            <input type = "email" class = "form-control" name = "email" id = "email" required>


            <label for = "course_id" class = "form-label"> Course: </label>
            <select class = "form-select" name = "course_id" id = "course_id">
                <option value = ""> Select Course </option>
                <?php
                    $courses = $conn->query("SELECT * FROM courses")->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($courses as $course):
                ?>
                    <option value = "<?= $course['course_id']; ?>"><?= htmlspecialchars($course['course_name']); ?></option>
                <?php endforeach; ?>
            </select>
            
            <button type = "submit" class = "btn btn-primary mt-3" name = "submit"> Add Student </button>
            <a href ="index.php" class = "btn btn-secondary mt-3"> Back to List </a>

        </div>
    </form>


</body>
</html>