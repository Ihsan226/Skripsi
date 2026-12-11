<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// 1. Route Default (Arahkan langsung ke halaman login saat web dibuka)
$routes->get('/', 'Auth::login');

// 2. Routes Autentikasi (Login, Register, Logout)
$routes->get('/auth/login', 'Auth::login');
$routes->post('/auth/proses_login', 'Auth::proses_login');
$routes->get('/auth/register', 'Auth::register');
$routes->post('/auth/proses_register', 'Auth::proses_register');
$routes->get('/auth/logout', 'Auth::logout');

// 3. Route Dashboard
$routes->get('/dashboard', 'Dashboard::index'); // Pastikan Controller Dashboard sudah dibuat

// 3b. Route Profil Pengguna
$routes->get('/profiles', 'Profiles::index');
$routes->post('/profiles/update', 'Profiles::update');

// 4. Routes Manajemen Data Akun
$routes->get('/akun', 'Akun::index');
$routes->get('/akun/tambah', 'Akun::tambah');
$routes->get('/akun/lihat/(:any)', 'Akun::lihat/$1');
$routes->get('/akun/edit/(:any)', 'Akun::edit/$1');
$routes->post('/akun/update/(:any)', 'Akun::update/$1');
$routes->post('/akun/simpan', 'Akun::simpan');
$routes->get('/akun/hapus/(:num)', 'Akun::hapus/$1');

// Routes Transaksi
$routes->get('/transaksi', 'Transaksi::index');
$routes->get('/transaksi/tambah', 'Transaksi::tambah');
$routes->post('/transaksi/simpan', 'Transaksi::simpan');
$routes->get('/transaksi/lihat/(:num)', 'Transaksi::lihat/$1');
$routes->get('/transaksi/edit/(:num)', 'Transaksi::edit/$1');
$routes->post('/transaksi/update/(:num)', 'Transaksi::update/$1');
$routes->get('/transaksi/hapus/(:num)', 'Transaksi::hapus/$1');

// Routes Jurnal Umum
$routes->get('/jurnal', 'Jurnal::index');

// Routes Buku Besar
$routes->get('/bukubesar', 'BukuBesar::index');

// Routes Neraca Saldo
$routes->get('/neraca', 'Neraca::index');

// Routes Laporan Keuangan
$routes->get('/laporan', 'Laporan::index');

// Routes Export (PDF, Excel, Print)
$routes->get('/export/jurnal/pdf',       'Export::jurnalPdf');
$routes->get('/export/jurnal/excel',     'Export::jurnalExcel');
$routes->get('/export/jurnal/print',     'Export::jurnalPrint');
$routes->get('/export/bukubesar/pdf',    'Export::bukubesarPdf');
$routes->get('/export/bukubesar/excel',  'Export::bukubesarExcel');
$routes->get('/export/bukubesar/print',  'Export::bukubesarPrint');
$routes->get('/export/neraca/pdf',       'Export::neracaPdf');
$routes->get('/export/neraca/excel',     'Export::neracaExcel');
$routes->get('/export/neraca/print',     'Export::neracaPrint');
$routes->get('/export/laporan/pdf',      'Export::laporanPdf');
$routes->get('/export/laporan/excel',    'Export::laporanExcel');
$routes->get('/export/laporan/print',    'Export::laporanPrint');
$routes->get('/export/akun/pdf',         'Export::akunPdf');
$routes->get('/export/akun/excel',       'Export::akunExcel');
$routes->get('/export/akun/print',       'Export::akunPrint');