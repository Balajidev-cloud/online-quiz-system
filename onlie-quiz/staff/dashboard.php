<?php
include "../db.php";
// Fixed: Check both that session exists AND role is staff
if (isset($_SESSION['uid']) && $_SESSION['role'] == 'staff') {
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
<h2>Staff Dashboard</h2>
<a href="add_subject.php">Add Subject</a><br>
<a href="add_question.php">Add Question</a><br>
<a href="../logout.php">Logout</a>
</div>
<?php
} else {
    header("Location: ../login.php");
    exit;
}
?>
