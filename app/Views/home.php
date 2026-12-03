<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda · Sistem Pengaduan Mahasiswa</title>
</head>
<body>
    <main>
        <h1><?= esc($area ?? 'Beranda') ?></h1>
        <p>Halo, <?= esc($user['name'] ?? '') ?></p>
        <ul>
            <li>NIM/NIP: <?= esc($user['nim'] ?? '-') ?></li>
            <li>Email: <?= esc($user['email'] ?? '-') ?></li>
            <li>Peran: <strong><?= esc($user['role'] ?? '-') ?></strong></li>
            <li>Unit: <?= esc($user['unit'] ?? '-') ?></li>
            <li>Prodi: <?= esc($user['prodi'] ?? '-') ?></li>
        </ul>
        <form method="post" action="/logout">
            <?= csrf_field() ?>
            <button type="submit">Keluar</button>
        </form>
    </main>
</body>
</html>
