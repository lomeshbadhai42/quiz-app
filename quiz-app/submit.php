<?php
include 'db.php';

$username = $_POST['username'];
$result = $conn->query("SELECT * FROM questions");

$score = 0;
$total = $result->num_rows;

while($row = $result->fetch_assoc()) {
    $qid = $row['id'];
    $correct = $row['correct_option'];

    if(isset($_POST["q$qid"]) && $_POST["q$qid"] == $correct) {
        $score++;
    }
}

// Store result
$conn->query("INSERT INTO results (user_name, score, total_questions)
VALUES ('$username', $score, $total)");

header("Location: result.php?score=$score&total=$total&user=$username");
?>