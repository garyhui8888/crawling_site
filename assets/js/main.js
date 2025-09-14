/**
 * Enterprise Crawling Services - Main JavaScript
 * Performance-optimized with lazy loading and accessibility features
 */

class CrawlingApp {
    constructor() {
        this.isTouch = 'ontouchstart' in window;
        this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.intersectionObserver = null;
        this.navToggle = null;
        this.navMenu = null;

        this.init();
    }

    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.initializeApp());
        } else {
            this.initializeApp();
        }
    }

    initializeApp() {
        console.log('🕸️ Crawling.Solutions - Initializing App');

        // Core functionality
        this.initializeNavigation();
        this.initializeSmoothScrolling();
        this.initializeFormHandling();
        this.initializeScrollAnimations();
        this.initializePerformanceMonitoring();
        this.initializeAccessibility();

        // Optional features (loaded only when needed)
        this.initializeOptionalFeatures();

        console.log('✅ Crawling.Solutions - App Initialized');
    }

    /**
     * Initialize navigation functionality
     */
    initializeNavigation() {
        this.navToggle = document.querySelector('.nav-toggle');
        this.navMenu = document.querySelector('.nav-links');

        if (this.navToggle && this.navMenu) {
            // Create toggle button if it doesn't exist
            if (!this.navToggle.innerHTML) {
                this.navToggle.innerHTML = '<span></span><span></span><span></span>';
                this.navToggle.setAttribute('aria-label', 'Toggle navigation menu');
                this.navToggle.setAttribute('aria-expanded', 'false');
            }

            this.navToggle.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleMobileMenu();
            });

            // Close menu when clicking outside
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.nav') && this.navMenu.classList.contains('active')) {
                    this.closeMobileMenu();
                }
            });

            // Close menu on escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.navMenu.classList.contains('active')) {
                    this.closeMobileMenu();
                }
            });
        }

        // Header scroll effect
        this.initializeHeaderScroll();
    }

    toggleMobileMenu() {
        const isActive = this.navMenu.classList.contains('active');

        if (isActive) {
            this.closeMobileMenu();
        } else {
            this.openMobileMenu();
        }
    }

    openMobileMenu() {
        this.navMenu.classList.add('active');
        this.navToggle.classList.add('active');
        this.navToggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden'; // Prevent background scroll
    }

    closeMobileMenu() {
        this.navMenu.classList.remove('active');
        this.navToggle.classList.remove('active');
        this.navToggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = ''; // Restore scroll
    }

    /**
     * Initialize header scroll effects
     */
    initializeHeaderScroll() {
        const header = document.getElementById('header');
        const scrollIndicator = document.getElementById('scrollIndicator');

        if (!header) return;

        let ticking = false;

        const updateHeader = () => {
            const scrolled = window.pageYOffset;

            // Header scroll effect
            if (scrolled > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }

            // Scroll indicator
            if (scrollIndicator) {
                const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
                const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scrolledPercent = (winScroll / height) * 100;
                scrollIndicator.style.width = scrolledPercent + '%';
            }

            ticking = false;
        };

        const requestTick = () => {
            if (!ticking) {
                requestAnimationFrame(updateHeader);
                ticking = true;
            }
        };

        window.addEventListener('scroll', requestTick, { passive: true });
    }

    /**
     * Initialize smooth scrolling for anchor links
     */
    initializeSmoothScrolling() {
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a[href^="#"]');
            if (!link) return;

            const href = link.getAttribute('href');
            if (href === '#') return;

            const target = document.querySelector(href);
            if (!target) return;

            e.preventDefault();

            // Close mobile menu if open
            if (this.navMenu && this.navMenu.classList.contains('active')) {
                this.closeMobileMenu();
            }

            // Smooth scroll to target
            const headerHeight = document.querySelector('.header')?.offsetHeight || 0;
            const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 20;

            window.scrollTo({
                top: targetPosition,
                behavior: this.reducedMotion ? 'auto' : 'smooth'
            });

            // Update focus for accessibility
            setTimeout(() => {
                target.setAttribute('tabindex', '-1');
                target.focus();
            }, this.reducedMotion ? 0 : 500);
        });
    }

    /**
     * Initialize form handling
     */
    initializeFormHandling() {
        // Contact form handling
        const contactForms = document.querySelectorAll('form[action*="contact"], .contact-form');
        contactForms.forEach(form => {
            form.addEventListener('submit', (e) => this.handleContactForm(e));
        });

        // ROI Calculator (if present)
        const roiForm = document.getElementById('roiCalculator');
        if (roiForm) {
            roiForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.calculateROI();
            });
        }

        // Button loading states
        this.initializeButtonLoadingStates();
    }

    handleContactForm(e) {
        e.preventDefault();
        const form = e.target;
        const submitButton = form.querySelector('button[type="submit"], input[type="submit"]');

        // Validate form (basic)
        if (!this.validateForm(form)) {
            return;
        }

        // Show loading state
        if (submitButton) {
            this.setButtonLoading(submitButton, true);
        }

        // Simulate API call (replace with actual form submission)
        setTimeout(() => {
            this.showNotification('Thank you for your interest! Our team will contact you within 24 hours.', 'success');
            form.reset();

            if (submitButton) {
                this.setButtonLoading(submitButton, false);
            }
        }, 1500);
    }

    validateForm(form) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            const value = field.value.trim();
            const fieldWrapper = field.closest('.form-group');

            // Remove previous error states
            fieldWrapper?.classList.remove('error');
            const existingError = fieldWrapper?.querySelector('.field-error');
            existingError?.remove();

            if (!value) {
                isValid = false;
                fieldWrapper?.classList.add('error');

                const errorMsg = document.createElement('div');
                errorMsg.className = 'field-error';
                errorMsg.textContent = `${field.getAttribute('placeholder') || 'This field'} is required`;
                fieldWrapper?.appendChild(errorMsg);
            }
        });

        return isValid;
    }

    initializeButtonLoadingStates() {
        const buttons = document.querySelectorAll('button[type="submit"]');
        buttons.forEach(button => {
            // Store original content
            button.dataset.originalText = button.textContent;
        });
    }

    setButtonLoading(button, loading) {
        if (loading) {
            button.dataset.originalText = button.textContent;
            button.textContent = 'Processing...';
            button.disabled = true;
            button.classList.add('loading');
        } else {
            button.textContent = button.dataset.originalText || 'Submit';
            button.disabled = false;
            button.classList.remove('loading');
        }
    }

    /**
     * Initialize scroll animations with Intersection Observer
     */
    initializeScrollAnimations() {
        if (this.reducedMotion) return;

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        this.intersectionObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    // Stop observing once animated
                    this.intersectionObserver.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe elements for animation
        const animateElements = document.querySelectorAll('.card, .stat-card, .service-card, .feature-card, .case-card');
        animateElements.forEach(el => {
            el.classList.add('animate-on-scroll');
            this.intersectionObserver.observe(el);
        });
    }

    /**
     * Initialize accessibility features
     */
    initializeAccessibility() {
        // Skip to main content link
        this.addSkipToMainLink();

        // Focus management for dropdowns
        this.initializeDropdownAccessibility();

        // Announce dynamic content changes
        this.createAnnouncer();

        // Keyboard navigation improvements
        this.initializeKeyboardNavigation();
    }

    addSkipToMainLink() {
        const skipLink = document.createElement('a');
        skipLink.href = '#main';
        skipLink.textContent = 'Skip to main content';
        skipLink.className = 'skip-to-main';
        document.body.insertBefore(skipLink, document.body.firstChild);
    }

    initializeDropdownAccessibility() {
        const dropdowns = document.querySelectorAll('.dropdown');
        dropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('a');
            const menu = dropdown.querySelector('.dropdown-menu');

            if (!trigger || !menu) return;

            trigger.setAttribute('aria-haspopup', 'true');
            trigger.setAttribute('aria-expanded', 'false');
            menu.setAttribute('role', 'menu');

            // Keyboard navigation
            trigger.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.toggleDropdown(dropdown);
                }
            });
        });
    }

    createAnnouncer() {
        const announcer = document.createElement('div');
        announcer.id = 'announcer';
        announcer.setAttribute('aria-live', 'polite');
        announcer.setAttribute('aria-atomic', 'true');
        announcer.className = 'sr-only';
        document.body.appendChild(announcer);

        this.announcer = announcer;
    }

    announce(message) {
        if (this.announcer) {
            this.announcer.textContent = message;
        }
    }

    initializeKeyboardNavigation() {
        // Enhanced tab navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Tab') {
                document.body.classList.add('keyboard-navigation');
            }
        });

        document.addEventListener('mousedown', () => {
            document.body.classList.remove('keyboard-navigation');
        });
    }

    /**
     * Initialize performance monitoring
     */
    initializePerformanceMonitoring() {
        // Core Web Vitals monitoring
        if ('web-vital' in window) {
            this.initializeCoreWebVitals();
        }

        // Performance observer for long tasks
        if ('PerformanceObserver' in window) {
            try {
                const longTaskObserver = new PerformanceObserver(list => {
                    list.getEntries().forEach(entry => {
                        if (entry.duration > 50) {
                            console.warn('Long task detected:', entry);
                        }
                    });
                });
                longTaskObserver.observe({ entryTypes: ['longtask'] });
            } catch (e) {
                // PerformanceObserver not supported in this browser
            }
        }

        // Page load performance
        window.addEventListener('load', () => {
            setTimeout(() => this.reportPageLoadPerformance(), 0);
        });
    }

    reportPageLoadPerformance() {
        if (!('performance' in window)) return;

        const perfData = performance.getEntriesByType('navigation')[0];
        if (!perfData) return;

        const metrics = {
            loadTime: Math.round(perfData.loadEventEnd - perfData.fetchStart),
            domReady: Math.round(perfData.domContentLoadedEventEnd - perfData.fetchStart),
            firstByte: Math.round(perfData.responseStart - perfData.fetchStart),
            firstPaint: this.getFirstPaintTime(),
            firstContentfulPaint: this.getFirstContentfulPaintTime()
        };

        console.group('📊 Page Performance Metrics');
        console.log('Load Time:', metrics.loadTime + 'ms');
        console.log('DOM Ready:', metrics.domReady + 'ms');
        console.log('Time to First Byte:', metrics.firstByte + 'ms');
        if (metrics.firstPaint) console.log('First Paint:', metrics.firstPaint + 'ms');
        if (metrics.firstContentfulPaint) console.log('First Contentful Paint:', metrics.firstContentfulPaint + 'ms');
        console.groupEnd();
    }

    getFirstPaintTime() {
        const paintEntries = performance.getEntriesByType('paint');
        const firstPaint = paintEntries.find(entry => entry.name === 'first-paint');
        return firstPaint ? Math.round(firstPaint.startTime) : null;
    }

    getFirstContentfulPaintTime() {
        const paintEntries = performance.getEntriesByType('paint');
        const firstContentfulPaint = paintEntries.find(entry => entry.name === 'first-contentful-paint');
        return firstContentfulPaint ? Math.round(firstContentfulPaint.startTime) : null;
    }

    /**
     * Initialize optional features that can be loaded later
     */
    initializeOptionalFeatures() {
        // Initialize animations library when needed
        setTimeout(() => {
            if (window.lazyLoader) {
                window.lazyLoader.load('aos');
            }
        }, 1000);

        // Initialize particles only on homepage
        if (document.body.classList.contains('homepage') && window.innerWidth > 768) {
            setTimeout(() => {
                if (window.lazyLoader) {
                    window.lazyLoader.load('tsparticles');
                }
            }, 2000);
        }
    }

    /**
     * ROI Calculator functionality
     */
    calculateROI() {
        const formData = new FormData(document.getElementById('roiCalculator'));
        const data = Object.fromEntries(formData);

        // Enhanced calculation logic
        const revenue = parseFloat(data.annualRevenue) || 0;
        const dataVolume = parseFloat(data.dataVolume) || 1;
        const currentCosts = parseFloat(data.currentCosts) || 0;

        // Calculate savings based on multiple factors
        const efficiencyGains = revenue * 0.12; // 12% efficiency gains
        const costSavings = currentCosts * 0.35; // 35% cost reduction
        const newRevenue = revenue * 0.08; // 8% new revenue opportunities
        const totalBenefits = efficiencyGains + costSavings + newRevenue;

        const investment = Math.min(500000, revenue * 0.001); // Investment scales with revenue
        const roi = ((totalBenefits - investment) / investment) * 100;

        // Display results with animation
        this.displayROIResults({
            roi: Math.round(roi),
            totalBenefits: totalBenefits,
            investment: investment,
            paybackPeriod: Math.round(investment / (totalBenefits / 12))
        });
    }

    displayROIResults(results) {
        const resultsPanel = document.getElementById('results-panel');
        if (!resultsPanel) return;

        // Update results
        const roiElement = document.getElementById('total-roi');
        const benefitsElement = document.getElementById('annual-benefits');
        const paybackElement = document.getElementById('payback-period');

        if (roiElement) roiElement.textContent = results.roi + '%';
        if (benefitsElement) benefitsElement.textContent = '$' + this.formatNumber(results.totalBenefits);
        if (paybackElement) paybackElement.textContent = results.paybackPeriod + ' months';

        // Show results with animation
        resultsPanel.style.display = 'block';
        resultsPanel.scrollIntoView({ behavior: 'smooth' });

        // Announce results for screen readers
        this.announce(`ROI calculation complete. Projected ROI: ${results.roi}%. Annual benefits: $${this.formatNumber(results.totalBenefits)}.`);
    }

    /**
     * Utility function to format numbers
     */
    formatNumber(num) {
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        } else if (num >= 1000) {
            return (num / 1000).toFixed(0) + 'K';
        }
        return num.toLocaleString();
    }

    /**
     * Show notification to user
     */
    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        notification.setAttribute('role', 'alert');

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => notification.classList.add('show'), 10);

        // Remove after delay
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 5000);

        // Announce for screen readers
        this.announce(message);
    }
}

// Initialize the application
const crawlingApp = new CrawlingApp();

// Export for global access
window.CrawlingApp = crawlingApp;