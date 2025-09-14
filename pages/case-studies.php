<?php
$page_title = "Enterprise Case Studies - Proven Results Across Industries";
$page_description = "Real results from Fortune 500 companies using our advanced crawling services. See how we delivered $200M+ in value across ecommerce intelligence projects.";
$page_keywords = "case studies, success stories, ROI, enterprise clients, Fortune 500 results";
$body_class = "case-studies-page";

include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="page-hero">
        <div class="container">
            <div class="hero-content">
                <h1>Case Studies & Success Stories</h1>
                <p class="hero-subtitle">
                    Real results from Fortune 500 companies who've transformed their businesses with our enterprise crawling platform.
                    Over $200M in value delivered across 150+ implementations.
                </p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-value">$200M+</div>
                        <div class="stat-label">Total Value Delivered</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">340%</div>
                        <div class="stat-label">Average ROI</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">98%</div>
                        <div class="stat-label">Client Satisfaction</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">150+</div>
                        <div class="stat-label">Projects Completed</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Industry Filter -->
    <section class="case-filters">
        <div class="container">
            <div class="filter-tabs">
                <button class="filter-tab active" data-industry="all">All Industries</button>
                <button class="filter-tab" data-industry="fashion">Fashion & Retail</button>
                <button class="filter-tab" data-industry="electronics">Electronics & Tech</button>
                <button class="filter-tab" data-industry="beauty">Beauty & Personal Care</button>
                <button class="filter-tab" data-industry="automotive">Automotive</button>
                <button class="filter-tab" data-industry="healthcare">Healthcare</button>
            </div>
        </div>
    </section>

    <!-- Featured Case Studies -->
    <section class="featured-cases">
        <div class="container">
            <h2 class="section-title">Featured Success Stories</h2>
            <div class="cases-grid">

                <!-- Case Study 1: Fashion -->
                <div class="case-study-card featured" data-industry="fashion">
                    <div class="case-header">
                        <div class="case-badges">
                            <span class="badge badge-industry">Fashion & Retail</span>
                            <span class="badge badge-client">Fortune 100</span>
                            <span class="badge badge-featured">Featured</span>
                        </div>
                        <div class="case-logo">👗</div>
                    </div>

                    <div class="case-content">
                        <h3>Global Fashion Conglomerate - Multi-Platform Intelligence</h3>

                        <div class="case-overview">
                            <div class="case-client">
                                <strong>Client:</strong> Fortune 100 Fashion Retailer (8 brands, 45 countries)
                            </div>
                            <div class="case-duration">
                                <strong>Duration:</strong> 18 months ongoing
                            </div>
                        </div>

                        <div class="case-section">
                            <h4>🎯 Challenge</h4>
                            <p>Monitor 150,000+ competitor products across Amazon, Zalando, ASOS, and Chinese platforms (Tmall, Taobao).
                            Track seasonal trends, pricing strategies, and inventory levels across multiple brands and regions.</p>
                        </div>

                        <div class="case-section">
                            <h4>⚙️ Solution</h4>
                            <p>Real-time price intelligence with region-specific crawling infrastructure:</p>
                            <ul>
                                <li>Custom proxy networks in 12 countries</li>
                                <li>AI-powered size chart standardization across platforms</li>
                                <li>Seasonal trend analysis with 99.2% accuracy</li>
                                <li>Real-time competitor reaction monitoring</li>
                            </ul>
                        </div>

                        <div class="case-section">
                            <h4>📈 Results</h4>
                            <div class="results-metrics">
                                <div class="metric-highlight">
                                    <span class="metric-value">23%</span>
                                    <span class="metric-label">Margin Improvement</span>
                                </div>
                                <div class="metric-highlight">
                                    <span class="metric-value">$67M</span>
                                    <span class="metric-label">Additional Revenue</span>
                                </div>
                                <div class="metric-highlight">
                                    <span class="metric-value">45%</span>
                                    <span class="metric-label">Faster Trend ID</span>
                                </div>
                                <div class="metric-highlight">
                                    <span class="metric-value">89%</span>
                                    <span class="metric-label">Stockout Reduction</span>
                                </div>
                            </div>
                        </div>

                        <div class="case-testimonial">
                            <div class="testimonial-quote">
                                "The China market intelligence alone saved us $12M in inventory missteps. Their Tmall and Taobao crawling capabilities are unmatched - we get real-time data from 50,000+ sellers daily."
                            </div>
                            <div class="testimonial-author">
                                <strong>Sarah Chen</strong><br>
                                Chief Data Officer
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Case Study 2: Electronics -->
                <div class="case-study-card" data-industry="electronics">
                    <div class="case-header">
                        <div class="case-badges">
                            <span class="badge badge-industry">Electronics</span>
                            <span class="badge badge-client">B2B Distributor</span>
                        </div>
                        <div class="case-logo">⚡</div>
                    </div>

                    <div class="case-content">
                        <h3>Electronics Marketplace - Chinese Platform Mastery</h3>

                        <div class="case-overview">
                            <div class="case-client">
                                <strong>Client:</strong> B2B Electronics Distributor ($2.8B annual revenue)
                            </div>
                        </div>

                        <div class="case-section">
                            <h4>🎯 Challenge</h4>
                            <p>Track component availability across JD.com, 1688.com, and specialized Chinese B2B platforms</p>
                        </div>

                        <div class="case-section">
                            <h4>⚙️ Solution</h4>
                            <p>Deep crawling of Chinese platforms with language processing and supplier verification</p>
                        </div>

                        <div class="case-section">
                            <h4>📈 Results</h4>
                            <div class="results-metrics">
                                <div class="metric-highlight">
                                    <span class="metric-value">34%</span>
                                    <span class="metric-label">Sourcing Time Reduction</span>
                                </div>
                                <div class="metric-highlight">
                                    <span class="metric-value">$18M</span>
                                    <span class="metric-label">Cost Savings</span>
                                </div>
                            </div>
                        </div>

                        <div class="case-testimonial">
                            <div class="testimonial-quote">
                                "Their understanding of Chinese B2B platforms is extraordinary. We now have visibility into suppliers we never knew existed."
                            </div>
                            <div class="testimonial-author">
                                <strong>Michael Zhang</strong><br>
                                VP Global Procurement
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Case Study 3: Beauty -->
                <div class="case-study-card" data-industry="beauty">
                    <div class="case-header">
                        <div class="case-badges">
                            <span class="badge badge-industry">Beauty & Personal Care</span>
                            <span class="badge badge-client">Premium Brand</span>
                        </div>
                        <div class="case-logo">💄</div>
                    </div>

                    <div class="case-content">
                        <h3>Luxury Beauty Brand - Brand Protection at Scale</h3>

                        <div class="case-overview">
                            <div class="case-client">
                                <strong>Client:</strong> Premium Skincare Brand (28 countries)
                            </div>
                        </div>

                        <div class="case-section">
                            <h4>🎯 Challenge</h4>
                            <p>Monitor unauthorized resellers across Tmall, Taobao, Amazon, and 200+ beauty platforms globally</p>
                        </div>

                        <div class="case-section">
                            <h4>⚙️ Solution</h4>
                            <p>Comprehensive brand protection system with automated enforcement</p>
                        </div>

                        <div class="case-section">
                            <h4>📈 Results</h4>
                            <div class="results-metrics">
                                <div class="metric-highlight">
                                    <span class="metric-value">91%</span>
                                    <span class="metric-label">MAP Violation Reduction</span>
                                </div>
                                <div class="metric-highlight">
                                    <span class="metric-value">$28M</span>
                                    <span class="metric-label">Brand Value Protected</span>
                                </div>
                            </div>
                        </div>

                        <div class="case-testimonial">
                            <div class="testimonial-quote">
                                "Before this system, we were fighting counterfeiters blindfolded. Now we catch violations within minutes."
                            </div>
                            <div class="testimonial-author">
                                <strong>Lisa Rodriguez</strong><br>
                                Brand Protection Director
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Case Studies -->
                <div class="case-study-card" data-industry="automotive">
                    <div class="case-header">
                        <div class="case-badges">
                            <span class="badge badge-industry">Automotive</span>
                            <span class="badge badge-client">Fortune 500</span>
                        </div>
                        <div class="case-logo">🚗</div>
                    </div>

                    <div class="case-content">
                        <h3>Automotive Parts Distributor - Supply Chain Optimization</h3>

                        <div class="case-section">
                            <h4>📈 Key Results</h4>
                            <div class="results-metrics">
                                <div class="metric-highlight">
                                    <span class="metric-value">42%</span>
                                    <span class="metric-label">Inventory Efficiency</span>
                                </div>
                                <div class="metric-highlight">
                                    <span class="metric-value">$35M</span>
                                    <span class="metric-label">Cost Reduction</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="case-study-card" data-industry="healthcare">
                    <div class="case-header">
                        <div class="case-badges">
                            <span class="badge badge-industry">Healthcare</span>
                            <span class="badge badge-client">Global Pharma</span>
                        </div>
                        <div class="case-logo">🏥</div>
                    </div>

                    <div class="case-content">
                        <h3>Pharmaceutical Distributor - Regulatory Compliance</h3>

                        <div class="case-section">
                            <h4>📈 Key Results</h4>
                            <div class="results-metrics">
                                <div class="metric-highlight">
                                    <span class="metric-value">99.9%</span>
                                    <span class="metric-label">Compliance Rate</span>
                                </div>
                                <div class="metric-highlight">
                                    <span class="metric-value">$23M</span>
                                    <span class="metric-label">Sourcing Savings</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Executive Testimonials -->
    <section class="executive-testimonials">
        <div class="container">
            <h2 class="section-title">What Executives Say</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="quote-mark">"</div>
                        <p>Data intelligence isn't a nice-to-have anymore - it's our competitive advantage. This platform processes more market data in one day than our team could analyze in a year.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-name">Maria Gonzalez</div>
                        <div class="author-title">CEO, Global Retail Corporation</div>
                        <div class="author-company">Fortune 500</div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="quote-mark">"</div>
                        <p>We use their intelligence across our entire portfolio. Every deal now includes competitive intelligence from day one. The China capabilities alone added $50M in value.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-name">Alexander Schmidt</div>
                        <div class="author-title">Managing Director</div>
                        <div class="author-company">Strategic Capital Partners</div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="quote-mark">"</div>
                        <p>Their PHP 8.3 API architecture is brilliant. Sub-100ms response times at our scale seemed impossible. Now we're processing 50M data points daily with zero downtime.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-name">Priya Patel</div>
                        <div class="author-title">CTO, TechCommerce Inc.</div>
                        <div class="author-company">Technology</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Join These Success Stories?</h2>
                <p>Schedule a consultation to see how we can deliver similar results for your organization.</p>
                <div class="cta-buttons">
                    <a href="/contact" class="btn btn-primary btn-lg">Schedule Consultation</a>
                    <a href="/services" class="btn btn-outline btn-lg">Explore Services</a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.main-content {
    padding-top: 80px;
}

