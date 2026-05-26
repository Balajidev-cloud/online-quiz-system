<?php include "db.php"; ?>
<link rel="stylesheet" href="style.css">
<div class="container">
<form method="post">
<h2>Student Registration</h2>
<input type="text" name="name" placeholder="Enter Name" required><br>
<input type="email" name="email" placeholder="Enter Email" required><br>
<!-- Fixed: input type was "qualification" (invalid), changed to "text" -->
<input type="text" name="qualification" placeholder="Qualification" required><br>
<input type="password" name="password" placeholder="Enter Password" required><br>
<button name="reg">Register</button>
</form>
<p><a href="index.php">Back to Home</a></p>
</div>

<?php
if (isset($_POST['reg'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $qualification = $_POST['qualification'];
    // Fixed: Hash the password before storing
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Fixed: Prepared statement to prevent SQL Injection
    $stmt = mysqli_prepare($conn,
        "INSERT INTO users(name, email, password, qualification, role) VALUES(?, ?, ?, ?, 'student')"
    );
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $qualification);
    if (mysqli_stmt_execute($stmt)) {
        echo "<p style='color:green;'>Student Registered Successfully! <a href='login.php'>Login</a></p>";
    } else {
        echo "<p style='color:red;'>Registration failed. Email may already exist.</p>";
    }
}
?>
