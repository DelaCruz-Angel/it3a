<?php
include "db.php";
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = (int)$_POST['student_id'];
    $reason_choice = trim($_POST['reason']);
    $other_text = trim($_POST['other_reason']);

    // Build the final reason
    if ($reason_choice == "Other") {
        $final_reason = "Other: " . $other_text;
    } else {
        $final_reason = $reason_choice;
    }
    $reason = mysqli_real_escape_string($conn, substr($final_reason, 0, 100));

    if ($reason_choice == "Other" && $other_text == "") {
        $message = "Please type your reason.";
    } else {
        // Does the student already have an active pass?
        $check = mysqli_query($conn, "SELECT id FROM pass_logs WHERE student_id=$student_id AND status='active'");

        if (mysqli_num_rows($check) > 0) {
            $message = "This student already has an active pass. Please return it first.";
        } else {
            // Find the first available pass
            $pass = mysqli_query($conn, "SELECT id, pass_number FROM passes WHERE status='available' ORDER BY pass_number LIMIT 1");

            if (mysqli_num_rows($pass) == 0) {
                $message = "No passes available right now. Please wait for a pass to be returned.";
            } else {
                $p = mysqli_fetch_assoc($pass);
                $pass_id = $p['id'];

                mysqli_query($conn, "INSERT INTO pass_logs (student_id, pass_id, reason, time_out, status)
                                     VALUES ($student_id, $pass_id, '$reason', NOW(), 'active')");
                $log_id = mysqli_insert_id($conn);

                mysqli_query($conn, "UPDATE passes SET status='active' WHERE id=$pass_id");

                // Go to the pass slip
                header("Location: pass_slip.php?id=$log_id");
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Request a Pass</title></head>
<body>
<?php include "nav.php"; ?>

<h2>Request a Pass</h2>

<?php if ($message != "") echo "<p><b>$message</b></p>"; ?>

<form method="POST">
    <p>
        Student:<br>
        <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php
            $students = mysqli_query($conn, "SELECT * FROM students ORDER BY first_name, last_name");
            while ($s = mysqli_fetch_assoc($students)) {
                $name = htmlspecialchars($s['first_name'] . " " . $s['last_name']);
                echo "<option value='{$s['id']}'>$name</option>";
            }
            ?>
        </select>
    </p>
    <p>
        Reason:<br>
        <select name="reason" id="reason" onchange="toggleOther()" required>
            <option>Bathroom</option>
            <option>Drink Water</option>
            <option>Clinic</option>
            <option>Principal's Office</option>
            <option>Library</option>
            <option>Other</option>
        </select>
    </p>

    <p id="other_box" style="display:none">
        Type your reason:<br>
        <input type="text" name="other_reason" id="other_reason" maxlength="80" placeholder="e.g. Get my notebook">
    </p>

    <p><button type="submit">Request Pass</button></p>
</form>

<script>
function toggleOther() {
    var reason = document.getElementById("reason").value;
    var box = document.getElementById("other_box");
    var input = document.getElementById("other_reason");

    if (reason == "Other") {
        box.style.display = "block";
        input.required = true;
    } else {
        box.style.display = "none";
        input.required = false;
        input.value = "";
    }
}
</script>

</body>
</html>