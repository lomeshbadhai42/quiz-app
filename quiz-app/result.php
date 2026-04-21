<?php
$score = $_GET['score'];
$total = $_GET['total'];
$user = $_GET['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Result</h1>
    <p>Name: <?php echo $user; ?></p>
    <p>Score: <?php echo "$score / $total"; ?></p>

    <a href="index.html">Try Again</a>
</div>
</body>
</html>