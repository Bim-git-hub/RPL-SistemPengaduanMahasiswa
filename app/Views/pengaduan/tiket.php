<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?><?= isset($error) ? 'Tiket Tidak Ditemukan' : 'Detail Tiket' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (isset($error)): ?>
    <div class="page-head">
        <div>
            <p class="eyebrow">Akses tiket</p>
            <h1>Tidak bisa dibuka.</h1>
        </div>
    </div>
    <section class="card card--danger">
        <div class="alert alert--error" role="alert" style="margin:0"><strong><?= esc($error) ?></strong></div>
        <div class="form-actions" style="margin-top:16px">
            <a class="btn btn--ghost" href="/pengaduan/saya">Kembali ke tiket saya</a>
            <a class="btn btn--primary" href="/pengaduan/cek">Cek tiket anonim</a>
        </div>
    </section>
<?php else: ?>
    <div class="page-head">
        <div>
            <p class="eyebrow">Tiket</p>
            <h1><?= esc($pengaduan['ticket_number']) ?></h1>
            <p class="page-head__lede"><?= esc($pengaduan['judul'] ?: 'Tanpa judul') ?></p>
        </div>
        <div class="pill-row">
            <span class="badge" data-status="<?= esc($pengaduan['status']) ?>"><?= esc($pengaduan['status']) ?></span>
            <span class="badge">Prioritas <?= esc($pengaduan['prioritas']) ?></span>
            <?php if ((int) $pengaduan['anonim'] === 1): ?><span class="badge badge--anon">Anonim</span><?php endif; ?>
            <?php if (($kategori['sensitivity'] ?? 'normal') === 'sensitif'): ?><span class="badge badge--sensitive">Sensitif</span><?php endif; ?>
        </div>
    </div>

    <div class="split">
        <div class="stack">
            <section class="card" id="uraian">
                <div class="card__head">
                    <h2>Uraian</h2>
                    <span class="card__hint">Terenkripsi at rest</span>
                </div>
                <p style="white-space:pre-wrap;margin:0"><?= esc($pengaduan['uraian'] ?? '-') ?></p>
                <?php if ($pengaduan['status'] === 'Menunggu Pelapor'): ?>
                    <div class="alert alert--info" style="margin:16px 0 0">SLA berhenti sementara sampai pelapor membalas.</div>
                <?php endif; ?>
            </section>

            <section class="card">
                <div class="card__head">
                    <h2>Lampiran</h2>
                    <span class="card__hint"><?= count($lampiran) ?> file</span>
                </div>
                <?php if ($lampiran === []): ?>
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
                                    <a class="btn btn--ghost btn--sm" href="/pengaduan/lampiran/<?= (int) $file['id'] ?>">Unduh</a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <section class="card">
                <div class="card__head">
                    <h2>Percakapan</h2>
                    <span class="card__hint"><?= count($tanggapan) ?> pesan</span>
                </div>
                <?php if ($tanggapan === []): ?>
                    <div class="empty">
                        <svg viewBox="0 0 120 80" fill="none" aria-hidden="true"><path d="M14 18h92v38H58L40 68V56H14V18Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M32 32h56M32 42h38" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <p>Belum ada percakapan.</p>
                    </div>
                <?php else: ?>
                    <div class="chat">
                        <?php foreach ($tanggapan as $t): ?>
                            <article class="chat__item <?= $t['jenis'] === 'catatan_internal' ? 'chat__item--internal' : '' ?>">
                                <div class="chat__meta">
                                    <strong><?= esc($t['penulis']) ?> · <?= esc($t['penulis_role']) ?></strong>
                                    <time><?= esc($t['waktu']) ?></time>
                                </div>
                                <p class="chat__body"><?= esc($t['isi']) ?></p>
                                <?php if ($t['jenis'] === 'catatan_internal'): ?><span class="chat__tag">Catatan internal — tidak terlihat pelapor</span><?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <?php if ($isOwner && $pengaduan['status'] === 'Menunggu Pelapor'): ?>
                <section class="card card--accent">
                    <div class="card__head"><h2>Balas permintaan info</h2></div>
                    <form class="form" method="post" action="/pengaduan/tiket/<?= (int) $pengaduan['id'] ?>/balas" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <label class="field"><span>Balasan</span><textarea name="isi" required placeholder="Tulis informasi tambahan"></textarea></label>
                        <label class="field"><span>Lampiran</span><input type="file" name="lampiran[]" multiple accept=".pdf,.jpg,.jpeg,.png,.mp4"></label>
                        <button class="btn btn--primary" type="submit">Kirim balasan</button>
                    </form>
                </section>
            <?php endif; ?>

            <?php if ($isOwner && $pengaduan['status'] === 'Selesai' && (int) $pengaduan['anonim'] === 0): ?>
                <section class="card card--cyan">
                    <div class="card__head"><h2>Nilai hasil</h2></div>
                    <form class="form" method="post" action="/pengaduan/tiket/<?= (int) $pengaduan['id'] ?>/nilai">
                        <?= csrf_field() ?>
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

            <?php if ($canHandle): ?>
                <?php $base = $role === 'satgas' ? '/satgas/pengaduan' : '/petugas/pengaduan'; ?>
                <section class="card">
                    <div class="card__head">
                        <h2>Aksi petugas</h2>
                        <span class="card__hint"><?= esc($role) ?></span>
                    </div>
                    <div class="stack">
                        <form class="form" method="post" action="<?= esc($base) ?>/<?= (int) $pengaduan['id'] ?>/tanggapan">
                            <?= csrf_field() ?>
                            <div class="radio-row">
                                <label class="check"><input type="radio" name="jenis" value="publik" checked><span>Publik</span></label>
                                <label class="check"><input type="radio" name="jenis" value="catatan_internal"><span>Catatan internal</span></label>
                            </div>
                            <label class="field"><span>Tanggapan</span><textarea name="isi" required placeholder="Tulis tanggapan untuk pelapor atau catatan internal"></textarea></label>
                            <button class="btn btn--primary" type="submit">Tambah tanggapan</button>
                        </form>

                        <div class="divider"></div>

                        <form class="form" method="post" action="<?= esc($base) ?>/<?= (int) $pengaduan['id'] ?>/minta-info">
                            <?= csrf_field() ?>
                            <label class="field"><span>Minta informasi tambahan</span><textarea name="isi" required placeholder="Informasi apa yang dibutuhkan dari pelapor?"></textarea></label>
                            <button class="btn btn--ghost" type="submit">Minta info &rarr; Menunggu Pelapor</button>
                        </form>

                        <div class="divider"></div>

                        <form method="post" action="<?= esc($base) ?>/<?= (int) $pengaduan['id'] ?>/selesai">
                            <?= csrf_field() ?>
                            <button class="btn btn--primary" type="submit">Tanggapan akhir / Selesai</button>
                        </form>
                    </div>
                </section>
            <?php endif; ?>
        </div>

        <aside class="stack">
            <section class="card">
                <div class="card__head"><h2>Ringkasan</h2></div>
                <dl class="meta-grid">
                    <div class="meta"><dt>Kategori</dt><dd><?= esc($kategori['name'] ?? '-') ?></dd></div>
                    <div class="meta"><dt>Unit</dt><dd><?= esc($unit['name'] ?? '-') ?></dd></div>
                    <div class="meta"><dt>Anonim</dt><dd><?= (int) $pengaduan['anonim'] === 1 ? 'Ya' : 'Tidak' ?></dd></div>
                    <div class="meta"><dt>Respons pertama</dt><dd><?= esc($pengaduan['first_response_due_at'] ?? '-') ?></dd></div>
                    <div class="meta"><dt>SLA selesai</dt><dd><?= esc($pengaduan['sla_deadline'] ?? '-') ?></dd></div>
                    <div class="meta"><dt>Dibuat</dt><dd><?= esc($pengaduan['created_at'] ?? '-') ?></dd></div>
                </dl>
            </section>

            <section class="card">
                <div class="card__head"><h2>Linimasa status</h2></div>
                <?php if ($riwayat === []): ?>
                    <p class="muted small" style="margin:0">Belum ada perubahan status.</p>
                <?php else: ?>
                    <ol class="timeline">
                        <?php foreach ($riwayat as $r): ?>
                            <li>
                                <time><?= esc($r['waktu']) ?></time>
                                <span class="timeline__body">
                                    <?= esc($r['status_lama'] ?? '-') ?> &rarr; <strong><?= esc($r['status_baru']) ?></strong>
                                    <br><span class="muted small"><?= esc($r['pelaku']) ?> · <?= esc($r['pelaku_role']) ?></span>
                                    <?php if (! empty($r['alasan'])): ?><br><span class="muted small"><?= esc($r['alasan']) ?></span><?php endif; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </section>
        </aside>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
