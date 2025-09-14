<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<div class="hero-section">
    <div class="hero-content">
        <h1>ROI Calculator</h1>
        <p>Calculate the financial impact of enterprise data intelligence on your business performance</p>
        <div class="calculator-stats">
            <div class="stat">
                <span class="stat-number">847%</span>
                <span class="stat-label">Average ROI</span>
            </div>
            <div class="stat">
                <span class="stat-number">6.2M</span>
                <span class="stat-label">Avg. Annual Savings</span>
            </div>
            <div class="stat">
                <span class="stat-number">90 days</span>
                <span class="stat-label">Time to Value</span>
            </div>
        </div>
    </div>
</div>

<section class="roi-calculator-section">
    <div class="container">
        <div class="calculator-container">
            <div class="calculator-form">
                <h2>Business Impact Calculator</h2>
                <p class="calculator-intro">Enter your business metrics to see the potential impact of our enterprise data intelligence platform</p>

                <form id="roiCalculator" class="roi-form">
                    <div class="form-section">
                        <h3>Company Information</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="company-size">Company Size</label>
                                <select id="company-size" name="companySize" required>
                                    <option value="">Select company size</option>
                                    <option value="startup">Startup (< 100 employees)</option>
                                    <option value="mid-market">Mid-market (100-1,000 employees)</option>
                                    <option value="enterprise">Enterprise (1,000-10,000 employees)</option>
                                    <option value="fortune-500">Fortune 500 (10,000+ employees)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="industry">Industry</label>
                                <select id="industry" name="industry" required>
                                    <option value="">Select industry</option>
                                    <option value="fashion">Fashion & Apparel</option>
                                    <option value="electronics">Electronics & Technology</option>
                                    <option value="beauty">Beauty & Personal Care</option>
                                    <option value="automotive">Automotive</option>
                                    <option value="pharmaceuticals">Pharmaceuticals</option>
                                    <option value="retail">General Retail</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Financial Metrics</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="annual-revenue">Annual Revenue (USD)</label>
                                <input type="number" id="annual-revenue" name="annualRevenue" placeholder="e.g., 50000000" required>
                                <span class="field-help">Total annual company revenue</span>
                            </div>
                            <div class="form-group">
                                <label for="ecommerce-percentage">E-commerce Revenue %</label>
                                <input type="range" id="ecommerce-percentage" name="ecommercePercentage" min="0" max="100" value="50">
                                <span class="range-value">50%</span>
                                <span class="field-help">Percentage of revenue from online sales</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Operational Metrics</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="product-catalog-size">Product Catalog Size</label>
                                <input type="number" id="product-catalog-size" name="productCatalogSize" placeholder="e.g., 10000" required>
                                <span class="field-help">Number of products in your catalog</span>
                            </div>
                            <div class="form-group">
                                <label for="competitor-count">Major Competitors</label>
                                <input type="number" id="competitor-count" name="competitorCount" placeholder="e.g., 25" required>
                                <span class="field-help">Number of direct competitors to monitor</span>
                            </div>
                            <div class="form-group">
                                <label for="pricing-updates">Pricing Updates/Month</label>
                                <input type="number" id="pricing-updates" name="pricingUpdates" placeholder="e.g., 1000" required>
                                <span class="field-help">Current manual pricing changes per month</span>
                            </div>
                            <div class="form-group">
                                <label for="market-research-budget">Market Research Budget/Year</label>
                                <input type="number" id="market-research-budget" name="marketResearchBudget" placeholder="e.g., 500000" required>
                                <span class="field-help">Annual spend on market research and competitive intelligence</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Current Pain Points</h3>
                        <div class="pain-points-grid">
                            <div class="pain-point">
                                <input type="checkbox" id="pricing-delays" name="painPoints" value="pricing-delays">
                                <label for="pricing-delays">
                                    <span class="checkbox-custom"></span>
                                    Slow pricing response to market changes
                                </label>
                            </div>
                            <div class="pain-point">
                                <input type="checkbox" id="manual-research" name="painPoints" value="manual-research">
                                <label for="manual-research">
                                    <span class="checkbox-custom"></span>
                                    Time-intensive manual market research
                                </label>
                            </div>
                            <div class="pain-point">
                                <input type="checkbox" id="inventory-issues" name="painPoints" value="inventory-issues">
                                <label for="inventory-issues">
                                    <span class="checkbox-custom"></span>
                                    Inventory optimization challenges
                                </label>
                            </div>
                            <div class="pain-point">
                                <input type="checkbox" id="competitive-blind-spots" name="painPoints" value="competitive-blind-spots">
                                <label for="competitive-blind-spots">
                                    <span class="checkbox-custom"></span>
                                    Limited competitive visibility
                                </label>
                            </div>
                            <div class="pain-point">
                                <input type="checkbox" id="data-silos" name="painPoints" value="data-silos">
                                <label for="data-silos">
                                    <span class="checkbox-custom"></span>
                                    Fragmented data across systems
                                </label>
                            </div>
                            <div class="pain-point">
                                <input type="checkbox" id="decision-delays" name="painPoints" value="decision-delays">
                                <label for="decision-delays">
                                    <span class="checkbox-custom"></span>
                                    Slow strategic decision-making
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="calculate-btn">Calculate ROI Impact</button>
                </form>
            </div>

            <div class="results-panel" id="results-panel" style="display: none;">
                <h2>Your ROI Analysis</h2>
                <div class="results-summary">
                    <div class="key-metric">
                        <span class="metric-value" id="total-roi">0%</span>
                        <span class="metric-label">3-Year ROI</span>
                    </div>
                    <div class="key-metric">
                        <span class="metric-value" id="annual-savings">$0</span>
                        <span class="metric-label">Annual Savings</span>
                    </div>
                    <div class="key-metric">
                        <span class="metric-value" id="payback-period">0</span>
                        <span class="metric-label">Months to Payback</span>
                    </div>
                </div>

                <div class="breakdown-section">
                    <h3>Savings Breakdown</h3>
                    <div class="savings-items">
                        <div class="savings-item">
                            <span class="savings-category">Pricing Optimization</span>
                            <span class="savings-amount" id="pricing-savings">$0</span>
                        </div>
                        <div class="savings-item">
                            <span class="savings-category">Operational Efficiency</span>
                            <span class="savings-amount" id="operational-savings">$0</span>
                        </div>
                        <div class="savings-item">
                            <span class="savings-category">Market Research Reduction</span>
                            <span class="savings-amount" id="research-savings">$0</span>
                        </div>
                        <div class="savings-item">
                            <span class="savings-category">Inventory Optimization</span>
                            <span class="savings-amount" id="inventory-savings">$0</span>
                        </div>
                        <div class="savings-item">
                            <span class="savings-category">Competitive Advantage</span>
                            <span class="savings-amount" id="competitive-savings">$0</span>
                        </div>
                    </div>
                </div>

                <div class="investment-section">
                    <h3>Investment Required</h3>
                    <div class="investment-tiers">
                        <div class="tier-card recommended" id="recommended-tier">
                            <div class="tier-header">
                                <h4>Enterprise</h4>
                                <span class="tier-price">$75,000/month</span>
                            </div>
                            <div class="tier-features">
                                <ul>
                                    <li>Full competitive intelligence platform</li>
                                    <li>Real-time pricing and inventory data</li>
                                    <li>Advanced analytics and reporting</li>
                                    <li>Dedicated customer success manager</li>
                                    <li>API integration and custom dashboards</li>
                                </ul>
                            </div>
                            <div class="tier-roi">
                                <span class="roi-value" id="tier-roi">847% ROI</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="chart-section">
                    <h3>ROI Projection</h3>
                    <div class="roi-chart" id="roi-chart">
                        <canvas id="roiCanvas" width="600" height="300"></canvas>
                    </div>
                </div>

                <div class="action-section">
                    <h3>Next Steps</h3>
                    <div class="action-buttons">
                        <button class="action-btn primary" onclick="scheduleDemo()">Schedule Executive Demo</button>
                        <button class="action-btn secondary" onclick="downloadReport()">Download Full Report</button>
                        <button class="action-btn secondary" onclick="shareResults()">Share Results</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="case-study-examples">
    <div class="container">
        <h2>ROI Success Stories</h2>
        <div class="case-studies-grid">
            <div class="case-study-card">
                <div class="case-study-header">
                    <h3>Global Fashion Retailer</h3>
                    <div class="case-study-metrics">
                        <span class="metric">1,247% ROI</span>
                        <span class="timeframe">18 months</span>
                    </div>
                </div>
                <p>Increased revenue by $47M through dynamic pricing optimization and competitive intelligence across 25 markets.</p>
                <div class="key-improvements">
                    <div class="improvement">
                        <span class="improvement-metric">23%</span>
                        <span class="improvement-label">Margin improvement</span>
                    </div>
                    <div class="improvement">
                        <span class="improvement-metric">89%</span>
                        <span class="improvement-label">Faster pricing decisions</span>
                    </div>
                </div>
            </div>

            <div class="case-study-card">
                <div class="case-study-header">
                    <h3>Electronics Manufacturer</h3>
                    <div class="case-study-metrics">
                        <span class="metric">634% ROI</span>
                        <span class="timeframe">12 months</span>
                    </div>
                </div>
                <p>Reduced inventory costs by $12M while improving product availability through predictive market intelligence.</p>
                <div class="key-improvements">
                    <div class="improvement">
                        <span class="improvement-metric">31%</span>
                        <span class="improvement-label">Inventory reduction</span>
                    </div>
                    <div class="improvement">
                        <span class="improvement-metric">94%</span>
                        <span class="improvement-label">Stock availability</span>
                    </div>
                </div>
            </div>

            <div class="case-study-card">
                <div class="case-study-header">
                    <h3>Beauty Brand Conglomerate</h3>
                    <div class="case-study-metrics">
                        <span class="metric">891% ROI</span>
                        <span class="timeframe">24 months</span>
                    </div>
                </div>
                <p>Launched 15 successful products with 67% higher success rate using comprehensive market intelligence.</p>
                <div class="key-improvements">
                    <div class="improvement">
                        <span class="improvement-metric">67%</span>
                        <span class="improvement-label">Product success rate</span>
                    </div>
                    <div class="improvement">
                        <span class="improvement-metric">$28M</span>
                        <span class="improvement-label">New revenue</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.calculator-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.stat {
    text-align: center;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    padding: 20px 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.stat-number {
    display: block;
    font-size: 2.5em;
    font-weight: bold;
    color: #007bff;
}

.stat-label {
    font-size: 0.9em;
    color: #666;
}

.roi-calculator-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9ff 0%, #e8f0ff 100%);
}

