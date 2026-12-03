<?php
$pageTitle = trim($this->renderSection('title'));
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07070b">
    <title><?= $pageTitle !== '' ? esc($pageTitle) . ' · ' : '' ?>SIRENA</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/neon.css') ?>">
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>
<div class="auth">
    <aside class="auth__aside">
        <a class="brand" href="/">
            <?= view('partials/logo') ?>
            <span>
                <span class="brand__name">SIRENA</span>
                <span class="brand__tag">Pengaduan Kampus</span>
            </span>
        </a>

        <svg class="auth__art" viewBox="0 0 480 420" fill="none" role="img" aria-label="Ilustrasi kanal pengaduan yang terpantau">
            <g stroke="#c8ff3d" opacity=".55">
                <circle cx="240" cy="210" r="150" stroke-dasharray="2 10" class="orbit-spin"/>
                <circle cx="240" cy="210" r="110" opacity=".5"/>
                <path d="M240 46v328M76 210h328" opacity=".18"/>
            </g>
            <path d="M150 268c0-50 40-90 90-90s90 40 90 90" stroke="#46f0ff" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M116 292c0-68 55-124 124-124s124 56 124 124" stroke="#46f0ff" stroke-width="1.3" stroke-linecap="round" opacity=".45"/>
            <path d="M184 288c0-31 25-56 56-56s56 25 56 56" stroke="#c8ff3d" stroke-width="2.4" stroke-linecap="round"/>
            <g transform="rotate(-11 240 216)">
                <rect x="166" y="180" width="148" height="96" rx="12" stroke="#f4f5fa" stroke-width="2"/>
                <path d="M196 180v96" stroke="#f4f5fa" stroke-width="1.4" stroke-dasharray="4 6" opacity=".6"/>
                <path d="M214 210h64M214 226h44M214 242h54" stroke="#c8ff3d" stroke-width="3" stroke-linecap="round"/>
                <circle cx="240" cy="258" r="3" fill="#c8ff3d"/>
            </g>
            <circle cx="240" cy="292" r="6" fill="#c8ff3d"/>
            <circle cx="240" cy="292" r="13" stroke="#c8ff3d" opacity=".4"/>
            <circle cx="102" cy="120" r="5" fill="#ff4fd8"/>
            <circle cx="384" cy="300" r="5" fill="#46f0ff"/>
            <path d="M102 120 188 196M384 300 300 250" stroke="#ff4fd8" stroke-width="1" opacity=".28"/>
        </svg>

        <div>
            <p class="auth__quote">Suara mahasiswa, <span>terlacak</span> sampai tuntas — tanpa takut identitas terbuka.</p>
            <div class="auth__status">
                <span class="badge badge--anon">Anonim terlindungi</span>
                <span class="badge">SLA terpantau</span>
                <span class="badge">Audit terekam</span>
            </div>
        </div>
    </aside>

    <main id="main" class="auth__main">
        <div class="auth-card">
            <a class="brand auth-card__brand" href="/">
                <?= view('partials/logo') ?>
                <span>
                    <span class="brand__name">SIRENA</span>
                    <span class="brand__tag">Pengaduan Kampus</span>
                </span>
            </a>
            <?= view('partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </div>
    </main>
</div>
<script defer src="<?= base_url('assets/js/ui.js') ?>"></script>
</body>
</html>
