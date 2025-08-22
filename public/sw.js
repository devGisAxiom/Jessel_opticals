// Simple service worker for PWA installation (no offline caching)
const CACHE_NAME = 'jessal-opticals-v1';

// Install event - minimal caching for PWA installation
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        console.log('PWA service worker installed');
        // Only cache essential assets for PWA installation
        return cache.addAll([
          '/assets/img/jessal-opticals-logo.png',
          '/assets/css/soft-ui-dashboard.css',
          '/assets/js/soft-ui-dashboard.min.js'
        ]);
      })
  );
});

// Fetch event - always fetch from network (no offline caching)
self.addEventListener('fetch', event => {
  // Always fetch from network, don't cache anything
  event.respondWith(fetch(event.request));
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (cacheName !== CACHE_NAME) {
            console.log('Deleting old cache:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
});

// Push notification handling (optional)
self.addEventListener('push', event => {
  const options = {
    body: event.data ? event.data.text() : 'New notification from Jessal Opticals',
    icon: '/assets/img/jessal-opticals-logo.png',
    badge: '/assets/img/jessal-opticals-logo.png',
    vibrate: [100, 50, 100],
    data: {
      dateOfArrival: Date.now(),
      primaryKey: 1
    }
  };

  event.waitUntil(
    self.registration.showNotification('Jessal Opticals', options)
  );
});

// Notification click handling
self.addEventListener('notificationclick', event => {
  event.notification.close();
  
  if (event.action === 'explore') {
    event.waitUntil(
      clients.openWindow('/dashboard')
    );
  }
});
