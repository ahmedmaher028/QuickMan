document.addEventListener('DOMContentLoaded', () => {
    // Flash messages can be dismissed or fade out on their own.
    document.querySelectorAll('[data-autodismiss]').forEach((node) => {
        window.setTimeout(() => {
            node.style.transition = 'opacity 0.25s ease';
            node.style.opacity = '0';
            window.setTimeout(() => node.remove(), 260);
        }, 5000);
    });

    document.querySelectorAll('[data-dismiss]').forEach((button) => {
        button.addEventListener('click', () => button.closest('[data-autodismiss], .alert')?.remove());
    });

    // Mobile navigation drawer
    const drawer = document.querySelector('[data-drawer]');
    const openDrawer = document.querySelector('[data-drawer-open]');
    const closeDrawer = document.querySelector('[data-drawer-close]');

    const toggleDrawer = (open) => {
        if (!drawer) return;
        drawer.classList.toggle('is-open', open);
        document.body.style.overflow = open ? 'hidden' : '';
    };

    openDrawer?.addEventListener('click', () => toggleDrawer(true));
    closeDrawer?.addEventListener('click', () => toggleDrawer(false));
    drawer?.addEventListener('click', (event) => {
        if (event.target === drawer) toggleDrawer(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') toggleDrawer(false);
    });

    // Flash deal countdowns
    document.querySelectorAll('[data-countdown]').forEach((node) => {
        const target = new Date(node.dataset.countdown).getTime();
        if (Number.isNaN(target)) return;

        const update = () => {
            const remaining = Math.max(0, target - Date.now());
            const hours = Math.floor(remaining / 3600000);
            const minutes = Math.floor((remaining % 3600000) / 60000);
            const seconds = Math.floor((remaining % 60000) / 1000);

            if (remaining <= 0) {
                node.textContent = 'Deal ended';
                return;
            }

            node.textContent = `${String(hours).padStart(2, '0')}h ${String(minutes).padStart(2, '0')}m ${String(seconds).padStart(2, '0')}s`;
        };

        update();
        window.setInterval(update, 1000);
    });

    // Checkout: only show the delivery slot picker for scheduled deliveries.
    const deliveryRadios = document.querySelectorAll('input[name="delivery_type"]');
    const slotPicker = document.getElementById('quickdawn-slots');
    if (deliveryRadios.length && slotPicker) {
        const syncSlotPicker = () => {
            const selected = document.querySelector('input[name="delivery_type"]:checked');
            const isScheduled = selected?.value === 'quick_dawn';
            slotPicker.hidden = !isScheduled;
            const select = slotPicker.querySelector('select');
            if (select) select.required = isScheduled;
        };
        deliveryRadios.forEach((radio) => radio.addEventListener('change', syncSlotPicker));
        syncSlotPicker();
    }

    // Quantity steppers on product pages
    document.querySelectorAll('[data-qty]').forEach((control) => {
        const input = control.querySelector('input[type="number"]');
        if (!input) return;

        control.querySelectorAll('[data-qty-step]').forEach((button) => {
            button.addEventListener('click', () => {
                const step = Number(button.dataset.qtyStep || 1);
                const min = Number(input.min || 1);
                const max = Number(input.max || 99);
                const next = Math.min(max, Math.max(min, (Number(input.value) || min) + step));
                input.value = next;
            });
        });
    });

    // Collapsible filters on smaller screens
    const filterToggle = document.querySelector('[data-filter-toggle]');
    const filterCard = document.querySelector('[data-filter-card]');
    filterToggle?.addEventListener('click', () => {
        filterCard?.classList.toggle('collapsed');
    });
});