.calculator-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    max-width: 1400px;
    margin: 0 auto;
}

.calculator-form {
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

.calculator-intro {
    color: #666;
    margin-bottom: 30px;
}

.form-section {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 1px solid #eee;
}

.form-section:last-of-type {
    border-bottom: none;
}

.form-section h3 {
    color: #333;
    margin-bottom: 20px;
    font-size: 1.3em;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 1em;
    transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #007bff;
}

.form-group input[type="range"] {
    -webkit-appearance: none;
    height: 6px;
    background: #ddd;
    border-radius: 3px;
}

.form-group input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 20px;
    height: 20px;
    background: #007bff;
    border-radius: 50%;
    cursor: pointer;
}

.range-value {
    display: inline-block;
    margin-left: 10px;
    font-weight: bold;
    color: #007bff;
}

.field-help {
    display: block;
    font-size: 0.85em;
    color: #666;
    margin-top: 5px;
}

.pain-points-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.pain-point {
    position: relative;
}

.pain-point input[type="checkbox"] {
    display: none;
}

.pain-point label {
    display: flex;
    align-items: center;
    cursor: pointer;
    padding: 10px;
    border-radius: 8px;
    transition: background-color 0.3s ease;
}

.pain-point label:hover {
    background-color: #f8f9ff;
}

