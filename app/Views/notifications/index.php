<?= $this->extend('layouts/base') ?>

<?= $this->section('title') ?>Notifikasi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div>
        <p class="eyebrow">Kanal in-app · F-09</p>
        <h1>Notifikasi</h1>
        <p class="page-head__lede">Pengingat SLA, tanggapan baru, dan eskalasi. Status email ditampilkan per notifikasi.</p>
    </div>
</div>

<?php $unread = count(array_filter($notifications, static fn($n) => ! $n['read_at'])); ?>
<section class="card">
    <div class="card__head">
        <h2>Kotak masuk</h2>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <span class="card__hint"><?= count($notifications) ?> notifikasi</span>
            <?php if ($unread > 0): ?>
                <form method="post" action="/notifikasi/baca-semua" style="margin:0">
                    <?= csrf_field() ?>
                    <button class="btn btn--sm btn--ghost" type="submit">Tandai semua dibaca (<?= $unread ?>)</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($notifications === []): ?>
        <div class="empty">
            <svg viewBox="0 0 120 80" fill="none" aria-hidden="true"><path d="M60 14a16 16 0 0 0-16 16c0 18-8 16-8 24h48c0-8-8-6-8-24a16 16 0 0 0-16-16Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M52 62h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <p>Belum ada notifikasi.</p>
        </div>
    <?php else: ?>
        <ul class="ticket-list">
            <?php foreach ($notifications as $n): ?>
                <li>
                    <article class="chat__item <?= $n['read_at'] ? '' : 'chat__item--internal' ?>">
                        <div class="chat__meta">
                            <strong><?= esc($n['title']) ?></strong>
                            <time><?= esc($n['created_at']) ?></time>
                        </div>
                        <p class="chat__body"><?= esc($n['message']) ?></p>
                        <div class="pill-row" style="margin-top:10px">
                            <span class="badge"><?= esc($n['event']) ?></span>
                            <span class="badge">Email: <?= esc($n['email_status']) ?></span>
                            <span class="badge" data-status="<?= $n['read_at'] ? 'Ditutup' : 'Baru' ?>"><?= $n['read_at'] ? 'Dibaca' : 'Belum dibaca' ?></span>
                        </div>
                        <?php if (! $n['read_at']): ?>
                            <form method="post" action="/notifikasi/<?= (int) $n['id'] ?>/baca" style="margin-top:12px">
                                <?= csrf_field() ?>
                                <button class="btn btn--sm btn--ghost" type="submit">Tandai dibaca</button>
                            </form>
                        <?php endif; ?>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
