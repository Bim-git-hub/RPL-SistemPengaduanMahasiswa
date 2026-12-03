<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Buat Pengaduan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Lapor · F-02</p>
        <h1>Buat pengaduan</h1>
        <p class="page-head__lede">Tulis kronologi sedetail mungkin. Kategori dan uraian wajib. Uraian disimpan terenkripsi.</p>
    </div>
    <a class="btn btn--ghost btn--sm" href="/pengaduan/saya">Lihat tiket saya</a>
</div>

<div class="split">
    <section class="card">
        <form class="form" method="post" action="/pengaduan" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="grid-2">
                <label class="field">
                    <span>Kategori</span>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="">Pilih kategori</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= esc((string) $k['id']) ?>" <?= old('kategori_id') == $k['id'] ? 'selected' : '' ?>>
                                <?= esc($k['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="field">
                    <span>Judul <em class="muted">(opsional)</em></span>
                    <input id="judul" name="judul" maxlength="191" placeholder="Ringkas masalahnya" value="<?= esc(old('judul', '')) ?>">
                </label>
            </div>

            <label class="field">
                <span>Uraian</span>
                <textarea id="uraian" name="uraian" required rows="9" placeholder="Apa yang terjadi, kapan, di mana, dan siapa yang terlibat. Jangan cantumkan data pribadi orang lain jika tidak perlu."><?= esc(old('uraian', '')) ?></textarea>
            </label>

            <label class="check">
                <input type="checkbox" name="anonim" value="1" <?= old('anonim') ? 'checked' : '' ?>>
                <span>
                    <strong>Kirim sebagai anonim</strong><br>
                    <span class="muted small">Identitas disembunyikan dari petugas. Simpan nomor tiket dan kode akses yang ditampilkan sekali.</span>
                </span>
            </label>

            <label class="field">
                <span>Lampiran <em class="muted">(maks 5 file · 10 MB/file)</em></span>
                <input id="lampiran" name="lampiran[]" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.mp4,application/pdf,image/jpeg,image/png,video/mp4">
                <span class="form-note">Format: PDF, JPG, PNG, MP4. File disimpan terenkripsi.</span>
            </label>

            <div class="form-actions">
                <button class="btn btn--primary" type="submit">
                    Kirim pengaduan
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12 20 4l-3 16-5-6-8-2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                </button>
                <a class="btn btn--ghost" href="/home">Batal</a>
            </div>
        </form>
    </section>

    <aside class="stack">
        <section class="card card--accent">
            <p class="eyebrow">Panduan singkat</p>
            <ol class="muted small" style="padding-left:18px;margin:0;display:grid;gap:10px">
                <li>Pilih kategori yang paling dekat. Kategori menentukan SLA dan unit penanggung jawab.</li>
                <li>Tulis fakta, bukan dugaan. Sertakan tanggal dan lokasi bila ada.</li>
                <li>Untuk kasus sensitif, centang anonim. Sistem tidak menampilkan identitasmu ke petugas.</li>
                <li>Simpan nomor tiket. Tanpa nomor + kode akses, tiket anonim tidak bisa dibuka lagi.</li>
            </ol>
        </section>
        <section class="card">
            <div class="card__head"><h3>Privasi</h3></div>
            <p class="muted small" style="margin:0">Uraian dienkripsi saat disimpan. Lampiran juga dienkripsi. Akses petugas dibatasi RBAC dan tercatat di audit log.</p>
        </section>
    </aside>
</div>
<?= $this->endSection() ?>
