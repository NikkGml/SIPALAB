// Delegated handler for confirm dialogs (Hapus, etc.)
document.addEventListener('click', function (event) {
    const target = event.target.closest('[data-confirm]');
    if (target) {
        const message = target.getAttribute('data-confirm');
        if (!confirm(message)) {
            event.preventDefault();
        }
    }

    // Delegated handler untuk Tab Switcher Grafik di Dashboard
    const tabBtn = event.target.closest('.grafik-tab-btn');
    if (tabBtn) {
        const src = tabBtn.getAttribute('data-src');
        const title = tabBtn.getAttribute('data-title');
        const imgEl = document.getElementById('grafik-active-image');
        const titleEl = document.getElementById('grafik-active-title');
        const downloadBtn = document.getElementById('grafik-btn-download');
        const fullviewBtn = document.getElementById('grafik-btn-full');

        if (imgEl && src) {
            imgEl.style.opacity = '0.3';
            setTimeout(function () {
                imgEl.src = src;
                imgEl.style.opacity = '1';
            }, 120);
        }

        if (titleEl && title) {
            titleEl.textContent = title;
        }

        if (downloadBtn && src) {
            downloadBtn.href = src;
        }

        if (fullviewBtn && src) {
            fullviewBtn.href = src;
        }

        document.querySelectorAll('.grafik-tab-btn').forEach(function (btn) {
            btn.classList.remove('active');
        });
        tabBtn.classList.add('active');
    }
});

// Dynamic event bindings for elements inside swapped content
function bindDynamicEvents() {
    const addRowButton = document.getElementById('add-row');
    if (addRowButton && !addRowButton.dataset.bound) {
        addRowButton.dataset.bound = 'true';
        addRowButton.addEventListener('click', function () {
            const wrapper = document.getElementById('alat-wrapper');
            if (!wrapper) return;

            const row = document.createElement('div');
            row.className = 'row-item';
            row.innerHTML = `
                <select name="alat_id[]" required>
                    <option value="">-- Pilih Alat --</option>
                    <option value="1">Keyboard</option>
                    <option value="2">Mouse</option>
                    <option value="3">Windows 11</option>
                </select>
                <input type="number" name="jumlah[]" min="1" value="1" required>
            `;
            wrapper.appendChild(row);
        });
    }
}

// Seamless Instant Menu Navigation (PJAX content swapper)
document.addEventListener('DOMContentLoaded', function () {
    bindDynamicEvents();

    const navLinks = document.querySelectorAll('.sidebar nav a:not(.logout-link)');
    const contentWrapper = document.getElementById('dynamic-content-wrapper');

    function updateActiveNav(targetHref) {
        navLinks.forEach(function (link) {
            const href = link.getAttribute('href');
            if (href && targetHref.includes(href.split('?')[0])) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    }

    function loadPage(url, pushState = true) {
        if (!contentWrapper) {
            window.location.href = url;
            return;
        }

        // Soft fade out dynamic content only (topbar and sidebar stay completely still)
        contentWrapper.classList.add('is-switching');

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (response) {
                if (!response.ok) throw new Error('Network error');
                return response.text();
            })
            .then(function (html) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.getElementById('dynamic-content-wrapper');

                if (newContent) {
                    if (doc.title) {
                        document.title = doc.title;
                    }

                    setTimeout(function () {
                        contentWrapper.innerHTML = newContent.innerHTML;
                        updateActiveNav(url);
                        bindDynamicEvents();

                        requestAnimationFrame(function () {
                            contentWrapper.classList.remove('is-switching');
                        });
                    }, 100);

                    if (pushState) {
                        window.history.pushState({ url: url }, '', url);
                    }
                } else {
                    window.location.href = url;
                }
            })
            .catch(function () {
                window.location.href = url;
            });
    }

    navLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            if (link.classList.contains('active')) {
                e.preventDefault();
                return;
            }

            const targetUrl = link.getAttribute('href');
            if (!targetUrl || targetUrl === '#' || targetUrl.startsWith('javascript:')) return;

            e.preventDefault();
            loadPage(targetUrl, true);
        });
    });

    // Handle browser back/forward buttons
    window.addEventListener('popstate', function (e) {
        loadPage(window.location.href, false);
    });
});
