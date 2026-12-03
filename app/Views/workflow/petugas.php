<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?><?= esc($area ?? 'Inbox Petugas') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Petugas · F-07</p>
        <h1><?= esc($area ?? 'Inbox petugas') ?></h1>
        <p class="page-head__lede">Antrean tiket unit kamu. Urutkan perhatian pada prioritas tinggi dan SLA yang mendekati tenggat.</p>
    </div>
    <a class="btn btn--ghost btn--sm" href="/notifikasi">Notifikasi</a>
</div>

<section class="card">
    <div class="card__head">
        <h2>Antrean unit</h2>
        <span class="card__hint"><?= count($pengaduan) ?> tiket</span>
    </div>

    <?php if ($pengaduan === []): ?>
        <div class="empty">
            <svg viewBox="0 0 120 70" fill="none" aria-hidden="true"><rect x="10" y="12" width="100" height="46" rx="7" stroke="currentColor" stroke-width="2"/><path d="M36 12v46" stroke="currentColor" stroke-width="1.6" stroke-dasharray="4 5"/><path d="M50 30h42M50 40h26" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <p>Tidak ada tiket di antrean unit ini.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Tiket</th><th>Status</th><th>Prioritas</th><th>SLA</th><th>Unit</th></tr>
                </thead>
                <tbody>
                <?php foreach ($pengaduan as $row): ?>
                    <tr>
                        <td><a href="/pengaduan/tiket/<?= (int) $row['id'] ?>"><?= esc($row['ticket_number']) ?></a></td>
                        <td><span class="badge" data-status="<?= esc($row['status']) ?>"><?= esc($row['status']) ?></span></td>
                        <td><?= esc($row['prioritas']) ?></td>
                        <td class="mono small"><?= esc($row['sla_deadline'] ?? '-') ?></td>
                        <td><?= (int) $row['unit_id'] ?: '-' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
