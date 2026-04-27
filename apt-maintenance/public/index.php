<?php
// Tentukan path ke folder root aplikasi
define('ROOT_PATH', dirname(__DIR__) . '/');

// MULAI SESI SEGERA
require_once ROOT_PATH . 'core/SessionManager.php';
SessionManager::start(); // Panggil fungsi start sesi

// 1. Panggil Config & Core Functions
// require_once ROOT_PATH . 'config/app.php';
require_once ROOT_PATH . 'config/database.php';
require_once ROOT_PATH . 'core/Autoloader.php'; // Akan dibuat nanti

// 2. Tentukan Request URI
// Dapatkan path lengkap skrip (e.g., /apt-maintenance/public/index.php)
$script_name = $_SERVER['SCRIPT_NAME']; 
// Hitung Base URL (e.g., /apt-maintenance/public/)
$base_url = str_replace(basename($script_name), '', $script_name); 

// Ambil path yang diminta pengguna
$request_uri = $_SERVER['REQUEST_URI'];

// Hapus base URL dari URI dan bersihkan dari slash di awal/akhir
$request = trim(str_replace($base_url, '', $request_uri), '/');

// Jika request kosong (halaman utama), set ke default (misalnya 'login')
if (empty($request)) {
    $request = 'login';
}

// 3. Jalankan Routing
// Fungsi ini akan didefinisikan di routes.php
require_once ROOT_PATH . 'routes.php';

// Panggil fungsi routing utama
handleRequest($request);

// Catatan: Semua output (tampilan) akan dihasilkan dari fungsi handleRequest
?>