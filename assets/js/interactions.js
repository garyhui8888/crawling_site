/**
 * Advanced JavaScript Interactions
 * Enhanced user experience with modern web interactions
 */

class CrawlingInteractions {
    constructor() {
        this.init();
        this.setupScrollReveal();
        this.setupMagneticHover();
        this.setupParallax();
        this.setupFormEnhancements();
        this.setupImageLazyLoading();
        this.setupInfiniteScroll();
        this.setupSearchFunctionality();
    }

    init() {
        // Initialize intersection observer for scroll animations
        this.observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        this.scrollObserver = new IntersectionObserver(
            this.handleIntersection.bind(this),
            this.observerOptions
        );

        // Setup scroll reveal elements
        document.querySelectorAll('.scroll-reveal, .scroll-reveal-left, .scroll-reveal-right')
            .forEach(el => this.scrollObserver.observe(el));
    }

    handleIntersection(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                this.scrollObserver.unobserve(entry.target);
            }
        });
    }

    setupScrollReveal() {
        // Stagger animations for children
        document.querySelectorAll('.stagger-children').forEach(parent => {
            const children = parent.children;
            Array.from(children).forEach((child, index) => {
                child.style.setProperty('--stagger-delay', `${index * 0.1}s`);
            });
        });

        // Progress indicator
        const progressBar = document.createElement('div');
        progressBar.className = 'scroll-progress';
        progressBar.innerHTML = '<div class="scroll-progress-fill"></div>';
        document.body.appendChild(progressBar);

        const progressFill = progressBar.querySelector('.scroll-progress-fill');

        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollTop / docHeight) * 100;
            progressFill.style.width = `${scrollPercent}%`;
        });
    }

    setupMagneticHover() {
        document.querySelectorAll('.magnetic-hover').forEach(element => {
            element.addEventListener('mousemove', (e) => {
                const rect = element.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2;
                const y = e.clientY - rect.top - rect.height / 2;

                const moveX = x * 0.1;
                const moveY = y * 0.1;

                element.style.transform = `translate(${moveX}px, ${moveY}px)`;
            });

            element.addEventListener('mouseleave', () => {
                element.style.transform = 'translate(0, 0)';
            });
        });
    }

    setupParallax() {
        const parallaxElements = document.querySelectorAll('[data-parallax]');

        if (parallaxElements.length === 0) return;

        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;

            parallaxElements.forEach(element => {
                const speed = element.dataset.parallax || 0.5;
                const yPos = -(scrolled * speed);
                element.style.transform = `translateY(${yPos}px)`;
            });
        });
    }

    setupFormEnhancements() {
        // Enhanced form validation and UX
        document.querySelectorAll('form').forEach(form => {
            this.enhanceForm(form);
        });

        // Floating labels
        document.querySelectorAll('.floating-label-input').forEach(input => {
            this.setupFloatingLabel(input);
        });
    }

    enhanceForm(form) {
        const inputs = form.querySelectorAll('input, textarea, select');

        inputs.forEach(input => {
            // Real-time validation
            input.addEventListener('blur', () => this.validateField(input));
            input.addEventListener('input', () => this.clearErrors(input));

            // Auto-resize textarea
            if (input.tagName.toLowerCase() === 'textarea') {
                input.addEventListener('input', () => {
                    input.style.height = 'auto';
                    input.style.height = input.scrollHeight + 'px';
                });
            }
        });

        // Form submission with loading state
        form.addEventListener('submit', (e) => {
            if (!this.validateForm(form)) {
                e.preventDefault();
                return;
            }

            this.showFormLoading(form);
        });
    }

    setupFloatingLabel(input) {
        const label = input.previousElementSibling;
        if (!label || label.tagName.toLowerCase() !== 'label') return;

        const checkValue = () => {
            if (input.value || input === document.activeElement) {
                label.classList.add('floating');
            } else {
                label.classList.remove('floating');
            }
        };

        input.addEventListener('focus', checkValue);
        input.addEventListener('blur', checkValue);
        input.addEventListener('input', checkValue);

        // Initial check
        checkValue();
    }

    validateField(field) {
        const value = field.value.trim();
        const type = field.type;
        let isValid = true;
        let message = '';

        // Clear previous errors
        this.clearErrors(field);

        // Required field validation
        if (field.hasAttribute('required') && !value) {
            isValid = false;
            message = 'This field is required';
        }

        // Email validation
        if (type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                message = 'Please enter a valid email address';
            }
        }

        // Phone validation
        if (type === 'tel' && value) {
            const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
            if (!phoneRegex.test(value.replace(/[\s\-\(\)]/g, ''))) {
                isValid = false;
                message = 'Please enter a valid phone number';
            }
        }

        // URL validation
        if (type === 'url' && value) {
            try {
                new URL(value);
            } catch {
                isValid = false;
                message = 'Please enter a valid URL';
            }
        }

        if (!isValid) {
            this.showFieldError(field, message);
        }

        return isValid;
    }

    validateForm(form) {
        const fields = form.querySelectorAll('input[required], textarea[required], select[required]');
        let isValid = true;

        fields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });

        return isValid;
    }

    showFieldError(field, message) {
        field.classList.add('error');

        let errorElement = field.parentNode.querySelector('.field-error');
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'field-error';
            field.parentNode.appendChild(errorElement);
        }

        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }

    clearErrors(field) {
        field.classList.remove('error');
        const errorElement = field.parentNode.querySelector('.field-error');
        if (errorElement) {
            errorElement.style.display = 'none';
        }
    }

    showFormLoading(form) {
        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.classList.add('loading');
            submitButton.disabled = true;

            const originalText = submitButton.textContent;
            submitButton.innerHTML = '<span class="spinner"></span> Processing...';

            // Reset after 3 seconds (replace with actual form processing)
            setTimeout(() => {
                submitButton.classList.remove('loading');
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            }, 3000);
        }
    }

    setupImageLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    }

    setupInfiniteScroll() {
        const infiniteContainers = document.querySelectorAll('.infinite-scroll');

        infiniteContainers.forEach(container => {
            const loadMore = () => {
                // Simulate loading more content
                const loader = container.querySelector('.loading-indicator');
                if (loader) loader.style.display = 'block';

                // Replace with actual API call
                setTimeout(() => {
                    if (loader) loader.style.display = 'none';
                    // Add more content here
                }, 1000);
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        loadMore();
                    }
                });
            }, { threshold: 1.0 });

            const sentinel = container.querySelector('.scroll-sentinel');
            if (sentinel) {
                observer.observe(sentinel);
            }
        });
    }

    setupSearchFunctionality() {
        const searchInputs = document.querySelectorAll('.search-enhanced');

        searchInputs.forEach(input => {
            let searchTimeout;

            input.addEventListener('input', () => {
                clearTimeout(searchTimeout);

                searchTimeout = setTimeout(() => {
                    const query = input.value.trim();
                    if (query.length > 2) {
                        this.performSearch(query, input);
                    } else {
                        this.clearSearchResults(input);
                    }
                }, 300);
            });

            // Click outside to close results
            document.addEventListener('click', (e) => {
                if (!input.contains(e.target)) {
                    this.clearSearchResults(input);
                }
            });
        });
    }

    performSearch(query, input) {
        const resultsContainer = input.parentNode.querySelector('.search-results');
        if (!resultsContainer) return;

        resultsContainer.innerHTML = '<div class="search-loading">Searching...</div>';
        resultsContainer.style.display = 'block';

        // Simulate API call - replace with actual search
        setTimeout(() => {
            const mockResults = [
                { title: 'Search Result 1', url: '#' },
                { title: 'Search Result 2', url: '#' },
                { title: 'Search Result 3', url: '#' }
            ];

            this.displaySearchResults(mockResults, resultsContainer);
        }, 500);
    }

    displaySearchResults(results, container) {
        if (results.length === 0) {
            container.innerHTML = '<div class="no-results">No results found</div>';
            return;
        }

        const resultsHTML = results.map(result => `
            <div class="search-result-item">
                <a href="${result.url}">${result.title}</a>
            </div>
        `).join('');

        container.innerHTML = resultsHTML;
    }

    clearSearchResults(input) {
        const resultsContainer = input.parentNode.querySelector('.search-results');
        if (resultsContainer) {
            resultsContainer.style.display = 'none';
        }
    }

    // Utility methods
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }

    // Performance monitoring
    measurePerformance() {
        if ('performance' in window) {
            window.addEventListener('load', () => {
                const timing = performance.timing;
                const loadTime = timing.loadEventEnd - timing.navigationStart;
                console.log(`Page Load Time: ${loadTime}ms`);
            });
        }
    }
}

