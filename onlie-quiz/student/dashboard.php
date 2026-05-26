<?php
include "../db.php";
if (isset($_SESSION['uid']) && $_SESSION['role'] == 'student') {
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
<h2>Student Dashboard</h2>
<h4>Available Subjects</h4>

<?php
$s = mysqli_query($conn, "SELECT * FROM subjects");
while ($row = mysqli_fetch_assoc($s)) {
    // Show if student already attempted this subject
    $uid = $_SESSION['uid'];
    $subId = $row['id'];
    $check = mysqli_query($conn, "SELECT * FROM results WHERE student_id=$uid AND subject_id=$subId");
    if (mysqli_num_rows($check) > 0) {
        echo "<span>$row[subject_name] - <em>Already Attempted</em></span><br>";
    } else {
        echo "<a href='start_test.php?sub=$row[id]'>$row[subject_name]</a><br>";
    }
}
?>
<br>
<a href="../logout.php">Logout</a>
</div>

<?php
} else {
    header("Location: ../login.php");
    exit;
}
?>
