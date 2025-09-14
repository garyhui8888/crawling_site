<?php
$page_title = "Enterprise Data Intelligence API Documentation - Developer Resources";
$page_description = "Comprehensive API documentation for enterprise data intelligence services. RESTful APIs, GraphQL endpoints, authentication, rate limits, and code examples for developers.";
$body_class = "resources-api-docs-page";

include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="hero-section api-hero">
        <div class="container">
            <div class="hero-content">
                <nav class="breadcrumb">
                    <a href="/resources">Resources</a> / <span>API Documentation</span>
                </nav>
                <h1>Enterprise API <span class="gradient-text">Documentation</span></h1>
                <p>Comprehensive developer resources for integrating enterprise data intelligence into your applications. RESTful APIs, GraphQL endpoints, and real-time streaming capabilities.</p>

                <div class="api-stats">
                    <div class="stat-item">
                        <div class="stat-number">99.9%</div>
                        <div class="stat-label">API Uptime</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">&lt;100ms</div>
                        <div class="stat-label">Response Time</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50M+</div>
                        <div class="stat-label">Monthly Requests</div>
                    </div>
                </div>

                <div class="api-actions">
                    <button class="btn btn-primary">Get API Key</button>
                    <button class="btn btn-outline">Try Interactive Demo</button>
                </div>
            </div>
        </div>
    </section>

    <!-- API Navigation -->
    <section class="api-nav-section">
        <div class="container">
            <nav class="api-nav">
                <div class="nav-section">
                    <h3>Getting Started</h3>
                    <ul>
                        <li><a href="#authentication">Authentication</a></li>
                        <li><a href="#rate-limits">Rate Limits</a></li>
                        <li><a href="#quick-start">Quick Start Guide</a></li>
                    </ul>
                </div>
                <div class="nav-section">
                    <h3>Core APIs</h3>
                    <ul>
                        <li><a href="#data-collection">Data Collection API</a></li>
                        <li><a href="#intelligence-api">Intelligence API</a></li>
                        <li><a href="#webhooks">Webhooks</a></li>
                    </ul>
                </div>
                <div class="nav-section">
                    <h3>Industry APIs</h3>
                    <ul>
                        <li><a href="#fashion-api">Fashion Intelligence</a></li>
                        <li><a href="#electronics-api">Electronics Data</a></li>
                        <li><a href="#automotive-api">Automotive Intelligence</a></li>
                    </ul>
                </div>
                <div class="nav-section">
                    <h3>Advanced</h3>
                    <ul>
                        <li><a href="#graphql">GraphQL API</a></li>
                        <li><a href="#streaming">Real-time Streaming</a></li>
                        <li><a href="#sdks">SDKs & Libraries</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </section>

    <!-- API Documentation Content -->
    <section class="api-docs-section">
        <div class="container">
            <div class="docs-layout">
                <div class="docs-sidebar">
                    <div class="sidebar-section">
                        <h4>Authentication</h4>
                        <ul class="sidebar-nav">
                            <li><a href="#api-keys">API Keys</a></li>
                            <li><a href="#oauth">OAuth 2.0</a></li>
                            <li><a href="#jwt">JWT Tokens</a></li>
                        </ul>
                    </div>
                    <div class="sidebar-section">
                        <h4>Core Endpoints</h4>
                        <ul class="sidebar-nav">
                            <li><a href="#products">Products</a></li>
                            <li><a href="#pricing">Pricing Data</a></li>
                            <li><a href="#inventory">Inventory</a></li>
                            <li><a href="#reviews">Reviews</a></li>
                        </ul>
                    </div>
                    <div class="sidebar-section">
                        <h4>Advanced Features</h4>
                        <ul class="sidebar-nav">
                            <li><a href="#batch">Batch Operations</a></li>
                            <li><a href="#filters">Advanced Filtering</a></li>
                            <li><a href="#analytics">Analytics</a></li>
                        </ul>
                    </div>
                </div>

                <div class="docs-content">
                    <section id="authentication" class="doc-section">
                        <h2>Authentication</h2>
                        <p>Our API uses API keys and OAuth 2.0 for secure authentication. All requests must be made over HTTPS.</p>

                        <div class="code-example">
                            <div class="code-header">
                                <span>HTTP Headers</span>
                                <button class="copy-btn" data-code="auth-example">Copy</button>
                            </div>
                            <pre><code id="auth-example">Authorization: Bearer YOUR_API_KEY
