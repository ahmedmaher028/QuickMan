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

    // Confirmation prompts for destructive actions
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    // Dark / light theme toggle (persisted in localStorage)
    const root = document.documentElement;
    const isDark = () => root.getAttribute('data-theme') === 'dark';
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(isDark()));
        button.addEventListener('click', () => {
            const nextDark = !isDark();
            if (nextDark) {
                root.setAttribute('data-theme', 'dark');
            } else {
                root.removeAttribute('data-theme');
            }
            try {
                localStorage.setItem('quickman-theme', nextDark ? 'dark' : 'light');
            } catch (e) {}
            document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
                toggle.setAttribute('aria-pressed', String(nextDark));
            });
        });
    });

    // Location cascade: governorate -> city -> delivery zone
    document.querySelectorAll('form[data-location-form]').forEach((form) => {
        const treeNode = form.querySelector('script[data-location-tree]');
        if (!treeNode) return;

        let tree = [];
        try {
            tree = JSON.parse(treeNode.textContent || '[]');
        } catch (e) {
            tree = [];
        }
        if (!Array.isArray(tree) || tree.length === 0) return;

        const govSelect = form.querySelector('[data-location-governorate]');
        const citySelect = form.querySelector('[data-location-city]');
        const zoneSelect = form.querySelector('[data-location-zone]');
        const hint = form.querySelector('[data-location-hint]');

        const renderZones = (city) => {
            if (!zoneSelect) return;
            const zones = Array.isArray(city?.zones) ? city.zones : [];
            zoneSelect.innerHTML = '';
            const anyOption = document.createElement('option');
            anyOption.value = '';
            anyOption.textContent = 'Any available area';
            zoneSelect.appendChild(anyOption);
            zones.forEach((zone) => {
                const option = document.createElement('option');
                option.value = zone.id ?? '';
                option.textContent = `${zone.name}${zone.eta ? ' · ' + zone.eta : ''}`;
                zoneSelect.appendChild(option);
            });
            if (zones.length) zoneSelect.value = String(zones[0].id ?? '');
            if (hint) {
                hint.textContent = zones.length
                    ? `${zones.length} delivery area${zones.length === 1 ? '' : 's'} available in ${city?.name ?? 'your area'}.`
                    : `Coverage is being configured in ${city?.name ?? 'your area'}.`;
            }
        };

        const renderCities = (governorate) => {
            if (!citySelect) return;
            const cities = Array.isArray(governorate?.cities) ? governorate.cities : [];
            citySelect.innerHTML = '';
            cities.forEach((city) => {
                const option = document.createElement('option');
                option.value = city.id ?? '';
                option.textContent = city.name ?? '';
                citySelect.appendChild(option);
            });
            citySelect.selectedIndex = cities.length ? 0 : -1;
            renderZones(cities[0]);
        };

        govSelect?.addEventListener('change', () => {
            const governorate = tree[govSelect.selectedIndex] ?? null;
            renderCities(governorate);
        });

        citySelect?.addEventListener('change', () => {
            const governorate = tree[govSelect?.selectedIndex ?? 0] ?? null;
            const cities = Array.isArray(governorate?.cities) ? governorate.cities : [];
            const city = cities[citySelect.selectedIndex] ?? null;
            renderZones(city);
        });
    });
});
