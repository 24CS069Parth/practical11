<?php
include 'db_connect.php';

// Insert new student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $course = htmlspecialchars(trim($_POST['course']));

    if (!empty($name) && !empty($email) && !empty($course)) {
        $sql = "INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')";
        if (mysqli_query($conn, $sql)) {
            $msg = "✅ Student added successfully!";
        } else {
            $msg = "❌ Error: " . mysqli_error($conn);
        }
    } else {
        $msg = "⚠️ Please fill all fields!";
    }
}

// Delete confirmation
if (isset($_GET['deleted'])) {
    $msg = "🗑️ Record deleted successfully!";
}

// Search filter (Intermediate Extension)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query = "SELECT * FROM students";
if (!empty($search)) {
    $query .= " WHERE name LIKE '%$search%'";
}
$query .= " ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>🎓 Student Management</h2>

    <?php if (!empty($msg)) echo "<p class='msg'>$msg</p>"; ?>

    <!-- Form to add student -->
    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="course" placeholder="Course" required>
        <button type="submit">Add Student</button>
    </form>

    <!-- Search Form -->
    <form method="GET" action="" class="search">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>

    <!-- Display Students -->
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Date</th><th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['course']); ?></td>
            <td><?php echo $row['reg_date']; ?></td>
            <td><a href="delete.php?id=<?php echo $row['id']; ?>" class="delete">Delete</a></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
