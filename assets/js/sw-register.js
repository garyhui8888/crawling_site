/**
 * Service Worker Registration
 * Progressive Web App functionality for Crawling.Solutions
 */

class ServiceWorkerManager {
    constructor() {
        this.swRegistration = null;
        this.isOnline = navigator.onLine;
        this.init();
    }

    async init() {
        if ('serviceWorker' in navigator) {
            try {
                await this.registerServiceWorker();
                this.setupUpdateNotification();
                this.setupOfflineNotification();
                this.setupPushNotifications();
                this.setupInstallPrompt();
            } catch (error) {
                console.error('Service Worker registration failed:', error);
            }
        }

        this.setupNetworkStatus();
    }

    async registerServiceWorker() {
        try {
            this.swRegistration = await navigator.serviceWorker.register('/sw.js', {
                scope: '/'
            });

            console.log('Service Worker registered successfully');

            // Handle updates
            this.swRegistration.addEventListener('updatefound', () => {
                const newWorker = this.swRegistration.installing;

                newWorker.addEventListener('statechange', () => {
                    if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                        this.showUpdateNotification();
                    }
                });
            });

            // Listen for messages from service worker
            navigator.serviceWorker.addEventListener('message', this.handleSWMessage.bind(this));

            return this.swRegistration;
        } catch (error) {
            console.error('Service Worker registration failed:', error);
            throw error;
        }
    }

    handleSWMessage(event) {
        if (event.data && event.data.type) {
            switch (event.data.type) {
                case 'CACHE_UPDATED':
                    console.log('Cache updated');
                    break;
                case 'OFFLINE_READY':
                    this.showOfflineReadyNotification();
                    break;
            }
        }
    }

    setupUpdateNotification() {
        // Check for updates periodically
        setInterval(() => {
            if (this.swRegistration) {
                this.swRegistration.update();
            }
        }, 60000); // Check every minute
    }

    showUpdateNotification() {
        const notification = this.createNotification(
            'Update Available',
            'A new version of the site is available. Refresh to update.',
            'info',
            {
                'Refresh': () => {
                    if (this.swRegistration.waiting) {
                        this.swRegistration.waiting.postMessage({ type: 'SKIP_WAITING' });
                        window.location.reload();
                    }
                },
                'Later': () => this.hideNotification()
            }
        );

        document.body.appendChild(notification);
    }

    setupOfflineNotification() {
        // Show offline notification when going offline
        window.addEventListener('offline', () => {
            this.isOnline = false;
            this.showOfflineNotification();
        });

        window.addEventListener('online', () => {
            this.isOnline = true;
            this.hideOfflineNotification();
            this.syncOfflineData();
        });
    }

    showOfflineNotification() {
        const notification = this.createNotification(
            'You\'re Offline',
            'Some features may not be available. We\'ll sync your data when you\'re back online.',
            'warning'
        );

        notification.id = 'offline-notification';
        document.body.appendChild(notification);
    }

    hideOfflineNotification() {
        const notification = document.getElementById('offline-notification');
        if (notification) {
            notification.remove();
        }
    }

    showOfflineReadyNotification() {
        const notification = this.createNotification(
            'Ready for Offline',
            'This site is now available offline!',
            'success'
        );

        document.body.appendChild(notification);
        setTimeout(() => this.hideNotification(), 5000);
    }

    async syncOfflineData() {
        if (this.swRegistration && this.swRegistration.sync) {
            try {
                await this.swRegistration.sync.register('contact-form');
                console.log('Background sync registered');
            } catch (error) {
                console.error('Background sync registration failed:', error);
            }
        }
    }

    setupNetworkStatus() {
        // Add network status indicator to page
        const statusIndicator = document.createElement('div');
        statusIndicator.id = 'network-status';
        statusIndicator.className = `network-status ${this.isOnline ? 'online' : 'offline'}`;
        statusIndicator.innerHTML = `
            <span class="status-icon">${this.isOnline ? '🟢' : '🔴'}</span>
            <span class="status-text">${this.isOnline ? 'Online' : 'Offline'}</span>
        `;

        document.body.appendChild(statusIndicator);

        // Update status on network change
        window.addEventListener('online', () => {
            statusIndicator.className = 'network-status online';
            statusIndicator.innerHTML = `
                <span class="status-icon">🟢</span>
                <span class="status-text">Online</span>
            `;
        });

        window.addEventListener('offline', () => {
            statusIndicator.className = 'network-status offline';
            statusIndicator.innerHTML = `
                <span class="status-icon">🔴</span>
                <span class="status-text">Offline</span>
            `;
        });
    }

    async setupPushNotifications() {
        if (!('PushManager' in window) || !('Notification' in window)) {
            return;
        }

        // Check if user has denied notifications
        if (Notification.permission === 'denied') {
            return;
        }

        // Request permission if not already granted
        if (Notification.permission === 'default') {
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                return;
            }
        }

        try {
            const subscription = await this.swRegistration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: this.urlBase64ToUint8Array('your-vapid-public-key-here')
            });

            console.log('Push subscription:', subscription);
            // Send subscription to server
            await this.sendSubscriptionToServer(subscription);
        } catch (error) {
            console.error('Push subscription failed:', error);
        }
    }

    async sendSubscriptionToServer(subscription) {
        try {
            const response = await fetch('/api/push-subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(subscription)
            });

            if (!response.ok) {
                throw new Error('Failed to send subscription to server');
            }
        } catch (error) {
            console.error('Failed to send subscription to server:', error);
        }
    }

    setupInstallPrompt() {
        let deferredPrompt;

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;

            // Show install button
            this.showInstallPrompt(deferredPrompt);
        });

        window.addEventListener('appinstalled', () => {
            console.log('PWA was installed');
            this.hideInstallPrompt();
        });
    }

    showInstallPrompt(deferredPrompt) {
        const installButton = document.createElement('button');
        installButton.id = 'pwa-install';
        installButton.className = 'install-prompt';
        installButton.innerHTML = '📱 Install App';

        installButton.addEventListener('click', async () => {
            deferredPrompt.prompt();
            const { outcome } = await deferredPrompt.userChoice;
            console.log(`User response to the install prompt: ${outcome}`);
            this.hideInstallPrompt();
        });

        document.body.appendChild(installButton);

        // Auto-hide after 10 seconds
        setTimeout(() => {
            if (document.getElementById('pwa-install')) {
                this.hideInstallPrompt();
            }
        }, 10000);
    }

    hideInstallPrompt() {
        const installButton = document.getElementById('pwa-install');
        if (installButton) {
            installButton.remove();
        }
    }

    createNotification(title, message, type = 'info', actions = {}) {
        const notification = document.createElement('div');
        notification.className = `sw-notification ${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <div class="notification-header">
                    <h4>${title}</h4>
                    <button class="close-btn" onclick="this.parentElement.parentElement.parentElement.remove()">&times;</button>
                </div>
                <div class="notification-message">${message}</div>
                ${Object.keys(actions).length > 0 ? `
                    <div class="notification-actions">
                        ${Object.entries(actions).map(([text, callback]) => `
                            <button class="action-btn" onclick="(${callback.toString()})()">${text}</button>
                        `).join('')}
                    </div>
                ` : ''}
            </div>
        `;

        return notification;
    }

    hideNotification() {
        const notifications = document.querySelectorAll('.sw-notification');
        notifications.forEach(notification => notification.remove());
    }

    urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    // Public methods for cache management
    async cacheUrls(urls) {
        if (this.swRegistration && this.swRegistration.active) {
            this.swRegistration.active.postMessage({
                type: 'CACHE_URLS',
                payload: urls
            });
        }
    }

    async clearCache() {
        if (this.swRegistration && this.swRegistration.active) {
            this.swRegistration.active.postMessage({
                type: 'CLEAR_CACHE'
            });
        }
    }
}

