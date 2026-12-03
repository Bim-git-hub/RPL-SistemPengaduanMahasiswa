# Desain UI — SIRENA (Neon Brutalism)

Status: commit 6. UI tidak menambah dependency, build step, atau JavaScript wajib. Satu stylesheet, layout server-side CodeIgniter 4, dan aset SVG buatan sendiri.

## Arah

SIRENA sengaja menghindari tampilan "dashboard SaaS generik" (gradien ungu, kartu serba bulat, ilustrasi stok). Arah yang dipilih: **Neon Brutalism** — latar hampir hitam, aksen neon terkontrol, garis tegas, hard shadow, tipografi rapat, dan label mono. Kesan yang dituju: kanal resmi yang serius, cepat, dan transparan.

## Token warna

| Token | Nilai | Pemakaian |
| --- | --- | --- |
| `--bg` | `#07070b` | Latar utama |
| `--panel` | `#101017` | Kartu, sidebar |
| `--ink` | `#f4f5fa` | Teks utama |
| `--muted` | `#9a9cb3` | Teks sekunder |
| `--lime` | `#c8ff3d` | Aksi utama, status selesai |
| `--cyan` | `#46f0ff` | Tautan, status baru, informasi |
| `--magenta` | `#ff4fd8` | Kasus sensitif, catatan internal |
| `--amber` | `#ffb43d` | Status diproses/menunggu |
| `--danger` | `#ff5c7a` | Tolak, error, aksi destruktif |

Warna status dipetakan lewat atribut `data-status` pada `.badge`, bukan kelas acak per halaman.

## Tipografi

- **Space Grotesk** — judul dan teks antarmuka. Huruf geometris dengan karakter, bukan default Inter/Roboto.
- **JetBrains Mono** — nomor tiket, label kecil, tanggal, kode akses, dan metadata.
- Ukuran judul memakai `clamp()`; letter-spacing negatif pada judul besar agar terasa editorial.
- Fallback: `system-ui` / `ui-monospace` bila Google Fonts gagal dimuat.

## Aset vektor

Tidak ada gambar stok atau placeholder. Semua ilustrasi digambar sebagai SVG inline agar ikut tema warna dan tetap tajam:

- Logo heksagon + sinyal: `app/Views/partials/logo.php`.
- Favicon: `public/assets/favicon.svg`.
- Hero landing dan panel login: komposisi radar/tiket di `app/Views/welcome_message.php` dan `app/Views/layouts/auth.php`.
- Empty state tiket, percakapan, notifikasi, dan grafik kosong: SVG inline di view terkait.

## Struktur

- `public/assets/css/neon.css` — seluruh design system: token, layout, komponen, responsif, reduced motion.
- `app/Views/layouts/base.php` — shell aplikasi (sidebar, topbar, flash, konten).
- `app/Views/layouts/auth.php` — shell login dua panel.
- `app/Views/layouts/public.php` — shell landing publik.
- `app/Views/partials/` — logo dan flash message.
- Semua view fitur memakai `extend()` + `section()`; tidak ada duplikasi `<head>`.

## Aksesibilitas

- Kontras teks utama dan sekunder dijaga di atas latar gelap.
- `:focus-visible` jelas; tautan "Lewati ke konten" tersedia.
- Navigasi memakai elemen semantik (`nav`, `main`, `header`, `footer`).
- `prefers-reduced-motion` mematikan transisi.
- Tabel dibungkus `.table-wrap` agar bisa di-scroll horizontal di layar sempit.
- Uji `axe-core` (WCAG 2.1 A/AA) pada landing, login, beranda, dashboard, dan admin: 0 violation.

## Batasan yang disengaja

- Tanpa framework CSS/JS baru dan tanpa build step: cukup `php spark serve`.
- Animasi minimal; fokus pada hierarki, kontras, dan keterbacaan.
- PDF ekspor belum ada; CSV dipertahankan agar tidak menambah dependency.
