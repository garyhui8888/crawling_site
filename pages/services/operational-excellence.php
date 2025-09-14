<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<div class="hero-section">
    <div class="hero-content">
        <h1>Operational Excellence Services</h1>
        <p>Optimize operations and maximize efficiency with data-driven insights and automation</p>
        <div class="hero-stats">
            <div class="stat">
                <h3>40%</h3>
                <p>Efficiency Gains</p>
            </div>
            <div class="stat">
                <h3>$5M+</h3>
                <p>Cost Savings</p>
            </div>
            <div class="stat">
                <h3>24/7</h3>
                <p>Monitoring</p>
            </div>
        </div>
    </div>
</div>

<section class="service-overview">
    <div class="container">
        <h2>Operational Excellence Platform</h2>
        <p>Transform your operations with intelligent automation, real-time monitoring, and data-driven optimization. Our operational excellence services help Fortune 500 companies achieve unprecedented efficiency gains and cost reductions.</p>

        <div class="excellence-areas">
            <div class="area-card">
                <div class="area-icon">⚡</div>
                <h3>Process Automation</h3>
                <p>Intelligent automation of repetitive tasks, data processing, and workflow optimization to reduce manual effort and increase accuracy.</p>
                <div class="area-benefits">
                    <span class="benefit">75% faster processing</span>
                    <span class="benefit">99.9% accuracy</span>
                    <span class="benefit">24/7 operation</span>
                </div>
            </div>

            <div class="area-card">
                <div class="area-icon">📈</div>
                <h3>Performance Optimization</h3>
                <p>Continuous monitoring and optimization of key performance metrics, resource utilization, and operational efficiency.</p>
                <div class="area-benefits">
                    <span class="benefit">40% efficiency gain</span>
                    <span class="benefit">Real-time alerts</span>
                    <span class="benefit">Predictive maintenance</span>
                </div>
            </div>

            <div class="area-card">
                <div class="area-icon">🔧</div>
                <h3>Quality Management</h3>
                <p>Comprehensive quality control systems with automated testing, validation, and continuous improvement processes.</p>
                <div class="area-benefits">
                    <span class="benefit">Zero defect goals</span>
                    <span class="benefit">Automated testing</span>
                    <span class="benefit">Compliance tracking</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="solutions">
    <div class="container">
        <h2>Operational Excellence Solutions</h2>
        <div class="solutions-grid">
            <div class="solution-item">
                <h3>Supply Chain Optimization</h3>
                <p>End-to-end supply chain visibility and optimization through real-time tracking, demand forecasting, and supplier performance monitoring.</p>
                <ul>
                    <li>Real-time inventory tracking</li>
                    <li>Demand prediction algorithms</li>
                    <li>Supplier performance analytics</li>
                    <li>Logistics optimization</li>
                </ul>
            </div>

            <div class="solution-item">
                <h3>Resource Management</h3>
                <p>Intelligent resource allocation and utilization optimization to maximize productivity and minimize waste across all operational areas.</p>
                <ul>
                    <li>Workforce optimization</li>
                    <li>Asset utilization tracking</li>
                    <li>Capacity planning</li>
                    <li>Cost center analysis</li>
                </ul>
            </div>

            <div class="solution-item">
                <h3>Quality Assurance</h3>
                <p>Automated quality control systems with predictive analytics to prevent issues before they impact operations or customer satisfaction.</p>
                <ul>
                    <li>Automated quality checks</li>
                    <li>Defect prediction models</li>
                    <li>Compliance monitoring</li>
                    <li>Customer satisfaction tracking</li>
                </ul>
            </div>

            <div class="solution-item">
                <h3>Data Integration</h3>
                <p>Seamless integration of operational data from multiple sources to create unified dashboards and comprehensive operational insights.</p>
                <ul>
                    <li>Multi-system integration</li>
                    <li>Real-time data synchronization</li>
                    <li>Custom dashboard creation</li>
                    <li>API development</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Achieve Operational Excellence</h2>
            <p>Transform your operations with our comprehensive excellence platform</p>
            <div class="cta-buttons">
                <a href="/contact" class="btn-primary">Start Optimization</a>
                <a href="/roi-calculator" class="btn-secondary">Calculate ROI</a>
            </div>
        </div>
    </div>
</section>

<style>
.excellence-areas {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.area-card {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: center;
    border-left: 5px solid #28a745;
}

.area-icon {
    font-size: 3em;
    margin-bottom: 20px;
}

.area-benefits {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 20px;
}

.benefit {
    background: #e8f5e8;
    color: #28a745;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9em;
    font-weight: bold;
}

.solutions {
    padding: 80px 0;
    background: #f8f9fa;
}

.solutions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.solution-item {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.solution-item h3 {
    color: #007bff;
    margin-bottom: 15px;
}

.solution-item ul {
    margin-top: 20px;
    list-style: none;
    padding: 0;
}

.solution-item li {
    padding: 8px 0;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 20px;
}

.solution-item li:before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #28a745;
    font-weight: bold;
}

.solution-item li:last-child {
    border-bottom: none;
}
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>