.checkbox-custom {
    width: 20px;
    height: 20px;
    border: 2px solid #ddd;
    border-radius: 4px;
    margin-right: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.pain-point input[type="checkbox"]:checked + label .checkbox-custom {
    background-color: #007bff;
    border-color: #007bff;
}

.pain-point input[type="checkbox"]:checked + label .checkbox-custom::after {
    content: '✓';
    color: white;
    font-weight: bold;
}

.calculate-btn {
    width: 100%;
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    padding: 16px 32px;
    border: none;
    border-radius: 12px;
    font-size: 1.1em;
    font-weight: bold;
    cursor: pointer;
    transition: transform 0.3s ease;
    margin-top: 20px;
}

.calculate-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,123,255,0.3);
}

.results-panel {
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    position: sticky;
    top: 20px;
}

.results-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 40px;
}

.key-metric {
    text-align: center;
    padding: 20px;
    background: linear-gradient(135deg, #e8f4fd 0%, #d1ecf1 100%);
    border-radius: 15px;
}

.metric-value {
    display: block;
    font-size: 2.2em;
    font-weight: bold;
    color: #007bff;
    margin-bottom: 5px;
}

.metric-label {
    color: #666;
    font-size: 0.9em;
}

.breakdown-section,
.investment-section,
.action-section {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 1px solid #eee;
}

.breakdown-section:last-child,
.investment-section:last-child,
.action-section:last-child {
    border-bottom: none;
}

.savings-items {
    space-y: 10px;
}

.savings-item {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}

.savings-item:last-child {
    border-bottom: none;
}

.savings-category {
    color: #333;
    font-weight: 500;
}

.savings-amount {
    color: #28a745;
    font-weight: bold;
}

.tier-card {
    border: 2px solid #ddd;
    border-radius: 15px;
    padding: 25px;
    background: white;
    transition: all 0.3s ease;
}

.tier-card.recommended {
    border-color: #007bff;
    background: linear-gradient(135deg, #f8f9ff 0%, #e8f0ff 100%);
}

.tier-header {
    text-align: center;
    margin-bottom: 20px;
}

.tier-header h4 {
    margin: 0;
    font-size: 1.4em;
    color: #333;
}

.tier-price {
    display: block;
    font-size: 1.8em;
    font-weight: bold;
    color: #007bff;
    margin-top: 5px;
}

.tier-features ul {
    list-style: none;
    padding: 0;
    margin: 20px 0;
}

.tier-features li {
    padding: 8px 0;
    position: relative;
    padding-left: 25px;
}

.tier-features li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #28a745;
    font-weight: bold;
}

.tier-roi {
    text-align: center;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #ddd;
}

.roi-value {
    font-size: 1.5em;
    font-weight: bold;
    color: #28a745;
}

.roi-chart {
    height: 300px;
    background: #f8f9fa;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 20px 0;
}

.action-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.action-btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

.action-btn.primary {
    background: #007bff;
    color: white;
}

.action-btn.secondary {
    background: #6c757d;
    color: white;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.case-study-examples {
    padding: 80px 0;
}

.case-studies-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.case-study-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border-left: 5px solid #28a745;
}

.case-study-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
}

