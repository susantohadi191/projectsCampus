<?php
// Mewarisi dari core/Controller.php

class PelangganController extends Controller {
    
    public function __construct() {
        // Pemeriksaan Hak Akses (Pelanggan) dilakukan di routes.php
    }

    public function submitForm() {
        // Menampilkan formulir pengajuan komplain
        $data = [
            'title' => 'Ajukan Komplain Baru',
        ];
        
        $this->loadView('pelanggan/submit_form', 'layouts/pelanggan_layout', $data);
    }
    
    public function history() {
        // Menampilkan riwayat komplain pelanggan
        $data = [
            'title' => 'Riwayat Komplain',
            // Data riwayat akan diambil dari KomplainModel
        ];
        
        $this->loadView('pelanggan/history', 'layouts/pelanggan_layout', $data);
    }

    // Metode untuk memproses POST request submit komplain
    // public function submit() { ... }
}
?>