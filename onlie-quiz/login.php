<?php include "db.php"; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
<form method="post">
<h2>Login</h2>
<input type="email" name="email" placeholder="Enter Email" required><br>
<input type="password" name="password" placeholder="Enter Password" required><br>
<button name="login">Login</button>
<p><a href="index.php">Back to Home</a></p>
</form>
</div>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fixed: Using prepared statement to prevent SQL Injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Fixed: Verify hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION['uid'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == "staff")
                header("Location: staff/dashboard.php");
            else
                header("Location: student/dashboard.php");
            exit;
        } else {
            echo "<p style='color:red;'>Invalid Email or Password.</p>";
        }
    } else {
        echo "<p style='color:red;'>Invalid Email or Password.</p>";
    }
}
?>