Content-Type: application/json
X-API-Version: 2024-01</code></pre>
                        </div>

                        <div class="endpoint-card">
                            <div class="endpoint-method get">GET</div>
                            <div class="endpoint-url">/api/v1/auth/validate</div>
                            <div class="endpoint-description">Validate your API key</div>
                        </div>
                    </section>

                    <section id="rate-limits" class="doc-section">
                        <h2>Rate Limits</h2>
                        <p>API rate limits vary by subscription tier to ensure optimal performance for all users.</p>

                        <div class="rate-limits-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Tier</th>
                                        <th>Requests/Hour</th>
                                        <th>Concurrent Requests</th>
                                        <th>Burst Limit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Strategic Intelligence</td>
                                        <td>10,000</td>
                                        <td>50</td>
                                        <td>200</td>
                                    </tr>
                                    <tr>
                                        <td>Operational Excellence</td>
                                        <td>50,000</td>
                                        <td>200</td>
                                        <td>1,000</td>
                                    </tr>
                                    <tr>
                                        <td>Innovation Partnership</td>
                                        <td>Unlimited</td>
                                        <td>1,000</td>
                                        <td>5,000</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section id="data-collection" class="doc-section">
                        <h2>Data Collection API</h2>
                        <p>Retrieve real-time product data, pricing information, and market intelligence across multiple platforms.</p>

                        <div class="endpoint-card">
                            <div class="endpoint-method get">GET</div>
                            <div class="endpoint-url">/api/v1/products</div>
                            <div class="endpoint-description">Get product data with advanced filtering</div>
                        </div>

                        <h3>Request Parameters</h3>
                        <div class="parameters-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Parameter</th>
                                        <th>Type</th>
                                        <th>Required</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>platform</td>
                                        <td>string</td>
                                        <td>Yes</td>
                                        <td>Target platform (amazon, ebay, shopify, etc.)</td>
                                    </tr>
                                    <tr>
                                        <td>category</td>
                                        <td>string</td>
                                        <td>No</td>
                                        <td>Product category filter</td>
                                    </tr>
                                    <tr>
                                        <td>limit</td>
                                        <td>integer</td>
                                        <td>No</td>
                                        <td>Number of results (max 1000)</td>
                                    </tr>
                                    <tr>
                                        <td>updated_since</td>
                                        <td>timestamp</td>
                                        <td>No</td>
                                        <td>Only return products updated since timestamp</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="code-example">
                            <div class="code-header">
                                <div class="code-tabs">
                                    <button class="tab-btn active" data-lang="curl">cURL</button>
                                    <button class="tab-btn" data-lang="javascript">JavaScript</button>
                                    <button class="tab-btn" data-lang="python">Python</button>
                                </div>
                                <button class="copy-btn" data-code="products-example">Copy</button>
                            </div>
                            <div class="code-content">
                                <pre class="code-block active" data-lang="curl"><code id="products-example">curl -X GET "https://api.crawlingintel.com/v1/products" \
  -H "Authorization: Bearer YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "platform": "amazon",
    "category": "electronics",
    "limit": 100,
    "updated_since": "2024-01-01T00:00:00Z"
  }'</code></pre>
                                <pre class="code-block" data-lang="javascript"><code>const response = await fetch('https://api.crawlingintel.com/v1/products', {
  method: 'GET',
  headers: {
    'Authorization': 'Bearer YOUR_API_KEY',
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    platform: 'amazon',
    category: 'electronics',
    limit: 100,
    updated_since: '2024-01-01T00:00:00Z'
  })
});

