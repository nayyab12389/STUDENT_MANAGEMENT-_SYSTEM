<?php
require 'db_config.php';

// Delete student if delete_id is passed
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    if ($delete_id > 0) {
        $conn->query("DELETE FROM students WHERE id = $delete_id");
        header("Location: view_students.php"); // Redirect to refresh
        exit;
    }
}

// Search by course
$search_course = $_GET['course'] ?? '';
if ($search_course != "") {
    $search_course = $conn->real_escape_string($search_course);
    $result = $conn->query("SELECT * FROM students WHERE course LIKE '%$search_course%' ORDER BY id DESC");
} else {
    $result = $conn->query("SELECT * FROM students ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h1>Students List</h1>

    <!-- Search form -->
    <form method="GET" action="view_students.php" class="mb-3">
        <input type="text" name="course" placeholder="Search by course" value="<?= htmlspecialchars($search_course) ?>" class="form-control w-50 d-inline">
        <button type="submit" class="btn btn-outline-primary">Search</button>
        <a href="view_students.php" class="btn btn-outline-secondary">Reset</a>
        <a href="add_student.php" class="btn btn-success float-end">Add New Student</a>
    </form>

    <!-- Table -->
    <table class="table table-bordered">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Registration Date</th><th>Action</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['course']) ?></td>
                    <td><?= $row['registration_date'] ?></td>
                    <td>
                        <a href="view_students.php?delete_id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No records found.</td></tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
