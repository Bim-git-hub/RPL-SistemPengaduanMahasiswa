# Laporan Analisis dan Perbaikan Bug

Status: **kerangka commit 1**. Diisi selama pengujian; finalisasi commit 5.
Proses: reproduksi → analisis akar penyebab → fix minimal → test runnable → verifikasi CI lokal (`composer test`, `php spark migrate`) → catat di sini. **Tidak** melaporkan bug yang tidak benar-benar direproduksi. Pada commit 1 belum ada kode fitur / test fitur, jadi **tidak ada bug tercatat**.

## Daftar Bug

| ID | Severity | Komponen | Reproduksi | Analisis akar penyebab | Perbaikan (fix) | Verifikasi | Commit |
| --- | --- | --- | --- | --- | --- | --- | --- |
| — | — | — | (kosong pada commit 1) | — | — | baseline CI4 test hijau | `chore: scaffold...` |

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

- Bug scaffolding CI4 (bukan fitur PRD) tetap dicatat.
- Bug PRD-related (privasi anonim, SLA, status, Satgas) tandai kategori + hubungkan `docs/risk-management.md`.
- "Test hijau" hanya sah bila test benar-benar menguji work (bukan self-compare); lihat kebijakan.
