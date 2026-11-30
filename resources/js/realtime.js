import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

export function initRealtime(onDomUpdated) {
    const body = document.body;
    const channelName = body?.dataset?.realtimeChannel;
    const channelType = body?.dataset?.realtimeType || 'private';

    if (!channelName) {
        return;
    }

    const appKey = import.meta.env.VITE_REVERB_APP_KEY;
    if (!appKey) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const scheme = import.meta.env.VITE_REVERB_SCHEME || 'http';
    const port = Number(import.meta.env.VITE_REVERB_PORT || (scheme === 'https' ? 443 : 8080));

    const echo = new Echo({
        broadcaster: 'reverb',
        key: appKey,
        wsHost: import.meta.env.VITE_REVERB_HOST || window.location.hostname,
        wsPort: port,
        wssPort: port,
        forceTLS: scheme === 'https',
        enabledTransports: ['ws', 'wss'],
        auth: {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
            },
        },
    });

    window.Echo = echo;

    const badges = document.querySelectorAll('[data-realtime-badge]');
    const setBadgeState = (connected) => {
        badges.forEach((badge) => {
            if (connected) {
                badge.textContent = '● Live';
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-mint-100 text-mint-800 border border-mint-200';
            } else {
                badge.textContent = '○ Offline';
                badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-cream-100 text-gray-500 border border-cream-200';
            }
        });
    };

    const connection = echo.connector?.pusher?.connection;
    if (connection) {
        connection.bind('connected', () => setBadgeState(true));
        connection.bind('disconnected', () => setBadgeState(false));
        connection.bind('unavailable', () => setBadgeState(false));
        connection.bind('error', () => setBadgeState(false));
    }

    let syncTimer = null;
    let isFetching = false;

    const syncDom = async () => {
        if (isFetching) {
            return;
        }
        isFetching = true;

        try {
            const response = await fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'text/html',
                },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                return;
            }

            const html = await response.text();
            const parsed = new DOMParser().parseFromString(html, 'text/html');

            document.querySelectorAll('[data-realtime-sync]').forEach((currentEl) => {
                const key = currentEl.getAttribute('data-realtime-sync');
                if (!key) return;

                const nextEl = parsed.querySelector(`[data-realtime-sync="${key}"]`);
                if (nextEl && currentEl.innerHTML !== nextEl.innerHTML) {
                    currentEl.innerHTML = nextEl.innerHTML;
                }
            });

            if (typeof onDomUpdated === 'function') {
                onDomUpdated();
            }
        } catch (err) {
            console.warn('Realtime DOM sync failed:', err);
        } finally {
            isFetching = false;
        }
    };

    const scheduleSync = () => {
        if (syncTimer) {
            clearTimeout(syncTimer);
        }
        syncTimer = setTimeout(syncDom, 250);
    };

    const channel = channelType === 'public'
        ? echo.channel(channelName)
        : echo.private(channelName);

    channel.listen('.daycare.updated', () => {
        scheduleSync();
    });
}

