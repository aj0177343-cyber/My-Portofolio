<?php
require_once __DIR__ . '/includes/project-data.php';

$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$project = null;

foreach ($projects as $item) {
    if (isset($item['slug']) && $item['slug'] === $slug) {
        $project = $item;
        break;
    }
}

$pageTitle = $project ? ($project['title'] . ' | Ahmad Umar Al-Jailani') : 'Detail Proyek | Ahmad Umar Al-Jailani';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Detail proyek portfolio Ahmad Umar Al-Jailani.">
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
<body class="page-detail">
    <header class="site-header scrolled" id="site-header">
        <nav class="navbar container" aria-label="Navigasi utama">
            <a class="brand" href="index.php#home" aria-label="Ke beranda">
                <span class="brand-mark">&lt;/&gt;</span>
                <span class="brand-name">Zainn<span class="brand-accent">.</span></span>
            </a>
            <div class="nav-menu nav-menu-static">
                <a class="btn btn-outline nav-cta" href="index.php#projects">Kembali ke Proyek</a>
            </div>
        </nav>
    </header>

    <main class="detail-main">
        <section class="section">
            <div class="container detail-container">
                <?php if ($project): ?>
                    <p class="eyebrow">Detail Proyek</p>
                    <h1 class="section-title"><?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <p class="section-description"><?php echo htmlspecialchars($project['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php if (!empty($project['tech']) && is_array($project['tech'])): ?>
                        <div class="project-tags detail-tags">
                            <?php foreach ($project['tech'] as $tech): ?>
                                <span class="tag"><?php echo htmlspecialchars($tech, ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <div class="detail-actions">
                        <a class="btn btn-primary" href="index.php#projects">Kembali</a>
                    </div>
                <?php else: ?>
                    <div class="empty-state reveal visible">
                        <p class="eyebrow">Project Detail</p>
                        <h1 class="section-title">Detail proyek belum tersedia</h1>
                        <p class="section-description">
                            Proyek yang Anda cari belum ditambahkan atau tautan belum tersedia. 
                            Silakan kembali ke halaman utama untuk melihat pembaruan berikutnya.
                        </p>
                        <div class="detail-actions">
                            <a class="btn btn-primary" href="index.php#projects">Kembali ke Projects</a>
                            <a class="btn btn-outline" href="index.php#contact">Hubungi Saya</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <span class="text-accent">Ahmad Umar Al-Jailani</span>. Semua hak dilindungi.</p>
        </div>
    </footer>
</body>
</html>
