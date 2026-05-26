<?php
$conn = mysqli_connect("localhost", "root", "", "online_quiz");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
session_start();
?>
