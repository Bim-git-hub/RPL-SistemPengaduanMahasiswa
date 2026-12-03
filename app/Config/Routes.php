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

// RBAC PRD §3. `auth` + `role`.
$routes->get('/admin', 'Home::admin', ['filter' => ['auth', 'role:admin']]);
$routes->get('/pimpinan', 'Home::pimpinan', ['filter' => ['auth', 'role:pimpinan']]);
$routes->get('/satgas', 'Home::satgas', ['filter' => ['auth', 'role:satgas']]);