// Styles for interactive elements
const interactionStyles = `
<style>
.scroll-progress {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: rgba(0,0,0,0.1);
    z-index: 1000;
}

.scroll-progress-fill {
    height: 100%;
    background: var(--professional-blue);
    width: 0%;
    transition: width 0.3s ease;
}

.field-error {
    color: #e53e3e;
    font-size: 0.875rem;
    margin-top: 0.25rem;
    display: none;
}

.floating-label-input {
    position: relative;
}

.floating-label-input label {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    transition: all 0.2s ease;
    pointer-events: none;
    color: var(--text-muted);
}

.floating-label-input label.floating {
    top: 0;
    font-size: 0.75rem;
    color: var(--professional-blue);
    background: white;
    padding: 0 4px;
}

.search-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid var(--border-light);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-card);
    max-height: 300px;
    overflow-y: auto;
    z-index: 100;
}

.search-result-item {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--border-light);
    cursor: pointer;
}

.search-result-item:hover {
    background: var(--bg-gray);
}

.search-result-item:last-child {
    border-bottom: none;
}

.lazy {
    opacity: 0;
    transition: opacity 0.3s;
}

.lazy.loaded {
    opacity: 1;
}

@media (prefers-reduced-motion: reduce) {
    .scroll-progress-fill {
        transition: none;
    }

    .floating-label-input label {
        transition: none;
    }
}
</style>
`;

// Initialize interactions when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    // Inject styles
    document.head.insertAdjacentHTML('beforeend', interactionStyles);

    // Initialize interactions
    window.crawlingInteractions = new CrawlingInteractions();
});

export default CrawlingInteractions;