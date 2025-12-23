    <header class="header" id="header">
        <div class="container">
            <a href="<?php echo $path_to_root; ?>../index.php" class="logo">
                <img src="<?php echo $path_to_root; ?>assets/img/logo/logo.png" alt="Elimu Space">
            </a>

            <nav class="nav">
                <a href="<?php echo $path_to_root; ?>../index.php" class="nav-link <?php echo ($current_page == 'home') ? 'active' : ''; ?>">Home</a>
                <a href="<?php echo $path_to_root; ?>pages/courses.php" class="nav-link <?php echo ($current_page == 'courses') ? 'active' : ''; ?>">Courses</a>
                <a href="<?php echo $path_to_root; ?>pages/career.php" class="nav-link <?php echo ($current_page == 'career') ? 'active' : ''; ?>">Career Pathways</a>


                <?php if (isset($_SESSION['auth_logged_in'])): ?>
                    <a href="<?php echo $path_to_root; ?>pages/dashboard.php" class="btn btn-outline-primary me-2">Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo $path_to_root; ?>auth/login.php" class="btn btn-primary">Sign in</a>
                <?php endif; ?>
            </nav>

            <div class="mobile-toggle">
                <i class="bi bi-list" id="mobile-menu-btn"></i>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div class="mobile-menu" id="mobile-menu">
            <div class="close-btn" id="close-menu-btn">
                <i class="bi bi-x-lg"></i>
            </div>
            <a href="<?php echo $path_to_root; ?>../index.php#hero" class="nav-link mobile-link">Home</a>
            <a href="<?php echo $path_to_root; ?>pages/courses.php" class="nav-link mobile-link">Courses</a>
            <a href="<?php echo $path_to_root; ?>pages/career.php" class="nav-link mobile-link">Career Pathways</a>
            <a href="<?php echo $path_to_root; ?>../index.php#about" class="nav-link mobile-link">About</a>
            <a href="<?php echo $path_to_root; ?>../index.php#contact" class="nav-link mobile-link">Contact</a>
            <a href="<?php echo $path_to_root; ?>auth/login.php" class="btn btn-primary mobile-link">Sign in</a>
        </div>
    </header>