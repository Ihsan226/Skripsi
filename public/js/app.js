/**
 * Dimsum Yummyy — App JavaScript
 * Smooth page transitions, responsive sidebar, scroll utilities
 */

(function () {
    'use strict';

    /* ============================================================
       1. PAGE TRANSITION
       Hanya menggunakan thin progress bar + content fade-out.
       Tidak ada overlay biru penuh — menghindari layar biru sebelum pindah.
    ============================================================ */
    const loader      = document.getElementById('page-loader');
    const mainContent = document.querySelector('.main-content');

    // Pastikan overlay TIDAK pernah aktif (hapus class jika ada)
    const overlay = document.getElementById('page-transition-overlay');
    if (overlay) {
        overlay.style.display = 'none'; // sembunyikan permanen
    }

    function showLoader() {
        if (loader) {
            loader.classList.remove('done');
            loader.classList.add('active');
        }
    }

    function hideLoader() {
        if (loader) {
            loader.classList.add('done');
            setTimeout(() => loader.classList.remove('active', 'done'), 350);
        }
    }

    function fadeOutContent() {
        if (mainContent) {
            mainContent.style.transition = 'opacity 0.18s ease';
            mainContent.style.opacity    = '0';
        }
    }

    // Intercept navigation clicks
    document.addEventListener('click', function (e) {
        const link = e.target.closest('a[href]');
        if (!link) return;

        const href = link.getAttribute('href');
        if (!href) return;

        // Skip semua yang bukan navigasi halaman biasa
        if (
            link.target === '_blank'           ||
            href.startsWith('#')               ||
            href.startsWith('javascript')      ||
            href.startsWith('mailto')          ||
            href.startsWith('tel')             ||
            link.hasAttribute('download')      ||
            e.ctrlKey || e.metaKey || e.shiftKey
        ) return;

        if (link.dataset.bsToggle)             return;

        // Skip hapus (confirm dialog)
        const onclickAttr = link.getAttribute('onclick') || '';
        if (onclickAttr.includes('confirm'))   return;

        e.preventDefault();

        showLoader();
        fadeOutContent();

        // Navigasi setelah animasi fade selesai (180ms)
        setTimeout(() => { window.location.href = href; }, 180);
    });

    // Saat halaman dimuat / kembali dari cache — pastikan konten terlihat
    function onPageReady() {
        hideLoader();
        if (mainContent) {
            mainContent.style.transition = '';
            mainContent.style.opacity    = '1';
        }
    }

    // pageshow menangani cache navigation (back/forward)
    window.addEventListener('pageshow', onPageReady);
    // DOMContentLoaded sebagai fallback
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', onPageReady);
    } else {
        onPageReady();
    }

    /* ============================================================
       2. RESPONSIVE SIDEBAR TOGGLE
    ============================================================ */
    const sidebar   = document.getElementById('appSidebar');
    const backdrop  = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggleBtn');

    function openSidebar() {
        if (!sidebar) return;
        sidebar.classList.add('open');
        if (backdrop) {
            backdrop.style.display = 'block';
            // Force reflow for transition
            backdrop.offsetHeight;
            backdrop.classList.add('active');
        }
        document.body.style.overflow = 'hidden';
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        if (!sidebar) return;
        sidebar.classList.remove('open');
        if (backdrop) {
            backdrop.classList.remove('active');
            setTimeout(() => { backdrop.style.display = 'none'; }, 260);
        }
        document.body.style.overflow = '';
        if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            const isOpen = sidebar && sidebar.classList.contains('open');
            isOpen ? closeSidebar() : openSidebar();
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    // Close sidebar on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar && sidebar.classList.contains('open')) {
            closeSidebar();
        }
    });

    // Close sidebar on resize to desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth > 991 && sidebar) {
            closeSidebar();
            document.body.style.overflow = '';
        }
    });

    /* ============================================================
       3. TOPBAR SCROLL SHADOW
    ============================================================ */
    const topbar = document.querySelector('.topbar-fixed');

    if (topbar) {
        const onScroll = () => {
            topbar.classList.toggle('scrolled', window.scrollY > 10);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    /* ============================================================
       4. SCROLL TO TOP BUTTON
    ============================================================ */
    const scrollBtn = document.getElementById('scrollTopBtn');

    if (scrollBtn) {
        window.addEventListener('scroll', function () {
            scrollBtn.classList.toggle('visible', window.scrollY > 300);
        }, { passive: true });

        scrollBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ============================================================
       5. ACTIVE SIDEBAR LINK HIGHLIGHT
       (already handled server-side but ensure visual on fast nav)
    ============================================================ */
    const currentPath = window.location.pathname;
    document.querySelectorAll('.sidebar-link[href]').forEach(function (link) {
        const linkPath = new URL(link.href, window.location.origin).pathname;
        // Mark active if current page starts with link path (for sub-routes)
        if (currentPath === linkPath || currentPath.startsWith(linkPath + '/')) {
            link.classList.add('active');
        }
    });

    /* ============================================================
       6. BOOTSTRAP TOOLTIP INIT
    ============================================================ */
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el, { trigger: 'hover' });
        });
    }

    /* ============================================================
       7. LIVE CLOCK
    ============================================================ */
    const clockTargets = document.querySelectorAll('[data-live-clock]');

    if (clockTargets.length) {
        const pad = (v) => String(v).padStart(2, '0');
        const tick = () => {
            const now  = new Date();
            const time = pad(now.getHours()) + ':' + pad(now.getMinutes());
            clockTargets.forEach((el) => { el.textContent = time; });
        };
        tick();
        setInterval(tick, 1000);
    }

    /* ============================================================
       8. AUTO-DISMISS ALERTS
    ============================================================ */
    document.querySelectorAll('.alert.alert-success, .alert.alert-info').forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert && bootstrap.Alert.getOrCreateInstance
                ? bootstrap.Alert.getOrCreateInstance(alert)
                : null;
            if (bsAlert) { bsAlert.close(); }
            else { alert.style.opacity = '0'; alert.style.transition = 'opacity 0.4s'; }
        }, 4000);
    });

}());
