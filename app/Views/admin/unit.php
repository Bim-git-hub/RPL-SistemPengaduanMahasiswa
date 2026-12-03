<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Unit<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Admin · F-11</p>
        <h1>Unit penanggung jawab</h1>
        <p class="page-head__lede">Unit menerima tiket dari kategori dengan unit default terkait. Pengalihan manual hanya oleh Admin.</p>
    </div>
</div>

<div class="split">
    <section class="card">
        <div class="card__head">
            <h2>Daftar unit</h2>
            <span class="card__hint"><?= count($unit) ?> unit</span>
        </div>
        <ul class="ticket-list">
            <?php foreach ($unit as $u): ?>
                <li>
                    <div class="ticket">
                        <span class="ticket__main">
                            <span class="ticket__title"><?= esc($u['name']) ?></span>
                            <span class="ticket__meta"><?= esc($u['slug']) ?></span>
                        </span>
                        <span class="badge" data-status="Diproses">Aktif</span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <aside class="card card--accent">
        <div class="card__head"><h2>Tambah unit</h2></div>
        <form class="form" method="post" action="/admin/unit">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="0">
            <label class="field"><span>Nama</span><input name="name" required maxlength="100" placeholder="Mis. Akademik"></label>
            <label class="field"><span>Slug</span><input name="slug" required maxlength="50" placeholder="akademik"></label>
            <button class="btn btn--primary" type="submit">Tambah unit</button>
        </form>
    </aside>
</div>
<?= $this->endSection() ?>
