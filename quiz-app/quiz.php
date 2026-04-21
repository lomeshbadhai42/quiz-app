<?php
include 'db.php';

$username = $_POST['username'];
$result = $conn->query("SELECT * FROM questions");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo $username; ?></h2>

    <form action="submit.php" method="POST">
        <input type="hidden" name="username" value="<?php echo $username; ?>">

        <?php while($row = $result->fetch_assoc()): ?>
            <div class="question">
                <p><?php echo $row['question']; ?></p>

                <input type="radio" name="q<?php echo $row['id']; ?>" value="1"> <?php echo $row['option1']; ?><br>
                <input type="radio" name="q<?php echo $row['id']; ?>" value="2"> <?php echo $row['option2']; ?><br>
                <input type="radio" name="q<?php echo $row['id']; ?>" value="3"> <?php echo $row['option3']; ?><br>
                <input type="radio" name="q<?php echo $row['id']; ?>" value="4"> <?php echo $row['option4']; ?><br>
            </div>
        <?php endwhile; ?>

        <button type="submit">Submit</button>
    </form>
</div>
</body>
</html>