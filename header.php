<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="header sticky-top">
    <nav class="navbar navbar-expand-md navbar-light">
        <a class="navbar-brand" href="index.php">
            <img src="img/logo.png" alt="PG Life Logo" />
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#my-navbar"
            aria-controls="my-navbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="my-navbar">
            <ul class="navbar-nav align-items-md-center">

                <?php if (empty($_SESSION["user_id"])): ?>

                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="#"
                            data-toggle="modal"
                            data-target="#signup-modal"
                        >
                            <i class="fas fa-user"></i>
                            Signup
                        </a>
                    </li>

                    <li class="nav-item nav-vl"></li>

                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="#"
                            data-toggle="modal"
                            data-target="#login-modal"
                        >
                            <i class="fas fa-sign-in-alt"></i>
                            Login
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item nav-name">
                        Hi,
                        <?= htmlspecialchars(
                            $_SESSION["full_name"] ?? "User",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-user"></i>
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item nav-vl"></li>

                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </nav>
</div>

<div id="loading"></div>