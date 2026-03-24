// Service Worker for SMD PAYLATER
const CACHE_NAME = 'smd-paylater-v1';
const urlsToCache = [
    '/',
    '/login',
    '/resources/css/app.css',
    '/resources/js/app.js',
];

// Install event - cache resources
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                return cache.addAll(urlsToCache);
            })
            .catch(error => {
                console.log('Cache installation failed:', error);
            })
    );
    self.skipWaiting();
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames
                    .filter(cacheName => cacheName !== CACHE_NAME)
                    .map(cacheName => caches.delete(cacheName))
            );
        })
    );
    self.clients.claim();
});

// Fetch event - network first for HTML, cache first for assets
self.addEventListener('fetch', event => {
    // Only cache GET requests
    if (event.request.method !== 'GET') {
        return;
    }

    const url = new URL(event.request.url);
    const isHtmlPage = event.request.mode === 'navigate' || 
                       url.pathname.endsWith('.html') || 
                       (!url.pathname.includes('.'));

    if (isHtmlPage) {
        // Network first strategy for HTML pages
        event.respondWith(
            fetch(event.request)
                .then(response => {
                    // Only cache valid responses
                    if (!response || response.status !== 200 || response.type !== 'basic') {
                        return response;
                    }

                    // Clone and cache the response
                    const responseToCache = response.clone();
                    caches.open(CACHE_NAME)
                        .then(cache => {
                            cache.put(event.request, responseToCache);
                        });

                    return response;
                })
                .catch(error => {
                    console.log('Network request failed:', error);
                    // Fall back to cache for offline
                    return caches.match(event.request);
                })
        );
    } else {
        // Cache first strategy for assets
        event.respondWith(
            caches.match(event.request)
                .then(response => {
                    // Return cached response if available
                    if (response) {
                        return response;
                    }

                    // Otherwise fetch from network
                    return fetch(event.request)
                        .then(response => {
                            // Check if valid response
                            if (!response || response.status !== 200 || response.type !== 'basic') {
                                return response;
                            }

                            // Clone the response
                            const responseToCache = response.clone();

                            // Cache successful responses
                            caches.open(CACHE_NAME)
                                .then(cache => {
                                    cache.put(event.request, responseToCache);
                                });

                            return response;
                        })
                        .catch(error => {
                            console.log('Fetch failed:', error);
                            // Return offline page or cached response
                            return caches.match(event.request);
                        });
                })
        );
    }
});

// Message handling for cache control
self.addEventListener('message', event => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});
