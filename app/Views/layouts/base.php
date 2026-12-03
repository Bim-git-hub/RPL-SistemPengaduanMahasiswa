<?php
$role = (string) session('role');
$name = (string) session('name');
$path = '/' . ltrim(uri_string(), '/');
$initial = $name !== '' ? mb_strtoupper(mb_substr($name, 0, 1)) : '?';
$roles = [
    'mahasiswa' => 'Mahasiswa',
    'petugas'   => 'Petugas',
    'admin'     => 'Admin',
    'pimpinan'  => 'Pimpinan',
    'satgas'    => 'Satgas',
];
$roleLabel = $roles[$role] ?? 'Tamu';
$active = static fn (string $target): string => $path === $target ? 'is-active' : '';

$primary = [['/home', 'Beranda']];
if ($role === 'mahasiswa') {
    $primary[] = ['/pengaduan/buat', 'Buat Pengaduan'];
    $primary[] = ['/pengaduan/saya', 'Tiket Saya'];
}
$primary[] = ['/pengaduan/cek', 'Cek Anonim'];
$primary[] = ['/notifikasi', 'Notifikasi'];

$operations = [];
if ($role === 'admin') {
    $operations = [
        ['/admin', 'Ringkasan Admin'],
        ['/admin/pengaduan', 'Verifikasi Tiket'],
        ['/admin/kategori', 'Kategori + SLA'],
        ['/admin/unit', 'Unit'],
        ['/admin/pengguna', 'Pengguna'],
    ];
} elseif ($role === 'petugas') {
    $operations = [['/petugas/pengaduan', 'Inbox Petugas']];
} elseif ($role === 'satgas') {
    $operations = [['/satgas/pengaduan', 'Jalur Satgas']];
} elseif ($role === 'pimpinan') {
    $operations = [['/pimpinan', 'Dashboard']];
}

$pageTitle = trim($this->renderSection('title'));
$userId = (int) session('userId');
$notifCount = 0;
$notifLatest = [];
if ($userId > 0) {
    $notifModel = model(\App\Models\NotificationModel::class);
    $notifCount = $notifModel->where('user_id', $userId)->where('read_at', null)->countAllResults();
    $notifLatest = model(\App\Models\NotificationModel::class)
        ->where('user_id', $userId)
        ->orderBy('created_at', 'DESC')
        ->findAll(3);
}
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
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="/home">
            <?= view('partials/logo') ?>
            <span>
                <span class="brand__name">SIRENA</span>
                <span class="brand__tag">Pengaduan Kampus</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama">
            <ul class="nav">
                <?php foreach ($primary as [$href, $label]): ?>
                    <li><a href="<?= esc($href) ?>" class="<?= $active($href) ?>"><?= esc($label) ?></a></li>
                <?php endforeach; ?>
            </ul>

            <?php if ($operations !== []): ?>
                <p class="nav__label">Operasional</p>
                <ul class="nav">
                    <?php foreach ($operations as [$href, $label]): ?>
                        <li><a href="<?= esc($href) ?>" class="<?= $active($href) ?>"><?= esc($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </nav>

        <div class="sidebar__foot">
            <div class="who">
                <span class="avatar" aria-hidden="true"><?= esc($initial) ?></span>
                <span>
                    <span class="who__name"><?= esc($name !== '' ? $name : 'Tamu') ?></span>
                    <span class="who__role"><?= esc($roleLabel) ?></span>
                </span>
            </div>
            <form method="post" action="/logout">
                <?= csrf_field() ?>
                <button class="btn btn--sm btn--ghost btn--block" type="submit">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="topbar__crumb">SIRENA <span class="text-lime">/</span> <strong><?= esc($roleLabel) ?></strong></div>
            <div class="topbar__actions">
                <details class="notif-pop">
                    <summary class="btn btn--sm btn--ghost notif-pop__btn" aria-label="Notifikasi">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M10 21h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        <span class="notif-pop__label">Notifikasi</span>
                        <?php if ($notifCount > 0): ?>
                            <span class="notif-badge" aria-label="<?= $notifCount ?> belum dibaca"><?= $notifCount > 99 ? '99+' : $notifCount ?></span>
                        <?php endif; ?>
                    </summary>
                    <div class="notif-panel" role="region" aria-label="Notifikasi terbaru">
                        <div class="notif-panel__head">
                            <strong>Notifikasi</strong>
                            <?php if ($notifCount > 0): ?><span class="badge" data-status="Baru"><?= $notifCount ?> baru</span><?php endif; ?>
                        </div>
                        <?php if ($notifLatest === []): ?>
                            <p class="muted small" style="margin:0">Belum ada notifikasi.</p>
                        <?php else: ?>
                            <ul class="notif-list">
                                <?php foreach ($notifLatest as $n): ?>
                                    <li class="notif-item <?= $n['read_at'] ? '' : 'is-unread' ?>">
                                        <span class="notif-item__title"><?= esc($n['title']) ?></span>
                                        <span class="notif-item__msg"><?= esc(mb_strimwidth((string) $n['message'], 0, 90, '...')) ?></span>
                                        <span class="notif-item__meta mono"><?= esc(date('d/m H:i', strtotime((string) $n['created_at']))) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <a class="btn btn--ghost btn--sm btn--block" href="/notifikasi">Lihat semua notifikasi</a>
                    </div>
                </details>
                <?php if ($role === 'mahasiswa'): ?>
                    <a class="btn btn--sm btn--primary" href="/pengaduan/buat">Lapor</a>
                <?php endif; ?>
            </div>
        </header>

        <main id="main" class="content">
            <?= view('partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="foot">
            <span>SIRENA · Sistem Pengaduan Mahasiswa</span> ·
            <span>Kanal resmi kampus</span>
        </footer>
    </div>
</div>
<script defer src="<?= base_url('assets/js/ui.js') ?>"></script>
</body>
</html>
