<?php
$pageTitle = trim($this->renderSection('title'));
$loggedIn = session('userId') !== null;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07070b">
    <meta name="description" content="SIRENA — kanal pengaduan mahasiswa yang aman, anonim, dan terpantau SLA-nya.">
    <title><?= $pageTitle !== '' ? esc($pageTitle) . ' · ' : '' ?>SIRENA</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/favicon.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/neon.css') ?>">
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>
<div class="public">
    <nav class="public-nav" aria-label="Navigasi publik">
        <a class="brand" href="/">
            <?= view('partials/logo') ?>
            <span>
                <span class="brand__name">SIRENA</span>
                <span class="brand__tag">Pengaduan Kampus</span>
            </span>
        </a>
        <div class="public-nav__links">
            <a class="btn btn--sm btn--ghost" href="/pengaduan/cek">Cek tiket</a>
            <?php if ($loggedIn): ?>
                <a class="btn btn--sm btn--primary" href="/home">Beranda</a>
            <?php else: ?>
                <a class="btn btn--sm btn--primary" href="/login">Masuk</a>
            <?php endif; ?>
        </div>
    </nav>

    <main id="main" class="public-wrap">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="public-foot">
        <span>SIRENA · Sistem Pengaduan Mahasiswa</span>
        <span>Kanal resmi kampus · <?= date('Y') ?></span>
    </footer>
</div>
<script defer src="<?= base_url('assets/js/ui.js') ?>"></script>
</body>
</html>
