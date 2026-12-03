<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Inbox Petugas</title></head>
<body>
<main>
    <h1><?= esc($area ?? 'Inbox petugas') ?></h1>
    <p>Antrean unit. PRD F-07 + F-15. Filter SLA/prioritas commit SLA. <a href="/notifikasi">Notifikasi</a></p>
    <table>
        <thead><tr><th>Tiket</th><th>Status</th><th>Prioritas</th><th>SLA</th><th>Unit</th></tr></thead>
        <tbody>
        <?php foreach ($pengaduan as $row): ?>
            <tr>
                <td><a href="/pengaduan/tiket/<?= (int) $row['id'] ?>"><?= esc($row['ticket_number']) ?></a></td>
                <td><?= esc($row['status']) ?></td>
                <td><?= esc($row['prioritas']) ?></td>
                <td><?= esc($row['sla_deadline'] ?? '-') ?></td>
                <td><?= (int) $row['unit_id'] ?: '-' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
