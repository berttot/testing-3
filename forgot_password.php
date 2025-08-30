<?php

session_start();

require 'includes/db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user =$stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $reset_code = rand(100000, 999999);

        $update = $pdo->prepare("UPDATE users SET reset_code = ? WHERE email = ?");
        $update->execute([$reset_code, $email]);

        $_SESSION['email'] = $email;

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true; // Corrected
            $mail->Username = 'cahanapelbert470@gmail.com'; // Your Gmail address
            $mail->Password = 'zzeh xfze tavi xrvw'; // App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('cahanapelbert470@gmail.com', 'Elbert');
            $mail->addAddress($email, 'This is your client');

            $mail->isHTML(true);
            $mail->Subject = "Password reset Code";

            $mail->Body = "
                <p> Hello, this is your password reset code: {$reset_code}</p>
            ";

            $mail->AltBody = "Hello, Use the code below to reset your password: \n\n {$reset_code}\n\n";
            $mail->send();

            $_SESSION['email_sent'] = true;
            $_SESSION['success'] = "A verification code has been sent to your email";
            header('Location: enter_code.php');
            exit();
        } catch (Exception $e) {
            $_SESSION['error'] = "Message could not be sent. Mailer Error: " . $mail->ErrorInfo;
            header('Location: forgot_password.php');
            exit();
        }
    } else {

        $_SESSION['error'] = "No user found with that email";
        header('Location: forgot_password.php');
        exit();
        
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h3 style="color: white;">Forgot password</h3>
            <img src="images/png-transparent-hacker-anonymous-anonymous-hacker-man-hacking-security-computer-dark-identity-spy-thumbnail.png" alt="This is the logo">

            <?php
                if (isset($_SESSION['success'])) {
                    echo '<div class="alert alert-success text-center">'. $_SESSION['success'] .'</div>';
                    unset($_SESSION['success']);
                }
                if (isset($_SESSION['error'])) {
                    echo '<div class="alert alert-danger text-center">'. $_SESSION['error'] .'</div>';
                    unset($_SESSION['error']);
                }
            ?>

            <form action="forgot_password.php" method="POST">
                <input type="email" class="form-control" placeholder="Enter your Email" name="email" required>
                <button type="submit">Send Code</button>
            </form>
        </div>
    </div>

</body>
</html>