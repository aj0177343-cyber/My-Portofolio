<?php
// Dekorasi spider kecil bergelantungan dari benang (murni dekoratif).
// Pakai: set $spiderClass (kelas posisi) & $spiderVariant opsional, lalu include file ini.
$spiderClass = isset($spiderClass) && $spiderClass !== '' ? $spiderClass : 'spider--tl';
$spiderVariant = isset($spiderVariant) && $spiderVariant !== '' ? $spiderVariant : '';
?>
<div class="spider-decor <?php echo htmlspecialchars($spiderClass, ENT_QUOTES, 'UTF-8'); ?><?php echo $spiderVariant !== '' ? ' ' . htmlspecialchars($spiderVariant, ENT_QUOTES, 'UTF-8') : ''; ?>" aria-hidden="true">
    <span class="spider-thread"></span>
    <svg class="spider-body" viewBox="0 0 48 48" width="30" height="30" fill="none" aria-hidden="true" focusable="false">
        <path d="M20 20C12 14 6 12 3 14M19 24C10 22 5 24 3 28M20 28C12 30 8 34 6 39M22 31C16 35 14 40 15 45" stroke="#3F3F46" stroke-width="2" stroke-linecap="round"/>
        <path d="M28 20C36 14 42 12 45 14M29 24C38 22 43 24 45 28M28 28C36 30 40 34 42 39M26 31C32 35 34 40 33 45" stroke="#3F3F46" stroke-width="2" stroke-linecap="round"/>
        <ellipse cx="24" cy="31" rx="7" ry="9" fill="#1C1C1F" stroke="rgba(220,38,38,0.4)" stroke-width="1"/>
        <circle cx="24" cy="20" r="5" fill="#141416" stroke="rgba(220,38,38,0.35)" stroke-width="1"/>
        <circle cx="22" cy="19" r="1.3" fill="#EF4444"/>
        <circle cx="26" cy="19" r="1.3" fill="#EF4444"/>
    </svg>
</div>
