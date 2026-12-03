<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?><?= esc($area ?? 'Inbox Petugas') ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow"><?= esc($area ?? 'Petugas') ?> · F-07</p>
        <h1><?= esc($area ?? 'Inbox petugas') ?></h1>
        <p class="page-head__lede">Antrean tiket unit kamu. Baca uraian laporan sebelum menanggapi agar tindakan sesuai masalah.</p>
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
            <table class="table table--inbox">
                <thead>
                    <tr>
                        <th>Tiket</th>
                        <th>Laporan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Prioritas</th>
                        <th>SLA</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($pengaduan as $row): ?>
                    <?php
                        $uraian = trim((string) ($row['uraian'] ?? ''));
                        $ringkas = mb_strlen($uraian) > 160 ? mb_substr($uraian, 0, 160) . '…' : $uraian;
                    ?>
                    <tr>
                        <td>
                            <a href="/pengaduan/tiket/<?= (int) $row['id'] ?>#uraian"><?= esc($row['ticket_number']) ?></a>
                            <span class="cell-meta muted small"><?= (int) ($row['lampiran_count'] ?? 0) ?> lampiran · <?= (int) ($row['tanggapan_count'] ?? 0) ?> tanggapan publik</span>
                        </td>
                        <td>
                            <strong><?= esc($row['judul'] ?: 'Tanpa judul') ?></strong>
                            <p class="table-excerpt muted small"><?= esc($ringkas !== '' ? $ringkas : '-') ?></p>
                            <a class="table-link" href="/pengaduan/tiket/<?= (int) $row['id'] ?>#uraian">Buka detail &amp; isi</a>
                        </td>
                        <td><?= esc($row['kategori_name'] ?? '-') ?></td>
                        <td><span class="badge" data-status="<?= esc($row['status']) ?>"><?= esc($row['status']) ?></span></td>
                        <td><?= esc($row['prioritas']) ?></td>
                        <td class="mono small nowrap"><?= esc($row['sla_deadline'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
