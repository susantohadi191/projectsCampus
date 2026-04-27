<?php
// Mewarisi dari core/Controller.php

class TeknisiController extends Controller {
    
    public function __construct() {
        // Pemeriksaan Hak Akses (Teknisi|Kebersihan) dilakukan di routes.php
    }

    public function showDailyTasks() {
        // Logika untuk mengambil tugas rutin dan komplain yang ditugaskan kepada USER ID ini
        
        $data = [
            'title' => 'Daftar Tugas Harian',
            // Data tugas akan diambil dari Model di sini
            'tasks' => []
        ];
        
        $this->loadView('teknisi/daily_tasks', 'layouts/teknisi_layout', $data);
    }
    
    // Metode lain: updateStatus(), showComplaints(), dsb.
}
?>