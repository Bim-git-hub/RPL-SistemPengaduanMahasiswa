<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Konfirmasi Pengaduan · Sistem Pengaduan Mahasiswa</title>
</head>
<body>
    <main>
        <h1>Pengaduan terkirim</h1>
        <?php if (! $konfirmasi): ?>
            <p>Tidak ada konfirmasi.</p>
        <?php else: ?>
            <p>Nomor tiket: <strong><?= esc($konfirmasi['ticket_number']) ?></strong></p>
            <p>Status awal: <strong>Baru</strong>. SLA mengikuti kategori.</p>
            <?php if ($konfirmasi['anonim']): ?>
                <p><strong>Kode akses anonim (simpan sekarang, tidak ditampilkan lagi):</strong></p>
                <p><code><?= esc($konfirmasi['access_code']) ?></code></p>
                <p>Cek lewat nomor tiket + kode akses di <a href="/pengaduan/cek">/pengaduan/cek</a>.</p>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
