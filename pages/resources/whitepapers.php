<?php
$page_title = "Enterprise Data Intelligence Whitepapers - Research Reports & Strategic Insights";
$page_description = "Comprehensive collection of enterprise data intelligence whitepapers, research reports, and strategic insights for Fortune 500 companies. Download industry-leading analysis and frameworks.";
$body_class = "resources-whitepapers-page";

include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="hero-section whitepapers-hero">
        <div class="container">
            <div class="hero-content">
                <nav class="breadcrumb">
                    <a href="/resources">Resources</a> / <span>Whitepapers</span>
                </nav>
                <h1>Enterprise Intelligence <span class="gradient-text">Whitepapers</span></h1>
                <p>Comprehensive research reports and strategic frameworks from our team of enterprise data intelligence experts. Download in-depth analysis trusted by Fortune 500 decision makers.</p>

                <div class="whitepaper-stats">
                    <div class="stat-item">
                        <div class="stat-number">47</div>
                        <div class="stat-label">Research Reports</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">250K+</div>
                        <div class="stat-label">Downloads</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">85%</div>
                        <div class="stat-label">C-Level Readers</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-controls">
                <div class="filter-group">
                    <label>Filter by Industry:</label>
                    <select id="industryFilter" class="filter-select">
                        <option value="all">All Industries</option>
                        <option value="fashion">Fashion & Apparel</option>
                        <option value="electronics">Electronics & Tech</option>
                        <option value="beauty">Beauty & Cosmetics</option>
                        <option value="automotive">Automotive</option>
                        <option value="pharma">Pharmaceuticals</option>
                        <option value="general">Cross-Industry</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Filter by Topic:</label>
                    <select id="topicFilter" class="filter-select">
                        <option value="all">All Topics</option>
                        <option value="ai-ml">AI & Machine Learning</option>
                        <option value="pricing">Pricing Intelligence</option>
                        <option value="security">Security & Compliance</option>
                        <option value="strategy">Strategic Planning</option>
                        <option value="roi">ROI & Performance</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Sort by:</label>
                    <select id="sortFilter" class="filter-select">
                        <option value="newest">Newest First</option>
                        <option value="popular">Most Downloaded</option>
                        <option value="title">Title A-Z</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Whitepapers Grid -->
    <section class="whitepapers-section">
        <div class="container">
            <div class="whitepapers-grid" id="whitepapers-grid">
                <div class="whitepaper-card featured" data-industry="general" data-topic="strategy">
                    <div class="whitepaper-image">
                        <div class="image-placeholder">
                            <div class="placeholder-icon">📊</div>
                            <div class="whitepaper-type">Strategic Report</div>
                        </div>
                    </div>
                    <div class="whitepaper-content">
                        <h3>The Future of Enterprise Data Intelligence: 2024 Strategic Outlook</h3>
                        <p>Comprehensive analysis of emerging trends, technologies, and strategic considerations shaping the future of enterprise data intelligence programs.</p>
                        <div class="whitepaper-meta">
                            <span class="pages">47 pages</span>
                            <span class="date">December 2024</span>
                            <span class="downloads">12,500 downloads</span>
                        </div>
                        <div class="whitepaper-tags">
                            <span class="tag">Strategy</span>
                            <span class="tag">AI/ML</span>
                            <span class="tag">Enterprise</span>
                        </div>
                        <div class="whitepaper-actions">
                            <button class="btn btn-primary download-btn" data-whitepaper="future-enterprise-2024">Download PDF</button>
                            <button class="btn btn-outline preview-btn">Preview</button>
                        </div>
                    </div>
                </div>

                <div class="whitepaper-card" data-industry="general" data-topic="ai-ml">
                    <div class="whitepaper-image">
                        <div class="image-placeholder">
                            <div class="placeholder-icon">🤖</div>
                            <div class="whitepaper-type">Technical Guide</div>
                        </div>
                    </div>
                    <div class="whitepaper-content">
                        <h3>AI-Powered Market Intelligence: Implementation Framework</h3>
                        <p>Practical guide for implementing artificial intelligence and machine learning in enterprise market intelligence operations.</p>
                        <div class="whitepaper-meta">
                            <span class="pages">62 pages</span>
                            <span class="date">November 2024</span>
                            <span class="downloads">9,800 downloads</span>
                        </div>
                        <div class="whitepaper-tags">
                            <span class="tag">AI/ML</span>
                            <span class="tag">Implementation</span>
                            <span class="tag">Technical</span>
                        </div>
                        <div class="whitepaper-actions">
                            <button class="btn btn-primary download-btn">Download PDF</button>
                            <button class="btn btn-outline preview-btn">Preview</button>
                        </div>
                    </div>
                </div>

                <div class="whitepaper-card" data-industry="fashion" data-topic="pricing">
                    <div class="whitepaper-image">
                        <div class="image-placeholder">
                            <div class="placeholder-icon">👗</div>
                            <div class="whitepaper-type">Industry Analysis</div>
                        </div>
                    </div>
                    <div class="whitepaper-content">
                        <h3>Fashion Retail Pricing Intelligence: Maximizing Margins in Fast Fashion</h3>
                        <p>Comprehensive analysis of pricing strategies, competitive dynamics, and margin optimization in the fast fashion industry.</p>
                        <div class="whitepaper-meta">
                            <span class="pages">38 pages</span>
                            <span class="date">October 2024</span>
                            <span class="downloads">7,250 downloads</span>
                        </div>
                        <div class="whitepaper-tags">
                            <span class="tag">Fashion</span>
                            <span class="tag">Pricing</span>
                            <span class="tag">Margins</span>
                        </div>
                        <div class="whitepaper-actions">
                            <button class="btn btn-primary download-btn">Download PDF</button>
                            <button class="btn btn-outline preview-btn">Preview</button>
                        </div>
                    </div>
                </div>

                <div class="whitepaper-card" data-industry="electronics" data-topic="security">
                    <div class="whitepaper-image">
                        <div class="image-placeholder">
                            <div class="placeholder-icon">🔒</div>
                            <div class="whitepaper-type">Security Framework</div>
                        </div>
                    </div>
                    <div class="whitepaper-content">
                        <h3>Enterprise Data Security: Protecting Intelligence Assets in the Digital Age</h3>
                        <p>Comprehensive security framework for protecting enterprise data intelligence assets with zero-trust architecture principles.</p>
                        <div class="whitepaper-meta">
                            <span class="pages">54 pages</span>
                            <span class="date">September 2024</span>
                            <span class="downloads">11,200 downloads</span>
                        </div>
                        <div class="whitepaper-tags">
                            <span class="tag">Security</span>
                            <span class="tag">Compliance</span>
                            <span class="tag">Zero-Trust</span>
                        </div>
                        <div class="whitepaper-actions">
                            <button class="btn btn-primary download-btn">Download PDF</button>
                            <button class="btn btn-outline preview-btn">Preview</button>
                        </div>
                    </div>
                </div>

                <div class="whitepaper-card" data-industry="beauty" data-topic="strategy">
                    <div class="whitepaper-image">
                        <div class="image-placeholder">
                            <div class="placeholder-icon">💄</div>
                            <div class="whitepaper-type">Market Research</div>
                        </div>
                    </div>
                    <div class="whitepaper-content">
                        <h3>Beauty Industry Digital Transformation: Data-Driven Growth Strategies</h3>
                        <p>Strategic analysis of digital transformation in the beauty industry with data-driven growth methodologies and case studies.</p>
                        <div class="whitepaper-meta">
                            <span class="pages">45 pages</span>
                            <span class="date">August 2024</span>
                            <span class="downloads">6,890 downloads</span>
                        </div>
                        <div class="whitepaper-tags">
                            <span class="tag">Beauty</span>
                            <span class="tag">Digital Transformation</span>
                            <span class="tag">Growth</span>
                        </div>
                        <div class="whitepaper-actions">
                            <button class="btn btn-primary download-btn">Download PDF</button>
                            <button class="btn btn-outline preview-btn">Preview</button>
                        </div>
                    </div>
                </div>

                <div class="whitepaper-card" data-industry="automotive" data-topic="roi">
                    <div class="whitepaper-image">
                        <div class="image-placeholder">
                            <div class="placeholder-icon">🚗</div>
                            <div class="whitepaper-type">ROI Analysis</div>
                        </div>
                    </div>
                    <div class="whitepaper-content">
                        <h3>Automotive Intelligence ROI: Measuring Success in Digital Transformation</h3>
                        <p>Comprehensive ROI analysis framework for automotive companies implementing data intelligence solutions with benchmarking data.</p>
                        <div class="whitepaper-meta">
                            <span class="pages">41 pages</span>
                            <span class="date">July 2024</span>
                            <span class="downloads">5,670 downloads</span>
                        </div>
                        <div class="whitepaper-tags">
                            <span class="tag">Automotive</span>
                            <span class="tag">ROI</span>
                            <span class="tag">Benchmarking</span>
                        </div>
                        <div class="whitepaper-actions">
                            <button class="btn btn-primary download-btn">Download PDF</button>
                            <button class="btn btn-outline preview-btn">Preview</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="load-more-section">
                <button class="btn btn-outline load-more-btn">Load More Whitepapers</button>
                <div class="results-count">Showing 6 of 47 whitepapers</div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container">
            <div class="newsletter-content">
                <h2>Get New Whitepapers First</h2>
                <p>Be the first to access our latest research reports and strategic insights. Join 15,000+ enterprise professionals.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="your.email@company.com" required>
                    <button type="submit" class="btn btn-primary">Subscribe to Research</button>
                </form>
            </div>
        </div>
    </section>
