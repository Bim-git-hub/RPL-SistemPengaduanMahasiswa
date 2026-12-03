<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Dashboard Pimpinan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$fmtDuration = static function ($seconds): string {
    if ($seconds === null || $seconds === '') {
        return '-';
    }
    $seconds = (int) $seconds;
    $hours = intdiv($seconds, 3600);
    $minutes = intdiv($seconds % 3600, 60);
    if ($hours > 0) {
        return $hours . ' jam ' . $minutes . ' mnt';
    }
    return max(1, $minutes) . ' mnt';
};
$exportQuery = http_build_query([
    'period' => $filters['period'],
    'unit_id' => $filters['unit_id'],
    'kategori_id' => $filters['kategori_id'],
]);
$summary = $stats['summary'];
$katMax = max(1, ...array_values($stats['kategori'] ?: [0]));
$unitMax = max(1, ...array_values($stats['unit'] ?: [0]));
$statusMax = max(1, ...array_values($stats['status'] ?: [0]));
$periodLabel = ['harian' => '24 jam terakhir', 'bulanan' => '31 hari terakhir', 'semester' => '6 bulan terakhir'][$filters['period']] ?? $filters['period'];
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Pimpinan · F-12</p>
        <h1>Dashboard Pimpinan</h1>
        <p class="page-head__lede">Agregat saja. Data pribadi pelapor tidak ditampilkan, dan kategori sensitif tetap terhitung tanpa membuka identitas.</p>
    </div>
    <a class="btn btn--primary btn--sm" href="/pimpinan/ekspor?<?= esc($exportQuery) ?>">
        Ekspor CSV
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M4 21h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
</div>