.page-hero {
    background: linear-gradient(135deg, #1a1f2e 0%, #2d1b69 100%);
    color: white;
    padding: 6rem 0;
    text-align: center;
}

.hero-content h1 {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
}

.hero-subtitle {
    font-size: 1.25rem;
    opacity: 0.9;
    max-width: 800px;
    margin: 0 auto 3rem;
    line-height: 1.6;
}

.hero-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 2rem;
    max-width: 800px;
    margin: 0 auto;
}

.stat-item {
    text-align: center;
}

.stat-value {
    font-size: 2.5rem;
    font-weight: 800;
    color: #4facfe;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.8;
}

.case-filters {
    background: #f8fafc;
    padding: 2rem 0;
    border-bottom: 1px solid #e2e8f0;
}

.filter-tabs {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.filter-tab {
    background: white;
    border: 1px solid #e2e8f0;
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
}

.filter-tab:hover,
.filter-tab.active {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

.featured-cases {
    padding: 6rem 0;
    background: white;
}

.cases-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 3rem;
    margin-top: 3rem;
}

.case-study-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.case-study-card:hover {
    transform: translateY(-10px);
}

.case-study-card.featured {
    border: 3px solid #667eea;
}

.case-header {
    padding: 2rem;
    background: #f8fafc;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.case-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.badge {
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.badge-industry {
    background: #e3f2fd;
    color: #1976d2;
}

.badge-client {
    background: #f3e5f5;
    color: #7b1fa2;
}

.badge-featured {
    background: #fff3e0;
    color: #f57c00;
}

.case-logo {
    font-size: 2.5rem;
}

.case-content {
    padding: 2rem;
}

.case-content h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    color: #2c3e50;
    line-height: 1.3;
}

.case-overview {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
}

.case-section {
    margin-bottom: 1.5rem;
}

.case-section h4 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: #2c3e50;
}

