<footer class="site-footer" id="contact">
    <?php $spiderClass = 'spider--tr spider-footer'; $spiderVariant = 'spider--sm'; include __DIR__ . '/spider.php'; ?>
    <div class="footer-watermark" aria-hidden="true">Zainn</div>
    <div class="container footer-inner grid gap-10 md:grid-cols-2 lg:grid-cols-[1fr_auto_auto]">
        <div class="footer-brand md:col-span-2 lg:col-span-1">
            <a class="brand" href="#home" aria-label="Kembali ke beranda">
                <span class="brand-mark">&lt;/&gt;</span>
                <span class="brand-name">Zainn<span class="brand-accent">.</span></span>
            </a>
            <p class="footer-text">
                Portfolio pribadi Ahmad Umar Al-Jailani. Dibangun dengan PHP Native, HTML, CSS, dan JavaScript.
            </p>
        </div>

        <div class="footer-links">
            <p class="footer-label">Navigasi</p>
            <ul class="footer-nav">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#music">Musik</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>

        <div class="footer-social">
            <p class="footer-label">Terhubung</p>
            <div class="social-links">
                <a class="social-link" href="https://github.com/aj0177343-cyber" target="_blank" rel="noopener noreferrer" aria-label="GitHub" title="GitHub">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.48 2 2 6.58 2 12.23C2 16.75 4.87 20.58 8.84 21.93C9.34 22.03 9.52 21.71 9.52 21.44C9.52 21.2 9.51 20.39 9.51 19.42C6.73 20.04 6.14 18.06 6.14 18.06C5.69 16.88 5.03 16.57 5.03 16.57C4.12 15.94 5.1 15.95 5.1 15.95C6.1 16.02 6.63 17 6.63 17C7.52 18.56 8.97 18.11 9.54 17.85C9.63 17.19 9.89 16.74 10.17 16.49C7.95 16.23 5.62 15.35 5.62 11.44C5.62 10.33 6.01 9.42 6.65 8.7C6.55 8.44 6.2 7.39 6.75 5.97C6.75 5.97 7.59 5.7 9.5 7.02C10.3 6.79 11.15 6.68 12 6.68C12.85 6.68 13.7 6.79 14.5 7.02C16.41 5.7 17.25 5.97 17.25 5.97C17.8 7.39 17.45 8.44 17.35 8.7C17.99 9.42 18.38 10.33 18.38 11.44C18.38 15.36 16.04 16.23 13.82 16.48C14.18 16.8 14.5 17.42 14.5 18.38C14.5 19.76 14.49 20.86 14.49 21.44C14.49 21.71 14.67 22.03 15.17 21.93C19.14 20.58 22 16.75 22 12.23C22 6.58 17.52 2 12 2Z"/></svg>
                </a>
                <a class="social-link" href="#" aria-label="TikTok" title="TikTok">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                </a>
                <a class="social-link" href="#" aria-label="Instagram" title="Instagram">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
                </a>
            </div>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> <span class="text-accent">Ahmad Umar Al-Jailani</span>. Semua hak dilindungi.</p>
        <p class="footer-note">Dibuat dengan perhatian pada detail.</p>
    </div>
</footer>
