# Dokumentasi Penerapan DevOps

Produk: Sistem Pengaduan Mahasiswa. Framework: **CodeIgniter 4** (PHP ^8.2, di sini PHP 8.3).
Status: **final commit 6** (total 6 commit di `main`). Seluruh fitur PRD yang disepakati sudah diimplementasikan; commit 6 menambahkan lapisan UI Neon Brutalism tanpa mengubah kontrak data. Target deploy produksi tetap menunggu keputusan PRD §7.

## 1. Repositori & Branching

- `main` selalu bisa di-deploy + hijau. Komit fitur lewat branch, **fast-forward merge** (`git merge --ff-only`) → tidak menambah commit merge. Total commit dikontrol; commit 1–5 adalah fitur inti, commit 6 adalah lapisan UI.
- Branch sementara: `feat/<n>-<slug>`, `fix/<slug>`, `release/x.y`, `hotfix/<slug>`. Branch ref disimpan; karena ff-only tidak menambah commit di `main`.
- Tag rilis `vX.Y.Z`. CD berjalan pada `main` + tag `v*`.
- Conventional Commits ringan: `chore:`, `feat:`, `fix:`, `docs:`, `test:`, `refactor:`. Bahasa Indonesia / Inggris.
- `.env`, secret, `vendor/`, `writable/*` (kecuali `.gitkeep`/`index.html`) **tidak** di-commit. `.env.example` + `env` (CI4 template) di-commit tanpa nilai rahasia.

Pemetaan 6 commit (semua sudah di `main`, branch fitur disimpan):
1. `chore: scaffold CI4 + CI/CD + docs kerangka`
2. `feat: autentikasi + RBAC + audit log`
3. `feat: pengaduan + lampiran + anonim`
4. `feat: workflow tiket + SLA + notifikasi + satgas`
5. `feat: penilaian + dashboard + ekspor + admin + laporan bug`
6. `feat: UI Neon Brutalism + aset vektor`

## 2. Lingkungan

| Env | Tujuan | CI_ENVIRONMENT | DB | Catatan |
| --- | --- | --- | --- | --- |
| local | pengembangan | development | SQLite3 `writable/db.sqlite` | `cp .env.example .env`; `php spark migrate`; `php spark serve` |
| CI | tes | testing + development untuk migrate | SQLite3 memory/file | GitHub Actions; `database.tests` `:memory:` |
| staging | UAT | production-like | MySQL/PostgreSQL/SQLite persisten | data palsu; backup; SSO uji |
| production | kampus | production | MySQL/PostgreSQL | HTTPS wajib; backup; secrets; `forceGlobalSecureRequests=true`; `DBDebug=false` |

Target hosting/provider **belum diputuskan (PRD §7)**. CD skeleton menunggu `environment` + secrets.

## 3. Continuous Integration — `.github/workflows/ci.yml`

Jalan pada push `main`/`feat/**`/`fix/**`/`release/**`, PR ke `main`, `workflow_dispatch`.
Steps: checkout → setup PHP 8.3 + ekstensi → siapkan `.env` SQLite → `composer install` → (opsional) `php-cs-fixer` non-blokir → `php spark migrate --all` → `composer test`.
Tambahan fitur berikutnya: PHPStan, `composer test` coverage, scan dependency, build.
**Tidak** menjalankan CD di PR.

Verifikasi lokal (setara CI):
```
composer install
cp env .env            # atau .env.example; isi sqlite
php spark migrate --all
composer test
php spark serve
```

## 4. Continuous Delivery — `.github/workflows/cd.yml`

Skeleton commit 1. Berjalan `workflow_run` setelah CI sukses di `main`, tag `v*`, atau manual. Hanya `main`/tag rilis.
Job `deploy` **di-komentar** sampai target + secrets diisi. Rencana: build `--no-dev`, backup DB, `php spark migrate --all`, restart PHP-FPM, health-check, rollback. **Jangan** auto-migrate data sensitif tanpa backup + review; PRD membutuhkan privasi + audit.

Secrets (GitHub Environment `production`, **tidak** di repo):
`DB_DRIVER, DB_HOST, DB_NAME, DB_USER, DB_PASS, ENCRYPTION_KEY, SESSION_*, SSO_*, SMTP_*, DEPLOY_*`, `app.baseURL`, `encryption.key`. SSO + email kampus (PRD §5 Integrasi).
`php spark key:generate` lokal; jangan commit kunci.

