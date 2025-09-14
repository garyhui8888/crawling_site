<?php
$page_title = "Contact Enterprise Data Intelligence Experts - Get Started Today";
$page_description = "Contact our enterprise crawling intelligence experts. Schedule a consultation with Fortune 500 data specialists. 24/7 support, global presence, and enterprise-grade SLA guarantees.";
$body_class = "contact-page";

include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="hero-section contact-hero">
        <div class="container">
            <div class="hero-content">
                <h1>Let's Build Your <span class="gradient-text">Intelligence Advantage</span></h1>
                <p>Ready to transform your business with enterprise-grade data intelligence? Our Fortune 500 specialists are standing by to design your custom solution.</p>

                <div class="contact-options">
                    <div class="contact-option">
                        <div class="option-icon">📞</div>
                        <div class="option-content">
                            <h3>Enterprise Hotline</h3>
                            <p>+1 (555) 123-4567</p>
                            <span>24/7 Priority Support</span>
                        </div>
                    </div>
                    <div class="contact-option">
                        <div class="option-icon">⚡</div>
                        <div class="option-content">
                            <h3>Emergency Response</h3>
                            <p>+1 (555) 987-6543</p>
                            <span>Critical Issues Only</span>
                        </div>
                    </div>
                    <div class="contact-option">
                        <div class="option-icon">📧</div>
                        <div class="option-content">
                            <h3>Enterprise Sales</h3>
                            <p>enterprise@crawlingintel.com</p>
                            <span>Response within 2 hours</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-form-section">
        <div class="container">
            <div class="form-grid">
                <div class="form-content">
                    <h2>Start Your Intelligence Journey</h2>
                    <p>Tell us about your data intelligence needs and we'll craft a custom solution that delivers measurable business impact.</p>

                    <form class="contact-form" id="enterpriseContactForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name *</label>
                                <input type="text" id="firstName" name="firstName" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name *</label>
                                <input type="text" id="lastName" name="lastName" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Business Email *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="company">Company Name *</label>
                                <input type="text" id="company" name="company" required>
                            </div>
                            <div class="form-group">
                                <label for="title">Job Title *</label>
                                <input type="text" id="title" name="title" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="revenue">Annual Revenue</label>
                                <select id="revenue" name="revenue">
                                    <option value="">Select Range</option>
                                    <option value="50M-100M">$50M - $100M</option>
                                    <option value="100M-500M">$100M - $500M</option>
                                    <option value="500M-1B">$500M - $1B</option>
                                    <option value="1B-5B">$1B - $5B</option>
                                    <option value="5B+">$5B+</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="industry">Primary Industry *</label>
                                <select id="industry" name="industry" required>
                                    <option value="">Select Industry</option>
                                    <option value="fashion">Fashion & Apparel</option>
                                    <option value="electronics">Electronics & Technology</option>
                                    <option value="beauty">Beauty & Cosmetics</option>
                                    <option value="automotive">Automotive</option>
                                    <option value="retail">Retail & E-commerce</option>
                                    <option value="pharma">Pharmaceuticals</option>
                                    <option value="financial">Financial Services</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="service">Service Interest *</label>
                            <select id="service" name="service" required>
                                <option value="">Select Service Tier</option>
                                <option value="strategic">Strategic Intelligence ($25K-50K/month)</option>
                                <option value="operational">Operational Excellence ($50K-100K/month)</option>
                                <option value="innovation">Innovation Partnership ($100K+/month)</option>
                                <option value="custom">Custom Enterprise Solution</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="platforms">Platforms to Monitor</label>
                            <textarea id="platforms" name="platforms" rows="3" placeholder="List key platforms, competitors, or markets you need intelligence on..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="challenges">Current Challenges *</label>
                            <textarea id="challenges" name="challenges" rows="4" placeholder="Describe your current data intelligence challenges, goals, and success metrics..." required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="timeline">Implementation Timeline</label>
                            <select id="timeline" name="timeline">
                                <option value="">Select Timeline</option>
                                <option value="immediate">Immediate (Within 30 days)</option>
                                <option value="quarter">This Quarter</option>
                                <option value="6months">Within 6 months</option>
                                <option value="planning">Planning Phase</option>
                            </select>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                Request Enterprise Consultation
                                <span class="btn-icon">→</span>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="form-sidebar">
                    <div class="consultation-info">
                        <h3>What to Expect</h3>
                        <div class="info-item">
                            <div class="info-icon">🎯</div>
                            <div class="info-text">
                                <h4>Strategic Assessment</h4>
                                <p>Deep dive into your specific data intelligence needs and competitive landscape analysis.</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">📊</div>
                            <div class="info-text">
                                <h4>Custom Solution Design</h4>
                                <p>Tailored architecture proposal with ROI projections and implementation timeline.</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon">🚀</div>
                            <div class="info-text">
                                <h4>Proof of Concept</h4>
                                <p>Live demonstration with your actual data to validate solution effectiveness.</p>
                            </div>
                        </div>
                    </div>

                    <div class="trust-indicators">
                        <h3>Trusted By</h3>
                        <div class="trust-stats">
                            <div class="trust-stat">
                                <div class="stat-number">200+</div>
                                <div class="stat-label">Fortune 500 Clients</div>
                            </div>
                            <div class="trust-stat">
                                <div class="stat-number">99.9%</div>
                                <div class="stat-label">Uptime SLA</div>
                            </div>
                            <div class="trust-stat">
                                <div class="stat-number">SOC 2</div>
                                <div class="stat-label">Type II Compliant</div>
                            </div>
                        </div>

                        <div class="certifications">
                            <div class="cert-badge">ISO 27001</div>
                            <div class="cert-badge">GDPR Compliant</div>
                            <div class="cert-badge">CCPA Ready</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Office Locations -->
    <section class="offices-section">
        <div class="container">
            <h2>Global Presence, Local Expertise</h2>
            <div class="offices-grid">
                <div class="office-card">
                    <div class="office-header">
                        <div class="office-flag">🇺🇸</div>
                        <div class="office-info">
                            <h3>San Francisco, USA</h3>
                            <div class="office-type">Global Headquarters</div>
                        </div>
                    </div>
                    <div class="office-details">
                        <div class="detail-item">
                            <span class="detail-icon">📍</span>
                            <span>One Market Plaza, Suite 3600<br>San Francisco, CA 94105</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">📞</span>
                            <span>+1 (415) 555-0123</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">🕐</span>
                            <span>Mon-Fri: 6:00 AM - 8:00 PM PST</span>
                        </div>
                    </div>
                </div>

                <div class="office-card">
                    <div class="office-header">
                        <div class="office-flag">🇸🇬</div>
                        <div class="office-info">
                            <h3>Singapore</h3>
                            <div class="office-type">Asia-Pacific Hub</div>
                        </div>
                    </div>
                    <div class="office-details">
                        <div class="detail-item">
                            <span class="detail-icon">📍</span>
                            <span>Marina Bay Financial Centre Tower 2<br>Singapore 018981</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">📞</span>
                            <span>+65 6555 0123</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">🕐</span>
                            <span>Mon-Fri: 8:00 AM - 7:00 PM SGT</span>
                        </div>
                    </div>
                </div>

                <div class="office-card">
                    <div class="office-header">
                        <div class="office-flag">🇬🇧</div>
                        <div class="office-info">
                            <h3>London, UK</h3>
                            <div class="office-type">European Operations</div>
                        </div>
                    </div>
                    <div class="office-details">
                        <div class="detail-item">
                            <span class="detail-icon">📍</span>
                            <span>25 Canada Square, Canary Wharf<br>London E14 5LQ, UK</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">📞</span>
                            <span>+44 20 7555 0123</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">🕐</span>
                            <span>Mon-Fri: 8:00 AM - 6:00 PM GMT</span>
                        </div>
                    </div>
                </div>

                <div class="office-card">
                    <div class="office-header">
                        <div class="office-flag">🇨🇳</div>
                        <div class="office-info">
                            <h3>Shanghai, China</h3>
                            <div class="office-type">China Intelligence Center</div>
                        </div>
                    </div>
                    <div class="office-details">
                        <div class="detail-item">
                            <span class="detail-icon">📍</span>
                            <span>Shanghai World Financial Center<br>Shanghai 200120, China</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">📞</span>
                            <span>+86 21 5555 0123</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-icon">🕐</span>
                            <span>Mon-Fri: 9:00 AM - 6:00 PM CST</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Support Tiers -->
    <section class="support-section">
        <div class="container">
            <h2>Enterprise Support Tiers</h2>
            <div class="support-tiers">
                <div class="tier-card">
                    <div class="tier-header">
                        <h3>Strategic Intelligence</h3>
                        <div class="tier-price">$25K-50K/mo</div>
                    </div>
                    <div class="tier-features">
                        <div class="feature">✓ Dedicated Account Manager</div>
                        <div class="feature">✓ Business Hours Support</div>
                        <div class="feature">✓ Monthly Strategy Reviews</div>
                        <div class="feature">✓ Standard SLA Response</div>
                    </div>
                </div>

                <div class="tier-card featured">
                    <div class="tier-header">
                        <h3>Operational Excellence</h3>
                        <div class="tier-price">$50K-100K/mo</div>
                    </div>
                    <div class="tier-features">
                        <div class="feature">✓ 24/7 Priority Support</div>
                        <div class="feature">✓ Technical Success Manager</div>
                        <div class="feature">✓ Weekly Performance Reviews</div>
                        <div class="feature">✓ 2-hour Response SLA</div>
                        <div class="feature">✓ Custom Integration Support</div>
                    </div>
                </div>

                <div class="tier-card">
                    <div class="tier-header">
                        <h3>Innovation Partnership</h3>
                        <div class="tier-price">$100K+/mo</div>
                    </div>
                    <div class="tier-features">
                        <div class="feature">✓ White-Glove Concierge</div>
                        <div class="feature">✓ Instant Response SLA</div>
                        <div class="feature">✓ Dedicated Infrastructure</div>
                        <div class="feature">✓ Custom Feature Development</div>
                        <div class="feature">✓ Executive Strategic Reviews</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Contact page styling is now in main CSS -->

<script>
document.getElementById('enterpriseContactForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Collect form data
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);

    // Simple validation
    const requiredFields = ['firstName', 'lastName', 'email', 'phone', 'company', 'title', 'industry', 'service', 'challenges'];
    let isValid = true;

    requiredFields.forEach(field => {
        const element = document.getElementById(field);
        if (!data[field] || data[field].trim() === '') {
            element.style.borderColor = '#ef4444';
            isValid = false;
        } else {
            element.style.borderColor = '#e2e8f0';
        }
    });

    if (!isValid) {
        alert('Please fill in all required fields.');
        return;
    }

    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(data.email)) {
        document.getElementById('email').style.borderColor = '#ef4444';
        alert('Please enter a valid email address.');
        return;
    }

    // Success simulation
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    submitBtn.innerHTML = 'Sending...';
    submitBtn.disabled = true;

    setTimeout(() => {
        alert('Thank you for your interest! Our enterprise team will contact you within 2 hours during business days.');
        this.reset();
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 2000);
});
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>