/**
 * Service Worker for Crawling.Solutions
 * Provides offline functionality, caching, and performance optimizations
 */

const CACHE_NAME = 'crawling-solutions-v1.2.0';
const OFFLINE_PAGE = '/offline.html';
const CACHE_FIRST_RESOURCES = [
    '/',
    '/assets/css/main.css',
    '/assets/js/lazy-loader.js',
    '/assets/js/interactions.js',
    '/includes/header.php',
    '/includes/footer.php'
];

const STALE_WHILE_REVALIDATE_RESOURCES = [
    '/services',
    '/case-studies',
    '/china-expertise',
    '/industries',
    '/pricing',
    '/resources',
    '/about',
    '/contact'
];

const NETWORK_FIRST_RESOURCES = [
    '/api/',
    '/contact-form',
    '/search'
];

// Install event - cache essential resources
self.addEventListener('install', event => {
    console.log('Service Worker: Installing...');

    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                console.log('Service Worker: Caching essential files');
                return cache.addAll([
                    ...CACHE_FIRST_RESOURCES,
                    OFFLINE_PAGE,
                    // Add critical assets
                    '/assets/css/components/base.css',
                    '/assets/css/components/layout.css',
                    '/assets/css/components/animations.css',
                    // Add fonts
                    'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap'
                ]);
            })
            .then(() => {
                console.log('Service Worker: Installation complete');
                return self.skipWaiting();
            })
            .catch(error => {
                console.error('Service Worker: Installation failed', error);
            })
    );
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
    console.log('Service Worker: Activating...');

    event.waitUntil(
        caches.keys()
            .then(cacheNames => {
                return Promise.all(
                    cacheNames.map(cache => {
                        if (cache !== CACHE_NAME) {
                            console.log('Service Worker: Deleting old cache', cache);
                            return caches.delete(cache);
                        }
                    })
                );
            })
            .then(() => {
                console.log('Service Worker: Activation complete');
                return self.clients.claim();
            })
    );
});

// Fetch event - handle different caching strategies
self.addEventListener('fetch', event => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip non-GET requests and chrome-extension requests
    if (request.method !== 'GET' || url.protocol === 'chrome-extension:') {
        return;
    }

    // Handle different resource types with appropriate strategies
    if (shouldUseNetworkFirst(url.pathname)) {
        event.respondWith(networkFirst(request));
    } else if (shouldUseStaleWhileRevalidate(url.pathname)) {
        event.respondWith(staleWhileRevalidate(request));
    } else if (shouldUseCacheFirst(url.pathname)) {
        event.respondWith(cacheFirst(request));
    } else {
        event.respondWith(networkFallback(request));
    }
});

// Cache strategies implementation
async function cacheFirst(request) {
    try {
        const cachedResponse = await caches.match(request);
        if (cachedResponse) {
            return cachedResponse;
        }

        const networkResponse = await fetch(request);
        if (networkResponse.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, networkResponse.clone());
        }
        return networkResponse;
    } catch (error) {
        console.error('Cache first strategy failed:', error);
        return await getOfflineFallback(request);
    }
}

async function networkFirst(request) {
    try {
        const networkResponse = await fetch(request);
        if (networkResponse.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, networkResponse.clone());
        }
        return networkResponse;
    } catch (error) {
        console.log('Network first fallback to cache for:', request.url);
        const cachedResponse = await caches.match(request);
        return cachedResponse || await getOfflineFallback(request);
    }
}

async function staleWhileRevalidate(request) {
    const cache = await caches.open(CACHE_NAME);
    const cachedResponse = await caches.match(request);

    // Fetch from network in background
    const fetchPromise = fetch(request).then(networkResponse => {
        if (networkResponse.ok) {
            cache.put(request, networkResponse.clone());
        }
        return networkResponse;
    }).catch(error => {
        console.log('Stale while revalidate network fetch failed:', error);
    });

    // Return cached version immediately if available
    return cachedResponse || fetchPromise || await getOfflineFallback(request);
}

async function networkFallback(request) {
    try {
        return await fetch(request);
    } catch (error) {
        const cachedResponse = await caches.match(request);
        return cachedResponse || await getOfflineFallback(request);
    }
}

async function getOfflineFallback(request) {
    if (request.destination === 'document') {
        return caches.match(OFFLINE_PAGE);
    }

    if (request.destination === 'image') {
        return new Response(
            '<svg width="200" height="150" xmlns="http://www.w3.org/2000/svg"><rect fill="#f0f0f0" width="200" height="150"/><text fill="#999" x="50%" y="50%" dominant-baseline="middle" text-anchor="middle">Offline</text></svg>',
            { headers: { 'Content-Type': 'image/svg+xml' } }
        );
    }

    return new Response('Offline content not available', {
        status: 408,
        headers: { 'Content-Type': 'text/plain' }
    });
}

// Helper functions to determine caching strategy
function shouldUseCacheFirst(pathname) {
    return CACHE_FIRST_RESOURCES.some(resource => pathname.startsWith(resource)) ||
           pathname.includes('/assets/') ||
           pathname.includes('.css') ||
           pathname.includes('.js') ||
           pathname.includes('.png') ||
           pathname.includes('.jpg') ||
           pathname.includes('.jpeg') ||
           pathname.includes('.svg') ||
           pathname.includes('.webp');
}