## 5. Database & Migrasi

- CI4 migrations di `app/Database/Migrations`, seeds di `app/Database/Seeds`. `php spark migrate`, `php spark migrate:rollback`, `php spark migrate:status`, `php spark db:seed`.
- SQLite untuk scaffold/dev/CI; **MySQL/PostgreSQL untuk produksi**. Enkripsi at-rest uraian + lampiran = kebutuhan PRD §5. Ciphertext disimpan sebagai base64 (`Config\Encryption::$rawData = false`) agar aman pada kolom `TEXT`; format binary mentah pernah memotong data pada byte NUL (BUG-002 di `docs/bug-report.md`).
- Backup harian + retensi 30 hari; arsip tiket sesuai kebijakan kampus (usulan 5 tahun) lalu anonimisasi (PRD §5).
- Audit log tidak dapat diubah (PRD §5).

## 6. Penyimpanan Lampiran

PRD §5 "penyimpanan objek". Scaffold belum ada upload. Commit 3: lokal `writable/uploads` sementara; produksi objek storage; maks 5 file ×10 MB; PDF/JPG/PNG/MP4; enkripsi at rest; `writable/uploads` di-gitignore.

## 7. Keamanan (PRD §5)

HTTPS/TLS; `forceGlobalSecureRequests`; CSRF CI4; RBAC; pembatasan percobaan login; OWASP Top 10; audit log; tidak menyimpan secret di repo/log; klasifikasi data sensitif + jalur Satgas; UU PDP 27/2022 + Permendikbudristek 30/2021 (verifikasi hukum kampus). Risiko: `docs/risk-management.md`.

## 8. Observabilitas

CI4 logging `writable/logs`; `php spark logs`; error handler; jangan log identitas anonim/secret; notifikasi in-app + email SMTP; metrik PRD §2 (respons 2 hari kerja, SLA, kepuasan, kanal, tanpa unit); health endpoint nanti. Uptime ≥99%; cadangan harian.

## 9. Notifikasi & Cron

PRD §6. SMTP. SLA scan: `php spark sla:scan` via cron/scheduler (pengingat 75%, eskalasi); notifikasi ≤5 menit (commit 4). Hari kerja kampus.

## 10. Rollback

- App: `git revert` + redeploy tag sebelumnya; atau redeploy artifact.
- DB: `php spark migrate:rollback` + restore backup (data sensitif: review; jangan hapus audit log).
- CD rollback manual `workflow_dispatch`. Incident: stop, restore backup, audit.

## 11. Runbook singkat

- Setup lokal: `composer install`, `cp .env.example .env`, `php spark migrate`, `php spark serve`, `composer test`.
- CI gagal: lihat log; reproduksi lokal `composer test` + `php spark migrate --all`.
- Tanpa DB: pastikan SQLite3 + `writable/db.sqlite` + tulis writable.
- `php spark key:generate`.
- Reset cache `php spark cache:clear`; `php spark optimize`/`php spark optimize:clear`.
- Repo GitHub: `https://github.com/Bim-git-hub/RPL-SistemPengaduanMahasiswa` (push via HTTPS; `gh` tidak tersedia di environment ini). Branch protection + required CI + secrets diisi manual di GitHub. (Tidak menyimpan token.)

## 12. Verifikasi Rilis commit 6 (lokal, setara CI)

Perintah dan hasil nyata:

```
php spark migrate --all     # Migrations complete.
composer test               # OK (25 tests, 81 assertions)
php spark sla:scan          # SLA scan selesai; 0 event diproses.
git diff --check            # bersih
```

Verifikasi UI commit 6: `php spark serve`, login tiap peran demo, cek landing/login/beranda/tiket/dashboard/admin pada viewport desktop 1264×900 dan mobile 390×844. `agent-browser a11y` (WCAG 2.1 A/AA) melaporkan 0 violation pada landing, login, beranda, dashboard, dan kategori. Halaman publik & beranda merespons 200 tanpa `Fatal error`/`Warning`.

Bug produksi yang ditemukan saat verifikasi + perbaikannya didokumentasikan di `docs/bug-report.md` (BUG-001 route `{id}`, BUG-002 truncation ciphertext). Status CI GitHub **belum** diverifikasi dari environment ini; jalankan workflow setelah push dan cek tab Actions.
