<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Tiket Saya<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Pelapor · F-04</p>
        <h1>Tiket saya</h1>
        <p class="page-head__lede">Semua pengaduan yang kamu buat, lengkap dengan status dan tenggat SLA.</p>
    </div>
    <a class="btn btn--primary btn--sm" href="/pengaduan/buat">Buat pengaduan</a>
</div>

<section class="card">
    <form class="form" method="get" action="/pengaduan/saya">
        <div class="grid-2">
            <label class="field">
                <span>Filter status</span>
                <select id="status" name="status">
                    <option value="">Semua status</option>
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= esc($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= esc($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="field" style="justify-content:flex-end">
                <button class="btn btn--ghost" type="submit">Terapkan filter</button>
            </div>
        </div>
    </form>
</section>

<div class="section-title">
    <h2>Daftar tiket</h2>
    <span><?= count($pengaduan) ?> tiket</span>
</div>

<?php if ($pengaduan === []): ?>
    <section class="card">
        <div class="empty">
            <svg viewBox="0 0 120 70" fill="none" aria-hidden="true"><rect x="10" y="12" width="100" height="46" rx="7" stroke="currentColor" stroke-width="2"/><path d="M36 12v46" stroke="currentColor" stroke-width="1.6" stroke-dasharray="4 5"/><path d="M50 30h42M50 40h26" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <p>Belum ada tiket pada filter ini.</p>
        </div>
    </section>
<?php else: ?>
    <ul class="ticket-list">
        <?php foreach ($pengaduan as $row): ?>
            <li>
                <a class="ticket" href="/pengaduan/tiket/<?= (int) $row['id'] ?>">
                    <span class="ticket__main">
                        <span class="ticket__id"><?= esc($row['ticket_number']) ?></span>
                        <span class="ticket__title"><?= esc($row['judul'] ?: 'Tanpa judul') ?></span>
                        <span class="ticket__meta">
                            <span><?= esc($row['created_at']) ?></span>
                            <?php if ((int) $row['anonim'] === 1): ?><span class="badge badge--anon">Anonim</span><?php endif; ?>
                        </span>
                    </span>
                    <span class="badge" data-status="<?= esc($row['status']) ?>"><?= esc($row['status']) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?= $this->endSection() ?>
