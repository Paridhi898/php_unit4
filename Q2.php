<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    echo "<h2>Submitted Feedback</h2>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Rating: " . htmlspecialchars($rating) . "/5<br>";
    echo "Comment: " . nl2br(htmlspecialchars($comment)) . "<br><hr>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback Form</title>
</head>
<body>

<h2>Feedback Form</h2>

<form method="post">
    Name:<br>
    <input type="text" name="name" required><br><br>

    Rating (1–5):<br>
    <select name="rating" required>
        <option value="">Select</option>
        <option>1</option>
        <option>2</option>
        <option>3</option>
        <option>4</option>
        <option>5</option>
    </select><br><br>

    Comment:<br>
    <textarea name="comment" rows="4" cols="30" required></textarea><br><br>

    <input type="submit" value="Submit Feedback">
</form>

</body>
</html>
