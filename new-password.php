<?php

session_start();

require 'includes/db.php';

if (!isset($_SESSION['email']) || !isset($_SESSION['reset_code_verified']) || !$_SESSION['reset_code_verified']) {
    header('Location: enter_code.php');
    exit();
}

// This is where we will reset our password 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Passed the value of our form below into new variables
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword === $confirmPassword) {
        // If the password is the same then let's hash the password
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

        // Let's update the user's new password
        $stmt = $pdo_crud->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, $_SESSION['reset_email']]);
 
        // Let's unset the variables and clear
        unset($_SESSION['reset_email']);
        unset($_SESSION['reset_code_verified']);

        // Redirect to login page after
        $_SESSION['success'] = "Your password has been reset successfully.";
        header('Location: login.php');
        exit();

    } else {
        $_SESSION['error'] = "Passwords do not match. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Password</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <img src="images/png-transparent-hacker-anonymous-anonymous-hacker-man-hacking-security-computer-dark-identity-spy-thumbnail.png" alt="This is the logo">
            
            <?php
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success text-center">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-danger text-center">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            ?>
            
            <form action="login.html">
                <input type="password" placeholder="Change Password" name="password">
                <input type="password" placeholder="Confirm Password" name="password">
                <button type="submit">Log in</button>
            </form>
        </div>
    </div>
</body>
</html>