<section class="card">
    <form class="form" method="get" action="/pimpinan">
        <div class="grid-3">
            <label class="field">
                <span>Periode</span>
                <select name="period">
                    <?php foreach (['harian' => 'Harian', 'bulanan' => 'Bulanan', 'semester' => 'Semester'] as $value => $label): ?>
                        <option value="<?= esc($value) ?>" <?= $filters['period'] === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Unit</span>
                <select name="unit_id">
                    <option value="">Semua unit</option>
                    <?php foreach ($unitOptions as $u): ?>
                        <option value="<?= (int) $u['id'] ?>" <?= $filters['unit_id'] === (string) $u['id'] ? 'selected' : '' ?>><?= esc($u['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="field">
                <span>Kategori</span>
                <select name="kategori_id">
                    <option value="">Semua kategori</option>
                    <?php foreach ($kategoriOptions as $k): ?>
                        <option value="<?= (int) $k['id'] ?>" <?= $filters['kategori_id'] === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <div class="form-actions">
            <button class="btn btn--ghost" type="submit">Terapkan filter</button>
            <span class="card__hint"><?= esc($periodLabel) ?></span>
        </div>
    </form>
</section>

<div class="section-title">
    <h2>Ringkasan</h2>
    <span>Periode <?= esc($periodLabel) ?></span>
</div>

<div class="stat-grid">
    <article class="stat">
        <span class="stat__label">Total tiket</span>
        <span class="stat__value"><?= (int) $summary['total_ticket'] ?></span>
    </article>
    <article class="stat">
        <span class="stat__label">Rata-rata respons</span>
        <span class="stat__value"><?= esc($fmtDuration($summary['rata_rata_waktu_respons_detik'])) ?></span>
    </article>
    <article class="stat">
        <span class="stat__label">Rata-rata penyelesaian</span>
        <span class="stat__value"><?= esc($fmtDuration($summary['rata_rata_waktu_penyelesaian_detik'])) ?></span>
    </article>
    <article class="stat">
        <span class="stat__label">Kepatuhan SLA selesai</span>
        <span class="stat__value"><?= $summary['kepatuhan_sla_penyelesaian_persen'] === null ? '-' : esc((string) $summary['kepatuhan_sla_penyelesaian_persen']) . '<small>%</small>' ?></span>
    </article>
    <article class="stat">
        <span class="stat__label">Respons pertama tepat waktu</span>
        <span class="stat__value"><?= $summary['kepatuhan_respons_pertama_persen'] === null ? '-' : esc((string) $summary['kepatuhan_respons_pertama_persen']) . '<small>%</small>' ?></span>
    </article>
    <article class="stat">
        <span class="stat__label">Skor kepuasan</span>
        <span class="stat__value">
            <?= $summary['skor_kepuasan'] === null ? '-' : esc((string) $summary['skor_kepuasan']) ?>
            <small>/5 · <?= (int) $summary['jumlah_penilaian'] ?> nilai</small>
        </span>
    </article>
</div>

<div class="split" style="margin-top:22px">
    <div class="stack">
        <section class="card">
            <div class="card__head">
                <h2>Jumlah per kategori</h2>
                <span class="card__hint">Diurutkan terbanyak</span>
            </div>
            <?php if ($stats['kategori'] === []): ?>
                <div class="empty">
                    <svg viewBox="0 0 120 70" fill="none" aria-hidden="true"><path d="M14 56V28M42 56V16M70 56V36M98 56V22" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M8 62h104" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    <p>Belum ada tiket pada periode ini.</p>
                </div>
            <?php else: ?>
                <div class="bar-list">
                    <?php foreach ($stats['kategori'] as $name => $count): ?>
                        <div class="bar">
                            <span class="bar__name"><?= esc($name) ?></span>
                            <span class="bar__track"><span class="bar__fill" style="width: <?= (int) round(100 * (int) $count / $katMax) ?>%"></span></span>
                            <span class="bar__value"><?= (int) $count ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="card">
            <div class="card__head">
                <h2>Jumlah per unit</h2>
                <span class="card__hint"><?= count($stats['unit']) ?> unit</span>
            </div>
            <?php if ($stats['unit'] === []): ?>
                <p class="muted small" style="margin:0">Belum ada data unit.</p>
            <?php else: ?>
                <div class="bar-list">
                    <?php foreach ($stats['unit'] as $name => $count): ?>
                        <div class="bar">
                            <span class="bar__name"><?= esc($name) ?></span>
                            <span class="bar__track"><span class="bar__fill" style="width: <?= (int) round(100 * (int) $count / $unitMax) ?>%"></span></span>
                            <span class="bar__value"><?= (int) $count ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <aside class="stack">
        <section class="card">
            <div class="card__head"><h2>Jumlah per status</h2></div>
            <?php if ($stats['status'] === []): ?>
                <p class="muted small" style="margin:0">Belum ada data status.</p>
            <?php else: ?>
                <div class="bar-list">
                    <?php foreach ($stats['status'] as $name => $count): ?>
                        <div class="bar">
                            <span class="bar__name"><?= esc($name) ?></span>
                            <span class="bar__track"><span class="bar__fill" style="width: <?= (int) round(100 * (int) $count / $statusMax) ?>%"></span></span>
                            <span class="bar__value"><?= (int) $count ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="card">
            <div class="card__head"><h2>Topik berulang</h2></div>
            <?php if ($stats['topik_berulang'] === []): ?>
                <p class="muted small" style="margin:0">Belum ada topik berulang.</p>
            <?php else: ?>
                <ol class="timeline">
                    <?php foreach ($stats['topik_berulang'] as $name => $count): ?>
                        <li>
                            <span class="timeline__body"><strong><?= esc($name) ?></strong> · <?= (int) $count ?> tiket</span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>

        <section class="card">
            <div class="card__head"><h2>Catatan</h2></div>
            <p class="muted small" style="margin:0">PDF belum disediakan. CSV cukup untuk kebutuhan rapat dan tidak menambah dependency baru.</p>
        </section>
    </aside>
</div>
<?= $this->endSection() ?>
