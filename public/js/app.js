/* ============================================================
   Digital Repository — FST UIN Jakarta  |  app.js  v2.0
   ============================================================ */
document.addEventListener('DOMContentLoaded', function () {

    /* ----------------------------------------------------------
       HAMBURGER / MOBILE MENU
    ---------------------------------------------------------- */
    var hamburger  = document.getElementById('hamburger-btn');
    var mobileNav  = document.getElementById('mobile-nav');

    if (hamburger && mobileNav) {
        hamburger.addEventListener('click', function () {
            var open = mobileNav.classList.toggle('open');
            hamburger.classList.toggle('open', open);
            hamburger.setAttribute('aria-expanded', String(open));
        });

        // Close on outside click
        document.addEventListener('click', function (e) {
            if (!hamburger.contains(e.target) && !mobileNav.contains(e.target)) {
                mobileNav.classList.remove('open');
                hamburger.classList.remove('open');
                hamburger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ----------------------------------------------------------
       NAVBAR — add shadow on scroll
    ---------------------------------------------------------- */
    var navbar = document.getElementById('main-navbar');
    if (navbar) {
        window.addEventListener('scroll', function () {
            navbar.style.boxShadow = window.scrollY > 40
                ? '0 4px 20px rgba(26,46,90,.18)'
                : '0 2px 12px rgba(26,46,90,.12)';
        }, { passive: true });
    }

    /* ----------------------------------------------------------
       COUNT-UP ANIMATION
    ---------------------------------------------------------- */
    function countUp(el, target, duration) {
        var start   = 0;
        var step    = target / (duration / 16);
        var timer   = setInterval(function () {
            start += step;
            if (start >= target) { start = target; clearInterval(timer); }
            el.textContent = Math.floor(start).toLocaleString('id-ID');
        }, 16);
    }

    var counters = document.querySelectorAll('[data-count]');
    if (counters.length) {
        var countObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting && !entry.target.dataset.done) {
                    entry.target.dataset.done = '1';
                    countUp(entry.target, parseInt(entry.target.dataset.count, 10), 1400);
                }
            });
        }, { threshold: 0.4 });
        counters.forEach(function (c) { countObs.observe(c); });
    }

    /* ----------------------------------------------------------
       SCROLL REVEAL
    ---------------------------------------------------------- */
    var reveals = document.querySelectorAll('.reveal');
    if (reveals.length) {
        var revealObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var delay = parseInt(entry.target.dataset.delay || 0, 10);
                    setTimeout(function () {
                        entry.target.classList.add('in');
                    }, delay);
                    revealObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(function (r) { revealObs.observe(r); });
    }

    /* ----------------------------------------------------------
       FILTER PILLS — Recent Docs
    ---------------------------------------------------------- */
    var pills    = document.querySelectorAll('.filter-pill');
    var docCards = document.querySelectorAll('.doc-card[data-cat]');

    pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            pills.forEach(function (p) { p.classList.remove('active'); });
            pill.classList.add('active');

            var cat = pill.dataset.filter;
            docCards.forEach(function (card) {
                var show = cat === 'all' || card.dataset.cat === cat;
                card.style.display = show ? '' : 'none';
                if (show) {
                    // re-trigger hover appearance
                    card.style.opacity = '1';
                }
            });
        });
    });

    /* ----------------------------------------------------------
       SEARCH HINT CHIPS
    ---------------------------------------------------------- */
    document.querySelectorAll('.search-hint').forEach(function (hint) {
        hint.addEventListener('click', function () {
            var field = document.querySelector('.search-field');
            if (field) { field.value = hint.textContent.trim(); field.focus(); }
        });
    });

    /* ----------------------------------------------------------
       SMOOTH SCROLL for anchor links
    ---------------------------------------------------------- */
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var target = document.querySelector(link.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

});
