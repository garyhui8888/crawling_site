    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-brand">
                        <div class="logo">
                            <span>🕸️ Crawling.Solutions</span>
                        </div>
                        <p>Advanced enterprise crawling services for Fortune 500 ecommerce companies. Delivering data intelligence that drives strategic decisions and measurable ROI.</p>
                        <div class="social-links">
                            <a href="https://linkedin.com/company/crawling-solutions" target="_blank">LinkedIn</a>
                            <a href="https://twitter.com/crawlingsol" target="_blank">Twitter</a>
                            <a href="/blog" target="_blank">Blog</a>
                        </div>
                    </div>
                </div>

                <div class="footer-section">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="/services/strategic-intelligence">Strategic Intelligence</a></li>
                        <li><a href="/services/operational-excellence">Operational Excellence</a></li>
                        <li><a href="/services/innovation-partnership">Innovation Partnership</a></li>
                        <li><a href="/china-expertise">China Expertise</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Solutions</h3>
                    <ul>
                        <li><a href="/case-studies">Case Studies</a></li>
                        <li><a href="/industries">Industry Solutions</a></li>
                        <li><a href="/pricing">Pricing Plans</a></li>
                        <li><a href="/roi-calculator">ROI Calculator</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Resources</h3>
                    <ul>
                        <li><a href="/resources/whitepapers">Whitepapers</a></li>
                        <li><a href="/resources/api-docs">API Documentation</a></li>
                        <li><a href="/blog">Blog & Insights</a></li>
                        <li><a href="/resources/case-studies">Success Stories</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="/about">About Us</a></li>
                        <li><a href="/careers">Careers</a></li>
                        <li><a href="/security">Security</a></li>
                        <li><a href="/compliance">Compliance</a></li>
                        <li><a href="/contact">Contact</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-certifications">
                    <span class="cert">🛡️ SOC2 Type II</span>
                    <span class="cert">🏆 ISO 27001</span>
                    <span class="cert">✅ GDPR Compliant</span>
                    <span class="cert">✅ CCPA Compliant</span>
                </div>

                <div class="footer-legal">
                    <p>&copy; 2025 Crawling.Solutions. All rights reserved. |
                    <a href="/privacy">Privacy Policy</a> |
                    <a href="/terms">Terms of Service</a> |
                    <a href="/cookies">Cookie Policy</a></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile Navigation Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.querySelector('.mobile-menu-toggle');
            const mobileMenu = document.querySelector('.navbar-nav');

            if (mobileToggle && mobileMenu) {
                mobileToggle.addEventListener('click', function() {
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';
                    this.setAttribute('aria-expanded', !isExpanded);
                    mobileMenu.classList.toggle('active');
                });

                // Close mobile menu when clicking on a link
                const navLinks = mobileMenu.querySelectorAll('.nav-link');
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        mobileMenu.classList.remove('active');
                        mobileToggle.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            // Header scroll effect
            const header = document.getElementById('header');
            if (header) {
                window.addEventListener('scroll', function() {
                    const scrolled = window.pageYOffset;
                    if (scrolled > 50) {
                        header.classList.add('scrolled');
                    } else {
                        header.classList.remove('scrolled');
                    }
                });
            }

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>

    <script src="/assets/js/main.js"></script>

    <?php if (isset($additional_js)): ?>
        <?= $additional_js ?>
    <?php endif; ?>

    <script>
        // Initialize particles.js if on homepage
        if (document.getElementById('particles-js')) {
            tsParticles.load("particles-js", {
                particles: {
                    number: { value: 80, density: { enable: true, value_area: 800 } },
                    color: { value: ["#667eea", "#764ba2", "#4facfe"] },
                    shape: { type: "circle" },
                    opacity: { value: 0.3, random: true },
                    size: { value: 3, random: true },
                    move: {
                        enable: true,
                        speed: 1,
                        direction: "none",
                        random: false,
                        straight: false,
                        out_mode: "out",
                        bounce: false
                    },
                    line_linked: {
                        enable: true,
                        distance: 150,
                        color: "#667eea",
                        opacity: 0.1,
                        width: 1
                    }
                },
                interactivity: {
                    detect_on: "canvas",
                    events: {
                        onhover: { enable: true, mode: "repulse" },
                        onclick: { enable: true, mode: "push" },
                        resize: true
                    },
                    modes: {
                        repulse: { distance: 100, duration: 0.4 },
                        push: { particles_nb: 4 }
                    }
                },
                retina_detect: true
            });
        }

        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // Loading animation
        window.addEventListener('load', function() {
            document.getElementById('loadingOverlay').style.opacity = '0';
            setTimeout(() => {
                document.getElementById('loadingOverlay').style.display = 'none';
            }, 500);
        });

        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            const scrolled = window.pageYOffset;

            if (scrolled > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }

            // Update scroll indicator
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled_percent = (winScroll / height) * 100;
            document.getElementById('scrollIndicator').style.width = scrolled_percent + '%';
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        console.log('🕸️ CrawlPro Enterprise - Loaded');
    </script>
</body>
</html>