<?php
include "../db.php";
if (isset($_SESSION['uid']) && $_SESSION['role'] == 'staff') {
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
<a href="../logout.php">Logout</a> | <a href="dashboard.php">Dashboard</a>
<h2>Add Question</h2>
<form method="post">
<select name="subject">
<?php
$s = mysqli_query($conn, "SELECT * FROM subjects");
while ($row = mysqli_fetch_assoc($s)) {
    echo "<option value='$row[id]'>$row[subject_name]</option>";
}
?>
</select><br>
<textarea name="q" placeholder="Enter your question" required></textarea><br>
<input name="o1" placeholder="Option 1" required>
<input name="o2" placeholder="Option 2" required>
<input name="o3" placeholder="Option 3" required>
<input name="o4" placeholder="Option 4" required>
<!-- Fixed: Added type="number" and min/max for validation -->
<input name="ans" type="number" min="1" max="4" placeholder="Correct Option (1-4)" required>
<button name="add">Save</button>
</form>
</div>

<?php
if (isset($_POST['add'])) {
    $subject = (int)$_POST['subject'];
    $question = $_POST['q'];
    $o1 = $_POST['o1'];
    $o2 = $_POST['o2'];
    $o3 = $_POST['o3'];
    $o4 = $_POST['o4'];
    $ans = (int)$_POST['ans'];

    // Fixed: Prepared statement to prevent SQL Injection
    $stmt = mysqli_prepare($conn,
        "INSERT INTO questions VALUES(NULL, ?, ?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "issssi", $subject, $question, $o1, $o2, $o3, $o4, $ans);
    // Fixed: bind_param was missing 'i' for subject_id - corrected param count
    $stmt = mysqli_prepare($conn,
        "INSERT INTO questions(subject_id, question, option1, option2, option3, option4, correct_option) VALUES(?, ?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "isssssi", $subject, $question, $o1, $o2, $o3, $o4, $ans);
    if (mysqli_stmt_execute($stmt)) {
        echo "<p style='color:green;'>Question Added!</p>";
    } else {
        echo "<p style='color:red;'>Failed to add question.</p>";
    }
}
} else {
    header("Location: ../login.php");
    exit;
}
?>
