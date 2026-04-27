<?php
class AdminController extends Controller {

    public function __construct() {
        // Cek Hak Akses
        if (SessionManager::getUserRole() !== 'Super Admin' || !SessionManager::isLoggedIn()) {
            $this->redirect('login'); 
        }
        // ... inisialisasi model lain ...
    }

    public function dashboard() {
        // Data Dummy untuk Dashboard Admin
        $data = [
            'title' => 'Dashboard Super Admin',
            'summary' => [
                'unprocessed_complaints' => 5,
                'daily_tasks' => 12,
                'active_users' => 65
            ]
        ];

        // Hanya Super Admin yang bisa sampai sini
        $this->loadView('admin/dashboard', 'layouts/admin_layout', ['title' => 'Dashboard Admin']);
    }
    
    // ... metode lain ...
}
?>