function shouldUseStaleWhileRevalidate(pathname) {
    return STALE_WHILE_REVALIDATE_RESOURCES.some(resource =>
        pathname === resource || pathname.startsWith(resource + '/')
    );
}

function shouldUseNetworkFirst(pathname) {
    return NETWORK_FIRST_RESOURCES.some(resource => pathname.startsWith(resource)) ||
           pathname.includes('/contact-form') ||
           pathname.includes('/api/') ||
           pathname.includes('/search');
}

// Background sync for form submissions
self.addEventListener('sync', event => {
    if (event.tag === 'contact-form') {
        event.waitUntil(syncContactForms());
    }
});

async function syncContactForms() {
    try {
        const db = await openFormDB();
        const transaction = db.transaction(['forms'], 'readonly');
        const store = transaction.objectStore('forms');
        const forms = await getAllFromStore(store);

        for (const form of forms) {
            try {
                const response = await fetch('/contact-form', {
                    method: 'POST',
                    body: form.data,
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    }
                });

                if (response.ok) {
                    // Remove successfully sent form
                    const deleteTransaction = db.transaction(['forms'], 'readwrite');
                    const deleteStore = deleteTransaction.objectStore('forms');
                    await deleteStore.delete(form.id);
                }
            } catch (error) {
                console.log('Failed to sync form:', error);
            }
        }
    } catch (error) {
        console.error('Sync failed:', error);
    }
}

// Push notifications
self.addEventListener('push', event => {
    if (!event.data) return;

    const data = event.data.json();
    const options = {
        body: data.body || 'New update from Crawling.Solutions',
        icon: '/assets/images/icon-192.png',
        badge: '/assets/images/badge-72.png',
        tag: 'crawling-update',
        renotify: true,
        requireInteraction: false,
        actions: [
            {
                action: 'view',
                title: 'View',
                icon: '/assets/images/view-icon.png'
            },
            {
                action: 'dismiss',
                title: 'Dismiss',
                icon: '/assets/images/dismiss-icon.png'
            }
        ]
    };

    event.waitUntil(
        self.registration.showNotification(data.title || 'Crawling.Solutions', options)
    );
});

// Handle notification clicks
self.addEventListener('notificationclick', event => {
    event.notification.close();

    if (event.action === 'view') {
        event.waitUntil(
            clients.openWindow('/')
        );
    }
});

// Periodic background sync for cache updates
self.addEventListener('periodicsync', event => {
    if (event.tag === 'cache-update') {
        event.waitUntil(updateCriticalResources());
    }
});

async function updateCriticalResources() {
    try {
        const cache = await caches.open(CACHE_NAME);
        const promises = CACHE_FIRST_RESOURCES.map(async resource => {
            try {
                const response = await fetch(resource);
                if (response.ok) {
                    return cache.put(resource, response);
                }
            } catch (error) {
                console.log('Failed to update resource:', resource);
            }
        });

        await Promise.allSettled(promises);
        console.log('Critical resources updated');
    } catch (error) {
        console.error('Failed to update critical resources:', error);
    }
}

// Message handling for cache management
self.addEventListener('message', event => {
    if (event.data && event.data.type) {
        switch (event.data.type) {
            case 'SKIP_WAITING':
                self.skipWaiting();
                break;
            case 'CACHE_URLS':
                event.waitUntil(cacheUrls(event.data.payload));
                break;
            case 'CLEAR_CACHE':
                event.waitUntil(clearCache());
                break;
        }
    }
});

async function cacheUrls(urls) {
    try {
        const cache = await caches.open(CACHE_NAME);
        await cache.addAll(urls);
        console.log('URLs cached successfully');
    } catch (error) {
        console.error('Failed to cache URLs:', error);
    }
}

async function clearCache() {
    try {
        const cacheNames = await caches.keys();
        await Promise.all(
            cacheNames.map(cacheName => caches.delete(cacheName))
        );
        console.log('All caches cleared');
    } catch (error) {
        console.error('Failed to clear caches:', error);
    }
}

// Utility functions for IndexedDB
function openFormDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open('CrawlingFormDB', 1);

        request.onerror = () => reject(request.error);
        request.onsuccess = () => resolve(request.result);

        request.onupgradeneeded = event => {
            const db = event.target.result;
            if (!db.objectStoreNames.contains('forms')) {
                db.createObjectStore('forms', { keyPath: 'id', autoIncrement: true });
            }
        };
    });
}

function getAllFromStore(store) {
    return new Promise((resolve, reject) => {
        const request = store.getAll();
        request.onerror = () => reject(request.error);
        request.onsuccess = () => resolve(request.result);
    });
}

// Error handling
self.addEventListener('error', event => {
    console.error('Service Worker error:', event.error);
});

self.addEventListener('unhandledrejection', event => {
    console.error('Service Worker unhandled rejection:', event.reason);
});

console.log('Service Worker: Loaded successfully');