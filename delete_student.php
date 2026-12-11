<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];

    // Don't delete a student who is currently outside with a pass
    $check = mysqli_query($conn, "SELECT id FROM pass_logs WHERE student_id=$id AND status='active'");
    if (mysqli_num_rows($check) > 0) {
        die("Cannot delete: this student has an active pass. Return it first. <a href='students.php'>Back</a>");
    }

    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
}

header("Location: students.php");
exit;
?>