.case-study-metrics {
    text-align: right;
}

.case-study-metrics .metric {
    display: block;
    font-size: 1.5em;
    font-weight: bold;
    color: #28a745;
}

.case-study-metrics .timeframe {
    font-size: 0.9em;
    color: #666;
}

.key-improvements {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 20px;
}

.improvement {
    text-align: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
}

.improvement-metric {
    display: block;
    font-size: 1.8em;
    font-weight: bold;
    color: #007bff;
}

.improvement-label {
    font-size: 0.9em;
    color: #666;
}

@media (max-width: 968px) {
    .calculator-container {
        grid-template-columns: 1fr;
    }

    .results-panel {
        position: static;
    }

    .results-summary {
        grid-template-columns: 1fr;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .pain-points-grid {
        grid-template-columns: 1fr;
    }

    .key-improvements {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('roiCalculator');
    const resultsPanel = document.getElementById('results-panel');
    const ecommerceRange = document.getElementById('ecommerce-percentage');
    const rangeValue = document.querySelector('.range-value');

    // Update range value display
    ecommerceRange.addEventListener('input', function() {
        rangeValue.textContent = this.value + '%';
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        calculateROI();
    });

    function calculateROI() {
        const formData = new FormData(form);
        const data = Object.fromEntries(formData);

        // Get selected pain points
        const painPoints = Array.from(document.querySelectorAll('input[name="painPoints"]:checked'))
            .map(cb => cb.value);

        // Calculate ROI based on inputs
        const revenue = parseFloat(data.annualRevenue) || 0;
        const ecommercePercent = parseFloat(data.ecommercePercentage) || 50;
        const catalogSize = parseFloat(data.productCatalogSize) || 0;
        const competitors = parseFloat(data.competitorCount) || 0;
        const researchBudget = parseFloat(data.marketResearchBudget) || 0;

        // Base calculations
        const ecommerceRevenue = revenue * (ecommercePercent / 100);

        // Savings calculations
        const pricingSavings = Math.min(ecommerceRevenue * 0.05, 10000000); // 5% of e-commerce revenue, max 10M
        const operationalSavings = Math.min(catalogSize * 50, 2000000); // $50 per product, max 2M
        const researchSavingsAmount = Math.min(researchBudget * 0.7, 1500000); // 70% of research budget, max 1.5M
        const inventorySavings = Math.min(ecommerceRevenue * 0.03, 5000000); // 3% of e-commerce revenue, max 5M
        const competitiveSavings = Math.min(competitors * 100000, 8000000); // $100k per competitor, max 8M

        // Pain point multipliers
        const painPointMultiplier = 1 + (painPoints.length * 0.15); // 15% increase per pain point

        // Apply multipliers
        const totalSavings = (pricingSavings + operationalSavings + researchSavingsAmount +
                            inventorySavings + competitiveSavings) * painPointMultiplier;

        // Investment calculation (based on company size)
        let monthlyInvestment;
        switch(data.companySize) {
            case 'startup': monthlyInvestment = 25000; break;
            case 'mid-market': monthlyInvestment = 50000; break;
            case 'enterprise': monthlyInvestment = 75000; break;
            case 'fortune-500': monthlyInvestment = 120000; break;
            default: monthlyInvestment = 50000;
        }

        const annualInvestment = monthlyInvestment * 12;
        const annualSavings = totalSavings;
        const netBenefit = annualSavings - annualInvestment;
        const roi = ((netBenefit * 3) / annualInvestment) * 100; // 3-year ROI
        const paybackMonths = Math.ceil(annualInvestment / (annualSavings / 12));

        // Update results display
        document.getElementById('total-roi').textContent = Math.round(roi) + '%';
        document.getElementById('annual-savings').textContent = '$' + formatNumber(annualSavings);
        document.getElementById('payback-period').textContent = paybackMonths;

        // Update breakdown
        document.getElementById('pricing-savings').textContent = '$' + formatNumber(pricingSavings);
        document.getElementById('operational-savings').textContent = '$' + formatNumber(operationalSavings);
        document.getElementById('research-savings').textContent = '$' + formatNumber(researchSavingsAmount);
        document.getElementById('inventory-savings').textContent = '$' + formatNumber(inventorySavings);
        document.getElementById('competitive-savings').textContent = '$' + formatNumber(competitiveSavings);

        // Update recommended tier
        updateRecommendedTier(data.companySize, monthlyInvestment, roi);

        // Show results
        resultsPanel.style.display = 'block';
        resultsPanel.scrollIntoView({ behavior: 'smooth' });

        // Draw ROI chart
        drawROIChart(annualInvestment, annualSavings);
    }

    function updateRecommendedTier(companySize, monthlyInvestment, roi) {
        const tierCard = document.getElementById('recommended-tier');
        const tierPrice = tierCard.querySelector('.tier-price');
        const tierROI = document.getElementById('tier-roi');

        tierPrice.textContent = '$' + formatNumber(monthlyInvestment) + '/month';
        tierROI.textContent = Math.round(roi) + '% ROI';

        // Update tier name based on company size
        const tierName = tierCard.querySelector('h4');
        switch(companySize) {
            case 'startup': tierName.textContent = 'Growth'; break;
            case 'mid-market': tierName.textContent = 'Professional'; break;
            case 'enterprise': tierName.textContent = 'Enterprise'; break;
            case 'fortune-500': tierName.textContent = 'Fortune 500'; break;
            default: tierName.textContent = 'Enterprise';
        }
    }

    function drawROIChart(investment, savings) {
        const canvas = document.getElementById('roiCanvas');
        const ctx = canvas.getContext('2d');

        // Clear canvas
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Set up chart parameters
        const months = 36; // 3 years
        const chartWidth = canvas.width - 100;
        const chartHeight = canvas.height - 80;
        const startX = 50;
        const startY = chartHeight + 20;

        // Calculate cumulative values
        const monthlyInvestment = investment / 12;
        const monthlySavings = savings / 12;
        const monthlyNet = monthlySavings - monthlyInvestment;

        let cumulativeNet = 0;
        const dataPoints = [];

        for (let i = 0; i <= months; i++) {
            if (i === 0) {
                dataPoints.push(0);
            } else {
                cumulativeNet += monthlyNet;
                dataPoints.push(cumulativeNet);
            }
        }

        // Find min/max for scaling
        const maxValue = Math.max(...dataPoints);
        const minValue = Math.min(...dataPoints, 0);
        const valueRange = maxValue - minValue;

        // Draw axes
        ctx.strokeStyle = '#ddd';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(startX, startY);
        ctx.lineTo(startX + chartWidth, startY);
        ctx.moveTo(startX, startY);
        ctx.lineTo(startX, 20);
        ctx.stroke();

        // Draw zero line if needed
        if (minValue < 0) {
            const zeroY = startY - (Math.abs(minValue) / valueRange) * chartHeight;
            ctx.strokeStyle = '#999';
            ctx.setLineDash([5, 5]);
            ctx.beginPath();
            ctx.moveTo(startX, zeroY);
            ctx.lineTo(startX + chartWidth, zeroY);
            ctx.stroke();
            ctx.setLineDash([]);
        }

        // Draw ROI curve
        ctx.strokeStyle = '#007bff';
        ctx.lineWidth = 3;
        ctx.beginPath();

        dataPoints.forEach((value, index) => {
            const x = startX + (index / months) * chartWidth;
            const y = startY - ((value - minValue) / valueRange) * chartHeight;

            if (index === 0) {
                ctx.moveTo(x, y);
            } else {
                ctx.lineTo(x, y);
            }
        });

        ctx.stroke();

        // Add labels
        ctx.fillStyle = '#333';
        ctx.font = '12px Arial';
        ctx.fillText('Months', startX + chartWidth - 30, startY + 35);

        // Rotate and add Y-axis label
        ctx.save();
        ctx.translate(15, startY - chartHeight/2);
        ctx.rotate(-Math.PI/2);
        ctx.fillText('Cumulative ROI ($)', 0, 0);
        ctx.restore();

        // Add break-even point if applicable
        const breakEvenMonth = dataPoints.findIndex(value => value > 0);
        if (breakEvenMonth > 0) {
            const x = startX + (breakEvenMonth / months) * chartWidth;
            const y = startY - ((0 - minValue) / valueRange) * chartHeight;

            ctx.fillStyle = '#28a745';
            ctx.beginPath();
            ctx.arc(x, y, 5, 0, 2 * Math.PI);
            ctx.fill();

            ctx.fillText(`Break-even: ${breakEvenMonth} months`, x - 50, y - 15);
        }
    }

    function formatNumber(num) {
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        } else if (num >= 1000) {
            return (num / 1000).toFixed(0) + 'K';
        }
        return num.toLocaleString();
    }
});

