<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' | ' : '' ?>Crawling.Solutions - Advanced Data Intelligence</title>
    <meta name="description" content="<?= htmlspecialchars(isset($page_description) ? $page_description : 'Transform your ecommerce strategy with AI-powered crawling services. 500M+ URLs processed daily, 99.9% uptime SLA, Fortune 500 trusted.') ?>">
    <meta name="keywords" content="<?= htmlspecialchars(isset($page_keywords) ? $page_keywords : 'enterprise crawling, data intelligence, web scraping, ecommerce analytics, Fortune 500, China ecommerce, Tmall, Taobao, JD.com') ?>">
    <meta name="author" content="Crawling.Solutions">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://crawling.solutions<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">

    <!-- Performance & Security Headers -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#1a365d">
    <meta name="msapplication-TileColor" content="#1a365d">
    <meta name="format-detection" content="telephone=no">

    <!-- Open Graph Meta Tags -->
    <meta property="og:site_name" content="Crawling.Solutions">
    <meta property="og:title" content="<?= htmlspecialchars(isset($page_title) ? $page_title : 'Enterprise Crawling Services - Advanced Data Intelligence') ?>">
    <meta property="og:description" content="<?= htmlspecialchars(isset($page_description) ? $page_description : 'Transform your ecommerce strategy with AI-powered crawling services. 500M+ URLs processed daily, 99.9% uptime SLA.') ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://crawling.solutions<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
    <meta property="og:image" content="https://crawling.solutions/images/og-image.jpg">
    <meta property="og:image:alt" content="Crawling.Solutions - Enterprise Data Intelligence Platform">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@crawlingsol">
    <meta name="twitter:creator" content="@crawlingsol">
    <meta name="twitter:title" content="<?= htmlspecialchars(isset($page_title) ? $page_title : 'Enterprise Crawling Services - Advanced Data Intelligence') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars(isset($page_description) ? $page_description : 'Transform your ecommerce strategy with AI-powered crawling services. 500M+ URLs processed daily.') ?>">
    <meta name="twitter:image" content="https://crawling.solutions/images/twitter-card.jpg">
    <meta name="twitter:image:alt" content="Crawling.Solutions - Enterprise Data Intelligence Platform">

    <!-- Favicon and App Icons -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#1a365d">

    <!-- DNS Prefetch for External Resources -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">

    <!-- Preconnect for Critical Resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Critical CSS - Font Loading -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Main CSS (component-based architecture) -->
    <link rel="stylesheet" href="/assets/css/main.css">

    <!-- Critical JavaScript -->
    <script src="/assets/js/lazy-loader.js" defer></script>
    <script src="/assets/js/interactions.js" defer></script>
    <script src="/assets/js/sw-register.js" defer></script>

    <?php if (isset($additional_css)): ?>
        <?= $additional_css ?>
    <?php endif; ?>

    <!-- Structured Data for Organization -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Crawling.Solutions",
        "legalName": "Crawling Solutions Inc.",
        "url": "https://crawling.solutions",
        "logo": "https://crawling.solutions/images/logo.png",
        "description": "Enterprise-grade data intelligence platform for Fortune 500 companies. AI-powered web scraping and data extraction services.",
        "industry": "Data Intelligence & Web Scraping",
        "areaServed": "Worldwide",
        "serviceType": [
            "Enterprise Web Scraping",
            "Data Intelligence",
            "E-commerce Analytics",
            "China Marketplace Intelligence"
        ],
        "contactPoint": [{
            "@type": "ContactPoint",
            "telephone": "+1-555-CRAWL-DATA",
            "contactType": "sales",
            "availableLanguage": ["English", "Chinese"]
        }],
        "sameAs": [
            "https://linkedin.com/company/crawling-solutions",
            "https://twitter.com/crawlingsol"
        ]
    }
    </script>
</head>
<body <?= isset($body_class) ? 'class="' . $body_class . '"' : '' ?>>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Scroll Progress Indicator -->
    <div class="scroll-indicator" id="scrollIndicator"></div>

    <!-- Particle Background -->
    <div id="particles-js"></div>

    <!-- Animated Background Orbs -->
    <div class="background-orbs">
        <div class="orb"></div>
        <div class="orb"></div>
        <div class="orb"></div>
        <div class="orb"></div>
    </div>

    <!-- Skip to main content for accessibility -->
    <a href="#main" class="skip-to-main">Skip to main content</a>

    <!-- Header -->
    <header class="header" id="header">
        <nav class="navbar">
            <div class="container">
                <div class="flex-between">
                    <a href="/" class="navbar-brand" aria-label="Crawling.Solutions homepage">
                        Crawling.Solutions
                    </a>

                    <!-- Mobile menu toggle -->
                    <button class="mobile-menu-toggle"
                            type="button"
                            aria-label="Toggle navigation menu"
                            aria-expanded="false"
                            data-toggle="mobile-menu">
                        <span class="sr-only">Toggle navigation</span>
                        ☰
                    </button>

                    <!-- Navigation Menu -->
                    <ul class="navbar-nav" id="navbar-nav" role="menubar">
                        <li role="none">
                            <a href="/services"
                               class="nav-link"
                               role="menuitem">Services</a>
                        </li>
                        <li role="none">
                            <a href="/case-studies"
                               class="nav-link"
                               role="menuitem">Case Studies</a>
                        </li>
                        <li role="none">
                            <a href="/china-expertise"
                               class="nav-link"
                               role="menuitem">China Expertise</a>
                        </li>
                        <li role="none">
                            <a href="/industries"
                               class="nav-link"
                               role="menuitem">Industries</a>
                        </li>
                        <li role="none">
                            <a href="/pricing"
                               class="nav-link"
                               role="menuitem">Pricing</a>
                        </li>
                        <li role="none">
                            <a href="/resources"
                               class="nav-link"
                               role="menuitem">Resources</a>
                        </li>
                        <li role="none">
                            <a href="/contact"
                               class="btn btn-primary btn-sm"
                               role="menuitem"
                               aria-label="Contact us to get started">Get Started</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main content wrapper -->
    <main id="main" role="main">