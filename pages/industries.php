<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<div class="hero-section">
    <div class="hero-content">
        <h1>Industry Intelligence Solutions</h1>
        <p>Specialized data intelligence across major industry verticals</p>
        <div class="hero-stats">
            <div class="stat">
                <h3>15+</h3>
                <p>Industries Served</p>
            </div>
            <div class="stat">
                <h3>500+</h3>
                <p>Enterprise Clients</p>
            </div>
            <div class="stat">
                <h3>$50B+</h3>
                <p>Client Revenue Tracked</p>
            </div>
        </div>
    </div>
</div>

<section class="industries-overview">
    <div class="container">
        <h2>Industry-Specific Intelligence</h2>
        <p>Our specialized industry solutions provide deep insights tailored to the unique challenges and opportunities of each vertical market.</p>

        <div class="industries-grid">
            <a href="/industry-fashion" class="industry-card">
                <div class="industry-icon">👗</div>
                <h3>Fashion & Apparel</h3>
                <p>Trend analysis, pricing intelligence, and competitive monitoring for fashion retailers and luxury brands.</p>
                <div class="industry-metrics">
                    <span class="metric">23% avg margin increase</span>
                    <span class="metric">500+ fashion brands</span>
                </div>
            </a>

            <a href="/industry-electronics" class="industry-card">
                <div class="industry-icon">📱</div>
                <h3>Electronics & Technology</h3>
                <p>Real-time pricing, inventory tracking, and competitive analysis for consumer electronics and tech products.</p>
                <div class="industry-metrics">
                    <span class="metric">15% revenue growth</span>
                    <span class="metric">200+ tech companies</span>
                </div>
            </a>

            <a href="/industry-beauty" class="industry-card">
                <div class="industry-icon">💄</div>
                <h3>Beauty & Personal Care</h3>
                <p>Consumer sentiment analysis, trend forecasting, and brand monitoring for beauty and cosmetics companies.</p>
                <div class="industry-metrics">
                    <span class="metric">40% faster launches</span>
                    <span class="metric">150+ beauty brands</span>
                </div>
            </a>

            <a href="/industry-automotive" class="industry-card">
                <div class="industry-icon">🚗</div>
                <h3>Automotive</h3>
                <p>Market intelligence, competitive pricing, and consumer insights for automotive manufacturers and dealers.</p>
                <div class="industry-metrics">
                    <span class="metric">12% cost reduction</span>
                    <span class="metric">75+ automotive companies</span>
                </div>
            </a>

            <a href="/industry-pharmaceuticals" class="industry-card">
                <div class="industry-icon">💊</div>
                <h3>Pharmaceuticals</h3>
                <p>Regulatory intelligence, competitive analysis, and market access insights for pharmaceutical companies.</p>
                <div class="industry-metrics">
                    <span class="metric">30% faster approvals</span>
                    <span class="metric">50+ pharma companies</span>
                </div>
            </a>

            <div class="industry-card coming-soon">
                <div class="industry-icon">🏠</div>
                <h3>Real Estate</h3>
                <p>Market analysis, pricing intelligence, and investment insights for real estate professionals and investors.</p>
                <div class="coming-soon-badge">Coming Soon</div>
            </div>
        </div>
    </div>
</section>

<style>
.industries-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.industry-card {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-decoration: none;
    color: inherit;
    transition: transform 0.3s ease;
    position: relative;
}

.industry-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
}

.industry-icon {
    font-size: 3em;
    margin-bottom: 20px;
    text-align: center;
}

.industry-card h3 {
    color: #333;
    margin-bottom: 15px;
    font-size: 1.4em;
}

.industry-metrics {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 20px;
}

.metric {
    background: #e8f5e8;
    color: #28a745;
    padding: 8px 12px;
    border-radius: 15px;
    font-size: 0.9em;
    font-weight: bold;
    text-align: center;
}

.coming-soon {
    opacity: 0.7;
    cursor: default;
}

.coming-soon-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    background: #ffc107;
    color: #000;
    padding: 6px 12px;
    border-radius: 12px;
    font-size: 0.8em;
    font-weight: bold;
}

.coming-soon:hover {
    transform: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>