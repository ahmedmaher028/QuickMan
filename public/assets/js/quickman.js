document.addEventListener('DOMContentLoaded', () => {
    // Auto-dismiss flash alerts after 5s
    document.querySelectorAll('[data-autodismiss]').forEach((el) => {
        setTimeout(() => {
            el.style.transition = 'opacity 0.3s ease';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 320);
        }, 5000);
    });

    // Live countdown for QuickDrops flash deals
    document.querySelectorAll('[data-countdown]').forEach((node) => {
        const target = new Date(node.getAttribute('data-countdown')).getTime();
        if (Number.isNaN(target)) return;

        const update = () => {
            const diff = Math.max(0, target - Date.now());
            const h = Math.floor(diff / 3600000);
            const m = Math.floor((diff % 3600000) / 60000);
            const s = Math.floor((diff % 60000) / 1000);
            node.textContent = `${String(h).padStart(2, '0')}h ${String(m).padStart(2, '0')}m ${String(s).padStart(2, '0')}s`;
        };
        update();
        setInterval(update, 1000);
    });

    // Toggle QuickDawn slot picker on checkout page
    const deliveryRadios = document.querySelectorAll('input[name="delivery_type"]');
    const slotBox = document.getElementById('quickdawn-slots');
    if (deliveryRadios.length && slotBox) {
        const syncSlots = () => {
            const selected = document.querySelector('input[name="delivery_type"]:checked');
            slotBox.style.display = selected && selected.value === 'quick_dawn' ? 'block' : 'none';
        };
        deliveryRadios.forEach((r) => r.addEventListener('change', syncSlots));
        syncSlots();
    }
});
