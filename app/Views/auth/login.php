<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · Sistem Pengaduan Mahasiswa</title>
</head>
<body>
    <main>
        <h1>Sistem Pengaduan Mahasiswa</h1>
        <h2>Login</h2>

        <?php $error = session()->getFlashdata('error'); ?>
        <?php if ($error): ?>
            <p role="alert"><strong><?= esc($error) ?></strong></p>
        <?php endif; ?>

        <?php if (! empty($errors)): ?>
            <ul>
                <?php foreach ($errors as $message): ?>
                    <li><?= esc($message) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <p>Login SSO kampus belum dikonfigurasi. Gunakan email kampus + kata sandi (fallback PRD §7).</p>

        <form method="post" action="/login">
            <?= csrf_field() ?>
            <p>
                <label for="email">Email kampus</label><br>
                <input id="email" name="email" type="email" required maxlength="191" value="<?= esc(old('email', '')) ?>">
            </p>
            <p>
                <label for="password">Kata sandi</label><br>
                <input id="password" name="password" type="password" required minlength="8">
            </p>
            <button type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
