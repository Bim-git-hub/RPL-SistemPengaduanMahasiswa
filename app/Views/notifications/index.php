<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Notifikasi</title></head>
<body>
<main>
    <h1>Notifikasi</h1>
    <p>In-app + email SMTP PRD F-09. Email status per notifikasi.</p>
    <ul>
        <?php foreach ($notifications as $n): ?>
            <li>
                <strong><?= esc($n['title']) ?></strong>
                <time><?= esc($n['created_at']) ?></time>
                <p><?= esc($n['message']) ?></p>
                <small>event=<?= esc($n['event']) ?>; email=<?= esc($n['email_status']) ?>; <?= $n['read_at'] ? 'dibaca' : 'belum dibaca' ?></small>
                <?php if (! $n['read_at']): ?>
                    <form method="post" action="/notifikasi/<?= (int) $n['id'] ?>/baca"><?= csrf_field() ?><button type="submit">Tandai dibaca</button></form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</main>
</body>
</html>
