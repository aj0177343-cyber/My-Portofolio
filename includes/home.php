<section class="hero section" id="home" aria-label="Beranda">
    <?php $spiderClass = 'spider--tl'; $spiderVariant = ''; include __DIR__ . '/spider.php'; ?>
    <?php $spiderClass = 'spider--tr'; $spiderVariant = 'spider--sm'; include __DIR__ . '/spider.php'; ?>
    <div class="hero-watermark" aria-hidden="true"><span>Welcome</span></div>
    <div class="hero-side-label" aria-hidden="true">Portfolio &bull; <?php echo date('Y'); ?></div>
    <div class="container hero-inner">
        <div class="hero-visual reveal">
            <div class="portrait-shell">
                <div class="id-swing">
                    <div class="id-lanyard" aria-hidden="true">
                        <span class="id-lanyard-text">AHMAD UMAR AL-JAILANI &bull; PHP DEVELOPER &bull;</span>
                        <span class="id-clip"></span>
                    </div>

                <div class="portrait-frame" id="idCard">
                    <div class="portrait-frame-top">
                        <span class="frame-dot"></span>
                        <span class="frame-label">PROFILE / 01</span>
                    </div>
                    <div class="id-card-head" aria-hidden="true">
                        <span class="id-card-head-main">PHP DEVELOPER</span>
                        <span class="id-card-head-sub">Portfolio</span>
                    </div>
                    <div class="portrait-image-wrap">
                        <img
                            src="assets/images/profil.jpeg"
                            alt="Foto profil Ahmad Umar Al-Jailani"
                            class="portrait-image"
                            width="520"
                            height="680"
                            loading="eager"
                            decoding="async"
                            fetchpriority="high"
                        >
                        <div class="portrait-overlay" aria-hidden="true"></div>
                        <span class="id-name-strip" aria-hidden="true">Ahmad Umar Al-Jailani</span>
                        <span class="id-card-side" aria-hidden="true">Portfolio &bull; 2026</span>
                    </div>
                    <div class="portrait-frame-bottom">
                        <span class="frame-coord">ID: AU-DEV</span>
                        <span class="frame-coord accent">ONLINE</span>
                    </div>
                </div>
                </div>

                <div class="floating-badge" aria-label="Status ketersediaan">
                    <span class="badge-dot"></span>
                    <span class="floating-badge-text">
                        <span class="floating-badge-title">Available for Collaboration</span>
                        <span class="floating-badge-sub">Open to learning &amp; projects</span>
                    </span>
                </div>

                <div class="floating-panel floating-panel-role" aria-hidden="true">
                    <span class="floating-panel-label">Role</span>
                    <span class="floating-panel-value">PHP Developer</span>
                </div>

                <div class="floating-panel floating-panel-tech" aria-hidden="true">
                    <span class="floating-panel-label">Focus</span>
                    <span class="floating-panel-value small">Web Dev</span>
                </div>

            </div>
        </div>

        <div class="hero-content reveal">
            <div class="hero-content-panel">
                <div class="panel-topbar hero-seq" style="--delay: 0.3s">
                    <p class="eyebrow hero-eyebrow">Portfolio</p>
                    <span class="panel-index">/ <?php echo date('Y'); ?></span>
                </div>

                <p class="hero-greeting hero-seq" style="--delay: 0.38s">Halo, saya</p>
                <h1 class="hero-title hero-seq" style="--delay: 0.46s">
                    <span class="hero-name">Ahmad Umar</span>
                    <span class="hero-name-accent">Al-Jailani</span>
                </h1>

                <div class="role-row hero-seq" style="--delay: 0.64s">
                    <span class="role-line" aria-hidden="true"></span>
                    <p class="hero-role">
                        <span class="role-prefix">Saya seorang</span>
                        <span class="typing-wrap">
                            <span class="typing-text" id="typingText" aria-live="polite"></span>
                            <span class="typing-cursor" aria-hidden="true">|</span>
                        </span>
                    </p>
                </div>

                <p class="hero-description hero-seq" style="--delay: 0.74s">
                    Saya seorang programmer muda dan senang mencari tahu tentang perkembangan developer saat ini.
                </p>

                <div class="hero-actions hero-seq" style="--delay: 0.84s">
                    <a class="btn btn-primary" href="#projects">
                        <span>Lihat Proyek</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 17L17 7M7 7H17V17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="btn btn-outline" href="#contact">Hubungi Saya</a>
                </div>

                <div class="hero-divider hero-seq" style="--delay: 0.92s"></div>

                <div class="hero-bottom hero-seq" style="--delay: 0.98s">
                    <div class="hero-social">
                        <span class="hero-social-label">Temukan saya</span>
                        <div class="social-links hero-social-links">
                            <a class="social-link" href="https://github.com/aj0177343-cyber" target="_blank" rel="noopener noreferrer" aria-label="GitHub" title="GitHub">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.48 2 2 6.58 2 12.23C2 16.75 4.87 20.58 8.84 21.93C9.34 22.03 9.52 21.71 9.52 21.44C9.52 21.2 9.51 20.39 9.51 19.42C6.73 20.04 6.14 18.06 6.14 18.06C5.69 16.88 5.03 16.57 5.03 16.57C4.12 15.94 5.1 15.95 5.1 15.95C6.1 16.02 6.63 17 6.63 17C7.52 18.56 8.97 18.11 9.54 17.85C9.63 17.19 9.89 16.74 10.17 16.49C7.95 16.23 5.62 15.35 5.62 11.44C5.62 10.33 6.01 9.42 6.65 8.7C6.55 8.44 6.2 7.39 6.75 5.97C6.75 5.97 7.59 5.7 9.5 7.02C10.3 6.79 11.15 6.68 12 6.68C12.85 6.68 13.7 6.79 14.5 7.02C16.41 5.7 17.25 5.97 17.25 5.97C17.8 7.39 17.45 8.44 17.35 8.7C17.99 9.42 18.38 10.33 18.38 11.44C18.38 15.36 16.04 16.23 13.82 16.48C14.18 16.8 14.5 17.42 14.5 18.38C14.5 19.76 14.49 20.86 14.49 21.44C14.49 21.71 14.67 22.03 15.17 21.93C19.14 20.58 22 16.75 22 12.23C22 6.58 17.52 2 12 2Z"/></svg>
                            </a>
                            <a class="social-link" href="#" aria-label="TikTok" title="TikTok">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                            </a>
                            <a class="social-link" href="#" aria-label="Instagram" title="Instagram">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                            </a>
                        </div>
                    </div>

                    <div class="hero-mini-stat">
                        <span class="mini-stat-label">Fokus</span>
                        <span class="mini-stat-value">Web &amp; Software Development</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <a class="scroll-indicator" href="#about" aria-label="Scroll ke bagian About">
        <span class="scroll-mouse"><span class="scroll-wheel"></span></span>
        <span class="scroll-text">Scroll</span>
    </a>
</section>
