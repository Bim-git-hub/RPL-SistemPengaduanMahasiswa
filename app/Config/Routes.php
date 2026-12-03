<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Autentikasi (PRD F-01). SSO tidak dikonfigurasi; fallback email kampus + password (PRD §7).
$routes->get('/login', 'Auth::showLogin');
$routes->post('/login', 'Auth::attemptLogin');
$routes->post('/logout', 'Auth::logout', ['filter' => 'auth']);

// Mahasiswa login (PRD §3 tahap 1). `auth` saja.
$routes->get('/home', 'Home::home', ['filter' => 'auth']);

// Pengaduan PRD F-02/F-03. `role:mahasiswa`; anonim cek nomor tiket + kode akses tanpa login.
$routes->get('/pengaduan/buat', 'Pengaduan::buat', ['filter' => ['auth', 'role:mahasiswa']]);
$routes->post('/pengaduan', 'Pengaduan::attemptCreate', ['filter' => ['auth', 'role:mahasiswa']]);
$routes->get('/pengaduan/konfirmasi', 'Pengaduan::konfirmasi', ['filter' => 'auth']);
$routes->get('/pengaduan/cek', 'Pengaduan::cek');
$routes->post('/pengaduan/cek', 'Pengaduan::checkAnonymous');
$routes->post('/pengaduan/cek/balas', 'Pengaduan::anonymousReply'); // F-05 anonim + kode akses
$routes->post('/pengaduan/cek/nilai', 'Pengaduan::anonymousRate'); // F-10 anonim + kode akses
$routes->post('/pengaduan/cek/lampiran/(:num)', 'Pengaduan::downloadLampiranAnon/$1'); // lampiran anonim + kode akses

// F-04/F-05 pelapor.
$routes->get('/pengaduan/saya', 'Pengaduan::saya', ['filter' => ['auth', 'role:mahasiswa']]);
$routes->get('/pengaduan/tiket/(:num)', 'Pengaduan::show/$1', ['filter' => 'auth']);
$routes->get('/pengaduan/lampiran/(:num)', 'Pengaduan::downloadLampiran/$1', ['filter' => 'auth']);
$routes->post('/pengaduan/tiket/(:num)/balas', 'Pengaduan::reply/$1', ['filter' => ['auth', 'role:mahasiswa']]);
$routes->post('/pengaduan/tiket/(:num)/nilai', 'Pengaduan::rate/$1', ['filter' => ['auth', 'role:mahasiswa']]);

// Notifikasi in-app PRD F-09.
$routes->get('/notifikasi', 'Notification::index', ['filter' => 'auth']);
$routes->post('/notifikasi/baca-semua', 'Notification::markAllRead', ['filter' => 'auth']);
$routes->post('/notifikasi/(:num)/baca', 'Notification::markRead/$1', ['filter' => 'auth']);

// RBAC PRD §3. `auth` + `role`.
$routes->get('/admin', 'Home::admin', ['filter' => ['auth', 'role:admin']]);
$routes->get('/pimpinan', 'Dashboard::index', ['filter' => ['auth', 'role:pimpinan']]); // F-12
$routes->get('/pimpinan/ekspor', 'Dashboard::export', ['filter' => ['auth', 'role:pimpinan']]);
$routes->get('/satgas', 'Home::satgas', ['filter' => ['auth', 'role:satgas']]);

// Workflow PRD F-06/F-07/F-08 + F-15. `role`. Only Admin pengalihan.
$routes->get('/admin/pengaduan', 'Workflow::admin', ['filter' => ['auth', 'role:admin']]);
$routes->post('/admin/pengaduan/(:num)/verifikasi', 'Workflow::verifikasi/$1', ['filter' => ['auth', 'role:admin']]);
$routes->post('/admin/pengaduan/(:num)/tolak', 'Workflow::tolak/$1', ['filter' => ['auth', 'role:admin']]);
$routes->post('/admin/pengaduan/(:num)/pengalihan', 'Workflow::pengalihan/$1', ['filter' => ['auth', 'role:admin']]); // hanya Admin PRD §3

// F-11 Admin kelola kategori, unit, SLA, akun petugas. perubahan audit.
$routes->get('/admin/kategori', 'Admin::kategori', ['filter' => ['auth', 'role:admin']]);
$routes->post('/admin/kategori', 'Admin::saveKategori', ['filter' => ['auth', 'role:admin']]);
$routes->get('/admin/unit', 'Admin::unit', ['filter' => ['auth', 'role:admin']]);
$routes->post('/admin/unit', 'Admin::saveUnit', ['filter' => ['auth', 'role:admin']]);
$routes->get('/admin/pengguna', 'Admin::pengguna', ['filter' => ['auth', 'role:admin']]);
$routes->post('/admin/pengguna', 'Admin::savePengguna', ['filter' => ['auth', 'role:admin']]);

// Petugas unit PRD F-07.
$routes->get('/petugas/pengaduan', 'Workflow::petugas', ['filter' => ['auth', 'role:petugas']]);
$routes->post('/petugas/pengaduan/(:num)/tanggapan', 'Workflow::tanggapan/$1', ['filter' => ['auth', 'role:petugas']]);
$routes->post('/petugas/pengaduan/(:num)/minta-info', 'Workflow::mintaInfo/$1', ['filter' => ['auth', 'role:petugas']]);
$routes->post('/petugas/pengaduan/(:num)/selesai', 'Workflow::selesai/$1', ['filter' => ['auth', 'role:petugas']]);

// Satgas F-15 kategori sensitif jalur terpisah; tidak tampil dashboard unit.
$routes->get('/satgas/pengaduan', 'Workflow::satgas', ['filter' => ['auth', 'role:satgas']]);
$routes->post('/satgas/pengaduan/(:num)/tanggapan', 'Workflow::tanggapan/$1', ['filter' => ['auth', 'role:satgas']]);
$routes->post('/satgas/pengaduan/(:num)/minta-info', 'Workflow::mintaInfo/$1', ['filter' => ['auth', 'role:satgas']]);
$routes->post('/satgas/pengaduan/(:num)/selesai', 'Workflow::selesai/$1', ['filter' => ['auth', 'role:satgas']]);
