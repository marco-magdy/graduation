<?php
require_once '../vendor/autoload.php';
$auth = new \app\Authenticate();
$auth->Signin();
$auth->redirectifauthenticated();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- normalize first, then bootstrap, then our own styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/index.css">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <link rel='stylesheet'
        href='https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap'>
    <title>Sign In</title>
</head>

<body class="signup-page">
    <?php require_once ($_SERVER['DOCUMENT_ROOT'] . '/IA_Project/pages/layout/navbar.php'); ?>


    <form method="post" class="signup-form">
        <div class="Login-Card">
            <div class="screen-1">

                <div class="auth-header">
                    <div class="auth-logo">J</div>
                    <h2 class="auth-title">Welcome back</h2>
                    <p class="auth-subtitle">Sign in to continue writing in your journal</p>
                </div>

                <div class="email">
                    <label for="emailID">Email</label>
                    <div class="sec-2">
                        <ion-icon name="mail-outline"></ion-icon>
                        <input autocomplete="off" id="emailID" type="email" required name="email" placeholder="ahmed@gmail.com" />
                    </div>
                </div>

                <div class="password">
                    <label for="passwordID">Password</label>
                    <div class="sec-2">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                        <input class="pas" id="passwordID" required type="password" name="password" placeholder="Enter your password" />
                    </div>
                </div>

                <button type="submit" name="signInBtn" class="login">Sign In</button>
                <div class="footer">
                    <p class="auth-switch">Don't have an account?
                        <a href="SignUp.php">Sign Up</a>
                    </p>
                    <span>Forgot Password?</span>
                </div>

            </div>
        </div>
    </form>

    <!-- bootstrap js: makes the navbar menu button work on mobile -->
    <script src="../assets/js/bootstrap.min.js"></script>
</body>

</html>