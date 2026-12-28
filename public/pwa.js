if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js');

async function enablePush(button) {
    const status = document.getElementById('push-status');
    try {
        if (await Notification.requestPermission() !== 'granted') throw new Error('Permission was not given.');
        const reg = await navigator.serviceWorker.ready;
        const key = button.dataset.key.replace(/-/g, '+').replace(/_/g, '/');
        const bytes = Uint8Array.from(atob(key + '='.repeat((4 - key.length % 4) % 4)), c => c.charCodeAt(0));
        const sub = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: bytes });
        const res = await fetch('/push/subscribe', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
            },
            body: JSON.stringify(sub),
        });
        if (!res.ok) throw new Error('The server did not save it.');
        status.textContent = 'This browser can now receive reminders.';
    } catch (e) {
        status.textContent = 'Could not enable: ' + e.message;
    }
}
