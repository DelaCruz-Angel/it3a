<?php
$conn = mysqli_connect("localhost", "root", "", "classroom_pass_system");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>