<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Passes</title></head>
<body>
<?php include "nav.php"; ?>

<h2>Passes</h2>

<form method="POST" action="add_pass.php">
    <button type="submit">+ Add a Pass</button>
</form>
<br>

<table border="1" cellpadding="6">
    <tr><th>Pass</th><th>Status</th><th>Action</th></tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM passes ORDER BY pass_number");
    if (mysqli_num_rows($result) == 0) {
        echo "<tr><td colspan='3'>No passes yet. Click Add a Pass.</td></tr>";
    }
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>Pass #{$row['pass_number']}</td>
                <td>" . strtoupper($row['status']) . "</td>
                <td>";
        if ($row['status'] == 'available') {
            echo "<form method='POST' action='delete_pass.php' style='display:inline'
                        onsubmit=\"return confirm('Delete this pass?');\">
                    <input type='hidden' name='id' value='{$row['id']}'>
                    <button type='submit'>Delete</button>
                  </form>";
        } else {
            echo "In use (cannot delete)";
        }
        echo "</td></tr>";
    }
    ?>
</table>

</body>
</html>