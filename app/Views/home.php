<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Beranda<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$role = (string) ($user['role'] ?? session('role'));
$roleNames = ['mahasiswa' => 'Mahasiswa', 'petugas' => 'Petugas', 'admin' => 'Admin', 'pimpinan' => 'Pimpinan', 'satgas' => 'Satgas'];
$roleName = $roleNames[$role] ?? 'Pengguna';

$quick = match ($role) {
    'admin' => [
        ['/admin/pengaduan', 'Verifikasi tiket', 'Setujui, tolak, atau alihkan unit'],
        ['/admin/kategori', 'Kategori + SLA', 'Atur batas respons dan penyelesaian'],
        ['/admin/pengguna', 'Pengguna', 'Kelola akun petugas dan peran'],
    ],
    'petugas' => [
        ['/petugas/pengaduan', 'Inbox petugas', 'Antrean tiket unit kamu'],
        ['/notifikasi', 'Notifikasi', 'Pengingat SLA dan permintaan info'],
    ],
    'satgas' => [
        ['/satgas/pengaduan', 'Jalur satgas', 'Tiket sensitif terpisah dari unit'],
        ['/notifikasi', 'Notifikasi', 'Pengingat dan eskalasi'],
    ],
    'pimpinan' => [
        ['/pimpinan', 'Dashboard pimpinan', 'Agregat kepatuhan SLA dan kepuasan'],
        ['/pimpinan/ekspor', 'Ekspor CSV', 'Unduh ringkasan untuk rapat'],
    ],
    default => [
        ['/pengaduan/buat', 'Buat pengaduan', 'Laporkan masalah baru'],
        ['/pengaduan/saya', 'Tiket saya', 'Pantau status dan percakapan'],
        ['/pengaduan/cek', 'Cek anonim', 'Akses tiket dengan kode akses'],
    ],
};
?>
<div class="page-head">
    <div>
        <p class="eyebrow"><?= esc($area ?? 'Ringkasan akun') ?></p>
        <h1>Halo, <?= esc($user['name'] ?? 'Pengguna') ?>.</h1>
        <p class="page-head__lede">Ini ruang kerja kamu di SIRENA. Semua aksi penting tercatat di audit log.</p>
    </div>
    <div class="pill-row">
        <span class="badge badge--anon"><?= esc($roleName) ?></span>
        <?php if (! empty($user['unit'])): ?><span class="badge"><?= esc($user['unit']) ?></span><?php endif; ?>
    </div>
</div>

<div class="split">
    <div class="stack">
        <section class="card">
            <div class="card__head">
                <h2>Identitas akun</h2>
                <span class="card__hint">Terverifikasi kampus</span>
            </div>
            <dl class="kv">
                <dt>NIM / NIP</dt><dd><?= esc($user['nim'] ?? '-') ?></dd>
                <dt>Email</dt><dd><?= esc($user['email'] ?? '-') ?></dd>
                <dt>Peran</dt><dd><?= esc($roleName) ?></dd>
                <dt>Unit</dt><dd><?= esc($user['unit'] ?? '-') ?></dd>
                <dt>Prodi</dt><dd><?= esc($user['prodi'] ?? '-') ?></dd>
            </dl>
        </section>

        <section class="card">
            <div class="card__head">
                <h2>Aksi cepat</h2>
                <span class="card__hint"><?= esc($roleName) ?></span>
            </div>
            <ul class="ticket-list">
                <?php foreach ($quick as [$href, $title, $desc]): ?>
                    <li>
                        <a class="ticket" href="<?= esc($href) ?>">
                            <span class="ticket__main">
                                <span class="ticket__title"><?= esc($title) ?></span>
                                <span class="ticket__meta"><?= esc($desc) ?></span>
                            </span>
                            <span class="text-lime" aria-hidden="true">&rarr;</span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>

    <aside class="stack">
        <section class="card card--accent">
            <p class="eyebrow">Komitmen privasi</p>
            <h2>Anonim berarti anonim.</h2>
            <p class="muted small">
                Pada tiket anonim, sistem tidak menyimpan identitas pelapor di data yang terlihat petugas.
                Yang tersimpan hanya nomor tiket dan hash kode akses.
            </p>
            <a class="btn btn--ghost btn--sm" href="/pengaduan/cek">Pelajari cara cek tiket</a>
        </section>

        <section class="card">
            <div class="card__head">
                <h2>Status kanal</h2>
            </div>
            <div class="pill-row">
                <span class="badge" data-status="Diproses">SLA aktif</span>
                <span class="badge" data-status="Selesai">Audit aktif</span>
                <span class="badge" data-status="Baru">CSRF aktif</span>
            </div>
            <p class="muted small" style="margin:14px 0 0">Scan SLA berjalan terjadwal. Pengingat dikirim sebelum tenggat.</p>
        </section>
    </aside>
</div>
<?= $this->endSection() ?>
