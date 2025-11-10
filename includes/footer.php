<?php
// Set the current page dynamically (You would likely set this dynamically depending on the page being viewed)
$page = basename($_SERVER['PHP_SELF'], ".php"); // Get the current page (e.g., 'index', 'shop', etc.)
?>

<div class="container-fluid bg-off-white border-dashed-gradient">
    <div class="container">
        <footer class="row row-cols-5 py-5 bottom">
            <div class="col-12 col-lg-3">
                <img src="/static/images/logo/logo_big_black.png" alt="oil matters" width="50%" style="max-width: 200px;">
                <p class="text-muted">© 2025</p>
            </div>

            <div class="col-12 col-lg-3 d-flex align-items-start justify-content-center">
                <!-- You can add any content here, e.g., social links, additional information, etc. -->
            </div>

            <div class="col-12 col-lg-3">
                <h5>Inhalt</h5>
                <ul class="nav flex-column">
                    <!-- Dynamic Active Class -->
                    <li class="nav-item mb-2">
                        <a href="/" class="nav-link p-0 text-muted <?php echo ($page == 'index') ? 'active' : ''; ?>">Start</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="/about" class="nav-link p-0 text-muted <?php echo ($page == 'about') ? 'active' : ''; ?>">Über uns</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="/impressum" class="nav-link p-0 text-muted <?php echo ($page == 'impressum') ? 'active' : ''; ?>">Impressum</a>
                    </li>
                </ul>
            </div>

            <div class="col-12 col-lg-3 mt-3 mt-lg-0">
                <h5>Besuch uns!</h5>
                <ul class="nav flex-row">
                    <li class="nav-item mb-2">
                        <a href="https://www.instagram.com/oil_matters_at" target="_blank" class="nav-link p-0 text-muted">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </li>
		    <li class="nav-item mb-2 ms-2">
                        <a href="https://www.facebook.com/profile.php?id=61570007337632" target="_blank" class="nav-link p-0 text-muted">
                            <i class="bi bi-facebook"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </footer>
    </div>
</div>
