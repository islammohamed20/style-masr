/**
 * Admin Notifications System - Style Masr
 * تحديثات فورية للطلبات، التسجيلات، والبريد
 */

class AdminNotifications {
    constructor() {
        this.notificationsContainer = null;
        this.unreadBadge = null;
        this.notificationsList = null;
        this.popupContainer = null;
        this.isOpen = false;
        this.pollingInterval = null;
        this.pollingFrequency = 15000; // 15 seconds
        this.lastNotificationId = 0;
        this.baseUrl = '/control-style/notifications';
        this.offset = 0;
        this.limit = 10;
        this.hasMore = false;
        this.loadingMore = false;
        this.scrollListener = null;

        this.init();
    }

    init() {
        this.createNotificationElements();
        this.setupEventListeners();
        this.loadNotifications(true);
        this.startPolling();
    }

    createNotificationElements() {
        const header = document.getElementById('admin-header-actions');
        if (!header) return;

        this.notificationsContainer = document.createElement('div');
        this.notificationsContainer.className = 'relative';
        this.notificationsContainer.innerHTML = `
            <button id="notifications-bell" class="relative p-2 text-gray-500 hover:text-[#C9A84C] transition-colors" title="الإشعارات">
                <i class="fas fa-bell text-xl"></i>
                <span id="unread-badge" class="absolute -top-1 -left-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden font-bold">
                    0
                </span>
            </button>
        `;

        this.popupContainer = document.createElement('div');
        this.popupContainer.id = 'notifications-popup';
        this.popupContainer.className = 'hidden absolute left-0 mt-2 w-96 bg-white rounded-xl shadow-2xl border border-gray-200 z-50';
        this.popupContainer.style.cssText = 'top: 100%; min-width: 360px;';
        this.popupContainer.innerHTML = `
            <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-[#1a1a2e] to-[#16213e] rounded-t-xl">
                <h3 class="font-bold text-white flex items-center gap-2">
                    <i class="fas fa-bell text-[#C9A84C]"></i>
                    الإشعارات
                </h3>
                <button id="mark-all-read" class="text-xs text-[#C9A84C] hover:text-white transition-colors border border-[#C9A84C]/50 rounded-lg px-2 py-1">
                    تعليم الكل كمقروء
                </button>
            </div>
            <div id="notifications-list" class="max-h-96 overflow-y-auto">
                <div class="flex items-center justify-center p-8 text-gray-400">
                    <i class="fas fa-spinner fa-spin text-2xl"></i>
                </div>
            </div>
            <div class="p-3 border-t border-gray-200 text-center bg-gray-50 rounded-b-xl flex justify-between items-center">
                <a href="${this.baseUrl}" class="text-sm text-[#C9A84C] hover:text-[#8B7355] font-medium transition-colors">
                    عرض جميع الإشعارات <i class="fas fa-arrow-left mr-1"></i>
                </a>
                <button id="clear-read-btn" class="text-xs text-gray-400 hover:text-red-500 transition-colors">
                    <i class="fas fa-trash-alt"></i> حذف المقروءة
                </button>
            </div>
        `;

        this.notificationsContainer.appendChild(this.popupContainer);
        header.insertBefore(this.notificationsContainer, header.firstChild);

        this.unreadBadge = document.getElementById('unread-badge');
        this.notificationsList = document.getElementById('notifications-list');
    }

    setupEventListeners() {
        const bellButton = document.getElementById('notifications-bell');
        if (bellButton) {
            bellButton.addEventListener('click', (e) => {
                e.stopPropagation();
                this.togglePopup();
            });
        }

        const markAllBtn = document.getElementById('mark-all-read');
        if (markAllBtn) {
            markAllBtn.addEventListener('click', () => this.markAllAsRead());
        }

        const clearReadBtn = document.getElementById('clear-read-btn');
        if (clearReadBtn) {
            clearReadBtn.addEventListener('click', () => this.clearRead());
        }

        document.addEventListener('click', (e) => {
            if (!this.notificationsContainer?.contains(e.target)) {
                this.closePopup();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.isOpen) this.closePopup();
        });
    }

    togglePopup() {
        this.isOpen ? this.closePopup() : this.openPopup();
    }

