/*
 * EngLearn — subtle entrance motion.
 * Progressive enhancement: content is only hidden once we know anime.js
 * is available and the visitor has not asked for reduced motion.
 */
(function () {
    'use strict';

    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function init() {
        if (typeof window.anime === 'undefined' || reduceMotion.matches) {
            return;
        }

        document.documentElement.classList.add('js-motion');

        var reveal = document.querySelectorAll('[data-animate]');
        if (reveal.length) {
            window.anime({
                targets: reveal,
                opacity: [0, 1],
                translateY: [18, 0],
                duration: 720,
                easing: 'easeOutCubic',
                delay: window.anime.stagger(65, { start: 90 }),
                complete: function () {
                    reveal.forEach(function (el) {
                        el.style.transform = '';
                    });
                },
            });
        }

        var navLinks = document.querySelectorAll('.app-sidebar nav a, .app-sidebar nav button');
        if (navLinks.length) {
            window.anime({
                targets: navLinks,
                opacity: [0, 1],
                translateX: [-8, 0],
                duration: 480,
                easing: 'easeOutQuad',
                delay: window.anime.stagger(22, { start: 120 }),
                complete: function () {
                    navLinks.forEach(function (el) {
                        el.style.transform = '';
                    });
                },
            });
        }

        document.querySelectorAll('[data-count]').forEach(function (el) {
            var target = parseFloat(el.getAttribute('data-count')) || 0;
            var state = { value: 0 };
            window.anime({
                targets: state,
                value: target,
                round: 1,
                duration: 1100,
                easing: 'easeOutExpo',
                update: function () {
                    el.textContent = state.value;
                },
            });
        });

        document.querySelectorAll('[data-progress]').forEach(function (el) {
            var target = Math.max(0, Math.min(100, parseFloat(el.getAttribute('data-progress')) || 0));
            window.anime({
                targets: el,
                width: ['0%', target + '%'],
                duration: 1200,
                easing: 'easeOutQuart',
                delay: 260,
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
