<?php
include "db.php";

// Add a new student
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first = mysqli_real_escape_string($conn, trim($_POST['first_name']));
    $last  = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    mysqli_query($conn, "INSERT INTO students (first_name, last_name) VALUES ('$first', '$last')");
    header("Location: students.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Students</title></head>
<body>
<?php include "nav.php"; ?>

<h2>Students</h2>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Created At</th>
        <th>Action</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM students ORDER BY id");
    if (mysqli_num_rows($result) == 0) {
        echo "<tr><td colspan='5'>No students yet.</td></tr>";
    }
    while ($row = mysqli_fetch_assoc($result)) {
        $fn = htmlspecialchars($row['first_name']);
        $ln = htmlspecialchars($row['last_name']);
                echo "<tr>
                <td>{$row['id']}</td>
                <td><a href='student_profile.php?id={$row['id']}'>$fn</a></td>
                <td><a href='student_profile.php?id={$row['id']}'>$ln</a></td>
                <td>{$row['created_at']}</td>
                <td>
                    <a href='student_profile.php?id={$row['id']}'>Profile</a> |
                    <a href='edit_student.php?id={$row['id']}'>Edit</a>
                    <form method='POST' action='delete_student.php' style='display:inline'
                          onsubmit=\"return confirm('Delete this student and their history?');\">
                        <input type='hidden' name='id' value='{$row['id']}'>
                        <button type='submit'>Delete</button>
                    </form>
                </td>
              </tr>";
    }
    ?>
</table>

<h3>Add Student</h3>
<form method="POST">
    <p><input type="text" name="first_name" placeholder="First name" required></p>
    <p><input type="text" name="last_name" placeholder="Last name" required></p>
    <button type="submit">Add Student</button>
</form>

</body>
</html>