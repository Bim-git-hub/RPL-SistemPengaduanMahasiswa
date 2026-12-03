# Dokumen Manajemen Resiko

Produk: Sistem Pengaduan Mahasiswa (CodeIgniter 4).
Sumber: PRD `docs/PRD Sistem Pengaduan Mahasiswa.md` §5, §7 + inferensi engineering.
Status: final commit 6; diperbarui tiap rilis.
Catatan: pemilik layanan/produk di kampus masih **Pertanyaan Terbuka PRD §7**. Field *Owner* diisi sementara; finalisasi bersama pemangku kepentingan.

## Skala

- Kemungkinan / Dampak: **Rendah / Sedang / Tinggi**.
- Skor: R=1, S=2, T=3. Skor = Kemungkinan × Dampak. Prioritas tinggi bila skor ≥ 6 atau dampak Tinggi pada kategori sensitif/privasi.
- Status: **Terbuka / Dimitigasi / Ditutup / Diterima**.

## Register Resiko

| ID | Resiko | Kategori | Dampak | Kemungkinan | Skor | Mitigasi | Owner | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| R-01 | Kebocoran identitas pelapor (anonim tidak benar-benar anonim) | Privasi | Tinggi | Sedang | 6 | Pemisahan data anonim; identitas asli tidak di tabel terlihat petugas; `access_code_hash`; akses identitas hanya prosedur khusus + audit; RBAC ketat; uji penetrasi | Admin/Keamanan kampus | Terbuka |
| R-02 | Penyalahgunaan kategori sensitif (kekerasan/pelecehan) untuk melihat data korban | Privasi/Etika | Tinggi | Sedang | 6 | Jalur Satgas terpisah (F-15); akses terbatas; tidak tampil dashboard unit; semua akses dicatat; kebijakan rujukan (bukan proses disipliner di sistem) | Petugas Satgas + Admin | Terbuka |
| R-03 | Kebocoran data tiket/uraian/lampiran | Keamanan | Tinggi | Sedang | 6 | HTTPS/TLS; enkripsi at rest uraian + lampiran; ciphertext disimpan base64 (`rawData=false`) agar kolom TEXT tidak memotong byte NUL (BUG-002); RBAC; audit log tidak dapat diubah; pembatasan percobaan login; OWASP Top 10; uji penetrasi | Keamanan kampus | Terbuka |
| R-04 | Petugas tidak merespons → kepercayaan mahasiswa runtuh | Layanan | Tinggi | Sedang | 6 | SLA jelas; pengingat 75%; eskalasi otomatis ke kepala unit + Admin; laporan kepatuhan SLA; metrik respons 2 hari kerja | Kepala unit + Admin | Terbuka |
| R-05 | Pengaduan tanpa unit penanggung jawab > 1 hari kerja | Layanan | Tinggi | Sedang | 6 | Admin verifikasi 1 hari kerja; eskalasi; dashboard; metrik target 0 | Admin | Terbuka |
| R-06 | Laporan palsu / spam / penyalahgunaan | Layanan | Sedang | Sedang | 4 | Verifikasi Admin; pembatasan jumlah pengajuan per hari; kebijakan penggunaan; alasan penolakan wajib | Admin | Terbuka |
| R-07 | Pelapor takut tetap terlacak | Privasi | Sedang | Sedang | 4 | Penjelasan privasi di formulir; jalur anonim sejati; hanya nomor tiket + kode akses | Produk | Terbuka |
| R-08 | Integrasi SSO tertunda | Teknis | Sedang | Tinggi | 6 | Fallback login email kampus + OTP; SSO-ready auth abstraction; koordinasi tim SSO; (PRD §7) | Admin/SSO kampus | Terbuka |
| R-09 | Ketentuan hukum salah paham (UU PDP 27/2022, Permendikbudristek 30/2021) | Kepatuhan | Tinggi | Sedang | 6 | Verifikasi bagian hukum kampus; kebijakan retensi + anonimisasi; klasifikasi sensitivitas; (PRD §5) | Hukum kampus | Terbuka |
| R-10 | SLA final tidak jelas | Layanan | Sedang | Tinggi | 6 | Fase 0 finalisasi kategori+SLA+unit; nilai PRD §3 usulan sampai disetujui; konfigurasi SLA di admin | Admin/pimpinan | Terbuka |
| R-11 | Target hosting/deploy tidak diputuskan | Teknis | Sedang | Tinggi | 6 | Skeleton CD; keputusan hosting/anggaran/tanggal (PRD §7); environment + secrets dokumentasi | Owner produk | Terbuka |
| R-12 | Ketersediaan < 99% | Teknis | Tinggi | Rendah | 3 | Cadangan harian; retensi 30 hari; rollback; runbook; monitoring; uji restore | DevOps | Terbuka |
| R-13 | Adopsi rendah; kanal lama tetap dipakai | Layanan | Sedang | Sedang | 4 | Sosialisasi; kanal lama diarahkan ke sistem; QR code; metrik kanal ≥85% | Komunikasi kampus | Terbuka |
| R-14 | Aksesibilitas/perangkat kurang (WCAG 2.1 AA, responsif) | Produk | Sedang | Sedang | 4 | WCAG 2.1 AA dasar; responsif; bahasa Indonesia; uji manual + otomatis | Produk | Terbuka |
| R-15 | Performa (≤3s halaman utama; 500 pengguna bersamaan) | Teknis | Sedang | Sedang | 4 | Halaman utama ≤3 detik; cache; paginasi; uji beban; DB indexing | DevOps | Terbuka |
| R-16 | Retensi data tidak dipatuhi | Kepatuhan | Tinggi | Rendah | 3 | Kebijakan arsip kampus (usulan 5 tahun) lalu anonimisasi; `php spark` job retensi nanti | Hukum/Admin | Terbuka |
| R-17 | Tidak ada pemilik produk/layanan | Proses | Sedang | Tinggi | 6 | Tetapkan pemilik produk + penanggung jawab layanan (PRD §7) | Pimpinan | Terbuka |

