<?php
$page_title = "Next-Generation Data Intelligence Platform - Crawling.Solutions";
$page_description = "Transform your enterprise with AI-powered data intelligence. Process 1B+ data points daily, achieve 99.99% uptime, and unlock Fortune 500-grade insights that drive 450% ROI.";
$page_keywords = "enterprise data intelligence, AI-powered crawling, web scraping, ecommerce analytics, Fortune 500, China platforms, real-time data";
$body_class = "homepage";

include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';

// Hero data
$hero_type = 'homepage';
$hero_title = 'Next-Generation Data Intelligence Platform';
$hero_subtitle = 'Unlock enterprise-grade insights with our AI-powered data intelligence platform. Process 1B+ data points daily across global marketplaces and achieve Fortune 500-grade results with 99.99% uptime and military-grade security.';
$hero_background = 'homepage';
$hero_stats = [
    ['value' => '1B+', 'label' => 'Data Points Daily'],
    ['value' => '195+', 'label' => 'Countries Covered'],
    ['value' => '<50ms', 'label' => 'API Response Time'],
    ['value' => '99.99%', 'label' => 'Uptime SLA']
];
$hero_buttons = [
    [
        'text' => 'Start Free Trial',
        'url' => '/contact',
        'class' => 'btn btn-primary btn-lg',
        'icon' => '→',
        'aria_label' => 'Start your free trial of our data intelligence platform'
    ],
    [
        'text' => 'Explore Platform',
        'url' => '/services',
        'class' => 'btn btn-outline btn-lg',
        'icon' => '▶',
        'aria_label' => 'Explore our platform features and capabilities'
    ]
];

include $_SERVER['DOCUMENT_ROOT'] . '/includes/components/hero-section.php';

// Trust section data
$section_id = 'trust';
$section_class = 'trust-section';
$section_background = 'pattern-light';
$section_padding = 'default';
$section_centered = true;

$section_content = '
    <p style="color: var(--text-secondary); font-size: 1rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2rem;">
        Trusted by Fortune 500 Companies Worldwide
    </p>
    <div class="trust-logos">
        <div class="trust-logo">NIKE</div>
        <div class="trust-logo">SAMSUNG</div>
        <div class="trust-logo">UNILEVER</div>
        <div class="trust-logo">MICROSOFT</div>
        <div class="trust-logo">ALIBABA</div>
        <div class="trust-logo">WALMART</div>
    </div>
    <style>
    .trust-logos {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 3rem;
        margin: 3rem 0;
        flex-wrap: wrap;
    }
    .trust-logo {
        font-size: 1.3rem;
        font-weight: 700;
        color: #4a5568;
        padding: 1.5rem 2.5rem;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .trust-logo:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        border-color: #667eea;
    }
    </style>
';

