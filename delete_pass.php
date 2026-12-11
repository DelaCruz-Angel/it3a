<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)$_POST['id'];
    // Only delete if the pass is not currently in use
    mysqli_query($conn, "DELETE FROM passes WHERE id=$id AND status='available'");
}

header("Location: passes.php");
exit;
?>