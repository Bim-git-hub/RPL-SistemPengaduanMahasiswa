<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Pengguna</title></head>
<body>
<main>
    <h1>Admin — Pengguna / petugas</h1>
    <?php $message = session()->getFlashdata('message'); ?><?php if ($message): ?><p><?= esc($message) ?></p><?php endif; ?>
    <?php $errors = session()->getFlashdata('errors') ?? []; ?><?php if ($errors): ?><ul><?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul><?php endif; ?>
    <form method="post" action="/admin/pengguna"><?= csrf_field() ?><input type="hidden" name="id" value="0">
        <p><label>NIM/NIP <input name="nim_nip" maxlength="32"></label></p>
        <p><label>Nama <input name="name" required maxlength="150"></label></p>
        <p><label>Email <input name="email" type="email" required maxlength="191"></label></p>
        <p><label>Kata sandi <input name="password" type="password" minlength="8" required></label></p>
        <p><label>Peran <select name="role_id"><?php foreach ($roles as $r): ?><option value="<?= (int) $r['id'] ?>"><?= esc($r['name']) ?></option><?php endforeach; ?></select></label></p>
        <p><label>Unit <input name="unit" maxlength="100"></label></p>
        <p><label>Prodi <input name="prodi" maxlength="100"></label></p>
        <p><label>Status <select name="status_active"><option value="1">aktif</option><option value="0">nonaktif</option></select></label></p>
        <button type="submit">Tambah pengguna</button>
    </form>
    <table><thead><tr><th>Email</th><th>Nama</th><th>Unit</th><th>Aktif</th></tr></thead><tbody>
        <?php foreach ($pengguna as $p): ?><tr><td><?= esc($p['email']) ?></td><td><?= esc($p['name']) ?></td><td><?= esc($p['unit'] ?? '-') ?></td><td><?= (int) $p['status_active'] ? 'ya' : 'tidak' ?></td></tr><?php endforeach; ?>
    </tbody></table>
</main>
</body>
</html>
