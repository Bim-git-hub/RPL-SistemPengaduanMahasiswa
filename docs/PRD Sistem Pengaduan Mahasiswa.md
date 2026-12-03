# PRD Sistem Pengaduan Mahasiswa

Dec 3, 2026 · @Bimo

## 1. Ringkasan dan Latar Belakang

Sistem Pengaduan Mahasiswa adalah platform web dan mobile-web tempat mahasiswa menyampaikan keluhan, saran, dan laporan secara resmi, lalu memantau penanganannya sampai tuntas. Tujuannya: setiap pengaduan tercatat, dialihkan ke unit yang tepat, dan selesai dalam batas waktu yang jelas.

**Masalah saat ini**

- Pengaduan tersebar di email, WhatsApp, kotak saran fisik, dan datang langsung ke bagian akademik, sehingga mudah hilang atau tidak ada yang bertanggung jawab.
- Mahasiswa tidak tahu status pengaduannya; unit terkait tidak punya batas waktu respons yang baku.
- Pelapor kasus sensitif (pelecehan, perundungan, diskriminasi) takut identitasnya terbuka.
- Pimpinan tidak punya data agregat untuk melihat masalah yang berulang.

**Tujuan produk**

1. Satu pintu resmi untuk semua pengaduan mahasiswa.
2. Transparansi status dari pengajuan sampai penutupan.
3. Penanganan sesuai SLA, dengan eskalasi otomatis bila terlambat.
4. Perlindungan identitas pelapor, termasuk opsi anonim.
5. Data dan laporan berkala untuk perbaikan layanan kampus.

## 2. Pengguna, Ruang Lingkup, dan Metrik

Produk melayani empat kelompok pengguna, dengan mahasiswa sebagai pengguna utama.

| Pengguna | Kebutuhan utama |
| --- | --- |
| Mahasiswa (pelapor) | Mengajukan pengaduan mudah, memantau status, boleh anonim |
| Petugas unit (prodi, akademik, keuangan, sarpras, kemahasiswaan) | Menerima, menangani, dan membalas pengaduan unit sendiri |
| Admin/Koordinator layanan | Memilah, mengalihkan, memantau SLA, mengelola kategori |
| Pimpinan (dekan, wakil rektor) | Melihat ringkasan dan tren untuk mengambil keputusan |

**Dalam ruang lingkup (rilis 1.0)**

- Pengajuan pengaduan dengan lampiran, kategori, dan opsi anonim
- Pelacakan status dan percakapan dua arah dengan petugas
- Pengalihan antarunit, SLA, dan eskalasi otomatis
- Notifikasi email dan in-app
- Dashboard dan ekspor laporan
- Login SSO akun kampus

**Di luar ruang lingkup (rilis 1.0)**

- Proses disipliner atau etik formal (hanya dirujuk ke Satgas/komite terkait)
- Pengaduan dari dosen, tendik, atau pihak eksternal
- Aplikasi native iOS/Android
- Chatbot AI untuk klasifikasi otomatis (kandidat rilis berikutnya)

**Metrik keberhasilan** (target dihitung 3 bulan setelah peluncuran; angka awal perlu disepakati dengan pemangku kepentingan)

| Metrik | Target |
| --- | --- |
| Pengaduan yang direspons pertama kali dalam 2 hari kerja | ≥ 90% |
| Pengaduan selesai dalam SLA kategorinya | ≥ 80% |
| Skor kepuasan pelapor setelah penutupan (skala 1–5) | ≥ 4,0 |
| Pengaduan masuk lewat sistem dibanding total kanal | ≥ 85% |
| Pengaduan tanpa unit penanggung jawab lebih dari 1 hari kerja | 0 |

## 3. Alur Pengaduan, Status, dan SLA

Setiap pengaduan melewati lima tahap utama, dan hanya Admin yang boleh mengalihkan unit.

