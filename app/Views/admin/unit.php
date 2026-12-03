<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Unit</title></head>
<body>
<main>
    <h1>Admin — Unit</h1>
    <?php $message = session()->getFlashdata('message'); ?><?php if ($message): ?><p><?= esc($message) ?></p><?php endif; ?>
    <form method="post" action="/admin/unit"><?= csrf_field() ?><input type="hidden" name="id" value="0">
        <p><label>Nama <input name="name" required maxlength="100"></label></p>
        <p><label>Slug <input name="slug" required maxlength="50"></label></p>
        <button type="submit">Tambah unit</button>
    </form>
    <ul><?php foreach ($unit as $u): ?><li><?= esc($u['name']) ?> (<?= esc($u['slug']) ?>)</li><?php endforeach; ?></ul>
</main>
</body>
</html>
