<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');

$routes->get('/book', 'Booking::create');
$routes->post('/book', 'Booking::store');
$routes->post('/book/konfirmasi', 'Booking::konfirmasi');
$routes->get('/book/bayar/(:num)', 'Booking::bayar/$1');
$routes->post('/book/bayar/(:num)/upload', 'Booking::uploadBayar/$1');
$routes->get('/book/status/(:segment)', 'Booking::status/$1');
$routes->post('/book/batal/(:segment)', 'Booking::batalUser/$1');
$routes->get('/book/cek-status', 'Booking::cekStatus');
$routes->post('/book/cek-status', 'Booking::hasilStatus');
$routes->get('/cek-status', 'Booking::cekStatus');
$routes->get('/book/kebijakan', 'Booking::kebijakan');
$routes->get('/uploads/bukti_bayar/(:segment)', 'Booking::serveBukti/$1');
$routes->get('/booking/slots', 'Booking::getSlotLapangan');
$routes->get('/booking/check-member', 'Booking::checkMember');

// Routes Membership Lapangan (Publik)
$routes->get('/member', 'Member::index');
$routes->post('/member/daftar', 'Member::daftar');
$routes->get('/member/bayar/(:num)', 'Member::bayar/$1');
$routes->post('/member/bayar/(:num)/upload', 'Member::uploadBayar/$1');
$routes->get('/member/status/(:segment)', 'Member::status/$1');
$routes->get('/member/cek-status', 'Member::cekStatus');

$routes->get('/login', 'Auth::login');
$routes->post('/login/attempt', 'Auth::attempt');
$routes->get('/logout', 'Auth::logout');
$routes->get('/init-admin', 'Auth::initAdmin');

$routes->group('', ['filter' => 'admin'], function ($routes) {
    $routes->get('/dashboard', 'Admin::dashboard');

    $routes->get('/lapangan', 'Lapangan::index');
    $routes->get('/lapangan/tambah', 'Lapangan::tambah');
    $routes->post('/lapangan/simpan', 'Lapangan::simpan');
    $routes->get('/lapangan/edit/(:num)', 'Lapangan::edit/$1');
    $routes->post('/lapangan/update/(:num)', 'Lapangan::update/$1');
    $routes->get('/lapangan/hapus/(:num)', 'Lapangan::hapus/$1');

    $routes->get('/booking', 'Booking::index');
    $routes->get('/booking/confirm/(:num)', 'Booking::confirm/$1');
    $routes->post('/booking/reject/(:num)', 'Booking::reject/$1');
    $routes->get('/booking/cancel/(:num)', 'Booking::cancel/$1');
    $routes->get('/booking/refund-selesai/(:num)', 'Booking::refundSelesai/$1');

    $routes->get('/riwayat', 'Riwayat::index');
    $routes->get('/riwayat/export-excel', 'Riwayat::exportExcel');
    $routes->get('/riwayat/export-pdf', 'Riwayat::exportPdf');
    $routes->get('/jadwal', 'Jadwal::index');

    // Kelola Member Lapangan (Admin)
    $routes->get('/admin/member', 'Member::adminIndex');
    $routes->get('/admin/member/confirm/(:num)', 'Member::confirm/$1');
    $routes->post('/admin/member/reject/(:num)', 'Member::reject/$1');
    $routes->get('/admin/member/delete/(:num)', 'Member::delete/$1');
});
