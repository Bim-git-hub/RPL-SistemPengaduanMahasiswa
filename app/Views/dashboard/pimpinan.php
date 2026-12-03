<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Dashboard Pimpinan</title></head>
<body>
<main>
    <h1>Dashboard Pimpinan</h1>
    <p>F-12 PRD. Agregat saja; data pribadi pelapor tidak ditampilkan. Kategori sensitif tidak ditampilkan di dashboard unit. <a href="/pimpinan/ekspor?period=<?= esc($filters['period']) ?>&unit_id=<?= esc($filters['unit_id']) ?>&kategori_id=<?= esc($filters['kategori_id']) ?>">Ekspor CSV</a>. PDF belum (CSV cukup; tidak menambah dependency).</p>

    <form method="get" action="/pimpinan">
        <label>Periode <select name="period"><option value="harian" <?= $filters['period']==='harian'?'selected':'' ?>>harian</option><option value="bulanan" <?= $filters['period']==='bulanan'?'selected':'' ?>>bulanan</option><option value="semester" <?= $filters['period']==='semester'?'selected':'' ?>>semester</option></select></label>
        <label>Unit <select name="unit_id"><option value="">semua</option><?php foreach ($unitOptions as $u): ?><option value="<?= (int) $u['id'] ?>" <?= $filters['unit_id']==(string)$u['id']?'selected':'' ?>><?= esc($u['name']) ?></option><?php endforeach; ?></select></label>
        <label>Kategori <select name="kategori_id"><option value="">semua</option><?php foreach ($kategoriOptions as $k): ?><option value="<?= (int) $k['id'] ?>" <?= $filters['kategori_id']==(string)$k['id']?'selected':'' ?>><?= esc($k['name']) ?></option><?php endforeach; ?></select></label>
        <button type="submit">Filter</button>
    </form>

    <h2>Ringkasan</h2>
    <table><tbody><?php foreach ($stats['summary'] as $key => $value): ?><tr><td><?= esc($key) ?></td><td><?= esc($value ?? '-') ?></td></tr><?php endforeach; ?></tbody></table>

    <?php foreach (['kategori' => 'Jumlah per kategori', 'unit' => 'Jumlah per unit', 'status' => 'Jumlah per status', 'topik_berulang' => 'Topik berulang'] as $key => $title): ?>
        <h2><?= esc($title) ?></h2>
        <table><tbody><?php foreach ($stats[$key] as $name => $count): ?><tr><td><?= esc($name) ?></td><td><?= (int) $count ?></td></tr><?php endforeach; ?></tbody></table>
    <?php endforeach; ?>
</main>
</body>
</html>
