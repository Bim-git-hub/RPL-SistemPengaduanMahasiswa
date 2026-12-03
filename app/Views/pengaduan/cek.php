<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Pengaduan Anonim · Sistem Pengaduan Mahasiswa</title>
</head>
<body>
    <main>
        <h1>Cek pengaduan anonim</h1>
        <?php $error = session()->getFlashdata('error'); ?>
        <?php if ($error): ?><p role="alert"><strong><?= esc($error) ?></strong></p><?php endif; ?>
        <?php $errors = session()->getFlashdata('errors') ?? []; ?>
        <?php if ($errors): ?>
            <ul><?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>

        <form method="post" action="/pengaduan/cek">
            <?= csrf_field() ?>
            <p><label for="ticket_number">Nomor tiket</label><br>
                <input id="ticket_number" name="ticket_number" required maxlength="32" value="<?= esc(old('ticket_number', '')) ?>"></p>
            <p><label for="access_code">Kode akses</label><br>
                <input id="access_code" name="access_code" required maxlength="64" value="<?= esc(old('access_code', '')) ?>"></p>
            <button type="submit">Cek</button>
        </form>

        <?php if ($pengaduan): ?>
            <hr>
            <h2>Tiket <?= esc($pengaduan['ticket_number']) ?></h2>
            <p>Status: <strong><?= esc($pengaduan['status']) ?></strong></p>
            <p>Judul: <?= esc($pengaduan['judul'] ?? '-') ?></p>
            <p>Uraian: <?= esc($pengaduan['uraian'] ?? '-') ?></p>
            <p>Dibuat: <?= esc($pengaduan['created_at'] ?? '-') ?></p>
        <?php endif; ?>
    </main>
</body>
</html>
