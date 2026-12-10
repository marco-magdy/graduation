
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="index.php"><span style="color:salmon;">J</span>ournaling</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <?php if ( (new \App\Authenticate())->isAuthenticated() ): ?>
                <li class="nav-item">
                    <a style="color: red" class="nav-link" href="index.php?logout=1">Logout</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="SignIn.php">Sign In</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="SignUp.php">Sign Up</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
