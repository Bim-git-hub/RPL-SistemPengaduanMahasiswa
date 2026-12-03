# SIRENA — Sistem Pengaduan Mahasiswa

Kanal pengaduan mahasiswa berbasis **CodeIgniter 4**. Tiket bisa dibuat anonim, dipantau SLA-nya, ditangani per unit, dirujuk ke Satgas untuk kategori sensitif, dan dilaporkan agregat ke pimpinan tanpa membuka identitas pelapor.

## Fitur

- Login email kampus + RBAC (`mahasiswa`, `petugas`, `admin`, `pimpinan`, `satgas`), audit log, pembatasan percobaan login.
- Pengaduan dengan lampiran, enkripsi uraian/lampiran, dan mode anonim (nomor tiket + kode akses sekali tampil).
- Workflow verifikasi, pengalihan unit, tanggapan publik/internal, permintaan info, selesai, tolak.
- Petugas/Satgas melihat judul, uraian, kategori, lampiran, dan percakapan tiket di inbox/detail sebelum menindaklanjuti.
- SLA per kategori, pengingat, eskalasi, auto-close, dan pemindaian terjadwal.
- Penilaian pelapor, reopen maksimal satu kali.
- Dashboard pimpinan agregat + ekspor CSV.
- Admin kategori/SLA, unit, dan pengguna dengan tata letak tabel/form responsif.
- UI **Neon Brutalism** responsif: CSS token, Space Grotesk + JetBrains Mono, aset SVG buatan sendiri, animasi ringan berbasis transform/opacity.

## Akun Demo

Semua akun memakai kata sandi default **`demo12345`** (kecuali `DEMO_PASSWORD` diubah saat seeding). Hanya untuk lokal/staging — **jangan dipakai di produksi**.

| Peran | Email | Kata sandi | NIM/NIP | Unit | Prodi |
| --- | --- | --- | --- | --- | --- |
| Mahasiswa | `demo.mahasiswa@kampus.ac.id` | `demo12345` | `DEMO-MAHASISWA` | - | Sistem Informasi |
| Petugas | `demo.petugas@kampus.ac.id` | `demo12345` | `DEMO-PETUGAS` | Akademik | - |
| Petugas | `demo.petugas.prodi@kampus.ac.id` | `demo12345` | `DEMO-PETUGAS-PRODI` | Prodi | - |
| Petugas | `demo.petugas.keuangan@kampus.ac.id` | `demo12345` | `DEMO-PETUGAS-KEUANGAN` | Keuangan | - |
| Petugas | `demo.petugas.sarpras@kampus.ac.id` | `demo12345` | `DEMO-PETUGAS-SARPRAS` | Sarana dan Prasarana | - |
| Petugas | `demo.petugas.kemahasiswaan@kampus.ac.id` | `demo12345` | `DEMO-PETUGAS-KEMAHASISWAAN` | Kemahasiswaan | - |
| Admin | `demo.admin@kampus.ac.id` | `demo12345` | `DEMO-ADMIN` | Admin | - |
| Pimpinan | `demo.pimpinan@kampus.ac.id` | `demo12345` | `DEMO-PIMPINAN` | - | - |
| Satgas | `demo.satgas@kampus.ac.id` | `demo12345` | `DEMO-SATGAS` | Satgas | - |

Ringkasan akses: `/pengaduan/buat` dan `/pengaduan/saya` untuk mahasiswa; `/petugas/pengaduan` untuk petugas; `/admin` untuk admin; `/pimpinan` untuk pimpinan; `/satgas/pengaduan` untuk satgas. `/pengaduan/cek` bisa diakses tanpa login dengan nomor tiket + kode akses.

## Menjalankan

```bash
composer install
cp .env.example .env          # PowerShell: Copy-Item .env.example .env
php spark key:generate
php spark migrate --all
php spark db:seed DemoUserSeeder
php spark serve
```

Buka `http://localhost:8080`. Development memakai SQLite `writable/db.sqlite`; produksi bisa MySQL/PostgreSQL.

## Testing

```bash
composer test                 # phpunit --no-coverage
php spark migrate --all
php spark sla:scan
```

Status terakhir: **25 tests, 81 assertions, OK**.

## Struktur Penting

- `app/Controllers/` — auth, pengaduan, workflow, dashboard, admin, notifikasi.
- `app/Views/layouts/` — shell aplikasi, auth, publik.
- `public/assets/css/neon.css` — design system UI.
- `public/assets/js/ui.js` — reveal saat scroll + parallax ringan.
- `docs/` — PRD, DevOps, risk register, bug report, akun demo, desain UI.

## Dokumen

- `docs/PRD Sistem Pengaduan Mahasiswa.md`
- `docs/devops.md`
- `docs/risk-management.md`
- `docs/bug-report.md`
- `docs/demo-users.md`
- `docs/ui-design.md`

## Keamanan

- Uraian dan lampiran terenkripsi at rest; ciphertext disimpan sebagai ASCII agar aman di kolom `TEXT` SQLite.
- Tiket anonim tidak menyimpan identitas pelapor yang terlihat petugas; kode akses hanya disimpan sebagai hash.
- CSRF aktif, RBAC per route, audit log, dan pembatasan percobaan login.
- Jangan commit `.env`, database lokal, atau kredensial produksi.
