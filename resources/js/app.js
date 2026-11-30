import QRCode from 'qrcode';
import { initRealtime } from './realtime';

function bindInteractiveWidgets() {
    document.querySelectorAll('[data-qr-text]').forEach((canvas) => {
        const text = canvas.getAttribute('data-qr-text');
        if (!text || canvas.dataset.qrRendered === text) return;

        QRCode.toCanvas(canvas, text, {
            width: 220,
            margin: 2,
            color: {
                dark: '#3B3540',
                light: '#FFFDF9',
            },
        }).then(() => {
            canvas.dataset.qrRendered = text;
        }).catch((err) => {
            console.error('QR generation error:', err);
        });
    });

    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
        if (btn.dataset.copyBound === '1') return;
        btn.dataset.copyBound = '1';

        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy-text');
            if (!text) return;
            try {
                await navigator.clipboard.writeText(text);
                const original = btn.innerHTML;
                btn.innerHTML = '✓ Link Tersalin!';
                setTimeout(() => {
                    btn.innerHTML = original;
                }, 2000);
            } catch {
                window.prompt('Salin link berikut:', text);
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    bindInteractiveWidgets();
    initRealtime(bindInteractiveWidgets);
});
