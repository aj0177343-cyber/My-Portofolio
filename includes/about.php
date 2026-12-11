<section class="section" id="about" aria-label="Tentang saya">
    <?php $spiderClass = 'spider--tr'; $spiderVariant = 'spider--sm'; include __DIR__ . '/spider.php'; ?>
    <div class="container">
        <div class="section-header reveal">
            <span class="section-watermark" aria-hidden="true">About</span>
            <p class="eyebrow">About</p>
            <h2 class="section-title">Mengenal saya lebih dekat</h2>
            <p class="section-description">
                Sedikit gambaran tentang siapa saya, apa yang saya pelajari, dan arah yang sedang saya bangun.
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr] items-stretch">
            <div class="about-card glass-panel reveal">
                <h3 class="card-title">Perkenalan</h3>
                <p class="card-text">
                    Saya <span class="text-accent">Ahmad Umar Al-Jailani</span>, seorang programmer muda dan senang mencari tahu tentang perkembangan developer saat ini.
                </p>
                <p class="card-text">
                    Saya menikmati proses belajar, mencoba hal baru, dan memahami bagaimana sebuah ide bisa diubah menjadi solusi digital yang berguna.
                    Bagi saya, konsistensi belajar dan kemauan berkembang adalah bagian penting dari perjalanan di dunia software development.
                </p>
                <div class="about-highlights">
                    <div class="highlight">
                        <span class="highlight-label">Nama</span>
                        <span class="highlight-value">Ahmad Umar Al-Jailani</span>
                    </div>
                    <div class="highlight">
                        <span class="highlight-label">Peran</span>
                        <span class="highlight-value">Programmer / PHP Developer</span>
                    </div>
                    <div class="highlight">
                        <span class="highlight-label">Minat</span>
                        <span class="highlight-value">Teknologi &amp; Software Development</span>
                    </div>
                    <div class="highlight">
                        <span class="highlight-label">Fokus</span>
                        <span class="highlight-value">Belajar, berkembang, dan membangun solusi</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-5 reveal">
                <div class="stat-card glass-panel">
                    <div class="stat-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M8 9L3 12L8 15M16 9L21 12L16 15M13 7L11 17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    <h3 class="stat-title">Minat Teknologi</h3>
                    <p class="stat-text">Senang mengikuti perkembangan teknologi dan hal-hal baru di dunia developer.</p>
                </div>
                <div class="stat-card glass-panel">
                    <div class="stat-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 3V21M3 12H21M7 7L17 17M17 7L7 17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </div>
                    <h3 class="stat-title">Proses Belajar</h3>
                    <p class="stat-text">Terus mengembangkan kemampuan melalui eksplorasi, praktik, dan rasa ingin tahu.</p>
                </div>
                <div class="stat-card glass-panel">
                    <div class="stat-icon" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M4 7H20M4 12H14M4 17H10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </div>
                    <h3 class="stat-title">Tujuan</h3>
                    <p class="stat-text">Membangun karya digital yang rapi, bermanfaat, dan terus meningkat kualitasnya.</p>
                </div>
            </div>
        </div>

        <div class="about-skills reveal">
            <div class="about-skills-head">
                <h3 class="about-skills-title">Skills</h3>
                <span class="about-skills-line" aria-hidden="true"></span>
            </div>
            <p class="about-skills-desc">Teknologi dan bahasa pemrograman yang sedang saya pelajari &amp; gunakan.</p>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <article class="skill-card glass-panel">
                    <div class="skill-icon" aria-hidden="true">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" alt="" width="28" height="28" loading="lazy">
                    </div>
                    <h4 class="skill-name">HTML5</h4>
                    <p class="skill-desc">Membangun struktur halaman yang rapi dan semantik.</p>
                </article>
                <article class="skill-card glass-panel">
                    <div class="skill-icon" aria-hidden="true">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" alt="" width="28" height="28" loading="lazy">
                    </div>
                    <h4 class="skill-name">CSS3</h4>
                    <p class="skill-desc">Mempelajari layout, styling, dan tampilan responsif.</p>
                </article>
                <article class="skill-card glass-panel">
                    <div class="skill-icon" aria-hidden="true">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="" width="28" height="28" loading="lazy">
                    </div>
                    <h4 class="skill-name">JavaScript</h4>
                    <p class="skill-desc">Membuat interaksi dasar agar website lebih hidup.</p>
                </article>
                <article class="skill-card glass-panel">
                    <div class="skill-icon" aria-hidden="true">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="" width="28" height="28" loading="lazy">
                    </div>
                    <h4 class="skill-name">PHP Native</h4>
                    <p class="skill-desc">Mempelajari dasar backend dan pengelolaan halaman dengan PHP.</p>
                </article>
                <article class="skill-card glass-panel">
                    <div class="skill-icon" aria-hidden="true">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="" width="28" height="28" loading="lazy">
                    </div>
                    <h4 class="skill-name">MySQL (Dasar)</h4>
                    <p class="skill-desc">Sedang dipelajari untuk kebutuhan penyimpanan dan pengolahan data.</p>
                </article>
            </div>
        </div>
    </div>
</section>