.case-section ul {
    margin-left: 1rem;
    color: #7f8c8d;
}

.case-section ul li {
    margin-bottom: 0.5rem;
}

.results-metrics {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 1rem;
    margin: 1rem 0;
}

.metric-highlight {
    text-align: center;
    background: #f8fafc;
    padding: 1rem;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
}

.metric-value {
    display: block;
    font-size: 1.8rem;
    font-weight: 800;
    color: #667eea;
    margin-bottom: 0.25rem;
}

.metric-label {
    font-size: 0.8rem;
    color: #7f8c8d;
    font-weight: 500;
}

.case-testimonial {
    background: #f8fafc;
    padding: 1.5rem;
    border-radius: 10px;
    border-left: 4px solid #667eea;
    margin-top: 1.5rem;
}

.testimonial-quote {
    font-style: italic;
    color: #2c3e50;
    margin-bottom: 1rem;
    line-height: 1.6;
}

.testimonial-author {
    font-size: 0.9rem;
    color: #7f8c8d;
}

.executive-testimonials {
    background: #f8fafc;
    padding: 6rem 0;
}

.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.testimonial-card {
    background: white;
    padding: 2.5rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    position: relative;
}

.quote-mark {
    font-size: 4rem;
    color: #667eea;
    opacity: 0.3;
    position: absolute;
    top: 1rem;
    left: 1.5rem;
    font-family: serif;
}

