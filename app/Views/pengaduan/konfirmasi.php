<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Pengaduan Terkirim<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Terkirim</p>
        <h1>Pengaduan diterima.</h1>
        <p class="page-head__lede">Tiket masuk antrean verifikasi. SLA mulai dihitung sesuai kategori.</p>
    </div>
</div>

<?php if (! $konfirmasi): ?>
    <section class="card">
        <div class="empty">
            <svg viewBox="0 0 120 70" fill="none" aria-hidden="true"><rect x="10" y="12" width="100" height="46" rx="7" stroke="currentColor" stroke-width="2"/><path d="M36 12v46" stroke="currentColor" stroke-width="1.6" stroke-dasharray="4 5"/><path d="M50 30h42M50 40h26" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <p>Tidak ada data konfirmasi untuk ditampilkan.</p>
        </div>
    </section>
<?php else: ?>
    <div class="split">
        <section class="card card--accent">
            <p class="eyebrow">Nomor tiket</p>
            <p class="code-block"><?= esc($konfirmasi['ticket_number']) ?></p>
            <p class="muted small" style="margin:16px 0 0">Status awal <strong class="text-lime">Baru</strong>. Simpan nomor ini untuk memantau tiket.</p>

            <?php if ($konfirmasi['anonim']): ?>
                <div class="divider"></div>
                <p class="eyebrow">Kode akses anonim</p>
                <p class="muted small">Tampil <strong>sekali</strong>. Salin sekarang; sistem tidak menampilkannya lagi.</p>
                <p class="code-block"><?= esc($konfirmasi['access_code']) ?></p>
                <div class="form-actions" style="margin-top:16px">
                    <a class="btn btn--primary" href="/pengaduan/cek">Cek tiket sekarang</a>
                </div>
            <?php endif; ?>
        </section>

        <aside class="stack">
            <section class="card">
                <div class="card__head"><h2>Langkah berikutnya</h2></div>
                <ol class="muted small" style="padding-left:18px;margin:0;display:grid;gap:10px">
                    <li>Admin memverifikasi tiket dalam 1 hari kerja.</li>
                    <li>Tiket diteruskan ke unit penanggung jawab sesuai kategori.</li>
                    <li>Pantau balasan dan tenggat SLA di halaman tiket.</li>
                    <?php if ($konfirmasi['anonim']): ?><li>Gunakan nomor tiket + kode akses untuk membuka tiket anonim.</li><?php endif; ?>
                </ol>
            </section>
            <section class="card">
                <div class="card__head"><h2>Akses cepat</h2></div>
                <div class="form-actions">
                    <a class="btn btn--ghost btn--sm" href="/pengaduan/saya">Tiket saya</a>
                    <a class="btn btn--ghost btn--sm" href="/home">Beranda</a>
                </div>
            </section>
        </aside>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
