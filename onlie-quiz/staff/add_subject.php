<?php
include "../db.php";
if (isset($_SESSION['uid']) && $_SESSION['role'] == 'staff') {
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
<form method="post">
<h2>Add Subject</h2>
<input type="text" name="sub" placeholder="Subject Name" required>
<button name="add">Add</button>
</form>
<a href="dashboard.php">Back to Dashboard</a>
</div>

<?php
if (isset($_POST['add'])) {
    $subName = $_POST['sub'];
    // Fixed: Prepared statement
    $stmt = mysqli_prepare($conn, "INSERT INTO subjects(subject_name) VALUES(?)");
    mysqli_stmt_bind_param($stmt, "s", $subName);
    if (mysqli_stmt_execute($stmt)) {
        echo "<p style='color:green;'>Subject Added Successfully!</p>";
    } else {
        echo "<p style='color:red;'>Failed to add subject.</p>";
    }
}
} else {
    header("Location: ../login.php");
    exit;
}
?>