const data = await response.json();</code></pre>
                                <pre class="code-block" data-lang="python"><code>import requests

headers = {
    'Authorization': 'Bearer YOUR_API_KEY',
    'Content-Type': 'application/json'
}

data = {
    'platform': 'amazon',
    'category': 'electronics',
    'limit': 100,
    'updated_since': '2024-01-01T00:00:00Z'
}

response = requests.get(
    'https://api.crawlingintel.com/v1/products',
    headers=headers,
    json=data
)</code></pre>
                            </div>
                        </div>

                        <h3>Response Format</h3>
                        <div class="code-example">
                            <div class="code-header">
                                <span>JSON Response</span>
                                <button class="copy-btn" data-code="response-example">Copy</button>
                            </div>
                            <pre><code id="response-example">{
  "status": "success",
  "data": {
    "products": [
      {
        "id": "prod_12345",
        "title": "iPhone 15 Pro Max",
        "platform": "amazon",
        "url": "https://amazon.com/dp/B0CHX2F5QT",
        "price": {
          "current": 1199.99,
          "currency": "USD",
          "history": [
            {"date": "2024-01-15", "price": 1199.99},
            {"date": "2024-01-10", "price": 1249.99}
          ]
        },
        "availability": {
          "in_stock": true,
          "stock_level": "high",
          "estimated_restock": null
        },
        "reviews": {
          "rating": 4.6,
          "count": 15847,
          "sentiment": "positive"
        },
        "updated_at": "2024-01-15T10:30:00Z"
      }
    ],
    "pagination": {
      "page": 1,
      "per_page": 100,
      "total": 50000,
      "total_pages": 500
    }
  },
  "meta": {
    "request_id": "req_67890",
    "processing_time": "0.085s",
    "cached": false
  }
}</code></pre>
                        </div>
                    </section>

                    <section id="webhooks" class="doc-section">
                        <h2>Webhooks</h2>
                        <p>Receive real-time notifications when monitored data changes. Perfect for price alerts and inventory updates.</p>

                        <div class="webhook-events">
                            <h3>Available Events</h3>
                            <div class="event-list">
                                <div class="event-item">
                                    <div class="event-name">product.price_changed</div>
                                    <div class="event-description">Triggered when a product price changes beyond threshold</div>
                                </div>
                                <div class="event-item">
                                    <div class="event-name">product.stock_changed</div>
                                    <div class="event-description">Triggered when product availability changes</div>
                                </div>
                                <div class="event-item">
                                    <div class="event-name">product.review_added</div>
                                    <div class="event-description">Triggered when new reviews are detected</div>
                                </div>
                                <div class="event-item">
                                    <div class="event-name">competitor.new_product</div>
                                    <div class="event-description">Triggered when competitors launch new products</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section id="graphql" class="doc-section">
                        <h2>GraphQL API</h2>
                        <p>Use our GraphQL endpoint for flexible data querying with precise field selection and nested relationships.</p>

                        <div class="endpoint-card">
                            <div class="endpoint-method post">POST</div>
                            <div class="endpoint-url">/graphql</div>
                            <div class="endpoint-description">GraphQL endpoint for flexible queries</div>
                        </div>

                        <div class="code-example">
                            <div class="code-header">
                                <span>GraphQL Query</span>
                                <button class="copy-btn" data-code="graphql-example">Copy</button>
                            </div>
                            <pre><code id="graphql-example">query GetProductData($platform: String!, $category: String) {
  products(platform: $platform, category: $category, limit: 10) {
    id
    title
    price {
      current
      currency
      history(days: 30) {
        date
        price
      }
    }
    availability {
      inStock
      stockLevel
    }
    reviews {
      rating
      count
      recentReviews(limit: 5) {
        text
        rating
        date
      }
    }
  }
}</code></pre>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>

    <!-- SDKs Section -->
    <section class="sdks-section">
        <div class="container">
            <h2>Official SDKs & Libraries</h2>
            <div class="sdks-grid">
                <div class="sdk-card">
                    <div class="sdk-icon">🐍</div>
                    <h3>Python SDK</h3>
                    <p>Full-featured Python library with async support and built-in retry logic.</p>
                    <div class="sdk-install">
                        <code>pip install crawlingintel-python</code>
                        <button class="copy-btn">Copy</button>
                    </div>
                    <a href="#" class="sdk-link">View Documentation →</a>
                </div>

                <div class="sdk-card">
                    <div class="sdk-icon">📜</div>
                    <h3>Node.js SDK</h3>
                    <p>TypeScript-first Node.js library with comprehensive type definitions.</p>
                    <div class="sdk-install">
                        <code>npm install @crawlingintel/node</code>
                        <button class="copy-btn">Copy</button>
                    </div>
                    <a href="#" class="sdk-link">View Documentation →</a>
                </div>

                <div class="sdk-card">
                    <div class="sdk-icon">☕</div>
                    <h3>Java SDK</h3>
                    <p>Enterprise Java library with Spring Boot integration and connection pooling.</p>
                    <div class="sdk-install">
                        <code>implementation 'com.crawlingintel:java-sdk:1.0.0'</code>
                        <button class="copy-btn">Copy</button>
                    </div>
                    <a href="#" class="sdk-link">View Documentation →</a>
                </div>

                <div class="sdk-card">
                    <div class="sdk-icon">🚀</div>
                    <h3>Go SDK</h3>
                    <p>High-performance Go library optimized for concurrent operations.</p>
                    <div class="sdk-install">
                        <code>go get github.com/crawlingintel/go-sdk</code>
                        <button class="copy-btn">Copy</button>
                    </div>
                    <a href="#" class="sdk-link">View Documentation →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Demo Section -->
    <section class="demo-section">
        <div class="container">
            <h2>Try Our API</h2>
            <div class="demo-interface">
                <div class="demo-controls">
                    <h3>API Explorer</h3>
                    <form class="demo-form">
                        <div class="form-group">
                            <label>Endpoint</label>
                            <select class="demo-select">
                                <option value="/api/v1/products">GET /api/v1/products</option>
                                <option value="/api/v1/pricing">GET /api/v1/pricing</option>
                                <option value="/api/v1/reviews">GET /api/v1/reviews</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Platform</label>
                            <select class="demo-select">
                                <option value="amazon">Amazon</option>
                                <option value="ebay">eBay</option>
                                <option value="shopify">Shopify</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <input type="text" class="demo-input" placeholder="electronics">
                        </div>
                        <button type="button" class="btn btn-primary demo-btn">Send Request</button>
                    </form>
                </div>
                <div class="demo-response">
                    <h3>Response</h3>
                    <div class="response-container">
                        <pre><code id="demo-response">{
  "status": "success",
  "message": "Click 'Send Request' to see live API response"
}</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.api-hero {
    background: linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%);
    padding: 6rem 0;
    position: relative;
    overflow: hidden;
}

