<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Kategori + SLA</title></head>
<body>
<main>
    <h1>Admin — Kategori + SLA</h1>
    <?php $message = session()->getFlashdata('message'); ?><?php if ($message): ?><p><?= esc($message) ?></p><?php endif; ?>
    <?php $errors = session()->getFlashdata('errors') ?? []; ?><?php if ($errors): ?><ul><?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul><?php endif; ?>
    <form method="post" action="/admin/kategori">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="0">
        <p><label>Nama <input name="name" required maxlength="150"></label></p>
        <p><label>Slug <input name="slug" required maxlength="80"></label></p>
        <p><label>Respons pertama (hari kerja) <input type="number" name="first_response_days" min="0" required value="2"></label></p>
        <p><label>Penyelesaian (hari kerja, kosong=dirujuk) <input type="number" name="completion_days" min="0"></label></p>
        <p><label>Unit default <select name="default_unit_id"><option value="">-</option><?php foreach ($unit as $u): ?><option value="<?= (int) $u['id'] ?>"><?= esc($u['name']) ?></option><?php endforeach; ?></select></label></p>
        <p><label>Sensitivitas <select name="sensitivity"><option value="normal">normal</option><option value="sensitif">sensitif</option></select></label></p>
        <p><label>Catatan <input name="note" maxlength="255"></label></p>
        <button type="submit">Tambah kategori</button>
    </form>
    <table><thead><tr><th>Nama</th><th>SLA respons</th><th>SLA selesai</th><th>Unit</th><th>Sensitif</th></tr></thead><tbody>
        <?php foreach ($kategori as $k): ?><tr><td><?= esc($k['name']) ?></td><td><?= (int) $k['first_response_days'] ?></td><td><?= esc($k['completion_days'] ?? '-') ?></td><td><?= (int) $k['default_unit_id'] ?: '-' ?></td><td><?= esc($k['sensitivity']) ?></td></tr><?php endforeach; ?>
    </tbody></table>
</main>
</body>
</html>
