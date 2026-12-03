# SIRENA — Sistem Pengaduan Mahasiswa

SIRENA adalah aplikasi **Sistem Pengaduan Mahasiswa** berbasis **CodeIgniter 4** untuk mengelola pengaduan kampus secara terstruktur, aman, dan dapat diaudit. Mahasiswa dapat melapor secara teridentitas atau anonim, petugas menangani tiket per unit, Satgas menangani kasus sensitif, dan pimpinan memantau laporan agregat tanpa melihat identitas pelapor anonim.

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Peran dan Akses](#peran-dan-akses)
- [Alur Status Tiket](#alur-status-tiket)
- [Alur Tiket Anonim](#alur-tiket-anonim)
- [Lampiran](#lampiran)
- [SLA dan Notifikasi](#sla-dan-notifikasi)
- [Keamanan](#keamanan)
- [Teknologi](#teknologi)
- [Struktur Proyek](#struktur-proyek)
- [Menjalankan Secara Lokal](#menjalankan-secara-lokal)
- [Konfigurasi Environment](#konfigurasi-environment)
- [Perintah Penting](#perintah-penting)
- [Testing dan CI](#testing-dan-ci)
- [Akun Demo](#akun-demo)
- [Dokumen Pendukung](#dokumen-pendukung)
- [Catatan Pengembangan](#catatan-pengembangan)

## Fitur Utama

- **Autentikasi & RBAC**: login email kampus, role `mahasiswa`, `petugas`, `admin`, `pimpinan`, `satgas`, pembatasan percobaan login, audit log.
- **Pengaduan tiket**: kategori, judul, uraian, prioritas/SLA dari kategori, lampiran, nomor tiket unik.
- **Mode anonim**: pelapor anonim mendapat nomor tiket + kode akses sekali tampil; identitas tidak ditampilkan ke petugas.
- **Workflow penanganan**: verifikasi admin, pengalihan unit, tanggapan publik/internal, minta info, selesai, tolak, buka kembali.
- **Kasus sensitif**: kategori sensitif dirutekan ke jalur Satgas; petugas unit biasa tidak melihat/menangani kasus sensitif.
- **Lampiran aman**: upload tervalidasi, disimpan terenkripsi di `writable/uploads/pengaduan/*.enc`, diunduh lewat route terotorisasi.
- **SLA**: deadline respons/penyelesaian per kategori, pengingat 75%, eskalasi saat lewat SLA, pause saat Menunggu Pelapor, auto-close Selesai setelah 7 hari.
- **Notifikasi in-app**: daftar notifikasi, badge unread di topbar, popup 3 notifikasi terbaru, tombol tandai semua dibaca.
- **Penilaian layanan**: pelapor menilai tiket Selesai; tidak puas dapat membuka kembali maksimal 1 kali.
- **Dashboard pimpinan**: metrik agregat dan ekspor CSV.
- **Admin**: kelola kategori + SLA, unit, dan pengguna.
- **UI**: Neon Brutalism, responsif, CSS token, Space Grotesk + JetBrains Mono, SVG buatan sendiri, animasi ringan `transform/opacity` dengan `prefers-reduced-motion`.

## Peran dan Akses

| Peran | Akses utama |
| --- | --- |
| Mahasiswa | Buat pengaduan, lihat tiket sendiri, balas permintaan info, beri penilaian/reopen, notifikasi. |
| Petugas Unit | Inbox/detail tiket unit non-sensitif, tanggapan publik/internal, minta info, tandai selesai. |
| Admin | Verifikasi, tolak, alihkan unit, kelola kategori/SLA, unit, pengguna, lihat laporan operasional. |
| Satgas | Menangani tiket kategori sensitif lewat jalur Satgas. |
| Pimpinan | Dashboard agregat, ekspor CSV, memantau kinerja tanpa identitas pelapor anonim. |
| Anonim (tanpa login) | Cek tiket lewat `/pengaduan/cek` dengan nomor tiket + kode akses; balas info/beri penilaian bila status sesuai. |

Ringkasan route:

| Route | Akses |
| --- | --- |
| `/login` | Publik |
| `/home` | Semua role login |
| `/pengaduan/buat`, `/pengaduan/saya` | Mahasiswa |
| `/pengaduan/cek` | Publik/anonim dengan nomor tiket + kode akses |
| `/petugas/pengaduan` | Petugas |
| `/satgas/pengaduan` | Satgas |
| `/admin/*` | Admin |
| `/pimpinan` | Pimpinan |
| `/notifikasi` | Semua role login |

## Alur Status Tiket

| Status | Arti | Aksi utama |
| --- | --- | --- |
| Baru | Tiket masuk, belum diverifikasi. | Admin verifikasi/tolak/alihkan. |
| Diverifikasi | Tiket diterima dan punya unit penanggung jawab. | Petugas/Satgas mulai proses. |
| Diproses | Sedang ditangani. | Tanggapan, minta info, selesai. |
| Menunggu Pelapor | Butuh info tambahan dari pelapor; SLA pause. | Pelapor balas; status kembali Diproses. |
| Selesai | Tanggapan akhir diberikan. | Pelapor puas → Ditutup, tidak puas → Dibuka Kembali (maks 1). |
| Ditutup | Selesai dan ditutup oleh pelapor/sistem. | Terminal. |
| Ditolak | Tidak dapat diproses, dengan alasan. | Terminal. |
| Dibuka Kembali | Pelapor tidak puas; tiket dibuka lagi. | Ditangani kembali sesuai alur. |

Aturan penting:

- Tiket **Selesai/Ditutup/Ditolak** adalah terminal untuk aksi penanganan admin/petugas/satgas.
- Reopen oleh pelapor maksimal **1 kali**.
- Tiket Selesai dapat auto-close menjadi Ditutup oleh `sla:scan` bila pelapor tidak merespons 7 hari.

## Alur Tiket Anonim

1. Mahasiswa memilih mode anonim saat membuat pengaduan.
2. Sistem membuat nomor tiket dan kode akses.
3. Kode akses ditampilkan **sekali**; server hanya menyimpan hash-nya.
4. Pelapor anonim mengecek tiket di `/pengaduan/cek` dengan nomor tiket + kode akses.
5. Pelapor anonim dapat membalas permintaan info, mengunduh lampiran terkait, dan memberi penilaian saat tiket selesai.

## Lampiran

- Input: `lampiran[]`, multiple.
- Tipe yang diizinkan: **PDF, JPG, PNG, MP4**.
- Batas: maksimal **3 file**, **5 MB** per file.
- Penyimpanan: terenkripsi di `writable/uploads/pengaduan/*.enc`.
- Download: melalui route terotorisasi; server memvalidasi akses, path, decrypt, lalu mengirim sebagai attachment.
- Anonim: download lampiran memakai nomor tiket + kode akses.

## SLA dan Notifikasi

- Setiap kategori memiliki SLA respons dan SLA penyelesaian.
- `php spark sla:scan` menjalankan pemindaian:
  - pengingat saat ambang SLA tercapai;
  - eskalasi saat SLA terlewati;
  - auto-close tiket Selesai yang tidak direspons 7 hari.
- Status **Menunggu Pelapor** mem-pause SLA.
- Notifikasi in-app tersedia di `/notifikasi`.
- Topbar menampilkan badge jumlah unread dan popup 3 notifikasi terbaru.
- Tersedia aksi **Tandai semua dibaca**.

## Keamanan

- **CSRF** aktif untuk form state-changing.
- **RBAC** per route dan pemeriksaan akses di controller/model.
- **Enkripsi**: uraian dan lampiran dienkripsi at rest; ciphertext disimpan ASCII-safe untuk SQLite `TEXT`.
- **Anonimitas**: tiket anonim tidak mengekspos identitas pelapor ke petugas; kode akses disimpan sebagai hash.
- **Audit log**: aksi penting dicatat.
- **Login hardening**: pembatasan percobaan login.
- **Validasi upload**: tipe, ukuran, jumlah file, path traversal guard saat download.
- **Timezone aplikasi**: `Asia/Jakarta`.

Jangan commit `.env`, database lokal, lampiran runtime, atau kredensial produksi.

## Teknologi

- **Backend**: PHP 8.2+ (CI berjalan di PHP 8.3), CodeIgniter 4.
- **Database**: SQLite untuk dev/CI; MySQL/PostgreSQL untuk produksi.
- **Frontend**: PHP Views, CSS custom (`public/assets/css/neon.css`), JS ringan (`public/assets/js/ui.js`).
- **Testing**: PHPUnit.
- **CI/CD**: GitHub Actions (`.github/workflows/ci.yml`, `cd.yml`).

## Struktur Proyek

```text
app/
  Config/           Konfigurasi CI4, Routes, Filters, Security
  Controllers/      Auth, Pengaduan, Workflow, Dashboard, Admin, Notification
  Database/
    Migrations/     Skema DB
    Seeds/          DemoUserSeeder
  Models/           Pengaduan, Lampiran, Notifikasi, User, Role, Unit, dll.
  Services/         SLA, dsb.
  Views/            Layout, halaman, partial
public/
  assets/css/       Design system neon
  assets/js/        Interaksi ringan
  assets/img/       SVG aset
docs/               PRD, DevOps, risk, bug report, demo users, UI design
tests/              Feature/unit tests
writable/           Logs, cache, session, SQLite, uploads terenkripsi
```

## Menjalankan Secara Lokal

### Prasyarat

- PHP 8.2+ (disarankan 8.3)
- Composer
- Ekstensi PHP: `intl`, `mbstring`, `sqlite3`, `pdo_sqlite`, `json`, `curl`, `openssl` (tambahkan `mysqli/pdo_mysql` bila pakai MySQL)

### Instalasi

```bash
composer install
cp .env.example .env          # PowerShell: Copy-Item .env.example .env
php spark key:generate
php spark migrate --all
php spark db:seed DemoUserSeeder
php spark serve
```

Buka `http://localhost:8080`.

### Setup Cepat Windows/PowerShell

```powershell
composer install
Copy-Item .env.example .env
php spark key:generate
php spark migrate --all
php spark db:seed DemoUserSeeder
php spark serve
```

## Konfigurasi Environment

Salin `.env.example` menjadi `.env`, lalu sesuaikan. Jangan commit `.env`.

Contoh penting:

```env
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
app.appTimezone = 'Asia/Jakarta'   # default juga diset di App.php

# SQLite dev
database.default.DBDriver = SQLite3
database.default.database = db.sqlite

# Encryption (wajib)
# jalankan: php spark key:generate
# encryption.key =

# Email/SMTP notifikasi (opsional, isi jika ingin kirim email)
# email.protocol = smtp
# email.SMTPHost =
# email.SMTPUser =
# email.SMTPPass =
# email.SMTPPort = 587
# email.fromEmail =
# email.fromName = 'Sistem Pengaduan Mahasiswa'
```

Catatan:

- Produksi: gunakan MySQL/PostgreSQL, `CI_ENVIRONMENT=production`, HTTPS, kredensial via secret/env.
- Setelah mengubah key enkripsi, ciphertext lama yang dibuat dengan key/config berbeda bisa tidak terbaca.

## Perintah Penting

```bash
# Jalankan server dev
php spark serve

# Migrasi database
php spark migrate --all

# Seed akun demo
php spark db:seed DemoUserSeeder

# Scan SLA/pengingat/eskalasi/auto-close
php spark sla:scan

# Test
composer test

# Daftar route
php spark routes
```

## Testing dan CI

Jalankan lokal:

```bash
composer test
php spark migrate --all
php spark sla:scan
```

Status test terakhir yang tercatat: **25 tests, 81 assertions, OK**.

CI GitHub Actions (`.github/workflows/ci.yml`):

- trigger: push ke `main`, `feat/**`, `fix/**`, `release/**`, PR ke `main`, manual dispatch.
- PHP 8.3, ekstensi SQLite/MySQL/intl/mbstring.
- setup `.env` SQLite, `composer install`, `php spark key:generate`, `php spark migrate --all`, `composer test`.

## Akun Demo

Semua akun memakai kata sandi default **`demo12345`** kecuali `DEMO_PASSWORD` di-set saat seeding. **Hanya untuk lokal/staging, jangan dipakai di produksi.**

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

## Dokumen Pendukung

- [`docs/PRD Sistem Pengaduan Mahasiswa.md`](docs/PRD%20Sistem%20Pengaduan%20Mahasiswa.md) — kebutuhan produk dan aturan bisnis.
- [`docs/devops.md`](docs/devops.md) — catatan CI/CD dan operasional.
- [`docs/risk-management.md`](docs/risk-management.md) — risiko dan mitigasi.
- [`docs/bug-report.md`](docs/bug-report.md) — bug yang ditemukan/perbaikan.
- [`docs/demo-users.md`](docs/demo-users.md) — akun demo.
- [`docs/ui-design.md`](docs/ui-design.md) — arah desain UI.

## Catatan Pengembangan

- Ikuti pola CI4 yang sudah ada: Controllers, Models, Views, Filters, Services.
- Jangan ubah perilaku enkripsi tanpa rencana migrasi data.
- Tiket terminal tidak boleh dapat aksi penanganan baru dari UI maupun backend.
- Kasus sensitif hanya untuk Satgas; jangan bocorkan identitas anonim.
- Untuk lampiran, selalu cek otorisasi sebelum decrypt/serve file.
- Jalankan `composer test` sebelum push.
