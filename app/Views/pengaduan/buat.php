<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buat Pengaduan · Sistem Pengaduan Mahasiswa</title>
</head>
<body>
    <main>
        <h1>Buat Pengaduan</h1>
        <p>Pratinjau sebelum kirim di bawah. Kategori dan uraian wajib. Lampiran maks 5 file, 10 MB/file, PDF/JPG/PNG/MP4.</p>

        <?php $error = session()->getFlashdata('error'); ?>
        <?php if ($error): ?><p role="alert"><strong><?= esc($error) ?></strong></p><?php endif; ?>
        <?php $errors = session()->getFlashdata('errors') ?? []; ?>
        <?php if ($errors): ?>
            <ul>
                <?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="/pengaduan" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <p>
                <label for="kategori_id">Kategori</label><br>
                <select id="kategori_id" name="kategori_id" required>
                    <option value="">-- pilih kategori --</option>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= esc((string) $k['id']) ?>" <?= old('kategori_id') == $k['id'] ? 'selected' : '' ?>>
                            <?= esc($k['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label for="judul">Judul (opsional)</label><br>
                <input id="judul" name="judul" maxlength="191" value="<?= esc(old('judul', '')) ?>">
            </p>
            <p>
                <label for="uraian">Uraian</label><br>
                <textarea id="uraian" name="uraian" required rows="8"><?= esc(old('uraian', '')) ?></textarea>
            </p>
            <p>
                <label><input type="checkbox" name="anonim" value="1" <?= old('anonim') ? 'checked' : '' ?>>
                Anonim (identitas disembunyikan dari petugas; simpan nomor tiket + kode akses)</label>
            </p>
            <p>
                <label for="lampiran">Lampiran (maks 5)</label><br>
                <input id="lampiran" name="lampiran[]" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.mp4,application/pdf,image/jpeg,image/png,video/mp4">
            </p>
            <button type="submit">Kirim pengaduan</button>
        </form>
    </main>
</body>
</html>
