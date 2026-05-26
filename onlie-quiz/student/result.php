<?php
include "../db.php";

// Fixed: Added session check - result page was accessible without login
if (!isset($_SESSION['uid'])) {
    header("Location: ../login.php");
    exit;
}

$score = $_SESSION['score'];
$student = $_SESSION['uid'];
$sub = (int)$_GET['sub'];

$total = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM questions WHERE subject_id=$sub")
);

// Fixed: Prepared statement to prevent SQL Injection
// Fixed: Check if result already saved (to avoid duplicate on page refresh)
$checkStmt = mysqli_prepare($conn, "SELECT * FROM results WHERE student_id=? AND subject_id=?");
mysqli_stmt_bind_param($checkStmt, "ii", $student, $sub);
mysqli_stmt_execute($checkStmt);
$checkResult = mysqli_stmt_get_result($checkStmt);

if (mysqli_num_rows($checkResult) == 0) {
    $stmt = mysqli_prepare($conn, "INSERT INTO results VALUES(NULL, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiii", $student, $sub, $score, $total);
    mysqli_stmt_execute($stmt);
}

// Fixed: Clear quiz session data after saving
unset($_SESSION['qno']);
unset($_SESSION['score']);
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
<h2>Quiz Result</h2>
<p>Your Score: <strong><?= $score ?> / <?= $total ?></strong></p>
<a href="dashboard.php">Back to Dashboard</a>
</div>
