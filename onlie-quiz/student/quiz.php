<?php
include "../db.php";
if (isset($_SESSION['uid'])) {
    $sub = (int)$_GET['sub'];
    $qno = $_SESSION['qno'];

    // Fixed: Prepared statement
    $stmt = mysqli_prepare($conn, "SELECT * FROM questions WHERE subject_id=? LIMIT ?,1");
    mysqli_stmt_bind_param($stmt, "ii", $sub, $qno);
    mysqli_stmt_execute($stmt);
    $q = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($q) == 0) {
        header("Location: result.php?sub=$sub");
        exit;
    }

    $row = mysqli_fetch_assoc($q);
?>
<link rel="stylesheet" href="../style.css">
<div class="container">
<div id="timer-box"><span id="timer">10</span>s remaining</div>

<form method="post" id="quiz-form">
<h3>Q<?= $qno + 1 ?>: <?= htmlspecialchars($row['question']) ?></h3>

<!-- Fixed: Radio button now comes BEFORE label text, and uses htmlspecialchars -->
<label><input type="radio" name="ans" value="1"> <?= htmlspecialchars($row['option1']) ?></label><br>
<label><input type="radio" name="ans" value="2"> <?= htmlspecialchars($row['option2']) ?></label><br>
<label><input type="radio" name="ans" value="3"> <?= htmlspecialchars($row['option3']) ?></label><br>
<label><input type="radio" name="ans" value="4"> <?= htmlspecialchars($row['option4']) ?></label><br>
<br>
<!-- Fixed: Added hidden field to handle timer-based auto-submit (no answer selected = skip) -->
<input type="hidden" name="timed_out" value="0" id="timed_out">
<button name="next">Next</button>
</form>
</div>

<script src="../js/timer.js"></script>

<?php
if (isset($_POST['next'])) {
    // Fixed: Check answer only if an option was selected AND not timed out without answer
    if (!empty($_POST['ans']) && $_POST['ans'] == $row['correct_option']) {
        $_SESSION['score']++;
    }
    $_SESSION['qno']++;
    header("Refresh:0");
    exit;
}
} else {
    header("Location: ../login.php");
    exit;
}
?>
