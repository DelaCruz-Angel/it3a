<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $next = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(MAX(pass_number),0)+1 FROM passes"))[0];
    mysqli_query($conn, "INSERT INTO passes (pass_number) VALUES ($next)");
}

header("Location: passes.php");
exit;
?>