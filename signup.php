<?php

session_start();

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
                <?php if(isset($_SESSION['error'])): ?>
                    <div class = "alert alert-danger" role = "alert">
                        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                    <?php endif; ?>
                    <form action="signup_validate.php" method = "POST">
                        <input class="form-control" type="text" placeholder="First Name" name="firstname" required>
                        <input class="form-control" type="text" placeholder="Last Name" name="lastname" required>
                        <input class="form-control" type="text" placeholder="Username" name="username" required>
                        <input class="form-control" type="email" placeholder="Email" name="email" required>
                        <input class="form-control" type="password" placeholder="Password" name="password" required>
                        <input class="form-control" type="password" placeholder="Confirm Password" name="confirm_password" required>
                        <button class="btn btn-primary" type="submit">Sign up</button>
                    </form>
                    <p>Already have an Account<a href="login.php">Log in</a></p>
        </div>
    </div>
</body>
</html>