<?php
include "../db.php";
if (!isset($_SESSION['uid'])) {
    header("Location: ../login.php");
    exit;
}

$_SESSION['qno'] = 0;
$_SESSION['score'] = 0;
$uid = $_SESSION['uid'];
$subid = (int)$_GET['sub'];

// Fixed: Prepared statement
$stmt = mysqli_prepare($conn, "SELECT * FROM results WHERE student_id=? AND subject_id=?");
mysqli_stmt_bind_param($stmt, "ii", $uid, $subid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    // Fixed: Show message to user instead of silently redirecting
    echo "<div class='container'><p>You have already attempted this quiz. <a href='dashboard.php'>Go to Dashboard</a></p></div>";
    echo "<link rel='stylesheet' href='../style.css'>";
} else {
    header("Location: quiz.php?sub=" . $subid);
    exit;
}
?>
