<?php
$page_title = "Enterprise Data Intelligence Webinars - Expert Presentations & Insights";
$page_description = "On-demand webinar library featuring enterprise data intelligence experts, industry leaders, and Fortune 500 case studies. Access exclusive presentations and strategic insights.";
$body_class = "resources-webinars-page";

include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="hero-section webinars-hero">
        <div class="container">
            <div class="hero-content">
                <nav class="breadcrumb">
                    <a href="/resources">Resources</a> / <span>Webinars</span>
                </nav>
                <h1>Expert Intelligence <span class="gradient-text">Webinars</span></h1>
                <p>Access our comprehensive library of on-demand webinars featuring enterprise data intelligence experts, industry leaders, and Fortune 500 success stories.</p>

                <div class="webinar-stats">
                    <div class="stat-item">
                        <div class="stat-number">67</div>
                        <div class="stat-label">Expert Presentations</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">150K+</div>
                        <div class="stat-label">Total Views</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">45min</div>
                        <div class="stat-label">Avg Duration</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Webinar -->
    <section class="featured-webinar-section">
        <div class="container">
            <h2>Featured Webinar</h2>
            <div class="featured-webinar">
                <div class="webinar-video">
                    <div class="video-placeholder">
                        <div class="play-button">▶</div>
                        <div class="video-duration">52:30</div>
                        <div class="video-overlay">
                            <h3>AI-Powered Market Intelligence: Transforming Enterprise Decision Making</h3>
                            <p>Dr. Sarah Kim, CTO • December 2024</p>
                        </div>
                    </div>
                </div>
                <div class="webinar-details">
                    <div class="webinar-category">Strategic Intelligence</div>
                    <h3>AI-Powered Market Intelligence: Transforming Enterprise Decision Making</h3>
                    <div class="webinar-meta">
                        <div class="presenter">
                            <div class="presenter-avatar">SK</div>
                            <div class="presenter-info">
                                <div class="presenter-name">Dr. Sarah Kim</div>
                                <div class="presenter-title">Chief Technology Officer</div>
                            </div>
                        </div>
                        <div class="webinar-stats-mini">
                            <span>📅 December 15, 2024</span>
                            <span>⏱️ 52 minutes</span>
                            <span>👁️ 8,500 views</span>
                        </div>
                    </div>
                    <p>Discover how Fortune 500 companies are leveraging artificial intelligence to revolutionize their market intelligence operations. Learn about the latest AI techniques, implementation strategies, and real-world case studies that demonstrate measurable ROI.</p>
                    <div class="webinar-highlights">
                        <h4>What You'll Learn:</h4>
                        <ul>
                            <li>Advanced AI techniques for market intelligence</li>
                            <li>Implementation frameworks for enterprise deployment</li>
                            <li>ROI measurement and success metrics</li>
                            <li>Real Fortune 500 case studies and results</li>
                        </ul>
                    </div>
                    <div class="webinar-actions">
                        <button class="btn btn-primary watch-btn">Watch Now</button>
                        <button class="btn btn-outline download-btn">Download Slides</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Webinar Categories -->
    <section class="categories-section">
        <div class="container">
            <h2>Browse by Category</h2>
            <div class="category-tabs">
                <button class="tab-btn active" data-category="all">All Webinars</button>
                <button class="tab-btn" data-category="strategy">Strategic Intelligence</button>
                <button class="tab-btn" data-category="technical">Technical Implementation</button>
                <button class="tab-btn" data-category="industry">Industry Insights</button>
                <button class="tab-btn" data-category="case-studies">Case Studies</button>
                <button class="tab-btn" data-category="trends">Market Trends</button>
            </div>
        </div>
    </section>

    <!-- Webinars Grid -->
    <section class="webinars-section">
        <div class="container">
            <div class="webinars-grid" id="webinars-grid">
                <div class="webinar-card" data-category="technical">
                    <div class="webinar-thumbnail">
                        <div class="thumbnail-placeholder">
                            <div class="play-icon">▶</div>
                            <div class="duration">38:45</div>
                        </div>
                    </div>
                    <div class="webinar-info">
                        <div class="webinar-category">Technical Implementation</div>
                        <h4>Building Scalable Data Intelligence Infrastructure</h4>
                        <div class="presenter-mini">
                            <span class="presenter-name">Michael Rodriguez, VP Engineering</span>
                            <span class="webinar-date">November 2024</span>
                        </div>
                        <p>Technical deep-dive into architecting enterprise-grade data intelligence systems that scale to billions of data points.</p>
                        <div class="webinar-metrics">
                            <span>6,200 views</span>
                            <span>94% rating</span>
                        </div>
                    </div>
                </div>

                <div class="webinar-card" data-category="industry">
                    <div class="webinar-thumbnail">
                        <div class="thumbnail-placeholder">
                            <div class="play-icon">▶</div>
                            <div class="duration">45:20</div>
                        </div>
                    </div>
                    <div class="webinar-info">
                        <div class="webinar-category">Industry Insights</div>
                        <h4>Fashion Industry Digital Transformation: Data-Driven Strategies</h4>
                        <div class="presenter-mini">
                            <span class="presenter-name">Amanda Foster, Fashion Intelligence Lead</span>
                            <span class="webinar-date">October 2024</span>
                        </div>
                        <p>How leading fashion brands are using data intelligence to predict trends, optimize inventory, and maximize profits.</p>
                        <div class="webinar-metrics">
                            <span>4,800 views</span>
                            <span>91% rating</span>
                        </div>
                    </div>
                </div>

                <div class="webinar-card" data-category="case-studies">
                    <div class="webinar-thumbnail">
                        <div class="thumbnail-placeholder">
                            <div class="play-icon">▶</div>
                            <div class="duration">42:15</div>
                        </div>
                    </div>
                    <div class="webinar-info">
                        <div class="webinar-category">Case Studies</div>
                        <h4>Fortune 500 Success Story: 340% ROI in 18 Months</h4>
                        <div class="presenter-mini">
                            <span class="presenter-name">Jennifer Park, VP Client Success</span>
                            <span class="webinar-date">September 2024</span>
                        </div>
                        <p>Detailed analysis of how a global retailer achieved exceptional ROI through strategic data intelligence implementation.</p>
                        <div class="webinar-metrics">
                            <span>7,900 views</span>
                            <span>96% rating</span>
                        </div>
                    </div>
                </div>

                <div class="webinar-card" data-category="strategy">
                    <div class="webinar-thumbnail">
                        <div class="thumbnail-placeholder">
                            <div class="play-icon">▶</div>
                            <div class="duration">41:30</div>
                        </div>
                    </div>
                    <div class="webinar-info">
                        <div class="webinar-category">Strategic Intelligence</div>
                        <h4>Competitive Intelligence in the Digital Age</h4>
                        <div class="presenter-mini">
                            <span class="presenter-name">David Chen, Strategy Director</span>
                            <span class="webinar-date">August 2024</span>
                        </div>
                        <p>Advanced competitive intelligence strategies for staying ahead in rapidly evolving digital markets.</p>
                        <div class="webinar-metrics">
                            <span>5,400 views</span>
                            <span>89% rating</span>
                        </div>
                    </div>
                </div>

                <div class="webinar-card" data-category="trends">
                    <div class="webinar-thumbnail">
                        <div class="thumbnail-placeholder">
                            <div class="play-icon">▶</div>
                            <div class="duration">36:45</div>
                        </div>
                    </div>
                    <div class="webinar-info">
                        <div class="webinar-category">Market Trends</div>
                        <h4>2024 E-commerce Intelligence Trends Report</h4>
                        <div class="presenter-mini">
                            <span class="presenter-name">Lisa Wong, Market Research Lead</span>
                            <span class="webinar-date">July 2024</span>
                        </div>
                        <p>Comprehensive analysis of emerging trends in e-commerce intelligence and their impact on enterprise strategy.</p>
                        <div class="webinar-metrics">
                            <span>3,600 views</span>
                            <span>92% rating</span>
                        </div>
                    </div>
                </div>

                <div class="webinar-card" data-category="industry">
                    <div class="webinar-thumbnail">
                        <div class="thumbnail-placeholder">
                            <div class="play-icon">▶</div>
                            <div class="duration">48:20</div>
                        </div>
                    </div>
                    <div class="webinar-info">
                        <div class="webinar-category">Industry Insights</div>
                        <h4>Healthcare Data Intelligence: Compliance and Innovation</h4>
                        <div class="presenter-mini">
                            <span class="presenter-name">Dr. Robert Martinez, Healthcare Lead</span>
                            <span class="webinar-date">June 2024</span>
                        </div>
                        <p>Navigating healthcare data intelligence while maintaining HIPAA compliance and driving innovation.</p>
                        <div class="webinar-metrics">
                            <span>2,900 views</span>
                            <span>88% rating</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="load-more-section">
                <button class="btn btn-outline load-more-btn">Load More Webinars</button>
                <div class="results-count">Showing 6 of 67 webinars</div>
            </div>
        </div>
    </section>

    <!-- Upcoming Webinars -->
    <section class="upcoming-section">
        <div class="container">
            <h2>Upcoming Live Webinars</h2>
            <div class="upcoming-grid">
                <div class="upcoming-webinar">
                    <div class="upcoming-date">
                        <div class="month">JAN</div>
                        <div class="day">24</div>
                        <div class="year">2025</div>
                    </div>
                    <div class="upcoming-details">
                        <h4>Next-Generation AI for Market Intelligence</h4>
                        <div class="upcoming-meta">
                            <span class="presenter">Dr. Sarah Kim, CTO</span>
                            <span class="time">2:00 PM EST</span>
                            <span class="duration">60 minutes</span>
                        </div>
                        <p>Explore cutting-edge AI technologies reshaping enterprise market intelligence and competitive analysis.</p>
                    </div>
                    <div class="upcoming-actions">
                        <button class="btn btn-primary">Register Free</button>
                        <button class="btn btn-outline">Add to Calendar</button>
                    </div>
                </div>

                <div class="upcoming-webinar">
                    <div class="upcoming-date">
                        <div class="month">FEB</div>
                        <div class="day">14</div>
                        <div class="year">2025</div>
                    </div>
                    <div class="upcoming-details">
                        <h4>Automotive Industry Intelligence Deep Dive</h4>
                        <div class="upcoming-meta">
                            <span class="presenter">Michael Johnson, Auto Industry Lead</span>
                            <span class="time">1:00 PM EST</span>
                            <span class="duration">45 minutes</span>
                        </div>
                        <p>Specialized strategies for automotive companies including EV market intelligence and pricing optimization.</p>
                    </div>
                    <div class="upcoming-actions">
                        <button class="btn btn-primary">Register Free</button>
                        <button class="btn btn-outline">Add to Calendar</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container">
            <div class="newsletter-content">
                <h2>Never Miss an Expert Session</h2>
                <p>Get notified about upcoming webinars and gain early access to exclusive content from industry leaders.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="your.email@company.com" required>
                    <button type="submit" class="btn btn-primary">Subscribe to Webinars</button>
                </form>
            </div>
        </div>
    </section>
