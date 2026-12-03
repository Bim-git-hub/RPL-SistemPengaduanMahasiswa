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
        <?php $message = session()->getFlashdata('message'); ?>
        <?php if ($message): ?><p role="status"><strong><?= esc($message) ?></strong></p><?php endif; ?>
        <?php $errors = session()->getFlashdata('errors') ?? []; ?>
        <?php if ($errors): ?>
            <ul><?php foreach ($errors as $msg): ?><li><?= esc($msg) ?></li><?php endforeach; ?></ul>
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

            <h3>Linimasa status</h3>
            <ol><?php foreach ($riwayat as $r): ?><li><time><?= esc($r['waktu']) ?></time> <?= esc($r['status_lama'] ?? '-') ?> → <strong><?= esc($r['status_baru']) ?></strong> <?= esc($r['alasan'] ?? '') ?></li><?php endforeach; ?></ol>

            <h3>Percakapan publik</h3>
            <?php foreach ($tanggapan as $t): ?><p><strong><?= esc($t['penulis']) ?></strong>: <?= esc($t['isi']) ?></p><?php endforeach; ?>

            <?php if ($pengaduan['status'] === 'Menunggu Pelapor'): ?>
                <h3>Balas permintaan informasi</h3>
                <form method="post" action="/pengaduan/cek/balas" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="ticket_number" value="<?= esc($pengaduan['ticket_number']) ?>">
                    <p><label>Kode akses</label><input name="access_code" required maxlength="64"></p>
                    <textarea name="isi" required></textarea>
                    <input type="file" name="lampiran[]" multiple accept=".pdf,.jpg,.jpeg,.png,.mp4">
                    <button type="submit">Balas</button>
                </form>
            <?php endif; ?>

            <?php if ($pengaduan['status'] === 'Selesai'): ?>
                <h3>Nilai hasil anonim</h3>
                <form method="post" action="/pengaduan/cek/nilai">
                    <?= csrf_field() ?>
                    <input type="hidden" name="ticket_number" value="<?= esc($pengaduan['ticket_number']) ?>">
                    <p><label>Kode akses</label><input name="access_code" required maxlength="64"></p>
                    <label>Rating 1–5 <input type="number" name="rating" min="1" max="5" required></label>
                    <label>Komentar <textarea name="komentar"></textarea></label>
                    <label><input type="radio" name="puas" value="1" checked> Setuju → Ditutup</label>
                    <label><input type="radio" name="puas" value="0" <?= (int) $pengaduan['reopened_count'] >= 1 ? 'disabled' : '' ?>> Tidak puas → Dibuka Kembali maks 1</label>
                    <button type="submit">Kirim penilaian</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
