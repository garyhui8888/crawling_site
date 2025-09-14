<?php
$page_title = "Page Not Found - 404 Error";
$page_description = "The page you're looking for could not be found. Explore our enterprise crawling services and solutions.";
$body_class = "error-page";

include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php';
?>

<main class="main-content">
    <section class="error-section">
        <div class="container">
            <div class="error-content">
                <div class="error-visual">
                    <div class="error-code">404</div>
                    <div class="error-icon">🕸️</div>
                </div>
                <h1>Page Not Found</h1>
                <p>The page you're looking for seems to have vanished into the data void. Let's get you back on track.</p>

                <div class="error-actions">
                    <a href="/" class="btn btn-primary">Return Home</a>
                    <a href="/services" class="btn btn-outline">Explore Services</a>
                </div>

                <div class="helpful-links">
                    <h3>Popular Pages:</h3>
                    <ul>
                        <li><a href="/services">Our Services</a></li>
                        <li><a href="/case-studies">Case Studies</a></li>
                        <li><a href="/china-expertise">China Expertise</a></li>
                        <li><a href="/contact">Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.main-content {
    padding-top: 80px;
}

.error-section {
    min-height: 80vh;
    display: flex;
    align-items: center;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.error-content {
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.error-visual {
    position: relative;
    margin-bottom: 2rem;
}

.error-code {
    font-size: 8rem;
    font-weight: 900;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
}

.error-icon {
    font-size: 4rem;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translate(-50%, -50%) translateY(0px); }
    50% { transform: translate(-50%, -50%) translateY(-20px); }
}

.error-content h1 {
    font-size: 2.5rem;
    font-weight: 800;
    color: #2c3e50;
    margin-bottom: 1rem;
}

.error-content p {
    font-size: 1.2rem;
    color: #7f8c8d;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.error-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-bottom: 3rem;
    flex-wrap: wrap;
}

.helpful-links {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    text-align: left;
}

.helpful-links h3 {
    color: #2c3e50;
    margin-bottom: 1rem;
    text-align: center;
}

.helpful-links ul {
    list-style: none;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 0.5rem;
}

.helpful-links ul li a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.helpful-links ul li a:hover {
    color: #764ba2;
}

@media (max-width: 768px) {
    .error-code {
        font-size: 6rem;
    }

    .error-content h1 {
        font-size: 2rem;
    }

    .error-actions {
        flex-direction: column;
        align-items: center;
    }

    .helpful-links ul {
        grid-template-columns: 1fr;
        text-align: center;
    }
}
</style>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>