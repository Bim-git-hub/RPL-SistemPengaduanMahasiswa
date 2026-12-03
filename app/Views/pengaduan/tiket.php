<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Detail Tiket · Sistem Pengaduan Mahasiswa</title></head>
<body>
<main>
    <?php if (isset($error)): ?><p role="alert"><?= esc($error) ?></p><?php return; endif; ?>

    <h1>Tiket <?= esc($pengaduan['ticket_number']) ?></h1>
    <p>Status: <strong><?= esc($pengaduan['status']) ?></strong></p>
    <p>Prioritas: <?= esc($pengaduan['prioritas']) ?></p>
    <p>Kategori: <?= esc($kategori['name'] ?? '-') ?></p>
    <p>Unit: <?= esc($unit['name'] ?? '-') ?></p>
    <p>Judul: <?= esc($pengaduan['judul'] ?? '-') ?></p>
    <p>Uraian: <?= esc($pengaduan['uraian'] ?? '-') ?></p>
    <p>Anonim: <?= (int) $pengaduan['anonim'] === 1 ? 'ya' : 'tidak' ?></p>
    <p>Respons pertama due: <?= esc($pengaduan['first_response_due_at'] ?? '-') ?></p>
    <p>SLA penyelesaian: <?= esc($pengaduan['sla_deadline'] ?? '-') ?></p>
    <?php if ($pengaduan['status'] === 'Menunggu Pelapor'): ?><p><strong>SLA berhenti sementara.</strong></p><?php endif; ?>

    <h2>Linimasa status</h2>
    <ol>
        <?php foreach ($riwayat as $r): ?>
            <li>
                <time><?= esc($r['waktu']) ?></time>
                <?= esc($r['status_lama'] ?? '-') ?> → <strong><?= esc($r['status_baru']) ?></strong>
                oleh <?= esc($r['pelaku']) ?> (<?= esc($r['pelaku_role']) ?>)
                <?= esc($r['alasan'] ?? '') ?>
            </li>
        <?php endforeach; ?>
    </ol>

    <h2>Lampiran</h2>
    <ul><?php foreach ($lampiran as $file): ?><li><?= esc($file['original_name']) ?> (<?= esc($file['mime_type']) ?>, <?= (int) $file['size'] ?> byte)</li><?php endforeach; ?></ul>

    <h2>Percakapan</h2>
    <?php foreach ($tanggapan as $t): ?>
        <article>
            <p><strong><?= esc($t['penulis']) ?></strong> (<?= esc($t['penulis_role']) ?>) <time><?= esc($t['waktu']) ?></time></p>
            <p><?= esc($t['isi']) ?></p>
            <?php if ($t['jenis'] === 'catatan_internal'): ?><p><em>Catatan internal</em></p><?php endif; ?>
        </article>
    <?php endforeach; ?>

    <?php if ($isOwner && $pengaduan['status'] === 'Menunggu Pelapor'): ?>
        <h3>Balas permintaan informasi</h3>
        <form method="post" action="/pengaduan/tiket/<?= (int) $pengaduan['id'] ?>/balas" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <textarea name="isi" required></textarea>
            <input type="file" name="lampiran[]" multiple accept=".pdf,.jpg,.jpeg,.png,.mp4">
            <button type="submit">Balas</button>
        </form>
    <?php endif; ?>

    <?php if ($isOwner && $pengaduan['status'] === 'Selesai' && (int) $pengaduan['anonim'] === 0): ?>
        <h3>Nilai hasil</h3>
        <form method="post" action="/pengaduan/tiket/<?= (int) $pengaduan['id'] ?>/nilai">
            <?= csrf_field() ?>
            <label>Rating 1–5 <input type="number" name="rating" min="1" max="5" required></label>
            <label>Komentar <textarea name="komentar"></textarea></label>
            <label><input type="radio" name="puas" value="1" checked> Setuju / puas → Ditutup</label>
            <label><input type="radio" name="puas" value="0" <?= (int) $pengaduan['reopened_count'] >= 1 ? 'disabled' : '' ?>> Tidak puas → Dibuka Kembali (maks 1)</label>
            <button type="submit">Kirim penilaian</button>
        </form>
    <?php endif; ?>

    <?php if ($canHandle): ?>
        <?php $base = $role === 'satgas' ? '/satgas/pengaduan' : '/petugas/pengaduan'; ?>
        <?php if ($role === 'admin'): $base = '/petugas/pengaduan'; endif; ?>
        <h3>Aksi petugas</h3>
        <form method="post" action="<?= esc($base) ?>/<?= (int) $pengaduan['id'] ?>/tanggapan">
            <?= csrf_field() ?>
            <label><input type="radio" name="jenis" value="publik" checked> Publik</label>
            <label><input type="radio" name="jenis" value="catatan_internal"> Catatan internal</label>
            <textarea name="isi" required></textarea>
            <button type="submit">Tambah tanggapan</button>
        </form>
        <form method="post" action="<?= esc($base) ?>/<?= (int) $pengaduan['id'] ?>/minta-info">
            <?= csrf_field() ?>
            <textarea name="isi" required placeholder="Informasi tambahan yang dibutuhkan"></textarea>
            <button type="submit">Minta info (Menunggu Pelapor)</button>
        </form>
        <form method="post" action="<?= esc($base) ?>/<?= (int) $pengaduan['id'] ?>/selesai">
            <?= csrf_field() ?>
            <button type="submit">Tanggapan akhir / Selesai</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
