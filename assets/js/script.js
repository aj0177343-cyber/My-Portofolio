/**
 * Portfolio interactions (Vanilla JS + GSAP)
 * - Opening loader (angka besar di tengah -> reveal Hero via GSAP)
 * - Mobile navigation toggle
 * - Smooth scrolling with header offset
 * - Active nav link on scroll
 * - Typing animation
 * - Scroll reveal via GSAP ScrollTrigger (fallback: konten tetap terlihat)
 * - ID card tilt halus mengikuti mouse
 * - Back to top
 */
document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const header = document.getElementById('site-header');
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    const navLinks = Array.from(document.querySelectorAll('.nav-link[href^="#"]'));
    const backToTop = document.getElementById('backToTop');
    const sections = Array.from(document.querySelectorAll('section[id], footer[id]'));
    const hero = document.querySelector('.hero');

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const headerOffset = () => (header ? header.offsetHeight + 18 : 0);

    /* -----------------------------
       Opening sequence (alur video referensi)
       1) Layar gelap: angka besar + garis tipis berjalan mengikuti
          kesiapan aset nyata (target naik ke 100 saat window load).
       2) Saat 100, overlay memudar SAMBIL Hero melakukan reveal
          terkoordinasi: panel hero membuka, navbar turun, teks
          muncul berurutan, dan kartu foto berayun seperti ID card
          yang digantung lanyard, lalu settle.
       3) Typing profesi mulai setelah reveal utama.
       Tanpa spinner dan tanpa logo.
    ----------------------------- */
    const openingLoader = document.getElementById('openingLoader');
    const openingPercent = document.getElementById('openingPercent');
    const openingLineFill = document.getElementById('openingLineFill');

    function playHeroIntro() {
        if (prefersReduced || !window.gsap) return;

        const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
        tl.from('.site-header', { y: -14, opacity: 0, duration: 0.7 }, 0)
            .from('.hero-visual', { y: 22, opacity: 0, duration: 0.9 }, 0.05)
            .from('.hero-content-panel .hero-seq', { y: 16, opacity: 0, duration: 0.65, stagger: 0.07 }, 0.15)
            .from('.floating-badge', { opacity: 0, duration: 0.5 }, 0.65)
            .from('.floating-panel', { y: 10, opacity: 0, duration: 0.5, stagger: 0.08 }, 0.75)
            .from('.scroll-indicator', { opacity: 0, duration: 0.5 }, 0.9);
    }

    function finishOpening() {
        if (openingLoader) {
            openingLoader.classList.add('done');
            window.setTimeout(() => {
                openingLoader.style.display = 'none';
            }, 650);
        }

        // Memicu ayunan ID card (CSS), sisanya digerakkan GSAP.
        body.classList.add('intro-play');
        playHeroIntro();

        window.setTimeout(() => {
            startTyping();
        }, 950);
    }

    function startIntro() {
        if (prefersReduced || !hero) {
            if (openingLoader) openingLoader.style.display = 'none';
            window.setTimeout(() => startTyping(), 0);
            return;
        }

        const startedAt = performance.now();
        let progress = 0;
        let progressTarget = 72;
        let finished = false;
        let completeAt = null;
        let progressAtComplete = 0;

        function updateOpeningUI() {
            if (openingPercent) {
                openingPercent.textContent = String(Math.floor(progress));
            }
            if (openingLineFill) {
                openingLineFill.style.transform = 'scaleX(' + (progress / 100).toFixed(3) + ')';
            }
        }

        function markComplete() {
            progressTarget = 100;
        }

        if (document.readyState === 'complete') {
            markComplete();
        } else {
            window.addEventListener('load', markComplete, { once: true });
        }

        // Pengaman: jangan pernah menahan pengunjung lebih dari ~2,4 detik.
        window.setTimeout(markComplete, 2400);

        function openingTick(now) {
            if (finished) return;

            const currentTime = typeof now === 'number' ? now : performance.now();
            const elapsed = currentTime - startedAt;

            if (progressTarget >= 100) {
                // Fase akhir berbasis waktu: naik ke 100 dalam ~380ms.
                if (completeAt === null) {
                    completeAt = currentTime;
                    progressAtComplete = progress;
                }
                const phase = Math.min(1, (currentTime - completeAt) / 380);
                const eased = 1 - Math.pow(1 - phase, 3);
                progress = progressAtComplete + (100 - progressAtComplete) * eased;

                if (phase >= 1 && elapsed >= 850) {
                    progress = 100;
                    updateOpeningUI();
                    finished = true;
                    finishOpening();
                    return;
                }
            } else {
                // Fase awal berbasis waktu (tidak bergantung jumlah frame):
                // mendekati 72 dengan cepat, lalu menunggu aset selesai.
                progress = Math.min(72, 72 * (1 - Math.exp(-elapsed / 420)));
            }

            updateOpeningUI();
            requestAnimationFrame(openingTick);
        }

        updateOpeningUI();
        requestAnimationFrame(openingTick);
    }

    startIntro();

    /* -----------------------------
       Mobile navigation
    ----------------------------- */
    function openNav() {
        if (!navMenu || !navToggle) return;
        navMenu.classList.add('open');
        navToggle.classList.add('active');
        navToggle.setAttribute('aria-expanded', 'true');
        navToggle.setAttribute('aria-label', 'Tutup menu navigasi');
        body.classList.add('nav-open');
    }

    function closeNav() {
        if (!navMenu || !navToggle) return;
        navMenu.classList.remove('open');
        navToggle.classList.remove('active');
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Buka menu navigasi');
        body.classList.remove('nav-open');
    }

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.contains('open');
            if (isOpen) {
                closeNav();
            } else {
                openNav();
            }
        });

        // Close when clicking outside
        document.addEventListener('click', (e) => {
            const isOpen = navMenu.classList.contains('open');
            if (!isOpen) return;
            const target = e.target;
            if (header && !header.contains(target)) {
                closeNav();
            }
        });

        // Close on Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && navMenu.classList.contains('open')) {
                closeNav();
                navToggle.focus();
            }
        });

        // Reset menu state when resizing to desktop
        let resizeTimer;
        window.addEventListener('resize', () => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(() => {
                if (window.innerWidth > 992) {
                    closeNav();
                }
            }, 100);
        });
    }

    /* -----------------------------
       Smooth scrolling (with offset)
    ----------------------------- */
    function smoothScrollTo(targetSelector) {
        const target = document.querySelector(targetSelector);
        if (!target) return;
        const top = target.getBoundingClientRect().top + window.scrollY - headerOffset() + 2;
        window.scrollTo({
            top: Math.max(top, 0),
            behavior: prefersReduced ? 'auto' : 'smooth'
        });
    }

    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href^="#"]');
        if (!link) return;
        const href = link.getAttribute('href');
        if (!href || href === '#') return;
        const target = document.querySelector(href);
        if (!target) return;

        e.preventDefault();
        closeNav();
        smoothScrollTo(href);
        // Update hash without jump
        history.pushState(null, '', href);
    });

    /* -----------------------------
       Header scroll state + back to top
    ----------------------------- */
    function handleScrollState() {
        const y = window.scrollY;
        if (header) {
            header.classList.toggle('scrolled', y > 10);
        }
        if (backToTop) {
            backToTop.classList.toggle('visible', y > 500);
        }
    }

    window.addEventListener('scroll', handleScrollState, { passive: true });
    handleScrollState();

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
        });
    }

    /* -----------------------------
       Active nav link on scroll
    ----------------------------- */
    function setActiveLink() {
        if (!sections.length || !navLinks.length) return;
        const offset = headerOffset() + 120;
        let currentId = '';

        sections.forEach((section) => {
            const top = section.offsetTop - offset;
            const bottom = top + section.offsetHeight;
            if (window.scrollY >= top && window.scrollY < bottom) {
                currentId = section.id;
            }
        });

        // If near bottom of page, mark last section
        if ((window.innerHeight + window.scrollY) >= (document.body.offsetHeight - 50)) {
            const last = sections[sections.length - 1];
            if (last) currentId = last.id;
        }

        navLinks.forEach((link) => {
            const isActive = link.getAttribute('href') === `#${currentId}`;
            link.classList.toggle('active', isActive);
        });
    }

    window.addEventListener('scroll', setActiveLink, { passive: true });
    window.addEventListener('resize', () => {
        // recalc on resize (header height may change)
        setActiveLink();
    });
    setActiveLink();

    /* -----------------------------
       Typing animation (starts after intro)
    ----------------------------- */
    const typingEl = document.getElementById('typingText');
    const phrases = [
        'PHP Developer',
        'Programmer',
        'Software Developer',
        'Tech Enthusiast'
    ];
    let typingStarted = false;

    function startTyping() {
        if (!typingEl || typingStarted) return;
        typingStarted = true;

        if (prefersReduced) {
            typingEl.textContent = phrases[0];
            return;
        }

        let phraseIndex = 0;
        let charIndex = 0;
        let isDeleting = false;

        function type() {
            const current = phrases[phraseIndex];
            if (!isDeleting) {
                charIndex++;
                typingEl.textContent = current.slice(0, charIndex);
                if (charIndex === current.length) {
                    isDeleting = true;
                    setTimeout(type, 1800);
                    return;
                }
                setTimeout(type, 75);
            } else {
                charIndex--;
                typingEl.textContent = current.slice(0, charIndex);
                if (charIndex === 0) {
                    isDeleting = false;
                    phraseIndex = (phraseIndex + 1) % phrases.length;
                    setTimeout(type, 350);
                    return;
                }
                setTimeout(type, 40);
            }
        }

        type();
    }

    /* -----------------------------
       Scroll reveal (GSAP ScrollTrigger)
    ----------------------------- */
    const revealElements = Array.from(document.querySelectorAll('.reveal')).filter((el) => !el.closest('.hero'));

    if (revealElements.length) {
        if (prefersReduced || !window.gsap || !window.ScrollTrigger) {
            // Fallback: konten langsung terlihat tanpa animasi.
            revealElements.forEach((el) => el.classList.add('visible'));
        } else {
            gsap.registerPlugin(ScrollTrigger);
            revealElements.forEach((el) => {
                gsap.from(el, {
                    y: 24,
                    opacity: 0,
                    duration: 0.8,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        once: true
                    },
                    onComplete: () => el.classList.add('visible')
                });
            });
        }
    }

    /* -----------------------------
       ID card 3D tilt (mengikuti mouse, halus)
    ----------------------------- */
    const idCard = document.getElementById('idCard');
    const portraitShell = idCard ? idCard.closest('.portrait-shell') : null;

    if (idCard && portraitShell && !prefersReduced && window.matchMedia('(pointer: fine)').matches) {
        let tiltRaf = 0;
        let tiltX = 0;
        let tiltY = 0;

        function applyTilt() {
            const rotateX = (-tiltY * 5).toFixed(2);
            const rotateY = (tiltX * 7).toFixed(2);
            idCard.style.transform = 'rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg)';
            tiltRaf = 0;
        }

        portraitShell.addEventListener('pointermove', (e) => {
            const rect = portraitShell.getBoundingClientRect();
            if (!rect.width || !rect.height) return;
            tiltX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
            tiltY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
            tiltX = Math.max(-1, Math.min(1, tiltX));
            tiltY = Math.max(-1, Math.min(1, tiltY));
            if (!tiltRaf) {
                tiltRaf = requestAnimationFrame(applyTilt);
            }
        });

        portraitShell.addEventListener('pointerleave', () => {
            tiltX = 0;
            tiltY = 0;
            idCard.style.transform = '';
        });
    }

});