</main>

<style>
.whitepapers-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    padding: 6rem 0;
    position: relative;
    overflow: hidden;
}

.breadcrumb {
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.breadcrumb a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
}

.breadcrumb a:hover {
    color: white;
}

.whitepaper-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
    max-width: 500px;
}

.filter-section {
    padding: 2rem 0;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.filter-controls {
    display: flex;
    gap: 2rem;
    flex-wrap: wrap;
    align-items: center;
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.filter-group label {
    font-weight: 600;
    color: #2c3e50;
    white-space: nowrap;
}

.filter-select {
    padding: 0.5rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    background: white;
    color: #2c3e50;
    font-weight: 500;
    min-width: 150px;
}

.whitepapers-section {
    padding: 6rem 0;
}

.whitepapers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 2rem;
    margin-bottom: 4rem;
}

.whitepaper-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.whitepaper-card.featured {
    border-color: #667eea;
    transform: scale(1.02);
}

.whitepaper-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.whitepaper-image {
    height: 200px;
    position: relative;
}

.image-placeholder {
    height: 100%;
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
}

.placeholder-icon {
    font-size: 4rem;
    opacity: 0.6;
    margin-bottom: 1rem;
}

.whitepaper-type {
    background: rgba(102, 126, 234, 0.9);
    color: white;
    padding: 0.3rem 1rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
    position: absolute;
    top: 1rem;
    right: 1rem;
}

.whitepaper-content {
    padding: 2rem;
}

.whitepaper-content h3 {
    color: #2c3e50;
    font-size: 1.3rem;
    font-weight: 700;
    line-height: 1.4;
    margin-bottom: 1rem;
}

.whitepaper-content p {
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.whitepaper-meta {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    font-size: 0.9rem;
    color: #64748b;
    flex-wrap: wrap;
}

.whitepaper-tags {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.tag {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.whitepaper-actions {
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

.newsletter-form input:focus {
    outline: none;
    border-color: rgba(255,255,255,0.5);
}

@media (max-width: 768px) {
    .filter-controls {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-group {
        flex-direction: column;
        align-items: stretch;
    }

    .whitepaper-actions {
        flex-direction: column;
    }

    .newsletter-form {
        flex-direction: column;
        align-items: center;
    }

    .newsletter-form input {
        min-width: auto;
        width: 100%;
        max-width: 400px;
    }
}
</style>

<script>
// Filter functionality
function filterWhitepapers() {
    const industryFilter = document.getElementById('industryFilter').value;
    const topicFilter = document.getElementById('topicFilter').value;
    const cards = document.querySelectorAll('.whitepaper-card');

    cards.forEach(card => {
        const industry = card.getAttribute('data-industry');
        const topic = card.getAttribute('data-topic');

        const industryMatch = industryFilter === 'all' || industry === industryFilter;
        const topicMatch = topicFilter === 'all' || topic === topicFilter;

        if (industryMatch && topicMatch) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });

    updateResultsCount();
}

function updateResultsCount() {
    const visibleCards = document.querySelectorAll('.whitepaper-card[style="display: block"], .whitepaper-card:not([style*="none"])');
    const totalCards = 47; // Total whitepapers available
    document.querySelector('.results-count').textContent = `Showing ${visibleCards.length} of ${totalCards} whitepapers`;
}

// Event listeners
document.getElementById('industryFilter').addEventListener('change', filterWhitepapers);
document.getElementById('topicFilter').addEventListener('change', filterWhitepapers);

// Download tracking
document.querySelectorAll('.download-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const whitepaper = this.getAttribute('data-whitepaper') || 'whitepaper';
        // Simulate download
        alert(`Download initiated for: ${this.closest('.whitepaper-card').querySelector('h3').textContent}`);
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
        alert('Thank you for subscribing! You\'ll receive our latest research reports first.');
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
        alert('More whitepapers loaded! Check back regularly for new research reports.');
        button.textContent = originalText;
        button.disabled = false;
    }, 1500);
});

// Initialize
updateResultsCount();
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>