// CSS for service worker notifications and status
const swStyles = `
<style>
.sw-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    max-width: 350px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    z-index: 10000;
    animation: slideInRight 0.3s ease-out;
}

.sw-notification.info {
    border-left: 4px solid #3182ce;
}

.sw-notification.success {
    border-left: 4px solid #10b981;
}

.sw-notification.warning {
    border-left: 4px solid #f59e0b;
}

.notification-content {
    padding: 16px;
}

.notification-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.notification-header h4 {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
}

.close-btn {
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
    opacity: 0.6;
}

.close-btn:hover {
    opacity: 1;
}

.notification-message {
    font-size: 13px;
    color: #666;
    line-height: 1.4;
    margin-bottom: 12px;
}

.notification-actions {
    display: flex;
    gap: 8px;
    justify-content: flex-end;
}

.action-btn {
    padding: 6px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background: white;
    cursor: pointer;
    font-size: 12px;
}

.action-btn:hover {
    background: #f5f5f5;
}

.network-status {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: white;
    padding: 8px 16px;
    border-radius: 20px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
    z-index: 1000;
    transition: all 0.3s ease;
}

.network-status.online {
    color: #10b981;
}

.network-status.offline {
    color: #e53e3e;
}

.install-prompt {
    position: fixed;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--professional-blue);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(0,0,0,0.2);
    animation: bounceIn 0.6s ease-out;
}

.install-prompt:hover {
    transform: translateX(-50%) translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes bounceIn {
    from {
        transform: translateX(-50%) scale(0.5);
        opacity: 0;
    }
    to {
        transform: translateX(-50%) scale(1);
        opacity: 1;
    }
}

@media (max-width: 768px) {
    .sw-notification {
        left: 10px;
        right: 10px;
        max-width: none;
    }

    .network-status {
        bottom: 10px;
        right: 10px;
    }

    .install-prompt {
        bottom: 10px;
        left: 10px;
        right: 10px;
        transform: none;
    }

    .install-prompt:hover {
        transform: translateY(-2px);
    }
}
</style>
`;

// Initialize service worker when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    // Inject styles
    document.head.insertAdjacentHTML('beforeend', swStyles);

    // Initialize service worker manager
    window.swManager = new ServiceWorkerManager();
});

export default ServiceWorkerManager;