<?php
include "db.php";

$id = (int)$_GET['id'];

$sql = "SELECT l.id, l.reason, l.time_out, l.time_in, l.status,
               s.id AS student_id, s.first_name, s.last_name,
               p.pass_number,
               TIMESTAMPDIFF(MINUTE, l.time_out, COALESCE(l.time_in, NOW())) AS mins
        FROM pass_logs l
        JOIN students s ON l.student_id = s.id
        JOIN passes p ON l.pass_id = p.id
        WHERE l.id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Pass slip not found. <a href='index.php'>Back to dashboard</a>");
}
$slip = mysqli_fetch_assoc($result);
$name = htmlspecialchars($slip['first_name'] . " " . $slip['last_name']);

$is_active = ($slip['status'] == 'active');

$date_out = date("F d, Y", strtotime($slip['time_out']));
$time_out = date("h:i A", strtotime($slip['time_out']));
$date_in  = $slip['time_in'] ? date("F d, Y", strtotime($slip['time_in'])) : "";
$time_in  = $slip['time_in'] ? date("h:i A", strtotime($slip['time_in'])) : "";
?>
<!DOCTYPE html>
<html>
<head>
<title>Excuse Slip</title>
<style>
    @media print {
        .no-print { display: none; }
    }
    .slip { width: 450px; border: 2px solid black; padding: 15px; }
    .slip table { width: 100%; }
    .line { border-bottom: 1px solid black; }
</style>
</head>
<body>

<div class="no-print">
    <?php include "nav.php"; ?>
</div>

<div class="slip">

    <div align="center">
        <b>CLASSROOM PASS SYSTEM</b><br>
        <h2 style="margin:5px 0;">STUDENT EXCUSE SLIP</h2>
        <b>PASS #<?php echo $slip['pass_number']; ?></b>
    </div>
    <hr>

    <p>This is to certify that the student named below is excused from class for the reason stated.</p>

    <table cellpadding="5">
        <tr>
            <td width="110">Student Name:</td>
            <td class="line"><b><?php echo $name; ?></b></td>
        </tr>
        <tr>
            <td>Date:</td>
            <td class="line"><?php echo $date_out; ?></td>
        </tr>
        <tr>
            <td>Reason:</td>
            <td class="line"><?php echo htmlspecialchars($slip['reason']); ?></td>
        </tr>
        <tr>
            <td>Time Out:</td>
            <td class="line"><?php echo $time_out; ?></td>
        </tr>

        <?php if (!$is_active) { ?>
        <!-- Only shown on returned slips -->
        <tr>
            <td>Date In:</td>
            <td class="line"><?php echo $date_in; ?></td>
        </tr>
        <tr>
            <td>Time In:</td>
            <td class="line"><?php echo $time_in; ?></td>
        </tr>
        <tr>
            <td>Minutes Out:</td>
            <td class="line"><?php echo $slip['mins']; ?></td>
        </tr>
        <tr>
            <td>Status:</td>
            <td class="line"><b><?php echo strtoupper($slip['status']); ?></b></td>
        </tr>
        <?php } ?>
    </table>

    <br><br>

    <table>
        <tr align="center">
            <td width="50%">
                <div style="border-top:1px solid black; margin:0 15px;">Teacher's Signature</div>
            </td>
            <td width="50%">
                <div style="border-top:1px solid black; margin:0 15px;">Student's Signature</div>
            </td>
        </tr>
    </table>

    <br>
    <div align="center"><small>Please return this slip to the teacher upon your return.</small></div>

</div>

<br>

<div class="no-print">
    <?php if ($is_active) { ?>
        <form method="POST" action="return.php" style="display:inline">
            <input type="hidden" name="log_id" value="<?php echo $slip['id']; ?>">
            <button type="submit"> Return Pass</button>
        </form>
    <?php } else { ?>
        <p>This pass has been returned and is available again.</p>
    <?php } ?>

    <button onclick="window.print()">Print Slip</button>
    <a href="student_profile.php?id=<?php echo $slip['student_id']; ?>">View Student Profile</a>
</div>

</body>
</html>