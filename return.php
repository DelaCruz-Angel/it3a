<?php
include "db.php";

$log_id = 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $log_id = (int)$_POST['log_id'];

    // Find which pass is used in this log
    $result = mysqli_query($conn, "SELECT pass_id FROM pass_logs WHERE id=$log_id AND status='active'");

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $pass_id = $row['pass_id'];

        // Mark the log as returned
        mysqli_query($conn, "UPDATE pass_logs SET status='returned', time_in=NOW() WHERE id=$log_id");

        // Make the pass AVAILABLE again
        mysqli_query($conn, "UPDATE passes SET status='available' WHERE id=$pass_id");
    }
}

if ($log_id > 0) {
    header("Location: pass_slip.php?id=$log_id");
} else {
    header("Location: index.php");
}
exit;
?>