<?php
require 'db_config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $registration_date = trim($_POST['registration_date']);

    if ($name == "" || $email == "" || $course == "" || $registration_date == "") {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        // Prevent SQL Injection
        $name  = $conn->real_escape_string($name);
        $email = $conn->real_escape_string($email);
        $course = $conn->real_escape_string($course);
        $registration_date = $conn->real_escape_string($registration_date);

        $sql = "INSERT INTO students (name, email, course, registration_date) 
                VALUES ('$name', '$email', '$course', '$registration_date')";
        if ($conn->query($sql) === TRUE) {
            $message = "Student added successfully.";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h1>Add New Student</h1>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Course:</label>
            <input type="text" name="course" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Registration Date:</label>
            <input type="date" name="registration_date" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Student</button>
        <a href="view_students.php" class="btn btn-secondary">View Students</a>
    </form>
</div>
</body>
</html>
