<?= $this->extend('layouts/public') ?>

<?= $this->section('title') ?>Kanal Pengaduan Mahasiswa<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="hero">
    <div>
        <p class="eyebrow">Kanal resmi kampus</p>
        <h1>Suara mahasiswa,<br><span class="text-lime">terlacak</span> sampai tuntas.</h1>
        <p class="hero__lede">
            Laporkan masalah akademik, fasilitas, atau kasus sensitif. Identitas bisa disembunyikan,
            sementara progres tiket dan SLA tetap transparan untuk semua pihak.
        </p>
        <div class="hero__actions">
            <a class="btn btn--primary" href="/login">
                Masuk untuk melapor
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a class="btn btn--ghost" href="/pengaduan/cek">Cek tiket anonim</a>
        </div>
        <ul class="hero__facts">
            <li><strong>3</strong><span>Jalur peran</span></li>
            <li><strong>1&times;</strong><span>Reopen maksimal</span></li>
            <li><strong>7 hari</strong><span>Auto-close</span></li>
        </ul>
    </div>

    <div class="hero__art">
        <svg viewBox="0 0 520 480" fill="none" role="img" aria-label="Ilustrasi tiket pengaduan dengan sinyal pemantauan">
            <g stroke="#c8ff3d" opacity=".5">
                <circle cx="300" cy="232" r="196" stroke-dasharray="2 12" class="orbit-spin"/>
                <circle cx="300" cy="232" r="148" opacity=".45"/>
                <path d="M300 20v424M84 232h432" opacity=".14"/>
            </g>
            <path d="M150 300c0-83 67-150 150-150s150 67 150 150" stroke="#46f0ff" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M104 322c0-108 87-196 196-196s196 88 196 196" stroke="#46f0ff" stroke-width="1.2" stroke-linecap="round" opacity=".4"/>
            <g transform="rotate(-9 300 240)">
                <rect x="204" y="176" width="192" height="128" rx="14" stroke="#f4f5fa" stroke-width="2"/>
                <path d="M242 176v128" stroke="#f4f5fa" stroke-width="1.4" stroke-dasharray="5 7" opacity=".55"/>
                <path d="M266 214h92M266 234h64M266 254h76" stroke="#c8ff3d" stroke-width="3.2" stroke-linecap="round"/>
                <circle cx="274" cy="284" r="4" fill="#c8ff3d"/>
                <path d="M300 284h58" stroke="#c8ff3d" stroke-width="2" stroke-linecap="round" opacity=".5"/>
            </g>
            <circle cx="300" cy="322" r="7" fill="#c8ff3d"/>
            <circle cx="300" cy="322" r="16" stroke="#c8ff3d" opacity=".38"/>
            <circle cx="126" cy="126" r="6" fill="#ff4fd8"/>
            <circle cx="438" cy="336" r="6" fill="#46f0ff"/>
            <circle cx="432" cy="118" r="4" fill="#c8ff3d"/>
            <path d="M126 126 212 202M438 336 360 286M432 118 360 196" stroke="#ff4fd8" stroke-width="1" opacity=".26"/>
        </svg>
    </div>
</section>

<section class="feature-grid" aria-label="Keunggulan SIRENA">
    <article class="feature">
        <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M16 3 27 8v8c0 7-4.8 11.4-11 13-6.2-1.6-11-6-11-13V8L16 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
            <path d="M11 16.5 14.5 20 21 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <h2>Anonim sungguhan</h2>
        <p>Tiket anonim tidak menyimpan identitas pelapor. Hanya nomor tiket dan hash kode akses yang tersimpan.</p>
    </article>
    <article class="feature">
        <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <circle cx="16" cy="17" r="10" stroke="currentColor" stroke-width="1.7"/>
            <path d="M16 11v6l4 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M16 5V3M27 17h2M3 17h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
        </svg>
        <h2>SLA &amp; eskalasi</h2>
        <p>Batas respons dan penyelesaian dihitung per kategori. Pengingat dan eskalasi berjalan otomatis.</p>
    </article>
    <article class="feature">
        <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <path d="M16 4 19 11l7 .8-5.2 4.7 1.5 7L16 20l-6.3 3.5 1.5-7L6 11.8 13 11l3-7Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
            <path d="M16 13v4M16 21v.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        <h2>Jalur satgas</h2>
        <p>Kategori sensitif seperti kekerasan dan pelecehan ditangani jalur terpisah, jauh dari dashboard unit biasa.</p>
    </article>
</section>
<?= $this->endSection() ?>
