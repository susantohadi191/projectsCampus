<div class="card">
    <h2>Tugas Harian & Penugasan Komplain</h2>
    <p>Selamat bekerja, **<?php echo SessionManager::get('user_name'); ?>**! Role Anda: **<?php echo SessionManager::get('user_role'); ?>**.</p>
    <p style="color: #e67e22; font-weight: bold;">Tugas Rutin yang Digenerate Sistem:</p>
    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
            <tr style="background-color: #f1f1f1;">
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Jenis Tugas</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Nama Tugas</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Status</th>
                <th style="border: 1px solid #ddd; padding: 8px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #ddd; padding: 8px;">KEBERSIHAN</td>
                <td style="border: 1px solid #ddd; padding: 8px;">Pembersihan Koridor Umum Lantai 1</td>
                <td style="border: 1px solid #ddd; padding: 8px; color: red;">Belum Dikerjakan</td>
                <td style="border: 1px solid #ddd; padding: 8px; text-align: center;"><a href="#" style="color: #1abc9c;">Update</a></td>
            </tr>
            <!-- Data ini akan diisi dari TugasModel::getDailyTasksByUser() -->
        </tbody>
    </table>

    <p style="color: #3498db; font-weight: bold; margin-top: 20px;">Penugasan Komplain Pelanggan:</p>
    <p style="font-style: italic;">(Tampilkan daftar komplain yang statusnya 'Diproses' dan ditugaskan ke Anda)</p>
</div>