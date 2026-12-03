<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --------------------------------------------------------------------
// Halaman Awal & Autentikasi
// --------------------------------------------------------------------
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');

// --------------------------------------------------------------------
// Panel Guru
// --------------------------------------------------------------------
$routes->group('guru', ['filter' => ['auth', 'role:guru']], static function ($routes) {
    // Upload-lampiran routes
    $routes->get('lampiran', 'GuruController::lampiranForm');
    $routes->post('lampiran/upload', 'GuruController::uploadLampiran');
    $routes->get('lampiran/(:any)', 'Files::downloadLampiran/$1');

    // Core guru pages (tetap mempertahankan cek-lokasi & rekam-muka)
    $routes->get('beranda', 'GuruController::beranda');
    $routes->get('cek-lokasi', 'GuruController::cekLokasi');
    $routes->get('rekam-muka', 'GuruController::rekamMuka');
    $routes->post('absen-masuk', 'GuruController::submitAbsen');
    $routes->get('riwayat', 'GuruController::riwayat');
    $routes->post('izin', 'GuruController::ajukanIzin');
    $routes->get('profil', 'GuruController::profil');

    // Additional guru utilities
    $routes->get('daftar-wajah', 'GuruController::daftarWajah');
    $routes->post('simpan-wajah', 'GuruController::simpanWajah');
    $routes->post('ganti-password', 'GuruController::gantiPassword');
});

// --------------------------------------------------------------------
// Panel Operator & Kepala Sekolah (Baca-Saja untuk Kepsek sesuai FR-09)
// --------------------------------------------------------------------
$routes->group('operator', ['filter' => ['auth', 'role:operator,kepsek']], static function ($routes) {
    $routes->get('beranda', 'OperatorController::beranda');
    $routes->get('rekap', 'OperatorController::rekap');
    $routes->get('rekap/export-pdf', 'OperatorController::exportPdf');
    $routes->get('rekap/export-excel', 'OperatorController::exportExcel');
});

// --------------------------------------------------------------------
// Panel Khusus Operator (Kelola Guru, Jadwal, Persetujuan, Koreksi, Pengaturan)
// --------------------------------------------------------------------
$routes->group('operator', ['filter' => ['auth', 'role:operator']], static function ($routes) {
    $routes->get('lampiran/(:any)', 'Files::downloadLampiran/$1');
    $routes->get('guru', 'OperatorController::dataGuru');
    $routes->post('guru/simpan', 'OperatorController::simpanGuru');
    $routes->post('guru/reset-wajah/(:num)', 'OperatorController::resetWajahGuru/$1');
    $routes->post('guru/hapus/(:num)', 'OperatorController::hapusGuru/$1');
    $routes->get('jadwal', 'OperatorController::jadwalPiket');
    $routes->post('jadwal/simpan', 'OperatorController::simpanJadwal');
    $routes->post('jadwal/hapus/(:num)', 'OperatorController::hapusJadwal/$1');
    $routes->get('persetujuan', 'OperatorController::persetujuan');
    $routes->post('persetujuan/proses/(:num)', 'OperatorController::prosesIzin/$1');
    $routes->post('persetujuan/koreksi', 'OperatorController::koreksiAbsen');
    $routes->get('pengaturan', 'OperatorController::pengaturan');
    $routes->post('pengaturan/simpan', 'OperatorController::simpanPengaturan');
});
