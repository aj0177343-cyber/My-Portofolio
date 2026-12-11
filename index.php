<?php
$pageTitle = 'Ahmad Umar Al-Jailani | Programmer / PHP Developer';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio pribadi Ahmad Umar Al-Jailani, programmer muda yang tertarik pada perkembangan teknologi dan dunia developer.">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@1,500;1,600;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: { container: false },
            theme: {
                extend: {
                    colors: { accent: '#DC2626', ink: '#0A0A0B', surface: '#151517' },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['Cinzel', 'Georgia', 'serif'],
                        serif: ['"Playfair Display"', 'Georgia', 'serif']
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Opening (terhubung langsung ke reveal Hero, bukan loader terpisah) -->
    <div class="opening-loader" id="openingLoader" aria-hidden="true">
        <div class="opening-inner">
            <div class="opening-counter">
                <span id="openingPercent">0</span><span class="opening-percent-sign">%</span>
            </div>
            <div class="opening-line"><span id="openingLineFill"></span></div>
            <p class="opening-text">Memuat assets...</p>
        </div>
    </div>

    <?php include __DIR__ . '/includes/navbar.php'; ?>

    <main>
        <?php include __DIR__ . '/includes/home.php'; ?>
        <?php include __DIR__ . '/includes/about.php'; ?>
        <?php include __DIR__ . '/includes/projects.php'; ?>
        <?php include __DIR__ . '/includes/music.php'; ?>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <button class="back-to-top" id="backToTop" aria-label="Kembali ke atas" title="Kembali ke atas">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 19V5M12 5L5 12M12 5L19 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
