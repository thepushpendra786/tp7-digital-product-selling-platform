function applyChartTheme(theme) {
    if (typeof Chart === 'undefined') return;
    const color = theme === 'dark' ? '#d8e2f0' : '#17202a';
    const grid = theme === 'dark' ? 'rgba(216,226,240,.14)' : 'rgba(23,32,42,.12)';
    Chart.defaults.color = color;
    Object.values(Chart.instances || {}).forEach(chart => {
        if (chart.options.scales) {
            Object.values(chart.options.scales).forEach(scale => {
                scale.ticks = scale.ticks || {};
                scale.grid = scale.grid || {};
                scale.ticks.color = color;
                scale.grid.color = grid;
            });
        }
        chart.update('none');
    });
}

function updateThemeIcons(theme) {
    document.querySelectorAll('#themeToggleMobile i, #themeToggleDesktop i').forEach(icon => {
        icon.classList.toggle('fa-sun', theme === 'dark');
        icon.classList.toggle('fa-moon', theme !== 'dark');
    });
}

function initTheme() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.body.classList.toggle('dark-mode', savedTheme === 'dark');
    document.body.classList.toggle('light-mode', savedTheme !== 'dark');
    updateThemeIcons(savedTheme);
    applyChartTheme(savedTheme);
}

function toggleTheme() {
    const nextTheme = document.body.classList.contains('light-mode') ? 'dark' : 'light';
    document.body.classList.toggle('dark-mode', nextTheme === 'dark');
    document.body.classList.toggle('light-mode', nextTheme === 'light');
    localStorage.setItem('theme', nextTheme);
    updateThemeIcons(nextTheme);
    applyChartTheme(nextTheme);
}

function updateCartCount() {
    if (typeof SITE_URL === 'undefined') return;
    fetch(SITE_URL + 'get-cart-count.php')
        .then(response => response.json())
        .then(data => {
            document.querySelectorAll('#cartCountDesktop, #mobileCartBadge, [data-cart-badge]').forEach(badge => {
                badge.textContent = data.count;
            });
        })
        .catch(() => {});
}

function initPriceSlider() {
    document.querySelectorAll('[data-price-output]').forEach(slider => {
        const output = document.querySelector(slider.dataset.priceOutput);
        const sync = () => { if (output) output.textContent = slider.value; };
        slider.addEventListener('input', sync);
        sync();
    });
}

function initAlerts() {
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity .35s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 400);
        }, 6000);
    });
}

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', event => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `tp7-toast tp7-toast-${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add('show'));
    setTimeout(() => { toast.classList.remove('show'); setTimeout(() => toast.remove(), 300); }, 3200);
}

function initInstantSearch() {
    const input = document.getElementById('instantSearch');
    const box = document.getElementById('searchSuggestions');
    const historyBox = document.getElementById('searchHistory');
    if (!input || !box) return;
    const history = JSON.parse(localStorage.getItem('tp7_search_history') || '[]');
    if (historyBox && history.length) {
        historyBox.innerHTML = 'Recent: ' + history.slice(0, 5).map(q => `<a href="product-list.php?search=${encodeURIComponent(q)}" class="badge bg-light text-dark me-1">${q}</a>`).join('');
    }
    let timer;
    input.addEventListener('input', () => {
        clearTimeout(timer);
        const q = input.value.trim();
        if (q.length < 2) { box.classList.add('d-none'); box.innerHTML = ''; return; }
        timer = setTimeout(() => {
            fetch(`${SITE_URL}search-suggestions.php?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    if (!data.items || !data.items.length) {
                        box.innerHTML = '<div class="suggestion-empty">No suggestions. Try templates, tools or guides.</div>';
                    } else {
                        box.innerHTML = data.items.map(item => `<a href="product-detail.php?id=${item.id}" class="suggestion-item"><strong>${item.title}</strong><span>${item.category_name || 'Digital'} - ${item.rating}</span></a>`).join('');
                    }
                    box.classList.remove('d-none');
                })
                .catch(() => { box.classList.add('d-none'); });
        }, 220);
    });
    input.form?.addEventListener('submit', () => {
        const q = input.value.trim();
        if (!q) return;
        const next = [q, ...history.filter(x => x.toLowerCase() !== q.toLowerCase())].slice(0, 8);
        localStorage.setItem('tp7_search_history', JSON.stringify(next));
    });
    document.addEventListener('click', e => { if (!box.contains(e.target) && e.target !== input) box.classList.add('d-none'); });
}

function initCounters() {
    document.querySelectorAll('[data-count-to]').forEach(el => {
        const target = Number(el.dataset.countTo || 0);
        let current = 0;
        const steps = 24;
        const inc = target / steps;
        const tick = () => {
            current += inc;
            if (current >= target) el.textContent = target.toLocaleString();
            else { el.textContent = Math.round(current).toLocaleString(); requestAnimationFrame(tick); }
        };
        tick();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initPriceSlider();
    initAlerts();
    initSmoothScroll();
    updateCartCount();
    initInstantSearch();
    initCounters();
    document.querySelectorAll('#themeToggleMobile, #themeToggleDesktop').forEach(btn => {
        btn.addEventListener('click', toggleTheme);
    });
});