<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Pengaduan</title></head>
<body>
<main>
    <h1>Panel Admin — verifikasi, pengalihan, tolak</h1>
    <p>Admin verifikasi dalam 1 hari kerja. <strong>Hanya Admin</strong> boleh pengalihan unit. Kategori sensitif dirujuk Satgas.</p>
    <table>
        <thead><tr><th>Tiket</th><th>Status</th><th>Kategori</th><th>Unit</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($pengaduan as $row): ?>
            <tr>
                <td><a href="/pengaduan/tiket/<?= (int) $row['id'] ?>"><?= esc($row['ticket_number']) ?></a></td>
                <td><?= esc($row['status']) ?></td>
                <td><?= esc($row['kategori_name'] ?? '-') ?></td>
                <td><?= (int) $row['unit_id'] ?: '-' ?></td>
                <td>
                    <form method="post" action="/admin/pengaduan/<?= (int) $row['id'] ?>/verifikasi"><?= csrf_field() ?><button type="submit">Verifikasi</button></form>
                    <form method="post" action="/admin/pengaduan/<?= (int) $row['id'] ?>/tolak"><?= csrf_field() ?><input name="alasan" required placeholder="Alasan wajib"><button type="submit">Tolak</button></form>
                    <form method="post" action="/admin/pengaduan/<?= (int) $row['id'] ?>/pengalihan"><?= csrf_field() ?>
                        <select name="unit_id"><option value="">-- unit --</option><?php foreach ($unit as $u): ?><option value="<?= (int) $u['id'] ?>"><?= esc($u['name']) ?></option><?php endforeach; ?></select>
                        <input name="alasan" placeholder="Alasan"><button type="submit">Alihkan</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
