<?php
include "db.php";

// Save changes
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id    = (int)$_POST['id'];
    $first = mysqli_real_escape_string($conn, trim($_POST['first_name']));
    $last  = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    mysqli_query($conn, "UPDATE students SET first_name='$first', last_name='$last' WHERE id=$id");
    header("Location: students.php");
    exit;
}

// Load the student
$id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
if (mysqli_num_rows($result) == 0) {
    die("Student not found. <a href='students.php'>Back</a>");
}
$student = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
<?php include "nav.php"; ?>

<h2>Edit Student</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
    <p>First name:<br>
       <input type="text" name="first_name" value="<?php echo htmlspecialchars($student['first_name']); ?>" required></p>
    <p>Last name:<br>
       <input type="text" name="last_name" value="<?php echo htmlspecialchars($student['last_name']); ?>" required></p>
    <button type="submit">Save</button>
    <a href="students.php">Cancel</a>
</form>

</body>
</html>