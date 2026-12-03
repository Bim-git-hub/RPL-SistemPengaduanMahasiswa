<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tiket Saya · Sistem Pengaduan Mahasiswa</title></head>
<body>
<main>
    <h1>Tiket saya</h1>
    <form method="get" action="/pengaduan/saya">
        <label for="status">Filter status</label>
        <select id="status" name="status">
            <option value="">Semua</option>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= esc($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= esc($s) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
    </form>
    <ul>
        <?php foreach ($pengaduan as $row): ?>
            <li>
                <a href="/pengaduan/tiket/<?= (int) $row['id'] ?>"><?= esc($row['ticket_number']) ?></a>
                <strong><?= esc($row['status']) ?></strong>
                <?= esc($row['judul'] ?? '-') ?>
                <?= (int) $row['anonim'] === 1 ? '(anonim)' : '' ?>
                <time><?= esc($row['created_at']) ?></time>
            </li>
        <?php endforeach; ?>
    </ul>
</main>
</body>
</html>
