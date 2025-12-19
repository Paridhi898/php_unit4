<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Composer autoload

$email = "";
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ---------- VALIDATION ----------
    $email = trim($_POST["email"]);

    if (empty($email)) {
        $error = "Email is required.";
    } elseif (strpos($email, " ") !== false) {
        $error = "Email must not contain spaces.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    }

    // ---------- SEND EMAIL ----------
    if (empty($error)) {

        $mail = new PHPMailer(true);

        try {
            // SMTP settings (Mailtrap)
            $mail->isSMTP();
            $mail->Host       = 'smtp.mailtrap.io';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'MAILTRAP_USERNAME'; // replace
            $mail->Password   = 'MAILTRAP_PASSWORD'; // replace
            $mail->Port       = 2525;

            // Email details
            $mail->setFrom('newsletter@example.com', 'Newsletter');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Newsletter Subscription Confirmation';
            $mail->Body    = "
                <h3>Subscription Successful!</h3>
                <p>Thank you for subscribing to our newsletter.</p>
            ";

            $mail->send();
            $success = "Confirmation email sent successfully to $email.";
            $email = ""; // clear field on success

        } catch (Exception $e) {
            $error = "Mailer Error: " . $mail->ErrorInfo;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Newsletter Subscription</title>
</head>
<body>

<h2>Subscribe to our Newsletter</h2>

<form method="post">
    Email:
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <br><br>
    <input type="submit" value="Subscribe">
</form>

<br>

<?php
// ---------- OUTPUT ----------
if (!empty($error)) {
    echo "<span style='color:red;'><b>Error:</b> $error</span>";
}

if (!empty($success)) {
    echo "<span style='color:green;'><b>$success</b></span>";
}
?>

</body>
</html>