1. Mahasiswa login SSO, memilih kategori, mengisi uraian, melampirkan bukti, dan memilih identitas terbuka atau anonim.
2. Sistem membuat nomor tiket, mengirim konfirmasi, dan menetapkan unit serta SLA berdasarkan kategori.
3. Admin memverifikasi dalam 1 hari kerja: diterima, dialihkan ke unit lain, atau ditolak dengan alasan (mis. duplikat, di luar kewenangan).
4. Petugas unit menangani, meminta informasi tambahan bila perlu, dan memberi tanggapan akhir.
5. Mahasiswa menilai hasil: setuju (tiket ditutup) atau tidak puas (dibuka kembali satu kali, lalu naik ke Admin/pimpinan).

Bila SLA terlewati, sistem otomatis mengirim pengingat ke petugas, lalu mengeskalasi ke kepala unit dan Admin.

**Status tiket**

| Status | Arti | Perubahan oleh |
| --- | --- | --- |
| Baru | Tiket masuk, belum diverifikasi | Sistem |
| Diverifikasi | Diterima dan sudah punya unit penanggung jawab | Admin |
| Diproses | Sedang ditangani petugas | Petugas unit |
| Menunggu Pelapor | Butuh informasi tambahan; SLA berhenti sementara | Petugas unit |
| Selesai | Tanggapan akhir sudah diberikan | Petugas unit |
| Ditutup | Pelapor puas atau tidak merespons 7 hari | Pelapor / sistem |
| Ditolak | Tidak dapat diproses, disertai alasan | Admin |
| Dibuka Kembali | Pelapor tidak puas dengan hasil | Pelapor |

**SLA usulan** (hari kerja, perlu disesuaikan dengan kebijakan kampus)

| Kategori | Respons pertama | Penyelesaian |
| --- | --- | --- |
| Akademik (nilai, KRS, jadwal) | 2 | 7 |
| Keuangan (UKT, beasiswa) | 2 | 10 |
| Sarana dan prasarana | 3 | 14 |
| Layanan administrasi | 2 | 5 |
| Kekerasan, pelecehan, perundungan (prioritas tinggi) | 1 | Dirujuk ke Satgas, update tiap 5 hari |

**Peran dan hak akses**

| Peran | Hak akses |
| --- | --- |
| Mahasiswa | Membuat tiket, melihat dan membalas tiket sendiri, menilai hasil |
| Petugas unit | Melihat dan menangani tiket unit sendiri, catatan internal |
| Admin | Semua tiket, pengalihan, kategori, SLA, pengguna |
| Pimpinan | Dashboard dan laporan agregat; tiket individual hanya bila dieskalasi |
| Petugas Satgas | Hanya tiket kategori sensitif yang dirujuk kepadanya |

## 4. Kebutuhan Fungsional

Prioritas memakai MoSCoW: **M** = wajib rilis 1.0, **S** = sebaiknya ada, **C** = bisa ditunda.

