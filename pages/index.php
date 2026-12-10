<?php 
require_once '../vendor/autoload.php'; 
$db = new \app\DB();
$db->check();
$auth = new \app\Authenticate();        
$auth->redirectifnotauthenticated();
$auth->logout();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- normalize first, then bootstrap, then our own styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/index.css?v=<?php echo time(); ?>">
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <link rel='stylesheet'
        href='https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap'>
    <title>Home Page</title>
</head>

<body>
<?php require_once($_SERVER['DOCUMENT_ROOT'] . '/IA_Project/pages/layout/navbar.php'); ?>
<section class="home-section">
    <div class="welcome-card">
        <h3>Welcome, <?php echo $_SESSION['username'] ?> !</h3>
        <p class="welcome-text">We are glad to see you. This is your personal journaling space.</p>
    </div>
</section>

<!-- bootstrap js: makes the navbar menu button work on mobile -->
<script src="../assets/js/bootstrap.min.js"></script>
</body>

</html>