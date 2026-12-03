<div align="center">

<img src="docs/assets/banner.svg" alt="SIRENA — Sistem Pengaduan Mahasiswa" width="100%" />

<br />

**Satu pintu resmi untuk semua pengaduan mahasiswa — aman, anonim bila perlu, dan bisa diaudit.**

<br />

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)](https://codeigniter.com/)
[![Database](https://img.shields.io/badge/SQLite%20%7C%20MySQL%20%7C%20PostgreSQL-003B57?style=for-the-badge&logo=sqlite&logoColor=white)](#-teknologi)
[![UI](https://img.shields.io/badge/UI-Neon%20Brutalism-c8ff3d?style=for-the-badge&labelColor=07070b)](docs/ui-design.md)

[![CI](https://github.com/Bim-git-hub/RPL-SistemPengaduanMahasiswa/actions/workflows/ci.yml/badge.svg)](https://github.com/Bim-git-hub/RPL-SistemPengaduanMahasiswa/actions/workflows/ci.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

[✨ Fitur](#-fitur-utama) · [🔄 Alur](#-alur-pengaduan) · [🚀 Mulai Cepat](#-mulai-cepat) · [🔑 Akun Demo](#-akun-demo) · [📚 Dokumen](#-dokumen-pendukung)

</div>

---

## 💡 Kenapa SIRENA?

Pengaduan kampus sering tercecer di WhatsApp, email, dan kotak saran. Pelapor tidak tahu nasib laporannya, unit terkait tidak punya tenggat, dan korban kasus sensitif takut identitasnya bocor. SIRENA menyatukan semuanya dalam satu sistem.

| 🕶️ Aman untuk pelapor | ⏱️ Jelas tenggatnya | 🔍 Bisa dipertanggungjawabkan |
| :--- | :--- | :--- |
| Mode anonim dengan kode akses sekali tampil. Identitas pelapor tidak pernah terlihat petugas. | Setiap kategori punya SLA. Pengingat otomatis di 75% dan eskalasi saat terlewat. | Semua aksi penting masuk audit log. Pimpinan memantau lewat dashboard agregat. |

---

## ✨ Fitur Utama

| | Fitur | Yang didapat |
| :-: | :--- | :--- |
| 🔐 | **Autentikasi dan RBAC** | Login email kampus, lima peran, pembatasan percobaan login, audit log. |
| 🎫 | **Tiket pengaduan** | Kategori, judul, uraian, prioritas dan SLA dari kategori, lampiran, nomor tiket unik. |
| 🕶️ | **Mode anonim** | Nomor tiket + kode akses sekali tampil. Identitas tidak ditampilkan ke petugas. |
| 🔄 | **Workflow penanganan** | Verifikasi admin, pengalihan unit, tanggapan publik/internal, minta info, selesai, tolak, buka kembali. |
| 🚨 | **Kasus sensitif** | Kategori sensitif masuk jalur Satgas. Petugas unit biasa tidak melihat dan tidak menanganinya. |
| 📎 | **Lampiran aman** | Upload tervalidasi, disimpan terenkripsi, diunduh lewat route terotorisasi. |
| ⏱️ | **SLA otomatis** | Tenggat respons dan penyelesaian, pengingat 75%, eskalasi, jeda saat menunggu pelapor, auto-close 7 hari. |
| 🔔 | **Notifikasi in-app** | Daftar notifikasi, badge belum dibaca di topbar, popup 3 terbaru, tandai semua dibaca. |
| ⭐ | **Penilaian layanan** | Pelapor menilai tiket selesai. Tidak puas bisa membuka kembali, maksimal 1 kali. |
| 📊 | **Dashboard pimpinan** | Metrik agregat dan ekspor CSV, tanpa identitas pelapor anonim. |
| 🛠️ | **Panel admin** | Kelola kategori + SLA, unit, dan pengguna. |
| 🎨 | **UI Neon Brutalism** | Responsif, token CSS, Space Grotesk + JetBrains Mono, SVG buatan sendiri, animasi ringan yang menghormati `prefers-reduced-motion`. |

---

## 👥 Peran dan Akses

```mermaid
flowchart LR
    M["🎓 Mahasiswa<br/>atau pelapor anonim"] -->|buat pengaduan| T["🎫 Tiket baru"]
    T --> AD["🛡️ Admin<br/>verifikasi · tolak · alihkan"]
    AD --> K{"Kategori<br/>sensitif?"}
    K -- Tidak --> PT["🧑‍🔧 Petugas Unit"]
    K -- Ya --> SG["🚨 Satgas"]
    PT --> SL["✅ Selesai"]
    SG --> SL
    SL -->|puas atau 7 hari| TT["🔒 Ditutup"]
    SL -->|tidak puas, maks 1x| RB["♻️ Dibuka Kembali"]
    PM["📊 Pimpinan"] -. dashboard agregat .-> T
```

| Peran | Akses utama |
| :--- | :--- |
| 🎓 **Mahasiswa** | Buat pengaduan, lihat tiket sendiri, balas permintaan info, beri penilaian/reopen, notifikasi. |
| 🧑‍🔧 **Petugas Unit** | Inbox dan detail tiket unit non-sensitif, tanggapan publik/internal, minta info, tandai selesai. |
| 🛡️ **Admin** | Verifikasi, tolak, alihkan unit, kelola kategori/SLA, unit, pengguna, laporan operasional. |
| 🚨 **Satgas** | Menangani tiket kategori sensitif lewat jalur Satgas. |
| 📊 **Pimpinan** | Dashboard agregat, ekspor CSV, pantau kinerja tanpa identitas pelapor anonim. |
| 🕶️ **Anonim** (tanpa login) | Cek tiket di `/pengaduan/cek` dengan nomor tiket + kode akses, lalu balas info atau beri penilaian bila status sesuai. |

<details>
<summary><b>🧭 Ringkasan route</b></summary>

<br />

| Route | Akses |
| :--- | :--- |
| `/login` | Publik |
| `/home` | Semua role login |
| `/pengaduan/buat`, `/pengaduan/saya` | Mahasiswa |
| `/pengaduan/cek` | Publik/anonim dengan nomor tiket + kode akses |
| `/petugas/pengaduan` | Petugas |
| `/satgas/pengaduan` | Satgas |
| `/admin/*` | Admin |
| `/pimpinan` | Pimpinan |
| `/notifikasi` | Semua role login |

</details>

---

## 🔄 Alur Pengaduan

### Status tiket

```mermaid
stateDiagram-v2
    direction LR
    state "Menunggu Pelapor" as MP
    state "Dibuka Kembali" as DK

    [*] --> Baru
    Baru --> Diverifikasi: Admin verifikasi
    Baru --> Ditolak: Admin tolak
    Diverifikasi --> Diproses: Petugas/Satgas mulai
    Diproses --> MP: minta info (SLA jeda)
    MP --> Diproses: pelapor membalas
    Diproses --> Selesai: tanggapan akhir
    Selesai --> Ditutup: pelapor puas / auto-close 7 hari
    Selesai --> DK: tidak puas (maks 1x)
    DK --> Diproses: ditangani kembali
    Ditutup --> [*]
    Ditolak --> [*]
```

| Status | Arti | Aksi utama |
| :--- | :--- | :--- |
| 🆕 **Baru** | Tiket masuk, belum diverifikasi. | Admin verifikasi/tolak/alihkan. |
| ✅ **Diverifikasi** | Diterima dan punya unit penanggung jawab. | Petugas/Satgas mulai proses. |
| ⚙️ **Diproses** | Sedang ditangani. | Tanggapan, minta info, selesai. |
| ⏸️ **Menunggu Pelapor** | Butuh info tambahan; SLA dijeda. | Pelapor membalas, status kembali Diproses. |
| 🏁 **Selesai** | Tanggapan akhir diberikan. | Puas jadi Ditutup, tidak puas jadi Dibuka Kembali (maks 1). |
| 🔒 **Ditutup** | Ditutup oleh pelapor atau sistem. | Terminal. |
| ⛔ **Ditolak** | Tidak dapat diproses, disertai alasan. | Terminal. |
| ♻️ **Dibuka Kembali** | Pelapor tidak puas, tiket dibuka lagi. | Ditangani kembali sesuai alur. |

> [!IMPORTANT]
> Tiket **Selesai / Ditutup / Ditolak** adalah terminal untuk aksi penanganan admin, petugas, dan Satgas. Reopen oleh pelapor maksimal **1 kali**. Tiket Selesai yang tidak direspons 7 hari ditutup otomatis oleh `sla:scan`.

### Tiket anonim

```mermaid
sequenceDiagram
    autonumber
    actor M as 🎓 Pelapor
    participant S as SIRENA
    actor P as 🧑‍🔧 Petugas

    M->>S: Buat pengaduan (mode anonim)
    S-->>M: Nomor tiket + kode akses (tampil sekali)
    Note over S: Server hanya menyimpan hash kode akses
    P->>S: Tangani tiket
    S-->>P: Isi pengaduan, identitas pelapor tersembunyi
    M->>S: /pengaduan/cek (nomor tiket + kode akses)
    S-->>M: Status, tanggapan, lampiran
    M->>S: Balas permintaan info / beri penilaian
```

> [!WARNING]
> Kode akses hanya tampil **sekali**. Pelapor yang kehilangannya tidak bisa memulihkannya, karena server tidak menyimpan kode aslinya.

---

## 📎 Lampiran

| Aturan | Nilai |
| :--- | :--- |
| Input | `lampiran[]`, multiple |
| Tipe diizinkan | `PDF` · `JPG` · `PNG` · `MP4` |
| Batas | maksimal **3 file**, **5 MB** per file |
| Penyimpanan | terenkripsi di `writable/uploads/pengaduan/*.enc` |
| Unduh | lewat route terotorisasi: validasi akses dan path, decrypt, kirim sebagai attachment |
| Anonim | unduh memakai nomor tiket + kode akses |

---

## ⏱️ SLA dan Notifikasi

```mermaid
flowchart LR
    A["🎫 Tiket masuk"] --> B["⏳ SLA berjalan"]
    B -->|75% terpakai| C["🔔 Pengingat"]
    B -->|lewat batas| D["🚨 Eskalasi"]
    B -->|Menunggu Pelapor| E["⏸️ SLA dijeda"]
    E -->|pelapor membalas| B
    B -->|Selesai, 7 hari tanpa respons| F["🔒 Auto-close"]
```

Semua pemindaian dijalankan oleh satu perintah:

```bash
php spark sla:scan
```

Notifikasi in-app tersedia di `/notifikasi`, lengkap dengan badge jumlah belum dibaca, popup 3 notifikasi terbaru, dan aksi **Tandai semua dibaca**.

---

## 🔐 Keamanan

| | Lapisan | Penerapan |
| :-: | :--- | :--- |
| 🛡️ | **CSRF** | Aktif untuk semua form yang mengubah state. |
| 🚦 | **RBAC** | Pemeriksaan per route, plus pengecekan akses di controller dan model. |
| 🔒 | **Enkripsi** | Uraian dan lampiran dienkripsi at rest. Ciphertext dibuat ASCII-safe untuk SQLite `TEXT`. |
| 🕶️ | **Anonimitas** | Identitas pelapor anonim tidak terekspos ke petugas. Kode akses disimpan sebagai hash. |
| 📝 | **Audit log** | Aksi penting dicatat. |
| 🔑 | **Login hardening** | Pembatasan percobaan login. |
| 📤 | **Validasi upload** | Tipe, ukuran, jumlah file, dan guard path traversal saat unduh. |
| 🕐 | **Timezone** | `Asia/Jakarta`. |

> [!CAUTION]
> Jangan commit `.env`, database lokal, lampiran runtime, atau kredensial produksi.

---

## 🧰 Teknologi

| Lapisan | Pilihan |
| :--- | :--- |
| ⚙️ **Backend** | PHP 8.2+ (CI memakai PHP 8.3), CodeIgniter 4 |
| 🗄️ **Database** | SQLite untuk dev/CI, MySQL atau PostgreSQL untuk produksi |
| 🎨 **Frontend** | PHP Views, CSS kustom (`public/assets/css/neon.css`), JS ringan (`public/assets/js/ui.js`) |
| 🧪 **Testing** | PHPUnit |
| 🔁 **CI/CD** | GitHub Actions (`.github/workflows/ci.yml`, `cd.yml`) |

<details>
<summary><b>🗂️ Struktur proyek</b></summary>

```text
app/
├── Config/           Konfigurasi CI4, Routes, Filters, Security
├── Controllers/      Auth, Pengaduan, Workflow, Dashboard, Admin, Notification
├── Commands/         sla:scan
├── Database/
│   ├── Migrations/   Skema DB
│   └── Seeds/        DemoUserSeeder
├── Libraries/        Notifier (notifikasi)
├── Models/           Pengaduan, Lampiran, Notifikasi, User, Role, Unit, dll.
├── Services/         SlaService
└── Views/            Layout, halaman, partial
public/
└── assets/
    ├── css/          Design system neon
    └── js/           Interaksi ringan
docs/                 PRD, DevOps, risk, bug report, akun demo, desain UI
tests/                Feature dan unit tests
writable/             Log, cache, session, SQLite, uploads terenkripsi
```

</details>

---

## 🚀 Mulai Cepat

**Prasyarat:** PHP 8.2+ (disarankan 8.3), Composer, dan ekstensi `intl`, `mbstring`, `sqlite3`, `pdo_sqlite`, `json`, `curl`, `openssl` (tambahkan `mysqli`/`pdo_mysql` bila memakai MySQL).

```bash
git clone https://github.com/Bim-git-hub/RPL-SistemPengaduanMahasiswa.git
cd RPL-SistemPengaduanMahasiswa

composer install
cp .env.example .env
php spark key:generate
php spark migrate --all
php spark db:seed DemoUserSeeder
php spark serve
```

Lalu buka **http://localhost:8080** dan masuk dengan [akun demo](#-akun-demo).

<details>
<summary><b>🪟 Windows / PowerShell</b></summary>

```powershell
composer install
Copy-Item .env.example .env
php spark key:generate
php spark migrate --all
php spark db:seed DemoUserSeeder
php spark serve
```

</details>

### ⚙️ Konfigurasi environment

Salin `.env.example` menjadi `.env`, lalu sesuaikan.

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

> [!NOTE]
> Untuk produksi, pakai MySQL/PostgreSQL, `CI_ENVIRONMENT=production`, HTTPS, dan kredensial lewat secret/env. Bila key enkripsi diganti, ciphertext lama yang dibuat dengan key atau konfigurasi berbeda bisa tidak terbaca.

### ⌨️ Perintah penting

| Perintah | Fungsi |
| :--- | :--- |
| `php spark serve` | Jalankan server dev |
| `php spark migrate --all` | Migrasi database |
| `php spark db:seed DemoUserSeeder` | Seed akun demo |
| `php spark sla:scan` | Scan SLA: pengingat, eskalasi, auto-close |
| `composer test` | Jalankan test |
| `php spark routes` | Daftar route |

---

## 🧪 Testing dan CI

```bash
composer test
php spark migrate --all
php spark sla:scan
```

Status test terakhir yang tercatat: **25 tests, 81 assertions, OK**.

```mermaid
flowchart LR
    P["📥 Push / PR"] --> I["⚙️ Setup .env SQLite<br/>composer install"]
    I --> K["🔑 key:generate"]
    K --> G["🗄️ migrate --all"]
    G --> T["🧪 composer test"]
    T -->|hijau di main| CD["🚀 CD (gate)"]
```

CI GitHub Actions (`.github/workflows/ci.yml`) berjalan pada push ke `main`, `feat/**`, `fix/**`, `release/**`, PR ke `main`, dan manual dispatch, dengan PHP 8.3 serta ekstensi SQLite/MySQL/intl/mbstring.

---

## 🔑 Akun Demo

> [!WARNING]
> Akun ini **hanya untuk lokal/staging**. Jangan dipakai di produksi.

Semua akun memakai kata sandi **`demo12345`**, kecuali `DEMO_PASSWORD` di-set saat seeding.

<details>
<summary><b>👀 Tampilkan daftar akun</b></summary>

<br />

| Peran | Email | NIM/NIP | Unit | Prodi |
| :--- | :--- | :--- | :--- | :--- |
| 🎓 Mahasiswa | `demo.mahasiswa@kampus.ac.id` | `DEMO-MAHASISWA` | - | Sistem Informasi |
| 🧑‍🔧 Petugas | `demo.petugas@kampus.ac.id` | `DEMO-PETUGAS` | Akademik | - |
| 🧑‍🔧 Petugas | `demo.petugas.prodi@kampus.ac.id` | `DEMO-PETUGAS-PRODI` | Prodi | - |
| 🧑‍🔧 Petugas | `demo.petugas.keuangan@kampus.ac.id` | `DEMO-PETUGAS-KEUANGAN` | Keuangan | - |
| 🧑‍🔧 Petugas | `demo.petugas.sarpras@kampus.ac.id` | `DEMO-PETUGAS-SARPRAS` | Sarana dan Prasarana | - |
| 🧑‍🔧 Petugas | `demo.petugas.kemahasiswaan@kampus.ac.id` | `DEMO-PETUGAS-KEMAHASISWAAN` | Kemahasiswaan | - |
| 🛡️ Admin | `demo.admin@kampus.ac.id` | `DEMO-ADMIN` | Admin | - |
| 📊 Pimpinan | `demo.pimpinan@kampus.ac.id` | `DEMO-PIMPINAN` | - | - |
| 🚨 Satgas | `demo.satgas@kampus.ac.id` | `DEMO-SATGAS` | Satgas | - |

</details>

---

## 📚 Dokumen Pendukung

| Dokumen | Isi |
| :--- | :--- |
| 📋 [PRD Sistem Pengaduan Mahasiswa](docs/PRD%20Sistem%20Pengaduan%20Mahasiswa.md) | Kebutuhan produk dan aturan bisnis |
| 🚢 [devops.md](docs/devops.md) | Catatan CI/CD dan operasional |
| ⚠️ [risk-management.md](docs/risk-management.md) | Risiko dan mitigasi |
| 🐞 [bug-report.md](docs/bug-report.md) | Bug yang ditemukan dan perbaikannya |
| 👤 [demo-users.md](docs/demo-users.md) | Akun demo |
| 🎨 [ui-design.md](docs/ui-design.md) | Arah desain UI |

---

## 🤝 Catatan Pengembangan

- [x] Ikuti pola CI4 yang sudah ada: Controllers, Models, Views, Filters, Services.
- [x] Jangan ubah perilaku enkripsi tanpa rencana migrasi data.
- [x] Tiket terminal tidak boleh mendapat aksi penanganan baru, baik dari UI maupun backend.
- [x] Kasus sensitif hanya untuk Satgas, dan jangan bocorkan identitas anonim.
- [x] Untuk lampiran, selalu cek otorisasi sebelum decrypt atau mengirim file.
- [x] Jalankan `composer test` sebelum push.

---

<div align="center">

Berlisensi [MIT](LICENSE)

</div>
