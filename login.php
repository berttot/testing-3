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
        <div class="card"> <!-- Card-style layout for the login form -->
            
            <!--Logo Image-->
            <img src="images/png-transparent-hacker-anonymous-anonymous-hacker-man-hacking-security-computer-dark-identity-spy-thumbnail.png" alt="This is the logo">

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger" role="alert">
                        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                    <?php endif; ?>
            
            <!-- Login Form -->
            <form action="login_validate.php" method="POST"> <!-- Redirects to dashboard on form submission -->
                <!-- Input field for Username -->
                <input required class="form-control" type="text" placeholder="Username" name="username">
                
                <!-- Input field for Password -->
                <input required class="form-control" type="password" placeholder="Password" name="password">
                
                <!-- Login button -->
                <button type="submit" style="margin-bottom: 0px;">Log in</button>
            </form>
             
            <!-- Link to Sign-up Page -->
            <p>Don't have an account? <a href="signup.php">Sign up</a></p>
            
            <!-- Link to Forgot Password Page -->
            <p style="margin-top: 0px;">Forgot Password? <a href="forgot_password.php">Click here</a></p>
        </div>
    </div>
    
</body>
</html>