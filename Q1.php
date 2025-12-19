<?php
$page = $_GET['page'] ?? 'home';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Menu Page</title>
</head>
<body>

<!-- MENU -->
<a href="?page=home">Home</a> 
<a href="?page=about">About</a> 
<a href="?page=contact">Contact</a>

<hr>

<!-- DYNAMIC CONTENT -->
<?php
if ($page == 'home') {
    echo "<h2>Home Page</h2><p>Welcome to our website.</p>";
} elseif ($page == 'about') {
    echo "<h2>About Page</h2><p>We are learning PHP.</p>";
} elseif ($page == 'contact') {
    echo "<h2>Contact Page</h2><p>Email us at contact@example.com</p>";
}
?>

<hr>

<!-- FEEDBACK FORM -->
<h3>Feedback Form</h3>
<form method="post">
    Name: <input type="text" name="name" required><br><br>

    Rating:
    <select name="rating">
        <option>1</option><option>2</option><option>3</option>
        <option>4</option><option>5</option>
    </select><br><br>

    Comment:<br>
    <textarea name="comment"></textarea><br><br>

    <input type="submit" value="Submit Feedback">
</form>

<hr>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<h3>Submitted Feedback</h3>";
    echo "Name: " . $_POST['name'] . "<br>";
    echo "Rating: " . $_POST['rating'] . "<br>";
    echo "Comment: " . $_POST['comment'] . "<br><br>";

    echo "<h3>Client & Server Info</h3>";
    echo "Client IP: " . $_SERVER['REMOTE_ADDR'] . "<br>";
    echo "Browser & OS: " . $_SERVER['HTTP_USER_AGENT'] . "<br>";
    echo "Server Name: " . $_SERVER['SERVER_NAME'];
}
?>

</body>
</html>