include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

    <!-- Features Showcase -->
    <section class="features-showcase" id="features">
        <div class="container">
            <h2 class="section-title">Advanced Intelligence Capabilities</h2>
            <p class="section-subtitle">
                Enterprise-grade features that deliver competitive advantage
            </p>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🧠</div>
                    <h3>AI-Powered Analytics</h3>
                    <p>Advanced machine learning algorithms automatically identify trends, anomalies, and opportunities across millions of data points in real-time.</p>
                    <div class="feature-metrics">
                        <span class="metric">98.7% Accuracy</span>
                        <span class="metric">Real-time</span>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🌍</div>
                    <h3>Global Marketplace Coverage</h3>
                    <p>Comprehensive data extraction from 500+ marketplaces worldwide including Amazon, eBay, Alibaba, Tmall, JD, Shopify, and regional platforms.</p>
                    <div class="feature-metrics">
                        <span class="metric">500+ Platforms</span>
                        <span class="metric">195 Countries</span>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3>Ultra-Fast Processing</h3>
                    <p>Distributed infrastructure processes 1B+ data points daily with sub-50ms API response times and 99.99% uptime guarantee.</p>
                    <div class="feature-metrics">
                        <span class="metric">&lt;50ms Response</span>
                        <span class="metric">99.99% Uptime</span>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Enterprise Security</h3>
                    <p>Military-grade encryption, SOC2 Type II, ISO 27001 certified with complete GDPR/CCPA compliance and zero-trust architecture.</p>
                    <div class="feature-metrics">
                        <span class="metric">SOC2 Type II</span>
                        <span class="metric">ISO 27001</span>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3>Smart Targeting</h3>
                    <p>Precision targeting with advanced filters, geographic segmentation, and behavioral pattern recognition for maximum relevance.</p>
                    <div class="feature-metrics">
                        <span class="metric">500+ Filters</span>
                        <span class="metric">ML-Powered</span>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Real-Time Insights</h3>
                    <p>Live dashboards, custom alerts, and automated reporting with executive-level summaries delivered instantly to your team.</p>
                    <div class="feature-metrics">
                        <span class="metric">Live Updates</span>
                        <span class="metric">Custom Alerts</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <h2 class="section-title">Why Fortune 500 Leaders Choose Us</h2>
            <p class="section-subtitle">
                Proven results that drive measurable business impact
            </p>

            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">📈</div>
                    <h3>450% Average ROI</h3>
                    <p>Our clients achieve an average 450% ROI within 120 days through optimized pricing, inventory management, and market intelligence.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">🚀</div>
                    <h3>Lightning Performance</h3>
                    <p>Process billions of data points with sub-50ms response times using our distributed cloud infrastructure and advanced caching.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">🌐</div>
                    <h3>Global Scale</h3>
                    <p>Coverage across 195 countries and 500+ platforms including specialized expertise in Chinese marketplaces like Tmall, Taobao, and JD.</p>
                </div>

                <div class="service-card">
                    <div class="service-icon">🛡️</div>
                    <h3>Enterprise Security</h3>
                    <p>Bank-level security with SOC2 Type II, ISO 27001 certification, complete GDPR/CCPA compliance, and zero-trust architecture.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Case Studies Section -->
    <section class="case-studies" id="case-studies">
        <div class="container">
            <h2 class="section-title">Transformative Results Across Industries</h2>
            <p class="section-subtitle">
                Real success stories from Fortune 500 implementations
            </p>

            <div class="case-grid">
                <div class="case-card">
                    <h3 class="case-title">Global Fashion Giant - AI-Powered Market Intelligence</h3>
                    <div class="case-result">450% ROI, $127M additional revenue, 35% margin improvement</div>
                    <p class="testimonial">"The AI insights alone transformed our China strategy. We now predict Tmall trends 2 weeks before they happen, giving us a massive competitive advantage. The platform processes 50M+ SKUs daily with 99.8% accuracy."</p>
                    <div class="testimonial-author">— Sarah Chen, Chief Data Officer, Fortune 50 Retailer</div>
                </div>

                <div class="case-card">
                    <h3 class="case-title">Electronics Conglomerate - Supply Chain Optimization</h3>
                    <div class="case-result">67% faster sourcing, $43M cost savings, 28% inventory reduction</div>
                    <p class="testimonial">"Incredible depth of B2B marketplace data. We discovered 15,000+ suppliers we didn't know existed. Real-time inventory tracking is more accurate than our suppliers' own systems. Game-changing for procurement."</p>
                    <div class="testimonial-author">— Michael Zhang, VP Global Procurement, Fortune 100 Tech</div>
                </div>

                <div class="case-card">
                    <h3 class="case-title">Luxury Beauty Empire - Brand Protection Excellence</h3>
                    <div class="case-result">94% reduction in counterfeits, $78M brand value protected</div>
                    <p class="testimonial">"Before this platform, we were fighting counterfeiters in the dark. Now we detect violations in real-time across 200+ platforms. Their Taobao monitoring identified 25,000+ unauthorized sellers we never knew existed."</p>
                    <div class="testimonial-author">— Lisa Rodriguez, Brand Protection Director, Fortune 200 Beauty</div>
                </div>
            </div>
        </div>
    </section>

    <!-- China Expertise Section -->
    <section class="china-section" id="china">
        <div class="container">
            <h2 class="section-title">China Ecommerce Platform Mastery</h2>
            <p style="font-size: 1.2rem; margin-bottom: 3rem; max-width: 900px; margin-left: auto; margin-right: auto;">
                Unrivaled expertise in Chinese ecommerce platforms. Advanced AI-powered data extraction
                from Tmall, Taobao, JD.com, Pinduoduo, Xiaohongshu, and 50+ regional platforms with 99.8% accuracy.
            </p>

            <div class="hero-stats">
                <div class="stat-card">
                    <div class="stat-value">1.2B</div>
                    <div class="stat-label">Tmall Global Reach</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">950M</div>
                    <div class="stat-label">Taobao Active Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">880M</div>
                    <div class="stat-label">JD.com User Base</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">99.8%</div>
                    <div class="stat-label">Data Accuracy</div>
                </div>
            </div>

            <div class="cta-buttons">
                <a href="/china-expertise" class="btn btn-primary btn-lg">China Strategy Consultation</a>
                <a href="/china-expertise" class="btn btn-outline btn-lg">Platform Coverage Details</a>
            </div>
        </div>
    </section>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>