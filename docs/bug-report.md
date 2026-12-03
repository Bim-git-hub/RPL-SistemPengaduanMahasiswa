# Laporan Analisis dan Perbaikan Bug

Status: **final commit 6**. Bug di bawah direproduksi dan diperbaiki pada commit 5; commit 6 hanya lapisan UI dan tidak mengubah data/route. Tidak ada bug fiktif.
Proses: reproduksi → analisis akar penyebab → fix minimal → test runnable → verifikasi lokal (`composer test`, `php spark migrate --all`, `php spark sla:scan`) → catat di sini.

## Ringkasan Verifikasi

- `composer test` (PHPUnit, SQLite `tests`): **25 test, 81 assertion, OK**.
- `php spark migrate --all`: OK.
- `php spark sla:scan`: OK (0 event pada DB demo bersih).
- `git diff --check`: bersih.

## Daftar Bug

| ID | Severity | Komponen | Reproduksi | Analisis akar penyebab | Perbaikan (fix) | Verifikasi | Commit |
| --- | --- | --- | --- | --- | --- | --- | --- |
| BUG-001 | Kritis | `app/Config/Routes.php` (seluruh route dinamis) | `POST /pengaduan/tiket/1/nilai` → `PageNotFoundException: Can't find a route for 'POST: pengaduan/tiket/1/nilai'`; `php spark routes` menampilkan path literal `pengaduan/tiket/{id}/nilai` | CI4 hanya mengenali placeholder `(:num)`, `(:segment)`, `(:any)`, dst. (dan `{locale}` secara khusus). `{id}` bukan placeholder, sehingga terdaftar sebagai segmen literal dan tidak pernah cocok dengan id numerik. Semua route `{id}` (detail tiket, balas, nilai, verifikasi/tolak/pengalihan Admin, aksi Petugas/Satgas, baca notifikasi) mati | Ganti semua `{id}` menjadi `(:num)` dan tambahkan `/$1` pada target controller agar segmen id diteruskan sebagai argumen method (mis. `Pengaduan::rate/$1`) | `php spark routes` menampilkan `(:num)`; `Commit5Test` 6/6 hijau; seluruh suite 25/25 hijau | commit 5 |
| BUG-002 | Kritis | `app/Config/Encryption.php` + kolom `pengaduan.uraian` (TEXT) | Uji 200 putaran `encrypt() → INSERT ke kolom TEXT → SELECT → decrypt()`: **81/200 gagal** dengan `EncryptionException: Decrypting: authentication failed`; panjang tersimpan lebih pendek dari ciphertext | `Config\Encryption::$rawData = true` membuat ciphertext berupa **binary mentah** (HMAC + IV + data). SQLite `TEXT` memotong nilai pada byte NUL pertama. Karena IV/HMAC acak, peluang muncul NUL ≈ 1-(255/256)^118 ≈ 37–40%, sehingga kegagalan tampak intermiten dan menyebabkan kehilangan data uraian | Set `$rawData = false`: ciphertext menjadi hex HMAC + base64 (ASCII, tanpa NUL), tetap terenkripsi dan tetap kompatibel dengan `decrypt()` CI4 | Uji 200 putaran yang sama: **0 kegagalan**; `PengaduanTest::testCreatePengaduanMengenkripsiUraianDanMembuatSla` stabil hijau; suite penuh hijau | commit 5 |
| BUG-003 | Rendah (test harness) | `tests/feature/Commit5Test.php` | `$response->assertSee('Dashboard Pimpinan', false)` → `ErrorException: Attempt to read property "length" on false` di `DOMParser.php:118` | Argumen kedua `assertSee()` adalah `?string $element`, bukan flag ignore-case. `false` ter-coerce menjadi string kosong, sehingga `see($text, '')` menjalankan XPath kosong dan `doXPath()` mengembalikan `false` | Hapus argumen kedua; pencarian teks memakai `assertSee($teks)` / `assertDontSee($teks)` | `testPimpinanDashboardDoesNotExposePrivateData` hijau | commit 5 |
| BUG-004 | Rendah (test harness) | `tests/feature/Commit5Test.php` | `$response->getHeaderLine('Content-Type')` mengembalikan string kosong pada `TestResponse` | `TestResponse` tidak mem-proxy method header secara langsung; header harus dibaca dari objek response asli | Gunakan `$response->response()->getHeaderLine('Content-Type')` | `testPimpinanCanExportCsv` hijau; header `text/csv` terverifikasi | commit 5 |

## Template Bug

```
### BUG-XXX — Judul
- Severity: Kritis/Tinggi/Sedang/Rendah
- Komponen / file:
- Lingkungan (PHP, CI4, OS, DB):
- Reproduksi langkah:
- Perilaku aktual vs harapan:
- Analisis akar penyebab:
- Perbaikan:
- Test yang ditambahkan/diperbarui (runnable):
- Verifikasi (perintah + hasil):
- Commit:
- Resiko tersisa / follow-up:
```

## Catatan

- BUG-001 dan BUG-002 adalah bug produksi (bukan sekadar test): keduanya memengaruhi aplikasi nyata. BUG-001 membuat seluruh aksi berbasis id mengembalikan 404; BUG-002 menyebabkan uraian tiket gagal didekripsi secara acak.
- Data lama yang terenkripsi dengan format `rawData = true` tidak kompatibel dengan format baru. Database demo tidak berisi tiket (`pengaduan = 0`) saat perbaikan, jadi tidak ada migrasi data yang diperlukan. Untuk deployment yang sudah berisi data, sediakan skrip re-enkripsi sebelum mengubah konfigurasi.
- Bug PRD-related (privasi anonim, SLA, status, Satgas) ditandai kategori dan dihubungkan ke `docs/risk-management.md`.
- "Test hijau" hanya sah bila test benar-benar menguji work (bukan self-compare).