.testimonial-content p {
    font-style: italic;
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    color: #2c3e50;
    padding-left: 2rem;
}

.author-name {
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 0.25rem;
}

.author-title {
    color: #7f8c8d;
    margin-bottom: 0.25rem;
}

.author-company {
    color: #667eea;
    font-size: 0.9rem;
    font-weight: 600;
}

.cta-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 6rem 0;
    text-align: center;
}

.cta-content h2 {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 1rem;
}

.cta-content p {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 2rem;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .cases-grid {
        grid-template-columns: 1fr;
    }

    .hero-content h1 {
        font-size: 2.5rem;
    }

    .hero-stats {
        grid-template-columns: 1fr 1fr;
    }

    .filter-tabs {
        justify-content: flex-start;
        overflow-x: auto;
        padding: 0 1rem;
    }
}

/* JavaScript for filtering */
</style>

<script>
// Case study filtering
document.addEventListener('DOMContentLoaded', function() {
    const filterTabs = document.querySelectorAll('.filter-tab');
    const caseCards = document.querySelectorAll('.case-study-card');

    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const industry = this.getAttribute('data-industry');

            // Update active tab
            filterTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // Filter case studies
            caseCards.forEach(card => {
                if (industry === 'all' || card.getAttribute('data-industry') === industry) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>