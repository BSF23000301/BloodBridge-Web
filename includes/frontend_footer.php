<footer class="footer-bg" style="padding: 70px 0 30px;">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-4">
                    <h3 class="text-danger fw-bold"><i class="fas fa-link me-2" aria-hidden="true"></i>BloodBridge</h3>
                    <p class="footer-text mt-3" style="max-width: 350px;">Building a faster, digital Pakistan. No more running from hospital to hospital. Let technology find your donor instantly.</p>
                    <div class="d-flex gap-4 mt-4">
                        <a href="#" class="footer-link fs-4" aria-label="Facebook"><i class="fab fa-facebook" aria-hidden="true"></i></a>
                        <a href="#" class="footer-link fs-4" aria-label="Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                        <a href="#" class="footer-link fs-4" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-4">Company</h5>
                    <ul class="list-unstyled lh-lg">
                        <li><a href="about.php" class="footer-link">About Us</a></li>
                        <li><a href="contact.php" class="footer-link">Contact Us</a></li>
                        <li><a href="#" class="footer-link">Our Partners</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4">Resources</h5>
                    <ul class="list-unstyled lh-lg">
                        <li><a href="search_results.php" class="footer-link">Find a Donor</a></li>
                        <li><a href="signup.php" class="footer-link">Register Hospital</a></li>
                        <li><a href="#" class="footer-link">Eligibility FAQs</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="text-white mb-4">Contact</h5>
                    <ul class="list-unstyled footer-text lh-lg">
                        <li><i class="fas fa-map-marker-alt me-2 text-danger" aria-hidden="true"></i> <?php echo htmlspecialchars($sys_location); ?></li>
                        <li><i class="fas fa-envelope me-2 text-danger" aria-hidden="true"></i> <?php echo htmlspecialchars($sys_email); ?></li>
                        <li><i class="fas fa-phone me-2 text-danger" aria-hidden="true"></i> <?php echo htmlspecialchars($sys_phone); ?></li>
                    </ul>
                </div>
            </div>
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center border-top pt-4 footer-text small" style="border-color: rgba(255,255,255,0.1) !important;">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> BloodBridge System | Developed by Sidra Jutt</p>
                <div class="d-flex gap-4 mt-3 mt-md-0">
                    <a href="#" class="footer-link mb-0">Privacy Policy</a>
                    <a href="#" class="footer-link mb-0">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>