</main>

<style>
.webinars-hero {
    background: linear-gradient(135deg, #7c3aed 0%, #a855f7 50%, #c084fc 100%);
    padding: 6rem 0;
    position: relative;
    overflow: hidden;
}

.webinars-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="webinar" patternUnits="userSpaceOnUse" width="40" height="40"><circle cx="20" cy="20" r="2" fill="%23ffffff08"/><polygon points="15,15 25,20 15,25" fill="%23ffffff06"/></pattern></defs><rect width="100" height="100" fill="url(%23webinar)"/></svg>');
}

.webinar-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
    max-width: 500px;
}

.featured-webinar-section {
    padding: 8rem 0;
    background: #f8fafc;
}

.featured-webinar {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 4rem;
    align-items: center;
    margin-top: 3rem;
}

.webinar-video {
    position: relative;
}

.video-placeholder {
    background: linear-gradient(135deg, #1f2937, #374151);
    border-radius: 20px;
    aspect-ratio: 16/9;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.play-button {
    color: white;
    font-size: 4rem;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.play-button:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.1);
}

.video-duration {
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.9rem;
    font-weight: 600;
}

.video-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    color: white;
    padding: 3rem 2rem 2rem;
    border-radius: 0 0 20px 20px;
}

.video-overlay h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.webinar-category {
    background: linear-gradient(135deg, #7c3aed, #a855f7);
    color: white;
    padding: 0.3rem 1rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 1rem;
}

.webinar-details h3 {
    color: #2c3e50;
    font-size: 2rem;
    font-weight: 800;
    line-height: 1.3;
    margin-bottom: 1.5rem;
}

.webinar-meta {
    display: flex;
    gap: 2rem;
    margin-bottom: 2rem;
    align-items: center;
}

.presenter {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.presenter-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #7c3aed, #a855f7);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 800;
    font-size: 1.2rem;
}

.presenter-name {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 0.2rem;
}

.presenter-title {
    color: #64748b;
    font-size: 0.9rem;
}

.webinar-stats-mini {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    font-size: 0.9rem;
    color: #64748b;
}

.webinar-highlights h4 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 1rem;
}

