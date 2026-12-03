<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Cek Pengaduan Anonim<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Akses anonim · F-03</p>
        <h1>Cek pengaduan anonim</h1>
        <p class="page-head__lede">Masukkan nomor tiket dan kode akses. Kode hanya ditampilkan sekali saat pengaduan dibuat.</p>
    </div>
</div>

<section class="card">
    <form class="form" method="post" action="/pengaduan/cek">
        <?= csrf_field() ?>
        <div class="grid-2">
            <label class="field">
                <span>Nomor tiket</span>
                <input id="ticket_number" name="ticket_number" required maxlength="32" placeholder="PM-2026-XXXX" value="<?= esc(old('ticket_number', '')) ?>">
            </label>
            <label class="field">
                <span>Kode akses</span>
                <input id="access_code" name="access_code" required maxlength="64" placeholder="Kode rahasia" value="<?= esc(old('access_code', '')) ?>">
            </label>
        </div>
        <div class="form-actions">
            <button class="btn btn--primary" type="submit">Buka tiket</button>
            <a class="btn btn--ghost" href="/pengaduan/buat">Buat pengaduan baru</a>
        </div>
    </form>
</section>

<?php if ($pengaduan): ?>
    <div class="section-title">
        <h2>Tiket <?= esc($pengaduan['ticket_number']) ?></h2>
        <span class="badge" data-status="<?= esc($pengaduan['status']) ?>"><?= esc($pengaduan['status']) ?></span>
    </div>

    <div class="split">
        <div class="stack">
            <section class="card">
                <dl class="meta-grid">
                    <div class="meta"><dt>Dibuat</dt><dd><?= esc($pengaduan['created_at'] ?? '-') ?></dd></div>
                    <div class="meta"><dt>Prioritas</dt><dd><?= esc($pengaduan['prioritas'] ?? '-') ?></dd></div>
                    <div class="meta"><dt>Judul</dt><dd><?= esc($pengaduan['judul'] ?? '-') ?></dd></div>
                </dl>
                <div class="divider"></div>
                <p class="field-label">Uraian</p>
                <p style="white-space:pre-wrap;margin:0"><?= esc($pengaduan['uraian'] ?? '-') ?></p>
            </section>

            <section class="card">
                <div class="card__head"><h2>Percakapan publik</h2></div>
                <?php if ($tanggapan === []): ?>
                    <div class="empty">
                        <svg viewBox="0 0 120 80" fill="none" aria-hidden="true"><path d="M14 18h92v38H58L40 68V56H14V18Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M32 32h56M32 42h38" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <p>Belum ada balasan. Petugas akan menanggapi sesuai SLA.</p>
                    </div>
                <?php else: ?>
                    <div class="chat">
                        <?php foreach ($tanggapan as $t): ?>
                            <article class="chat__item">
                                <div class="chat__meta">
                                    <strong><?= esc($t['penulis']) ?></strong>
                                    <time><?= esc($t['waktu']) ?></time>
                                </div>
                                <p class="chat__body"><?= esc($t['isi']) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <section class="card">
                <div class="card__head">
                    <h2>Lampiran</h2>
                    <span class="card__hint"><?= count($lampiran ?? []) ?> file</span>
                </div>
                <?php if (($lampiran ?? []) === []): ?>
                    <p class="muted small" style="margin:0">Tidak ada lampiran.</p>
                <?php else: ?>
                    <ul class="ticket-list">
                        <?php foreach ($lampiran as $file): ?>
                            <li>
                                <div class="ticket">
                                    <span class="ticket__main">
                                        <span class="ticket__title"><?= esc($file['original_name']) ?></span>
                                        <span class="ticket__meta"><?= esc($file['mime_type']) ?> · <?= (int) $file['size'] ?> byte</span>
                                    </span>
                                    <form method="post" action="/pengaduan/cek/lampiran/<?= (int) $file['id'] ?>" style="margin:0">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="ticket_number" value="<?= esc($pengaduan['ticket_number']) ?>">
                                        <input type="hidden" name="access_code" value="<?= esc($accessCode ?? '') ?>">
                                        <button class="btn btn--ghost btn--sm" type="submit">Unduh</button>
                                    </form>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>

        <aside class="stack">
            <section class="card">
                <div class="card__head"><h2>Linimasa</h2></div>
                <ol class="timeline">
                    <?php foreach ($riwayat as $r): ?>
                        <li>
                            <time><?= esc($r['waktu']) ?></time>
                            <span class="timeline__body">
                                <?= esc($r['status_lama'] ?? '-') ?> &rarr; <strong><?= esc($r['status_baru']) ?></strong>
                                <?php if (! empty($r['alasan'])): ?><br><span class="muted small"><?= esc($r['alasan']) ?></span><?php endif; ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <?php if ($pengaduan['status'] === 'Menunggu Pelapor'): ?>
                <section class="card card--accent">
                    <div class="card__head"><h2>Balas permintaan info</h2></div>
                    <form class="form" method="post" action="/pengaduan/cek/balas" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="ticket_number" value="<?= esc($pengaduan['ticket_number']) ?>">
                        <label class="field"><span>Kode akses</span><input name="access_code" required maxlength="64"></label>
                        <label class="field"><span>Balasan</span><textarea name="isi" required placeholder="Tulis informasi tambahan"></textarea></label>
                        <label class="field"><span>Lampiran</span><input type="file" name="lampiran[]" multiple accept=".pdf,.jpg,.jpeg,.png,.mp4"></label>
                        <button class="btn btn--primary" type="submit">Kirim balasan</button>
                    </form>
                </section>
            <?php endif; ?>

            <?php if ($pengaduan['status'] === 'Selesai'): ?>
                <section class="card card--cyan">
                    <div class="card__head"><h2>Nilai hasil</h2></div>
                    <form class="form" method="post" action="/pengaduan/cek/nilai">
                        <?= csrf_field() ?>
                        <input type="hidden" name="ticket_number" value="<?= esc($pengaduan['ticket_number']) ?>">
                        <label class="field"><span>Kode akses</span><input name="access_code" required maxlength="64"></label>
                        <label class="field"><span>Rating 1&ndash;5</span><input type="number" name="rating" min="1" max="5" required></label>
                        <label class="field"><span>Komentar</span><textarea name="komentar" placeholder="Opsional"></textarea></label>
                        <div class="radio-row">
                            <label class="check"><input type="radio" name="puas" value="1" checked><span>Puas &rarr; Ditutup</span></label>
                            <label class="check"><input type="radio" name="puas" value="0" <?= (int) $pengaduan['reopened_count'] >= 1 ? 'disabled' : '' ?>><span>Tidak puas &rarr; Dibuka Kembali (maks 1)</span></label>
                        </div>
                        <button class="btn btn--primary" type="submit">Kirim penilaian</button>
                    </form>
                </section>
            <?php endif; ?>
        </aside>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
