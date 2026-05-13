document.addEventListener('DOMContentLoaded', function () {
    const sidebar        = document.getElementById('sidebar');
    const overlay        = document.getElementById('sidebarOverlay');
    const hamburgerBtn   = document.getElementById('hamburgerBtn');
    const toggleInnerBtn = document.getElementById('sidebarToggleInner');

    function openSidebar() {
        sidebar?.classList.add('open');
        overlay?.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('show');
        document.body.style.overflow = '';
    }

    hamburgerBtn?.addEventListener('click', openSidebar);
    toggleInnerBtn?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    window.addEventListener('resize', function () {
        if (window.innerWidth > 992) {
            closeSidebar();
        }
    });

    const alerts = document.querySelectorAll('.alert-custom.success, .alert-custom.error');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    const currentPath = window.location.pathname.split('/').pop();
    document.querySelectorAll('.menu-item').forEach(function (item) {
        const href = item.getAttribute('href');
        if (href && href === currentPath) {
            item.classList.add('active');
        }
    });

    document.querySelectorAll('[title]').forEach(function (el) {
    });

    console.log('%c QRIS Dashboard', 'color:#2563eb;font-size:1.2rem;font-weight:bold;');
    console.log('%c Sistem Rekap Transaksi Digital', 'color:#06b6d4;font-size:0.85rem;');
});
