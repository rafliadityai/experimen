document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // Mobile menu toggle
    const toggle = document.getElementById('mobile-menu-toggle');
    const closeBtn = document.getElementById('mobile-navigation-close');
    const mobileMenu = document.getElementById('mobile-navigation');
    const overlay = document.getElementById('mobile-nav-overlay');

    function openMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.add('is-open');
        if (overlay) overlay.classList.add('is-visible');
        document.body.classList.add('menu-open');
        if (toggle) toggle.setAttribute('aria-expanded', 'true');
    }

    function closeMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.remove('is-open');
        if (overlay) overlay.classList.remove('is-visible');
        document.body.classList.remove('menu-open');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
    }

    if (toggle) toggle.addEventListener('click', openMenu);
    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (overlay) overlay.addEventListener('click', closeMenu);

    // Mobile submenu toggles
    document.querySelectorAll('.mobile-submenu-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const item = btn.closest('.mobile-navigation-item');
            const open = item.classList.toggle('submenu-open');
            btn.setAttribute('aria-expanded', open);
        });
    });

    // Swiper hero slider
    if (typeof Swiper !== 'undefined') {
        const heroEl = document.querySelector('.hero-swiper');
        if (heroEl) {
            new Swiper(heroEl, {
                loop: true,
                autoplay: {
                    delay: parseInt(heroEl.dataset.autoplayDelay) || 4000,
                    direction: heroEl.dataset.autoplayDirection || 'forward',
                    disableOnInteraction: false,
                },
                initialSlide: parseInt(heroEl.dataset.initialSlide) || 0,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
            });
        }
    }

    // AOS init
    if (typeof AOS !== 'undefined') {
        AOS.init({
            once: true,
            duration: 800,
            easing: 'ease-out',
        });
    }

    // Header scrolled state
    const header = document.getElementById('site-header');
    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 20) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }
        });
    }
});
