<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<div class="hero-section">
    <div class="hero-content">
        <h1>Strategic Intelligence Services</h1>
        <p>Transform market data into strategic advantage with enterprise-grade intelligence solutions</p>
        <div class="hero-stats">
            <div class="stat">
                <h3>500M+</h3>
                <p>Data Points Daily</p>
            </div>
            <div class="stat">
                <h3>95%</h3>
                <p>Prediction Accuracy</p>
            </div>
            <div class="stat">
                <h3>$2.5M</h3>
                <p>Avg ROI Increase</p>
            </div>
        </div>
    </div>
</div>

<section class="service-overview">
    <div class="container">
        <h2>Strategic Intelligence Platform</h2>
        <p>Our strategic intelligence services provide Fortune 500 companies with actionable insights that drive billion-dollar decisions. Leverage real-time market analysis, competitor intelligence, and predictive modeling to stay ahead of industry trends.</p>

        <div class="capabilities-grid">
            <div class="capability-card">
                <div class="capability-icon">🎯</div>
                <h3>Market Opportunity Analysis</h3>
                <p>Identify untapped market segments, emerging trends, and strategic opportunities before competitors through advanced data modeling and predictive analytics.</p>
                <ul>
                    <li>Real-time market size estimation</li>
                    <li>Trend prediction modeling</li>
                    <li>Competitive gap analysis</li>
                    <li>Investment opportunity scoring</li>
                </ul>
            </div>

            <div class="capability-card">
                <div class="capability-icon">🔍</div>
                <h3>Competitive Intelligence</h3>
                <p>Comprehensive competitor monitoring and analysis providing insights into pricing strategies, product launches, market positioning, and strategic moves.</p>
                <ul>
                    <li>Automated competitor tracking</li>
                    <li>Pricing strategy analysis</li>
                    <li>Product launch detection</li>
                    <li>Market share monitoring</li>
                </ul>
            </div>

            <div class="capability-card">
                <div class="capability-icon">📊</div>
                <h3>Strategic Planning Support</h3>
                <p>Data-driven insights and analytics to support executive decision-making, strategic planning, and long-term business development initiatives.</p>
                <ul>
                    <li>Executive dashboard creation</li>
                    <li>Strategic scenario modeling</li>
                    <li>Risk assessment analysis</li>
                    <li>Performance benchmarking</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="methodology">
    <div class="container">
        <h2>Our Strategic Intelligence Methodology</h2>
        <div class="methodology-steps">
            <div class="step">
                <div class="step-number">1</div>
                <h3>Data Collection</h3>
                <p>Comprehensive data gathering from 10,000+ sources including websites, APIs, social media, and proprietary databases.</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h3>Intelligence Processing</h3>
                <p>Advanced AI algorithms process and analyze data to extract meaningful insights and identify strategic patterns.</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h3>Strategic Analysis</h3>
                <p>Expert analysts interpret findings and create actionable strategic recommendations tailored to your business objectives.</p>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <h3>Executive Reporting</h3>
                <p>Clear, concise reports and dashboards designed for C-level decision makers with actionable next steps.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Transform Your Strategic Planning?</h2>
            <p>Join Fortune 500 companies leveraging our strategic intelligence platform</p>
            <div class="cta-buttons">
                <a href="/contact" class="btn-primary">Schedule Strategy Session</a>
                <a href="/resources/whitepapers" class="btn-secondary">Download Strategy Guide</a>
            </div>
        </div>
    </div>
</section>

<style>
.service-overview {
    padding: 80px 0;
}

.capabilities-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.capability-card {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: center;
}

.capability-icon {
    font-size: 3em;
    margin-bottom: 20px;
}

.capability-card ul {
    text-align: left;
    margin-top: 20px;
}

.capability-card li {
    padding: 5px 0;
    color: #666;
}

.methodology {
    padding: 80px 0;
    background: #f8f9fa;
}

.methodology-steps {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.step {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    position: relative;
}

.step-number {
    width: 50px;
    height: 50px;
    background: #007bff;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5em;
    font-weight: bold;
    margin: 0 auto 20px;
}

.cta-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    text-align: center;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
    flex-wrap: wrap;
}

.btn-primary, .btn-secondary {
    padding: 15px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: transform 0.3s ease;
}

.btn-primary {
    background: white;
    color: #007bff;
}

.btn-secondary {
    background: transparent;
    color: white;
    border: 2px solid white;
}

.btn-primary:hover, .btn-secondary:hover {
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .capabilities-grid {
        grid-template-columns: 1fr;
    }

    .methodology-steps {
        grid-template-columns: 1fr;
    }

    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>