function scheduleDemo() {
    alert('Demo scheduling feature would integrate with calendar booking system.\n\nYou would be redirected to book a meeting with our enterprise solutions team.');
}

function downloadReport() {
    alert('ROI report download would generate a PDF with:\n\n• Detailed financial analysis\n• Implementation roadmap\n• Industry benchmarks\n• Custom recommendations');
}

function shareResults() {
    if (navigator.share) {
        navigator.share({
            title: 'Enterprise Data Intelligence ROI Analysis',
            text: 'See how enterprise data intelligence can transform your business performance',
            url: window.location.href
        });
    } else {
        // Fallback for browsers without Web Share API
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent('Enterprise Data Intelligence ROI Analysis - Calculate your potential savings');

        const shareOptions = [
            { name: 'Email', url: `mailto:?subject=${text}&body=${url}` },
            { name: 'LinkedIn', url: `https://linkedin.com/sharing/share-offsite/?url=${url}` },
            { name: 'Twitter', url: `https://twitter.com/intent/tweet?text=${text}&url=${url}` }
        ];

        const choice = prompt('Share via:\n1. Email\n2. LinkedIn\n3. Twitter\n\nEnter choice (1-3):');

        if (choice && shareOptions[choice - 1]) {
            window.open(shareOptions[choice - 1].url, '_blank');
        }
    }
}
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>