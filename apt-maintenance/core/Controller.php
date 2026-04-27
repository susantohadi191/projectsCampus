<?php
class Controller {
    
    /**
     * Memuat file view dan meneruskan data
     * Menggunakan Output Buffering untuk menyisipkan konten ke dalam layout
     *
     * @param string $viewPath Path ke file view spesifik (e.g., 'auth/login')
     * @param string $layoutPath Path ke file layout (e.g., 'layouts/admin_layout')
     * @param array $data Data yang akan diteruskan ke view
     */
    protected function loadView($viewPath, $layoutPath = null, $data = []) {
        
        // Ekstrak data agar variabel dapat langsung digunakan di view (e.g., $title)
        extract($data); 

        // 1. Tangkap konten spesifik (login.php atau list_users.php)
        ob_start();
        require ROOT_PATH . 'app/views/' . $viewPath . '.php';
        $page_content = ob_get_clean(); // Konten view spesifik disimpan di sini

        // 2. Jika ada layout, muat layout dan sisipkan konten
        if ($layoutPath) {
            require ROOT_PATH . 'app/views/' . $layoutPath . '.php';
        } else {
            // Jika tidak ada layout (misalnya halaman login), tampilkan konten saja
            echo $page_content;
        }
    }

    /**
     * Redirect ke URL internal
     * @param string $path Path URL (e.g., 'admin/dashboard')
     */
    protected function redirect($path) {
        $baseUrl = '/public/'; // Sesuaikan dengan BASE_URL di app.php jika ada
        header('Location: ' . $baseUrl . $path);
        exit();
    }
}
?>