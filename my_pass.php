<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Return My Pass</title></head>
<body>
<?php include "nav.php"; ?>

<h2>Return My Pass</h2>

<?php
$sql = "SELECT l.id, CONCAT(s.first_name, ' ', s.last_name) AS student_name,
               p.pass_number, l.reason
        FROM pass_logs l
        JOIN students s ON l.student_id = s.id
        JOIN passes p ON l.pass_id = p.id
        WHERE l.status = 'active'
        ORDER BY s.first_name";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<p>No one is currently out. Nothing to return.</p>";
} else {
?>
<form method="POST" action="return.php">
    <p>
        Select your name:<br>
        <select name="log_id" required>
            <option value="">-- Select --</option>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                $name = htmlspecialchars($row['student_name']);
                echo "<option value='{$row['id']}'>$name - Pass #{$row['pass_number']} ({$row['reason']})</option>";
            }
            ?>
        </select>
    </p>
    <button type="submit">I'm Back - Return Pass</button>
</form>
<?php } ?>

</body>
</html>