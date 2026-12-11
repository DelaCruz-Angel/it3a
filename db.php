<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect("localhost", "root", "", "classroom_pass_system");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>