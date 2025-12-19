<?php
// Initialize variables
$fullname = $username = $email = $age = "";
$errors = [];
$passwordStrength = "";

// Form submit check
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ---------- FULL NAME ----------
    $fullname = trim($_POST["fullname"]);
    $fullname = htmlspecialchars($fullname);

    if (empty($fullname)) {
        $errors["fullname"] = "Full Name is required.";
    } elseif (strlen($fullname) < 3) {
        $errors["fullname"] = "Full Name must be at least 3 characters.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $errors["fullname"] = "Only letters and spaces allowed.";
    }

    // ---------- USERNAME ----------
    $username = trim($_POST["username"]);
    $username = htmlspecialchars($username);

    if (empty($username)) {
        $errors["username"] = "Username is required.";
    } elseif (!preg_match("/^[a-zA-Z0-9_]{5,15}$/", $username)) {
        $errors["username"] = "Username must be 5–15 characters and alphanumeric only.";
    }

    // ---------- EMAIL ----------
    $email = trim($_POST["email"]);

    if (empty($email)) {
        $errors["email"] = "Email is required.";
    } elseif (strpos($email, " ") !== false) {
        $errors["email"] = "Email must not contain spaces.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    // ---------- PASSWORD ----------
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    if (empty($password)) {
        $errors["password"] = "Password is required.";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        $errors["password"] = "Password does not meet requirements.";
        $passwordStrength = "Weak";
    } else {
        $passwordStrength = "Strong";
    }

    // ---------- CONFIRM PASSWORD ----------
    if ($password !== $confirmPassword) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    // ---------- AGE ----------
    $age = trim($_POST["age"]);

    if (empty($age)) {
        $errors["age"] = "Age is required.";
    } elseif (!is_numeric($age)) {
        $errors["age"] = "Age must be numeric.";
    } elseif ($age < 18 || $age > 100) {
        $errors["age"] = "Age must be between 18 and 100.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Secure Registration</title>
</head>
<body>

<h2>Registration Form</h2>

<form method="post">

    Full Name:
    <input type="text" name="fullname" value="<?php echo $fullname; ?>">
    <span style="color:red"><?php echo $errors["fullname"] ?? ""; ?></span><br><br>

    Username:
    <input type="text" name="username" value="<?php echo $username; ?>">
    <span style="color:red"><?php echo $errors["username"] ?? ""; ?></span><br><br>

    Email:
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <span style="color:red"><?php echo $errors["email"] ?? ""; ?></span><br><br>

    Password:
    <input type="password" name="password">
    <span style="color:red"><?php echo $errors["password"] ?? ""; ?></span><br>
    <b>Password Strength:</b> <?php echo $passwordStrength; ?><br><br>

    Confirm Password:
    <input type="password" name="confirm_password">
    <span style="color:red"><?php echo $errors["confirm_password"] ?? ""; ?></span><br><br>

    Age:
    <input type="number" name="age" value="<?php echo $age; ?>">
    <span style="color:red"><?php echo $errors["age"] ?? ""; ?></span><br><br>

    <input type="submit" value="Register">

</form>

<?php
// ---------- SUCCESS OUTPUT ----------
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)) {
    echo "<h3>Registration Successful</h3>";
    echo "Full Name: $fullname <br>";
    echo "Username: $username <br>";
    echo "Email: $email <br>";
    echo "Age: $age <br>";
    echo "Password Strength: $passwordStrength";
}
?>

</body>
</html>
