<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Pengguna<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Admin · F-11</p>
        <h1>Pengguna &amp; petugas</h1>
        <p class="page-head__lede">Kelola akun, peran, dan status aktif. Setiap perubahan dicatat di audit log.</p>
    </div>
</div>

<div class="split">
    <section class="card">
        <div class="card__head">
            <h2>Daftar pengguna</h2>
            <span class="card__hint"><?= count($pengguna) ?> akun</span>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Email</th><th>Nama</th><th>Peran</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($pengguna as $p): ?>
                    <tr>
                        <td class="mono small"><?= esc($p['email']) ?></td>
                        <td>
                            <?= esc($p['name']) ?>
                            <span class="cell-meta muted small"><?= esc($p['unit'] ?? ($p['prodi'] ?? '-')) ?></span>
                        </td>
                        <td><?= esc($p['role_name'] ?? '-') ?></td>
                        <td>
                            <span class="badge" data-status="<?= (int) $p['status_active'] ? 'Selesai' : 'Ditolak' ?>">
                                <?= (int) $p['status_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="card card--accent">
        <div class="card__head"><h2>Tambah pengguna</h2></div>
        <form class="form" method="post" action="/admin/pengguna">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="0">
            <div class="grid-2">
                <label class="field"><span>NIM / NIP</span><input name="nim_nip" maxlength="32" placeholder="Opsional"></label>
                <label class="field"><span>Nama</span><input name="name" required maxlength="150"></label>
            </div>
            <label class="field"><span>Email</span><input name="email" type="email" required maxlength="191" placeholder="nama@kampus.ac.id"></label>
            <label class="field"><span>Kata sandi</span><input name="password" type="password" minlength="8" required placeholder="Minimal 8 karakter"></label>
            <label class="field">
                <span>Peran</span>
                <select name="role_id"><?php foreach ($roles as $r): ?><option value="<?= (int) $r['id'] ?>"><?= esc($r['name']) ?></option><?php endforeach; ?></select>
            </label>
            <div class="grid-2">
                <label class="field"><span>Unit</span><input name="unit" maxlength="100" placeholder="Opsional"></label>
                <label class="field"><span>Prodi</span><input name="prodi" maxlength="100" placeholder="Opsional"></label>
            </div>
            <label class="field">
                <span>Status</span>
                <select name="status_active"><option value="1">aktif</option><option value="0">nonaktif</option></select>
            </label>
            <button class="btn btn--primary" type="submit">Tambah pengguna</button>
        </form>
    </aside>
</div>
<?= $this->endSection() ?>
