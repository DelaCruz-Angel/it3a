<?php
include "db.php";
include "google_config.php";

// Already logged in? Go to the dashboard
if (isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (isset($TEACHER_LOGINS[$email]) && hash_equals($TEACHER_LOGINS[$email], $password)) {
        session_regenerate_id(true);
        $_SESSION['teacher'] = $email;
        $_SESSION['teacher_name'] = $email;
        header("Location: index.php");
        exit;
    } else {
        $message = "Wrong email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Teacher Login</title></head>
<body>

<h1>STUDENT CLASSROOM PASS</h1>
<h2>Teacher Login</h2>

<?php if ($message != "") echo "<p><b>$message</b></p>"; ?>

<form method="POST">
    <p>Email:<br>
       <input type="email" name="email" required></p>
    <p>Password:<br>
       <input type="password" name="password" required></p>
    <button type="submit">Login</button>
</form>

<p>or</p>

<p><a href="google_login.php"><button type="button">Sign in with Google</button></a></p>

</body>
</html>