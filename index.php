<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Dashboard - Classroom Pass System</title></head>
<body>
<?php include "nav.php"; ?>

<h2>Dashboard</h2>

<?php
$total     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM passes"))[0];
$available = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM passes WHERE status='available'"))[0];
$active    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM passes WHERE status='active'"))[0];
$today     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pass_logs WHERE DATE(time_out)=CURDATE()"))[0];
?>

<table border="1" cellpadding="8">
    <tr>
        <th>Total Passes</th>
        <th>Available</th>
        <th>Active (Outside)</th>
        <th>Requests Today</th>
    </tr>
    <tr align="center">
        <td><?php echo $total; ?></td>
        <td><?php echo $available; ?></td>
        <td><?php echo $active; ?></td>
        <td><?php echo $today; ?></td>
    </tr>
</table>

<h3>Students Currently Out</h3>
<table border="1" cellpadding="6">
    <tr><th>Student</th><th>Pass</th><th>Reason</th><th>Time Out</th><th>Minutes Out</th></tr>
    <?php
    $sql = "SELECT CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                   p.pass_number, l.reason, l.time_out,
                   TIMESTAMPDIFF(MINUTE, l.time_out, NOW()) AS mins
            FROM pass_logs l
            JOIN students s ON l.student_id = s.id
            JOIN passes p ON l.pass_id = p.id
            WHERE l.status = 'active'
            ORDER BY l.time_out ASC";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 0) {
        echo "<tr><td colspan='5'>No students are currently out.</td></tr>";
    }
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . htmlspecialchars($row['student_name']) . "</td>
                <td>Pass #{$row['pass_number']}</td>
                <td>{$row['reason']}</td>
                <td>{$row['time_out']}</td>
                <td>{$row['mins']}</td>
              </tr>";
    }
    ?>
</table>

<h3>Recent History (Last 10 Returned)</h3>
<table border="1" cellpadding="6">
    <tr><th>Student</th><th>Pass</th><th>Reason</th><th>Time Out</th><th>Time In</th></tr>
    <?php
    $sql = "SELECT CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                   p.pass_number, l.reason, l.time_out, l.time_in
            FROM pass_logs l
            JOIN students s ON l.student_id = s.id
            JOIN passes p ON l.pass_id = p.id
            WHERE l.status = 'returned'
            ORDER BY l.time_in DESC LIMIT 10";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) == 0) {
        echo "<tr><td colspan='5'>No history yet.</td></tr>";
    }
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . htmlspecialchars($row['student_name']) . "</td>
                <td>Pass #{$row['pass_number']}</td>
                <td>{$row['reason']}</td>
                <td>{$row['time_out']}</td>
                <td>{$row['time_in']}</td>
              </tr>";
    }
    ?>
</table>

</body>
</html>