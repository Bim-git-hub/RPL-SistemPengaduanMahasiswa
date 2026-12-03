# Akun Demo

Untuk commit 3 + seed `DemoUserSeeder`. **Lokal/staging saja. Jangan pakai di produksi.**

Jalankan:
```
php spark migrate --all
php spark db:seed DemoUserSeeder
# opsional: set DEMO_PASSWORD=... di environment sebelum seed
```

Kata sandi semua akun: `demo12345`, kecuali `DEMO_PASSWORD` diset. `password_hash` disimpan; plaintext tidak disimpan. `DemoUserSeeder` membuat/memperbarui akun `status_active=1`.

| Peran (`roles.slug`) | Email | NIM/NIP | Unit | Prodi |
| --- | --- | --- | --- | --- |
| `mahasiswa` | `demo.mahasiswa@kampus.ac.id` | `DEMO-MAHASISWA` | - | Sistem Informasi |
| `petugas` | `demo.petugas@kampus.ac.id` | `DEMO-PETUGAS` | Akademik | - |
| `petugas` | `demo.petugas.prodi@kampus.ac.id` | `DEMO-PETUGAS-PRODI` | Prodi | - |
| `petugas` | `demo.petugas.keuangan@kampus.ac.id` | `DEMO-PETUGAS-KEUANGAN` | Keuangan | - |
| `petugas` | `demo.petugas.sarpras@kampus.ac.id` | `DEMO-PETUGAS-SARPRAS` | Sarana dan Prasarana | - |
| `petugas` | `demo.petugas.kemahasiswaan@kampus.ac.id` | `DEMO-PETUGAS-KEMAHASISWAAN` | Kemahasiswaan | - |
| `admin` | `demo.admin@kampus.ac.id` | `DEMO-ADMIN` | Admin | - |
| `pimpinan` | `demo.pimpinan@kampus.ac.id` | `DEMO-PIMPINAN` | - | - |
| `satgas` | `demo.satgas@kampus.ac.id` | `DEMO-SATGAS` | Satgas | - |

RBAC ringkas: `/home` `auth`; `/pengaduan/buat` + `/pengaduan` `role:mahasiswa`; `/admin` `role:admin`; `/pimpinan` `role:pimpinan`; `/satgas` `role:satgas`. Petugas commit 4 tiket unit. `Pengaduan::attemptCreate` commit 3 hanya `role:mahasiswa`. `/pengaduan/cek` anonim no `auth`, butuh nomor tiket + kode akses.