## Status Mitigasi Teknis (commit 5–6)

- R-01/R-07: pengaduan anonim menyimpan `user_id = NULL` + `access_code_hash` SHA-256; kode akses plaintext hanya ditampilkan sekali. Diverifikasi `PengaduanTest`.
- R-02: jalur Satgas terpisah dari dashboard unit; aksi Satgas memakai filter `role:satgas`. Diverifikasi route + `WorkflowTest`.
- R-03: `uraian` dan lampiran terenkripsi at rest. Format ciphertext base64 mencegah truncation SQLite (BUG-002, lihat `docs/bug-report.md`).
- R-04/R-05/R-10: SLA + eskalasi + auto-close 7 hari berjalan via `php spark sla:scan`; pengingat/eskalasi diverifikasi `WorkflowTest` dan `Commit5Test`.
- R-11: CI/CD skeleton + docs tersedia; target hosting tetap keputusan pemangku kepentingan (PRD §7).
- R-14: UI commit 6 memakai token warna berkontras, `:focus-visible`, `prefers-reduced-motion`, navigasi responsif, dan tabel yang bisa di-scroll; uji axe WCAG 2.1 A/AA 0 violation pada halaman utama.

## Catatan Privasi (PRD §5, F-03, §6)

- Pengaduan anonim menyimpan hanya **hash kode akses**, bukan identitas pelapor, di sisi terlihat petugas.
- Akses ke identitas asli (bila diperlukan prosedur khusus) tercatat di audit log.
- Semua akses tiket sensitif dicatat; audit log tidak dapat diubah.

## Review

- Review register setiap rilis + setelah insiden. Perbarui skor, mitigasi, owner, status.
- Hubungkan mitigasi teknis ke commit + test. Rujuk `docs/bug-report.md` untuk bug + perbaikan.