| ID | User story | Kriteria penerimaan utama | Prioritas |
| --- | --- | --- | --- |
| F-01 | Sebagai mahasiswa, saya login dengan akun kampus agar identitas saya terverifikasi | SSO berhasil; data NIM, nama, prodi terisi otomatis | M |
| F-02 | Sebagai mahasiswa, saya membuat pengaduan dengan kategori, uraian, dan lampiran | Wajib isi kategori dan uraian; lampiran maks 5 file, 10 MB per file (PDF, JPG, PNG, MP4) | M |
| F-03 | Sebagai mahasiswa, saya bisa mengajukan secara anonim | Identitas disembunyikan dari petugas unit; tetap bisa dilacak lewat nomor tiket dan kode akses | M |
| F-04 | Sebagai mahasiswa, saya melihat status dan riwayat pengaduan saya | Daftar tiket dengan filter status; linimasa tiap perubahan | M |
| F-05 | Sebagai mahasiswa, saya membalas permintaan informasi tambahan | Balasan dengan lampiran; status kembali ke Diproses | M |
| F-06 | Sebagai Admin, saya memverifikasi, mengalihkan, atau menolak pengaduan | Alasan wajib untuk penolakan; pelapor dinotifikasi | M |
| F-07 | Sebagai petugas, saya menangani tiket unit saya dan menulis tanggapan | Tanggapan terlihat pelapor; catatan internal tidak terlihat | M |
| F-08 | Sebagai sistem, saya menghitung SLA dan mengeskalasi otomatis | Pengingat pada 75% SLA; eskalasi saat lewat batas | M |
| F-09 | Sebagai mahasiswa, saya menerima notifikasi tiap perubahan status | Email dan in-app dalam 5 menit | M |
| F-10 | Sebagai mahasiswa, saya menilai hasil dan membuka kembali tiket | Rating 1–5 dan komentar; buka ulang maks 1 kali | S |
| F-11 | Sebagai Admin, saya mengelola kategori, unit, SLA, dan akun petugas | Perubahan tercatat di audit log | M |
| F-12 | Sebagai pimpinan, saya melihat dashboard dan mengekspor laporan | Jumlah per kategori/unit, rata-rata waktu, tingkat kepuasan; ekspor CSV/PDF | S |
| F-13 | Sebagai Admin, saya mendeteksi pengaduan duplikat dan menggabungkannya | Saran duplikat berdasarkan kemiripan teks; penggabungan tidak menghapus data | C |
| F-14 | Sebagai mahasiswa, saya mencari jawaban di FAQ sebelum mengajukan | Pencarian FAQ muncul saat mengetik judul | C |
| F-15 | Sebagai petugas Satgas, saya menangani kasus sensitif di jalur terpisah | Akses terbatas, tidak tampil di dashboard unit | M |

## 5. Kebutuhan Non-Fungsional

Keamanan dan privasi adalah syarat utama karena sistem menyimpan keluhan sensitif.

| Aspek | Kebutuhan |
| --- | --- |
| Privasi dan anonimitas | Identitas pelapor anonim tidak disimpan di tabel yang dapat dilihat petugas; akses ke identitas asli hanya lewat prosedur khusus yang tercatat |
| Keamanan | HTTPS/TLS; enkripsi data tersimpan (at rest) untuk lampiran dan uraian; proteksi OWASP Top 10; pembatasan percobaan login |
| Kontrol akses | Berbasis peran (RBAC); petugas hanya melihat tiket unitnya; semua akses tiket sensitif dicatat |
| Audit | Audit log tidak dapat diubah untuk perubahan status, pengalihan, dan akses data |
| Kepatuhan | Sesuai UU Pelindungan Data Pribadi (UU No. 27 Tahun 2022) dan kebijakan pencegahan kekerasan seksual di perguruan tinggi (Permendikbudristek No. 30 Tahun 2021); ketentuan ini perlu diverifikasi oleh bagian hukum kampus |
| Performa | Halaman utama termuat ≤ 3 detik; mendukung 500 pengguna bersamaan |
| Ketersediaan | Uptime ≥ 99% per bulan; cadangan harian, retensi 30 hari |
| Retensi data | Tiket disimpan sesuai kebijakan arsip kampus (usulan 5 tahun), lalu dianonimkan |
| Aksesibilitas dan perangkat | Responsif untuk ponsel; mengikuti WCAG 2.1 AA; bahasa Indonesia (opsi Inggris pada rilis berikutnya) |
| Integrasi | SSO kampus (SAML/OAuth), email SMTP, penyimpanan objek untuk lampiran |

## 6. Data, Notifikasi, Laporan, dan Antarmuka

**Entitas data utama**

| Entitas | Atribut penting |
| --- | --- |
| Pengguna | id, NIM/NIP, nama, email, peran, unit, status aktif |
| Pengaduan (tiket) | nomor tiket, kategori, judul, uraian, status, prioritas, anonim (ya/tidak), unit penanggung jawab, waktu dibuat/respons/selesai, rating |
| Lampiran | id, tiket, nama file, tipe, ukuran, lokasi penyimpanan |
| Tanggapan | id, tiket, penulis, isi, jenis (publik/catatan internal), waktu |
| Kategori dan SLA | nama, unit default, batas respons, batas penyelesaian, tingkat sensitivitas |
| Riwayat status | tiket, status lama/baru, pelaku, waktu, alasan |
| Audit log | pelaku, aksi, objek, waktu, alamat IP |

