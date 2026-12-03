<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Verifikasi Tiket<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Admin · F-06</p>
        <h1>Verifikasi tiket</h1>
        <p class="page-head__lede">Setujui, tolak, atau alihkan unit. Target verifikasi: 1 hari kerja. Pengalihan hanya oleh Admin.</p>
    </div>
    <a class="btn btn--ghost btn--sm" href="/admin/kategori">Atur SLA</a>
</div>

<section class="card">
    <div class="card__head">
        <h2>Antrean verifikasi</h2>
        <span class="card__hint"><?= count($pengaduan) ?> tiket</span>
    </div>

    <?php if ($pengaduan === []): ?>
        <div class="empty">
            <svg viewBox="0 0 120 70" fill="none" aria-hidden="true"><rect x="10" y="12" width="100" height="46" rx="7" stroke="currentColor" stroke-width="2"/><path d="M36 12v46" stroke="currentColor" stroke-width="1.6" stroke-dasharray="4 5"/><path d="M50 30h42M50 40h26" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <p>Tidak ada tiket yang menunggu verifikasi.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table table--admin">
                <thead>
                    <tr><th>Tiket</th><th>Status</th><th>Kategori</th><th>Unit</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php foreach ($pengaduan as $row): ?>
                    <tr>
                        <td><a href="/pengaduan/tiket/<?= (int) $row['id'] ?>"><?= esc($row['ticket_number']) ?></a></td>
                        <td><span class="badge" data-status="<?= esc($row['status']) ?>"><?= esc($row['status']) ?></span></td>
                        <td><?= esc($row['kategori_name'] ?? '-') ?></td>
                        <td><?= (int) $row['unit_id'] ?: '-' ?></td>
                        <td>
                            <?php if (in_array($row['status'], ['Selesai', 'Ditutup', 'Ditolak'], true)): ?>
                                <span class="muted small">Status terminal — tidak ada aksi.</span>
                            <?php else: ?>
                                <div class="table-actions">
                                    <form method="post" action="/admin/pengaduan/<?= (int) $row['id'] ?>/verifikasi">
                                        <?= csrf_field() ?>
                                        <button class="btn btn--sm btn--primary" type="submit">Verifikasi</button>
                                    </form>
                                    <form method="post" action="/admin/pengaduan/<?= (int) $row['id'] ?>/tolak">
                                        <?= csrf_field() ?>
                                        <input name="alasan" required placeholder="Alasan wajib">
                                        <button class="btn btn--sm btn--danger" type="submit">Tolak</button>
                                    </form>
                                    <form method="post" action="/admin/pengaduan/<?= (int) $row['id'] ?>/pengalihan">
                                        <?= csrf_field() ?>
                                        <select name="unit_id">
                                            <option value="">Pilih unit</option>
                                            <?php foreach ($unit as $u): ?>
                                                <option value="<?= (int) $u['id'] ?>"><?= esc($u['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input name="alasan" placeholder="Alasan">
                                        <button class="btn btn--sm btn--ghost" type="submit">Alihkan</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
