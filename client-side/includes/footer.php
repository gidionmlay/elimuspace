    <footer class="footer" id="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="<?php echo $path_to_root; ?>../index.php" class="logo">
                        <img src="<?php echo $path_to_root; ?>assets/img/logo/logo.png" alt="Elimu Space">
                    </a>
                    <p>Empowering the next generation of African leaders through accessible, high-quality digital
                        education.</p>
                    <div class="footer-social">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="<?php echo $path_to_root; ?>../index.php#hero">Home</a></li>
                        <li><a href="<?php echo $path_to_root; ?>pages/courses.php">Courses</a></li>
                        <li><a href="<?php echo $path_to_root; ?>pages/career.php">Career Pathways</a></li>
                        <li><a href="<?php echo $path_to_root; ?>../index.php#about">About Us</a></li>
                        <li><a href="<?php echo $path_to_root; ?>../index.php#contact">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Instructor Login</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 Elimu Space. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <!-- Scripts -->
    <!-- Three.js (Required for interactive background) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
    <!-- Vanta (Optional, uncomment to enable) -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/vanta/0.5.24/vanta.net.min.js"></script> -->

    <script src="<?php echo $path_to_root; ?>assets/js/main.js"></script>
    <?php if (isset($extra_scripts)) echo $extra_scripts; ?>
    </body>

    </html>