Pengaduan anonim menyimpan hanya hash kode akses, bukan identitas pelapor, di sisi yang dapat dilihat petugas.

**Notifikasi**

- Ke mahasiswa: tiket diterima, status berubah, ada tanggapan, butuh informasi tambahan, tiket ditutup.
- Ke petugas: tiket baru, pelapor membalas, SLA mendekati batas (75%), SLA terlewati.
- Ke Admin dan kepala unit: eskalasi, tiket dibuka kembali.

**Dashboard dan laporan**

- Jumlah tiket per kategori, unit, dan status (harian, bulanan, semester).
- Rata-rata waktu respons dan penyelesaian, persentase kepatuhan SLA.
- Skor kepuasan dan topik berulang.
- Ekspor CSV/PDF; data pribadi pelapor tidak ditampilkan di tingkat pimpinan.

**Layar utama**

1. Beranda mahasiswa: tombol Buat Pengaduan, daftar tiket saya, FAQ.
2. Formulir pengaduan: kategori, uraian, lampiran, pilihan anonim, pratinjau sebelum kirim.
3. Detail tiket: linimasa status, percakapan, lampiran, tombol nilai/buka kembali.
4. Inbox petugas: antrean dengan filter SLA dan prioritas.
5. Panel Admin: verifikasi, pengalihan, kategori, pengguna.
6. Dashboard pimpinan.

## 7. Rilis, Risiko, Asumsi, dan Pertanyaan Terbuka

**Rencana rilis** (durasi usulan, perlu disesuaikan dengan tim)

| Fase | Isi | Durasi |
| --- | --- | --- |
| 0. Persiapan | Finalisasi kategori, SLA, unit, dan kebijakan anonimitas bersama pimpinan dan Satgas | 2 minggu |
| 1. MVP | F-01 sampai F-09, F-11, F-15; uji internal | 8 minggu |
| 2. Pilot | Satu fakultas, pengumpulan umpan balik, perbaikan | 4 minggu |
| 3. Rilis 1.0 | Seluruh kampus, F-10 dan F-12, sosialisasi | 4 minggu |
| 4. Lanjutan | F-13, F-14, bahasa Inggris, klasifikasi otomatis | Menyusul |

**Risiko dan mitigasi**

| Risiko | Mitigasi |
| --- | --- |
| Petugas tidak merespons sehingga mahasiswa kehilangan kepercayaan | SLA jelas, eskalasi otomatis, laporan kepatuhan ke pimpinan |
| Kebocoran identitas pelapor | Pemisahan data anonim, RBAC ketat, audit log, uji penetrasi sebelum rilis |
| Pelapor takut tetap terlacak | Penjelasan privasi di formulir, jalur anonim sejati |
| Penyalahgunaan (laporan palsu, spam) | Verifikasi Admin, pembatasan jumlah pengajuan per hari, kebijakan penggunaan |
| Adopsi rendah karena kanal lama masih dipakai | Sosialisasi, kanal lama diarahkan ke sistem, QR code di kampus |
| Integrasi SSO tertunda | Login email kampus + OTP sebagai cadangan |

**Asumsi**

- Kampus memiliki sistem SSO atau data mahasiswa yang bisa diintegrasikan.
- Setiap unit menunjuk minimal satu petugas dan satu kepala unit.
- Kampus sudah punya Satgas atau jalur resmi untuk kasus sensitif.

**Pertanyaan terbuka**

- [ ] Siapa pemilik produk dan penanggung jawab layanan di tingkat kampus?
- [ ] Berapa SLA final tiap kategori menurut kebijakan kampus?
- [ ] Apakah pengaduan anonim diizinkan untuk semua kategori atau hanya sebagian?
- [ ] Apakah sistem dibangun sendiri atau memakai produk yang sudah ada?
- [ ] Berapa anggaran dan target tanggal peluncuran?
