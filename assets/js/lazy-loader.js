/**
 * Lazy Loader for Heavy JavaScript Libraries
 * Improves initial page load performance by deferring non-critical scripts
 */
class LazyLoader {
    constructor() {
        this.loadedLibraries = new Set();
        this.observers = new Map();
        this.init();
    }

    init() {
        // Load critical scripts immediately on DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.loadCriticalScripts());
        } else {
            this.loadCriticalScripts();
        }

        // Defer heavy scripts until user interaction or after page load
        this.setupDeferredLoading();
    }

    loadCriticalScripts() {
        // These scripts are needed immediately
        console.log('Loading critical scripts...');
    }

    setupDeferredLoading() {
        // Load heavy libraries after a delay or on user interaction
        const events = ['scroll', 'mousedown', 'touchstart', 'keydown'];
        const loadHeavyLibraries = () => {
            events.forEach(event => {
                document.removeEventListener(event, loadHeavyLibraries, { passive: true });
            });
            this.loadHeavyLibraries();
        };

        // Add event listeners for user interaction
        events.forEach(event => {
            document.addEventListener(event, loadHeavyLibraries, { passive: true });
        });

        // Fallback: load after 3 seconds if no user interaction
        setTimeout(loadHeavyLibraries, 3000);
    }

    async loadHeavyLibraries() {
        try {
            // Load libraries in parallel for better performance
            const loadPromises = [];

            // GSAP (animations)
            if (!this.loadedLibraries.has('gsap')) {
                loadPromises.push(this.loadScript({
                    name: 'gsap',
                    url: 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js',
                    callback: () => this.loadGSAPPlugins()
                }));
            }

            // AOS (Animate On Scroll)
            if (!this.loadedLibraries.has('aos')) {
                loadPromises.push(this.loadScript({
                    name: 'aos',
                    url: 'https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js',
                    callback: () => this.initAOS()
                }));
            }

            // tsParticles (background particles)
            if (!this.loadedLibraries.has('tsparticles') && this.shouldLoadParticles()) {
                loadPromises.push(this.loadScript({
                    name: 'tsparticles',
                    url: 'https://cdnjs.cloudflare.com/ajax/libs/tsparticles/2.12.0/tsparticles.bundle.min.js',
                    callback: () => this.initParticles()
                }));
            }

            await Promise.all(loadPromises);
            console.log('Heavy libraries loaded successfully');

        } catch (error) {
            console.warn('Error loading heavy libraries:', error);
        }
    }

    async loadGSAPPlugins() {
        if (!this.loadedLibraries.has('gsap-scrolltrigger')) {
            await this.loadScript({
                name: 'gsap-scrolltrigger',
                url: 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js',
                callback: () => this.initGSAP()
            });
        }
    }

    loadScript({ name, url, callback }) {
        return new Promise((resolve, reject) => {
            if (this.loadedLibraries.has(name)) {
                resolve();
                return;
            }

            const script = document.createElement('script');
            script.src = url;
            script.async = true;

            script.onload = () => {
                this.loadedLibraries.add(name);
                if (callback) callback();
                resolve();
            };

            script.onerror = () => {
                console.warn(`Failed to load ${name} from ${url}`);
                reject(new Error(`Failed to load ${name}`));
            };

            document.head.appendChild(script);
        });
    }

    shouldLoadParticles() {
        // Only load particles on homepage and if user has good performance
        const isHomepage = document.body.classList.contains('homepage');
        const hasGoodConnection = navigator.connection ?
            navigator.connection.effectiveType !== 'slow-2g' : true;
        const hasPowerfulDevice = window.devicePixelRatio <= 2; // Rough check for device capability

        return isHomepage && hasGoodConnection && hasPowerfulDevice;
    }

    initAOS() {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                easing: 'ease-out-cubic',
                once: true,
                offset: 100,
                disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches
            });
        }
    }

    initGSAP() {
        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);

            // Basic scroll animations
            gsap.utils.toArray('.fade-in-up').forEach(element => {
                gsap.fromTo(element, {
                    opacity: 0,
                    y: 50
                }, {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    scrollTrigger: {
                        trigger: element,
                        start: 'top 80%',
                        end: 'bottom 20%',
                        toggleActions: 'play none none reverse'
                    }
                });
            });

            // Counter animations
            gsap.utils.toArray('.stat-number').forEach(element => {
                const target = parseInt(element.getAttribute('data-target') || element.textContent);
                gsap.fromTo(element, {
                    textContent: 0
                }, {
                    textContent: target,
                    duration: 2,
                    ease: 'power2.out',
                    snap: { textContent: 1 },
                    scrollTrigger: {
                        trigger: element,
                        start: 'top 80%'
                    }
                });
            });
        }
    }

    initParticles() {
        if (typeof tsParticles !== 'undefined') {
            const particleContainer = document.getElementById('particles-js');
            if (particleContainer) {
                tsParticles.load('particles-js', {
                    background: {
                        color: {
                            value: 'transparent',
                        },
                    },
                    fpsLimit: 60,
                    interactivity: {
                        events: {
                            onClick: {
                                enable: true,
                                mode: 'push',
                            },
                            onHover: {
                                enable: true,
                                mode: 'repulse',
                            },
                            resize: true,
                        },
                        modes: {
                            push: {
                                quantity: 2,
                            },
                            repulse: {
                                distance: 100,
                                duration: 0.4,
                            },
                        },
                    },
                    particles: {
                        color: {
                            value: '#3b82f6',
                        },
                        links: {
                            color: '#3b82f6',
                            distance: 150,
                            enable: true,
                            opacity: 0.1,
                            width: 1,
                        },
                        collisions: {
                            enable: true,
                        },
                        move: {
                            direction: 'none',
                            enable: true,
                            outModes: {
                                default: 'bounce',
                            },
                            random: false,
                            speed: 1,
                            straight: false,
                        },
                        number: {
                            density: {
                                enable: true,
                                area: 800,
                            },
                            value: 30,
                        },
                        opacity: {
                            value: 0.2,
                        },
                        shape: {
                            type: 'circle',
                        },
                        size: {
                            value: { min: 1, max: 3 },
                        },
                    },
                    detectRetina: true,
                });
            }
        }
    }

    // Public method to manually load a specific library
    async loadLibrary(name) {
        const libraryMap = {
            'gsap': 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js',
            'aos': 'https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js',
            'tsparticles': 'https://cdnjs.cloudflare.com/ajax/libs/tsparticles/2.12.0/tsparticles.bundle.min.js'
        };

        if (libraryMap[name]) {
            await this.loadScript({
                name: name,
                url: libraryMap[name]
            });
        }
    }

    // Check if a library is loaded
    isLoaded(name) {
        return this.loadedLibraries.has(name);
    }
}

// Initialize lazy loader
const lazyLoader = new LazyLoader();

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = LazyLoader;
} else {
    window.LazyLoader = LazyLoader;
    window.lazyLoader = lazyLoader;
}