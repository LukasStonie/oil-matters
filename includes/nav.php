<?php
// Set the current page (You would likely set this dynamically depending on the page being viewed)
$page = basename($_SERVER['PHP_SELF'], ".php"); // Example: 'start' or 'shop' based on the current page
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a href="/" class="navbar-brand">
            <img src="/static/images/logo/logo_big_black.png" alt="oil matters" width="75">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-auto me-auto">
                <!-- Home Link -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page == 'index') ? 'active' : ''; ?>" aria-current="page" href="/">Home</a>
                </li>
                <!-- Shop Link -->
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page == 'about') ? 'active' : ''; ?>" href="/about">Über uns</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