    openPopup() {
        this.popupContainer.classList.remove('hidden');
        this.isOpen = true;
        this.offset = 0;
        this.hasMore = true;
        this.loadNotifications(true);
        this.attachScrollListener();
    }

    attachScrollListener() {
        if (this.scrollListener) {
            this.notificationsList?.removeEventListener('scroll', this.scrollListener);
        }
        this.scrollListener = () => {
            if (!this.notificationsList || this.loadingMore || !this.hasMore) return;
            const el = this.notificationsList;
            // Load more when near the bottom (within 40px).
            if (el.scrollTop + el.clientHeight >= el.scrollHeight - 40) {
                this.loadNotifications(false);
            }
        };
        this.notificationsList?.addEventListener('scroll', this.scrollListener);
    }

    closePopup() {
        this.popupContainer.classList.add('hidden');
        this.isOpen = false;
    }

    getCsrf() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    async loadNotifications(reset = false) {
        if (this.loadingMore) return;
        this.loadingMore = true;

        if (reset) {
            this.offset = 0;
            this.hasMore = true;
        }

        try {
            const response = await fetch(`${this.baseUrl}/recent?limit=${this.limit}&offset=${this.offset}`, {
                headers: {
                    'X-CSRF-TOKEN': this.getCsrf(),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            });

            if (!response.ok) return;

            const data = await response.json();
            this.updateUnreadBadge(data.unread_count);
            this.hasMore = !!data.has_more;
            this.renderNotifications(data.notifications, reset);

            if (reset) {
                // Play sound + show toast on new notification (only on first load)
                if (data.notifications.length > 0) {
                    const latestId = data.notifications[0].id;
                    if (latestId > this.lastNotificationId && this.lastNotificationId !== 0) {
                        this.playSound();
                        this.showToast(data.notifications[0]);
                    }
                    this.lastNotificationId = Math.max(this.lastNotificationId, latestId);
                }
            }

            this.offset += data.notifications.length;
        } catch (error) {
            console.error('Failed to load notifications:', error);
        } finally {
            this.loadingMore = false;
        }
    }

    renderNotifications(notifications, reset = false) {
        if (!this.notificationsList) return;

        if (reset) this.notificationsList.innerHTML = '';

        if (notifications.length === 0 && reset) {
            this.notificationsList.innerHTML = `
                <div class="flex flex-col items-center justify-center p-8 text-gray-400">
                    <i class="fas fa-bell-slash text-4xl mb-3"></i>
                    <p>لا توجد إشعارات</p>
                </div>
            `;
            return;
        }

        const itemsHtml = notifications.map(n => `
            <div class="relative notification-item border-b border-gray-100 hover:bg-gray-50 transition-colors ${n.is_read ? 'opacity-60' : 'bg-blue-50/30'}"
                 data-notification-id="${n.id}">
                <a href="${n.url || '#'}"
                   class="block p-4"
                   onclick="adminNotifications.markAsRead(${n.id}, event)">
                    <div class="flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center ${this.getTypeColor(n.type)}">
                                <i class="${n.icon} text-white text-sm"></i>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <p class="font-bold text-gray-800 text-sm">${n.title}</p>
                                ${!n.is_read ? '<span class="w-2 h-2 bg-[#C9A84C] rounded-full flex-shrink-0 mt-1"></span>' : ''}
                            </div>
                            <p class="text-gray-600 text-xs mt-1 leading-relaxed">${n.message}</p>
                            <p class="text-gray-400 text-xs mt-2">
                                <i class="far fa-clock ml-1"></i>${n.time_ago}
                            </p>
                        </div>
                    </div>
                </a>
                <button onclick="adminNotifications.deleteNotification(${n.id}, event)"
                        class="absolute top-3 left-3 p-1 text-gray-300 hover:text-red-500 transition-colors"
                        title="حذف">
                    <i class="fas fa-times text-xs"></i>
                </button>
            </div>
        `).join('');

        // Remove any previous footer sentinel before re-appending.
        const oldFooter = this.notificationsList.querySelector('#notif-load-more');
        if (oldFooter) oldFooter.remove();

        if (reset) {
            this.notificationsList.innerHTML = itemsHtml;
        } else {
            this.notificationsList.insertAdjacentHTML('beforeend', itemsHtml);
        }

        if (this.hasMore) {
            this.notificationsList.insertAdjacentHTML('beforeend', `
                <div id="notif-load-more" class="flex items-center justify-center p-3 text-gray-400 text-xs">
                    <i class="fas fa-spinner fa-spin ml-2"></i> جارٍ التحميل...
                </div>
            `);
        } else if (!reset) {
            this.notificationsList.insertAdjacentHTML('beforeend', `
                <div class="text-center p-3 text-gray-300 text-xs">انتهت الإشعارات</div>
            `);
        }
    }

    getTypeColor(type) {
        const colors = {
            order:        'bg-green-500',
            login:        'bg-blue-500',
            registration: 'bg-purple-500',
            email:        'bg-orange-500',
            message:      'bg-pink-500',
        };
        return colors[type] || 'bg-gray-500';
    }

    getTypeColorHex(type) {
        const colors = {
            order:        '#10b981',
            login:        '#3b82f6',
            registration: '#8b5cf6',
            email:        '#f97316',
            message:      '#ec4899',
        };
        return colors[type] || '#C9A84C';
    }

    updateUnreadBadge(count) {
        if (!this.unreadBadge) return;
        if (count > 0) {
            this.unreadBadge.textContent = count > 99 ? '99+' : count;
            this.unreadBadge.classList.remove('hidden');
        } else {
            this.unreadBadge.classList.add('hidden');
        }
    }

    async markAsRead(notificationId, event) {
        if (event) event.stopPropagation();

        try {
            await fetch(`${this.baseUrl}/${notificationId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.getCsrf(),
                },
            });

            const el = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (el) {
                el.classList.add('opacity-60');
                el.classList.remove('bg-blue-50/30');
                const dot = el.querySelector('.bg-\\[\\#C9A84C\\]');
                if (dot) dot.remove();
            }

            await this.loadNotifications(true);
        } catch (error) {
            console.error('Failed to mark as read:', error);
        }
    }

    async markAllAsRead() {
        try {
            await fetch(`${this.baseUrl}/mark-all-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.getCsrf(),
                },
            });
            await this.loadNotifications(true);
        } catch (error) {
            console.error('Failed to mark all as read:', error);
        }
    }

    async deleteNotification(notificationId, event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        try {
            await fetch(`${this.baseUrl}/${notificationId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.getCsrf(),
                },
            });
            await this.loadNotifications(true);
        } catch (error) {
            console.error('Failed to delete notification:', error);
        }
    }

    async clearRead() {
        if (!confirm('هل تريد حذف جميع الإشعارات المقروءة؟')) return;
        try {
            await fetch(`${this.baseUrl}/clear-read`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.getCsrf(),
                },
            });
            await this.loadNotifications(true);
        } catch (error) {
            console.error('Failed to clear read:', error);
        }
    }

    startPolling() {
        this.loadNotifications(true);
        this.pollingInterval = setInterval(() => {
            this.loadNotifications(true);
        }, this.pollingFrequency);
    }

    stopPolling() {
        if (this.pollingInterval) {
            clearInterval(this.pollingInterval);
            this.pollingInterval = null;
        }
    }

    playSound() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.frequency.value = 800;
            gain.gain.setValueAtTime(0.3, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.3);
            osc.start(ctx.currentTime);
            osc.stop(ctx.currentTime + 0.3);
        } catch (e) {
            // Sound not supported
        }
    }

    showToast(notification) {
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-6 left-6 bg-white rounded-xl shadow-2xl border-r-4 p-4 max-w-sm z-[9999] transition-all duration-300';
        toast.style.borderRightColor = this.getTypeColorHex(notification.type);

        toast.innerHTML = `
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center ${this.getTypeColor(notification.type)}">
                        <i class="${notification.icon} text-white text-sm"></i>
                    </div>
                </div>
                <div class="flex-1">
                    <p class="font-bold text-gray-800 text-sm">${notification.title}</p>
                    <p class="text-gray-600 text-xs mt-1">${notification.message}</p>
                </div>
                <button onclick="this.closest('.fixed').remove()" class="text-gray-400 hover:text-gray-600 mr-1">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(20px)';
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }
}

// Initialize
let adminNotifications;
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        adminNotifications = new AdminNotifications();
    });
} else {
    adminNotifications = new AdminNotifications();
}

window.addEventListener('beforeunload', () => {
    if (adminNotifications) adminNotifications.stopPolling();
});
