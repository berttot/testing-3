<?php

session_start();

require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $enteredCode = $_POST['code']; // This is from the form in our HTML, pass it in a new variable
    $email = $_SESSION['email']; // We store the email from the forgot password page in a session

    if (!isset($_SESSION['email'])) {
        $_SESSION['error'] = "No Email session found; Please try again.";
        header('Location: forgot_password.php');
        exit();
    }

    // Fetch the code from the database
    $stmt = $pdo_crud->prepare("SELECT reset_code FROM users WHERE email = ?");
    $stmt->execute([$email]); // Call the user with the same email and has the code
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if ($enteredCode === $user['reset_code']) {
            // Store the session in new variables to be passed on our reset page
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_code_verified'] = true;
            $_SESSION['success'] = "Code has been verified!";
            
            header('Location: new-password.php');
            exit();
        } else {
            $_SESSION['error'] = "Invalid code. Please try again.";
        }
    } else {
        $_SESSION['error'] = "No user found with that email.";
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
            
            <form action="enter_code.php">
                <input type="number" placeholder="Enter the Code" name="code">
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>
</body>
</html>