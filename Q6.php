<?php
$username = "";
$errors = [];
$success = false;
$fileInfo = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    /* ---------- USER NAME VALIDATION ---------- */
    $username = trim($_POST["username"]);
    $username = htmlspecialchars($username);

    if (empty($username)) {
        $errors[] = "Name is required.";
    } elseif (strlen($username) < 3) {
        $errors[] = "Name must be at least 3 characters.";
    }

    /* ---------- FILE VALIDATION ---------- */
    if (!isset($_FILES["profile_pic"]) || $_FILES["profile_pic"]["error"] == 4) {
        $errors[] = "Profile picture is required.";
    } else {

        $file = $_FILES["profile_pic"];
        $fileName = $file["name"];
        $fileSize = $file["size"];
        $fileType = $file["type"];
        $fileTmp = $file["tmp_name"];
        $fileError = $file["error"];

        // Check upload error
        if ($fileError !== 0) {
            $errors[] = "File upload error occurred.";
        }

        // File size check (2MB)
        if ($fileSize > 2 * 1024 * 1024) {
            $errors[] = "File size exceeds 2MB limit.";
        }

        // Allowed file types
        $allowedTypes = ["image/jpeg", "image/jpg", "image/png", "image/gif"];
        if (!in_array($fileType, $allowedTypes)) {
            $errors[] = "Invalid file type. Only JPG, PNG, GIF allowed.";
        }
    }

    /* ---------- PROCESS UPLOAD ---------- */
    if (empty($errors)) {

        $uploadDir = "uploads/";

        // Create uploads folder if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir);
        }

        $destination = $uploadDir . basename($fileName);
        move_uploaded_file($fileTmp, $destination);

        $fileInfo = [
            "name" => $fileName,
            "size" => round($fileSize / 1024 / 1024, 2) . " MB",
            "type" => $fileType,
            "path" => $destination
        ];

        $success = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile Picture Upload</title>
</head>
<body>

<h2>Upload Profile Picture</h2>

<form method="post" enctype="multipart/form-data">

    User Name:
    <input type="text" name="username" value="<?php echo $username; ?>">
    <br><br>

    Profile Picture:
    <input type="file" name="profile_pic">
    <br><br>

    <input type="submit" value="Upload">

</form>

<hr>

<?php
/* ---------- ERROR OUTPUT ---------- */
if (!empty($errors)) {
    echo "<h3>Upload Errors:</h3>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
}

/* ---------- SUCCESS OUTPUT ---------- */
if ($success) {
    echo "<h3>Profile Picture Uploaded Successfully!</h3>";
    echo "<b>User Name:</b> $username <br><br>";

    echo "<b>File Information:</b><br>";
    echo "File Name: {$fileInfo['name']} <br>";
    echo "File Size: {$fileInfo['size']} <br>";
    echo "File Type: {$fileInfo['type']} <br>";
    echo "Saved Location: {$fileInfo['path']} <br><br>";

    echo "<img src='{$fileInfo['path']}' width='200'>";
}
?>

</body>
</html>
