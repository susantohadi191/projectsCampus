<?php
/**
 * Fungsi Autoloader untuk memuat Class secara otomatis
 * Berdasarkan konvensi: Nama file = Nama Class
 */

spl_autoload_register(function ($className) {
    // 1. Tentukan folder root untuk Class
    $baseDir = ROOT_PATH . 'app/';
    
    // 2. Tentukan sub-folder berdasarkan nama Class
    $path = '';
    
    // Untuk Controllers
    if (strpos($className, 'Controller') !== false) {
        $path = $baseDir . 'controllers/';
    } 
    // Untuk Models
    else if (strpos($className, 'Model') !== false) {
        $path = $baseDir . 'models/';
    } 
    // Untuk Class inti (core) seperti DB, Router
    else {
        $path = ROOT_PATH . 'core/';
    }

    // 3. Buat path file lengkap
    $file = $path . $className . '.php';

    // 4. Jika file ada, muat
    if (file_exists($file)) {
        require_once $file;
    }
});
?>