.api-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="api" patternUnits="userSpaceOnUse" width="30" height="30"><rect x="10" y="10" width="10" height="2" fill="%23ffffff08"/><rect x="10" y="18" width="6" height="2" fill="%23ffffff06"/><circle cx="25" cy="15" r="1" fill="%23ffffff05"/></pattern></defs><rect width="100" height="100" fill="url(%23api)"/></svg>');
}

.api-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 2rem;
    margin: 3rem 0;
    max-width: 500px;
}

.api-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.api-nav-section {
    padding: 3rem 0;
    background: #f0fdf4;
    border-bottom: 1px solid #d1fae5;
}

.api-nav {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
}

.nav-section h3 {
    color: #065f46;
    font-weight: 700;
    margin-bottom: 1rem;
}

.nav-section ul {
    list-style: none;
}

.nav-section ul li {
    margin-bottom: 0.5rem;
}

.nav-section ul li a {
    color: #059669;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.nav-section ul li a:hover {
    color: #047857;
}

.api-docs-section {
    padding: 6rem 0;
}

.docs-layout {
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 4rem;
}

.docs-sidebar {
    background: #f8fafc;
    padding: 2rem;
    border-radius: 15px;
    height: fit-content;
    position: sticky;
    top: 2rem;
}

.sidebar-section {
    margin-bottom: 2rem;
}

