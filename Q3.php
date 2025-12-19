<?php

// ---------------- SERVER INFORMATION ----------------
echo "<h2>Client & Server Information</h2>";
echo "Client IP Address: " . $_SERVER['REMOTE_ADDR'] . "<br>";
echo "Browser & OS: " . $_SERVER['HTTP_USER_AGENT'] . "<br>";
echo "Server Name: " . $_SERVER['SERVER_NAME'] . "<hr>";

// ---------------- FORM SUBMISSION HANDLING ----------------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['fullname'];
    $gender = $_POST['gender'];
    $country = $_POST['country'];

    // Handle checkboxes (Hobbies)
    $hobbies = isset($_POST['hobbies']) ? implode(", ", $_POST['hobbies']) : "None";

    // Handle multi-select (Subjects)
    $subjects = isset($_POST['subjects']) ? implode(", ", $_POST['subjects']) : "None";

    echo "<h2>Student Registration Details</h2>";
    echo "<b>Full Name:</b> $name <br><br>";
    echo "<b>Gender:</b> $gender <br><br>";
    echo "<b>Hobbies:</b> $hobbies <br><br>";
    echo "<b>Country:</b> $country <br><br>";
    echo "<b>Subjects:</b> $subjects <br><hr>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="post">

    Full Name:<br>
    <input type="text" name="fullname" required><br><br>

    Gender:<br>
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Other"> Other
    <br><br>

    Hobbies:<br>
    <input type="checkbox" name="hobbies[]" value="Reading"> Reading
    <input type="checkbox" name="hobbies[]" value="Sports"> Sports
    <input type="checkbox" name="hobbies[]" value="Music"> Music
    <input type="checkbox" name="hobbies[]" value="Traveling"> Traveling
    <br><br>

    Country:<br>
    <select name="country" required>
        <option value="">Select Country</option>
        <option>Nepal</option>
        <option>India</option>
        <option>USA</option>
        <option>UK</option>
    </select>
    <br><br>

    Subjects:<br>
    <select name="subjects[]" multiple size="5">
        <option>PHP</option>
        <option>Java</option>
        <option>Database</option>
        <option>Networking</option>
        <option>AI</option>
    </select>
    <br><br>

    <input type="submit" value="Register">

</form>

</body>
</html>



