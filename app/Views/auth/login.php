<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Masuk<?= $this->endSection() ?>

<?= $this->section('content') ?>
<p class="eyebrow">Akses kampus</p>
<h1>Masuk</h1>
<p class="muted small">SSO kampus belum aktif. Gunakan email kampus dan kata sandi sebagai fallback resmi.</p>

<?php if (! empty($errors)): ?>
    <div class="alert alert--error" role="alert">
        <div>
            <strong>Periksa kembali isian berikut:</strong>
            <ul>
                <?php foreach ($errors as $message): ?>
                    <li><?= esc($message) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<form class="form" method="post" action="/login">
    <?= csrf_field() ?>
    <label class="field">
        <span>Email kampus</span>
        <input id="email" name="email" type="email" required maxlength="191" autocomplete="email" placeholder="nama@kampus.ac.id" value="<?= esc(old('email', '')) ?>">
    </label>
    <label class="field">
        <span>Kata sandi</span>
        <input id="password" name="password" type="password" required minlength="8" autocomplete="current-password" placeholder="Minimal 8 karakter">
    </label>
    <button class="btn btn--primary btn--block" type="submit">
        Masuk
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
</form>

<div class="auth-card__foot">
    <p>Butuh memantau tiket anonim? <a href="/pengaduan/cek">Cek dengan nomor tiket + kode akses</a>.</p>
    <p class="mono small" style="margin:0">Keamanan: CSRF aktif · percobaan login dibatasi · aktivitas diaudit.</p>
</div>
<?= $this->endSection() ?>
