
<nav class="navbar navbar-expand-lg navbar-dark bg-dark site-navbar">
    <div class="container">
        <a class="navbar-brand" href="index.php"><span class="brand-accent">J</span>ournaling</a>
        <!-- data-bs-* attributes are the Bootstrap 5 version (needed so the mobile menu opens) -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if ( (new \App\Authenticate())->isAuthenticated() ): ?>
                    <li class="nav-item">
                        <a class="nav-link nav-logout-link" href="index.php?logout=1">Logout</a>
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
    </div>
</nav>
