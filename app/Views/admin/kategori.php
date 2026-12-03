<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Kategori + SLA<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Admin · F-11</p>
        <h1>Kategori + SLA</h1>
        <p class="page-head__lede">Kategori menentukan unit default, sensitivitas, dan tenggat SLA. Perubahan dicatat di audit log.</p>
    </div>
</div>

<div class="split">
    <section class="card">
        <div class="card__head">
            <h2>Daftar kategori</h2>
            <span class="card__hint"><?= count($kategori) ?> kategori</span>
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Nama</th><th>Respons</th><th>Selesai</th><th>Sifat</th></tr>
                </thead>
                <tbody>
                <?php foreach ($kategori as $k): ?>
                    <tr>
                        <td><strong><?= esc($k['name']) ?></strong></td>
                        <td class="mono"><?= (int) $k['first_response_days'] ?> hari</td>
                        <td class="mono"><?= $k['completion_days'] === null ? 'rujukan' : (int) $k['completion_days'] . ' hari' ?></td>
                        <td>
                            <?php if ($k['sensitivity'] === 'sensitif'): ?>
                                <span class="badge badge--sensitive">Sensitif</span>
                            <?php else: ?>
                                <span class="badge">Normal</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="card card--accent">
        <div class="card__head"><h2>Tambah kategori</h2></div>
        <form class="form" method="post" action="/admin/kategori">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="0">
            <label class="field"><span>Nama</span><input name="name" required maxlength="150" placeholder="Mis. Akademik"></label>
            <label class="field"><span>Slug</span><input name="slug" required maxlength="80" placeholder="akademik"></label>
            <div class="grid-2">
                <label class="field"><span>Respons (hari)</span><input type="number" name="first_response_days" min="0" required value="2"></label>
                <label class="field"><span>Selesai (hari)</span><input type="number" name="completion_days" min="0" placeholder="Kosong = rujukan"></label>
            </div>
            <label class="field">
                <span>Unit default</span>
                <select name="default_unit_id">
                    <option value="">-</option>
                    <?php foreach ($unit as $u): ?><option value="<?= (int) $u['id'] ?>"><?= esc($u['name']) ?></option><?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Sensitivitas</span>
                <select name="sensitivity"><option value="normal">normal</option><option value="sensitif">sensitif</option></select>
            </label>
            <label class="field"><span>Catatan</span><input name="note" maxlength="255" placeholder="Opsional"></label>
            <button class="btn btn--primary" type="submit">Tambah kategori</button>
        </form>
    </aside>
</div>
<?= $this->endSection() ?>
