// ElectroMart — Global JavaScript
document.addEventListener('DOMContentLoaded', function () {

    // ── Hamburger nav toggle ────────────────────
    const navToggle = document.getElementById('navToggle');
    const navLinks  = document.getElementById('navLinks');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', function () {
            navLinks.classList.toggle('active');
        });
        // Close menu on outside click
        document.addEventListener('click', function (e) {
            if (!navToggle.contains(e.target) && !navLinks.contains(e.target)) {
                navLinks.classList.remove('active');
            }
        });
    }

    // ── Highlight active nav link ───────────────
    const currentPath = window.location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.nav-links a').forEach(function (link) {
        const href = link.getAttribute('href').split('/').pop();
        if (href === currentPath) {
            link.classList.add('nav-active');
        }
    });

    // ── Auto-dismiss alerts ─────────────────────
    document.querySelectorAll('.alert').forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 600);
        }, 5000);
    });

});
