<?php
include "db.php";

$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
if (mysqli_num_rows($result) == 0) {
    die("Student not found. <a href='students.php'>Back</a>");
}
$student = mysqli_fetch_assoc($result);
$name = htmlspecialchars($student['first_name'] . " " . $student['last_name']);

// Total passes used
$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pass_logs WHERE student_id=$id"))[0];

// Current active pass (if any)
$current = mysqli_query($conn, "SELECT l.id, p.pass_number
                                FROM pass_logs l
                                JOIN passes p ON l.pass_id = p.id
                                WHERE l.student_id=$id AND l.status='active'");
?>
<!DOCTYPE html>
<html>
<head><title>Student Profile</title></head>
<body>
<?php include "nav.php"; ?>

<h2>Student Profile</h2>

<table border="1" cellpadding="8">
    <tr><th align="left">ID</th><td><?php echo $student['id']; ?></td></tr>
    <tr><th align="left">First Name</th><td><?php echo htmlspecialchars($student['first_name']); ?></td></tr>
    <tr><th align="left">Last Name</th><td><?php echo htmlspecialchars($student['last_name']); ?></td></tr>
    <tr><th align="left">Created At</th><td><?php echo $student['created_at']; ?></td></tr>
    <tr><th align="left">Total Passes Used</th><td><?php echo $total; ?></td></tr>
    <tr>
        <th align="left">Current Status</th>
        <td>
            <?php
            if (mysqli_num_rows($current) > 0) {
                $c = mysqli_fetch_assoc($current);
                echo "OUTSIDE with Pass #{$c['pass_number']} - <a href='pass_slip.php?id={$c['id']}'>View Slip</a>";
            } else {
                echo "In class";
            }
            ?>
        </td>
    </tr>
</table>

<p>
    <a href="edit_student.php?id=<?php echo $student['id']; ?>">Edit Student</a> |
    <a href="request.php">Request a Pass</a> |
    <a href="students.php">Back to Students</a>
</p>

<h3>Pass History</h3>
<table border="1" cellpadding="6">
    <tr><th>Pass</th><th>Reason</th><th>Time Out</th><th>Time In</th><th>Status</th><th>Slip</th></tr>
    <?php
    $sql = "SELECT l.id, p.pass_number, l.reason, l.time_out, l.time_in, l.status
            FROM pass_logs l
            JOIN passes p ON l.pass_id = p.id
            WHERE l.student_id = $id
            ORDER BY l.time_out DESC";
    $history = mysqli_query($conn, $sql);

    if (mysqli_num_rows($history) == 0) {
        echo "<tr><td colspan='6'>No pass history yet.</td></tr>";
    }
    while ($row = mysqli_fetch_assoc($history)) {
        $time_in = $row['time_in'] ? $row['time_in'] : "-";
        echo "<tr>
                <td>Pass #{$row['pass_number']}</td>
                <td>" . htmlspecialchars($row['reason']) . "</td>
                <td>{$row['time_out']}</td>
                <td>$time_in</td>
                <td>" . strtoupper($row['status']) . "</td>
                <td><a href='pass_slip.php?id={$row['id']}'>View</a></td>
              </tr>";
    }
    ?>
</table>

</body>
</html>