.webinar-highlights ul {
    list-style: none;
    margin-bottom: 2rem;
}

.webinar-highlights ul li {
    padding: 0.5rem 0;
    color: #64748b;
    position: relative;
    padding-left: 1.5rem;
}

.webinar-highlights ul li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #7c3aed;
    font-weight: bold;
}

.webinar-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.categories-section {
    padding: 4rem 0;
    border-bottom: 1px solid #e2e8f0;
}

.category-tabs {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
    flex-wrap: wrap;
    justify-content: center;
}

.tab-btn {
    padding: 0.8rem 2rem;
    border: 2px solid #e2e8f0;
    background: white;
    border-radius: 25px;
    color: #64748b;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tab-btn:hover,
.tab-btn.active {
    border-color: #7c3aed;
    background: #7c3aed;
    color: white;
}

.webinars-section {
    padding: 6rem 0;
}

.webinars-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 2rem;
    margin-bottom: 4rem;
}

.webinar-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: all 0.3s ease;
}

.webinar-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.webinar-thumbnail {
    position: relative;
    height: 200px;
}

.thumbnail-placeholder {
    height: 100%;
    background: linear-gradient(135deg, #374151, #4b5563);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.play-icon {
    color: white;
    font-size: 3rem;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.duration {
    position: absolute;
    bottom: 1rem;
    right: 1rem;
    background: rgba(0, 0, 0, 0.8);
    color: white;
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.webinar-info {
    padding: 2rem;
}

.webinar-info h4 {
    color: #2c3e50;
    font-size: 1.3rem;
    font-weight: 700;
    line-height: 1.4;
    margin-bottom: 1rem;
}

.presenter-mini {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1rem;
    font-size: 0.9rem;
    color: #64748b;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.presenter-name {
    font-weight: 600;
}

.webinar-info p {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 1rem;
}

.webinar-metrics {
    display: flex;
    gap: 1rem;
    font-size: 0.9rem;
    color: #7c3aed;
    font-weight: 600;
}

.upcoming-section {
    padding: 6rem 0;
    background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);
}

.upcoming-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.upcoming-webinar {
    background: white;
    padding: 2.5rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(124, 58, 237, 0.1);
    display: flex;
    gap: 2rem;
    align-items: center;
}

.upcoming-date {
    background: linear-gradient(135deg, #7c3aed, #a855f7);
    color: white;
    padding: 1.5rem;
    border-radius: 15px;
    text-align: center;
    min-width: 80px;
}

.upcoming-date .month {
    font-size: 0.8rem;
    font-weight: 600;
    margin-bottom: 0.2rem;
}

.upcoming-date .day {
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 0.2rem;
}

.upcoming-date .year {
    font-size: 0.8rem;
    opacity: 0.8;
}

.upcoming-details {
    flex: 1;
}

.upcoming-details h4 {
    color: #2c3e50;
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.upcoming-meta {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    font-size: 0.9rem;
    color: #64748b;
    flex-wrap: wrap;
}

.upcoming-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.load-more-section {
    text-align: center;
    padding-top: 2rem;
    border-top: 1px solid #e2e8f0;
}

.results-count {
    margin-top: 1rem;
    color: #64748b;
    font-size: 0.9rem;
}

.newsletter-section {
    padding: 6rem 0;
    background: linear-gradient(135deg, #2c3e50, #34495e);
    color: white;
    text-align: center;
}

.newsletter-content h2 {
    font-size: 2.2rem;
    font-weight: 800;
    margin-bottom: 1rem;
}

.newsletter-content p {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 2rem;
}

.newsletter-form {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.newsletter-form input {
    padding: 1rem;
    border: 2px solid rgba(255,255,255,0.2);
    border-radius: 10px;
    background: rgba(255,255,255,0.1);
    color: white;
    font-size: 1rem;
    min-width: 300px;
}

.newsletter-form input::placeholder {
    color: rgba(255,255,255,0.7);
}

@media (max-width: 1024px) {
    .featured-webinar {
        grid-template-columns: 1fr;
        gap: 2rem;
    }

    .upcoming-webinar {
        flex-direction: column;
        text-align: center;
    }
}

@media (max-width: 768px) {
    .webinars-grid {
        grid-template-columns: 1fr;
    }

    .webinar-meta {
        flex-direction: column;
        align-items: flex-start;
    }

    .upcoming-grid {
        grid-template-columns: 1fr;
    }

    .newsletter-form {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<script>
// Category filtering
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Update active tab
        document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
        this.classList.add('active');

        // Filter webinars
        const category = this.getAttribute('data-category');
        const cards = document.querySelectorAll('.webinar-card');

        cards.forEach(card => {
            if (category === 'all' || card.getAttribute('data-category') === category) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });

        updateResultsCount();
    });
});

function updateResultsCount() {
    const visibleCards = document.querySelectorAll('.webinar-card[style="display: block"], .webinar-card:not([style*="none"])');
    const totalCards = 67;
    document.querySelector('.results-count').textContent = `Showing ${visibleCards.length} of ${totalCards} webinars`;
}

// Watch webinar functionality
document.querySelectorAll('.watch-btn, .play-button, .play-icon').forEach(btn => {
    btn.addEventListener('click', function() {
        alert('Webinar player would open here. This demo shows the interface structure.');
    });
});

// Registration functionality
document.querySelectorAll('.upcoming-actions .btn-primary').forEach(btn => {
    btn.addEventListener('click', function() {
        alert('Registration form would open here. Free registration for enterprise users.');
    });
});

// Newsletter signup
document.querySelector('.newsletter-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const email = this.querySelector('input[type="email"]').value;
    const button = this.querySelector('button');
    const originalText = button.textContent;

    button.textContent = 'Subscribing...';
    button.disabled = true;

    setTimeout(() => {
        alert('Thank you for subscribing! You\'ll receive notifications about upcoming webinars.');
        this.reset();
        button.textContent = originalText;
        button.disabled = false;
    }, 2000);
});

// Load more functionality
document.querySelector('.load-more-btn').addEventListener('click', function() {
    const button = this;
    const originalText = button.textContent;

    button.textContent = 'Loading...';
    button.disabled = true;

    setTimeout(() => {
        alert('More webinars loaded! Browse our complete library of expert presentations.');
        button.textContent = originalText;
        button.disabled = false;
    }, 1500);
});

// Initialize
updateResultsCount();
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>