.sidebar-section h4 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 1rem;
    font-size: 1rem;
}

.sidebar-nav {
    list-style: none;
}

.sidebar-nav li {
    margin-bottom: 0.5rem;
}

.sidebar-nav a {
    color: #64748b;
    text-decoration: none;
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.sidebar-nav a:hover {
    color: #059669;
}

.docs-content {
    max-width: none;
}

.doc-section {
    margin-bottom: 4rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid #e2e8f0;
}

.doc-section h2 {
    color: #2c3e50;
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 1rem;
}

.doc-section h3 {
    color: #2c3e50;
    font-size: 1.4rem;
    font-weight: 700;
    margin: 2rem 0 1rem;
}

.endpoint-card {
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    padding: 1.5rem;
    margin: 2rem 0;
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.endpoint-method {
    padding: 0.3rem 0.8rem;
    border-radius: 5px;
    font-weight: 700;
    font-size: 0.8rem;
    color: white;
}

.endpoint-method.get {
    background: #10b981;
}

.endpoint-method.post {
    background: #f59e0b;
}

.endpoint-url {
    font-family: 'Courier New', monospace;
    font-weight: 600;
    color: #2c3e50;
    flex: 1;
}

.endpoint-description {
    color: #64748b;
    font-size: 0.9rem;
}

.code-example {
    background: #1f2937;
    border-radius: 10px;
    margin: 2rem 0;
    overflow: hidden;
}

.code-header {
    background: #374151;
    padding: 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.code-tabs {
    display: flex;
    gap: 0.5rem;
}

.tab-btn {
    padding: 0.3rem 0.8rem;
    background: transparent;
    border: 1px solid #4b5563;
    border-radius: 5px;
    color: #d1d5db;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tab-btn.active,
.tab-btn:hover {
    background: #059669;
    border-color: #059669;
    color: white;
}

.copy-btn {
    padding: 0.3rem 0.8rem;
    background: #059669;
    border: none;
    border-radius: 5px;
    color: white;
    font-size: 0.8rem;
    cursor: pointer;
}

.code-block {
    display: none;
    margin: 0;
    padding: 2rem;
    background: #1f2937;
    color: #d1d5db;
    font-family: 'Courier New', monospace;
    font-size: 0.9rem;
    line-height: 1.5;
    overflow-x: auto;
}

.code-block.active {
    display: block;
}

.parameters-table,
.rate-limits-table {
    margin: 2rem 0;
    overflow-x: auto;
}

.parameters-table table,
.rate-limits-table table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.parameters-table th,
.rate-limits-table th {
    background: #f8fafc;
    padding: 1rem;
    text-align: left;
    font-weight: 700;
    color: #2c3e50;
    border-bottom: 2px solid #e2e8f0;
}

.parameters-table td,
.rate-limits-table td {
    padding: 1rem;
    border-bottom: 1px solid #e2e8f0;
    color: #64748b;
}

.parameters-table td:first-child {
    font-family: 'Courier New', monospace;
    font-weight: 600;
    color: #059669;
}

.webhook-events {
    margin: 2rem 0;
}

.event-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.event-item {
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    padding: 1.5rem;
}

.event-name {
    font-family: 'Courier New', monospace;
    font-weight: 700;
    color: #059669;
    margin-bottom: 0.5rem;
}

.event-description {
    color: #64748b;
}

.sdks-section {
    padding: 6rem 0;
    background: #f0fdf4;
}

.sdks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.sdk-card {
    background: white;
    padding: 2.5rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(5, 150, 105, 0.1);
    text-align: center;
    transition: transform 0.3s ease;
}

.sdk-card:hover {
    transform: translateY(-5px);
}

.sdk-icon {
    font-size: 3rem;
    margin-bottom: 1.5rem;
}

.sdk-card h3 {
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 1rem;
}

.sdk-install {
    background: #1f2937;
    color: #d1d5db;
    padding: 1rem;
    border-radius: 8px;
    font-family: 'Courier New', monospace;
    font-size: 0.9rem;
    margin: 1.5rem 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.sdk-link {
    color: #059669;
    font-weight: 600;
    text-decoration: none;
}

.demo-section {
    padding: 6rem 0;
}

.demo-interface {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-top: 3rem;
}

.demo-controls {
    background: #f8fafc;
    padding: 2rem;
    border-radius: 15px;
}

.demo-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    font-weight: 600;
    color: #2c3e50;
}

.demo-select,
.demo-input {
    padding: 0.8rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
}

.demo-response {
    background: #1f2937;
    padding: 2rem;
    border-radius: 15px;
    color: white;
}

.response-container {
    margin-top: 1rem;
}

.response-container pre {
    margin: 0;
    background: transparent;
    color: #d1d5db;
    font-family: 'Courier New', monospace;
}

@media (max-width: 1024px) {
    .docs-layout {
        grid-template-columns: 1fr;
        gap: 2rem;
    }

    .docs-sidebar {
        position: static;
        order: -1;
    }

    .demo-interface {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .api-nav {
        grid-template-columns: 1fr;
    }

    .endpoint-card {
        flex-direction: column;
        align-items: flex-start;
    }

    .sdks-grid {
        grid-template-columns: 1fr;
    }

    .sdk-install {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>

<script>
// Code tab switching
document.querySelectorAll('.code-tabs').forEach(tabsContainer => {
    const tabs = tabsContainer.querySelectorAll('.tab-btn');
    const codeBlocks = tabsContainer.closest('.code-example').querySelectorAll('.code-block');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const lang = tab.getAttribute('data-lang');

            // Update active tab
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            // Show corresponding code block
            codeBlocks.forEach(block => {
                block.classList.remove('active');
                if (block.getAttribute('data-lang') === lang) {
                    block.classList.add('active');
                }
            });
        });
    });
});

// Copy to clipboard functionality
document.querySelectorAll('.copy-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const codeId = this.getAttribute('data-code');
        let textToCopy;

        if (codeId) {
            textToCopy = document.getElementById(codeId).textContent;
        } else {
            // For SDK install commands
            const sdkInstall = this.closest('.sdk-install');
            if (sdkInstall) {
                textToCopy = sdkInstall.querySelector('code').textContent;
            }
        }

        if (textToCopy) {
            navigator.clipboard.writeText(textToCopy).then(() => {
                const originalText = this.textContent;
                this.textContent = 'Copied!';
                setTimeout(() => {
                    this.textContent = originalText;
                }, 2000);
            });
        }
    });
});

// Demo API explorer
document.querySelector('.demo-btn').addEventListener('click', function() {
    const responseContainer = document.querySelector('#demo-response');

    // Simulate API call
    responseContainer.textContent = 'Loading...';

    setTimeout(() => {
        const mockResponse = {
            status: "success",
            data: {
                products: [
                    {
                        id: "demo_12345",
                        title: "Sample Product - iPhone 15 Pro",
                        platform: "amazon",
                        price: {
                            current: 1199.99,
                            currency: "USD"
                        },
                        availability: {
                            in_stock: true,
                            stock_level: "high"
                        },
                        reviews: {
                            rating: 4.6,
                            count: 15847
                        }
                    }
                ]
            },
            meta: {
                request_id: "demo_req_" + Math.random().toString(36).substr(2, 9),
                processing_time: "0.089s"
            }
        };

        responseContainer.textContent = JSON.stringify(mockResponse, null, 2);
    }, 1500);
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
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

// API key generation simulation
document.querySelector('.api-actions .btn-primary').addEventListener('click', function() {
    alert('API key generation would redirect to developer dashboard. Sign up for enterprise access.');
});
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>