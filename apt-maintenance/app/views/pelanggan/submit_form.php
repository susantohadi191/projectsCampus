<div class="card">
    <h2>Ajukan Komplain Baru</h2>
    <p>Mohon isi formulir di bawah ini dengan detail kerusakan atau masalah yang Anda temui di unit atau area umum.</p>

    <!-- Form ini akan mengirim data ke PelangganController/submit -->
    <form action="/public/pelanggan/submit" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label for="unit">Unit Anda</label>
            <!-- Data ini harus diambil dari PELANGGAN.id_unit saat login -->
            <input type="text" id="unit" name="unit" value="A-101 (ReadOnly)" readonly style="background-color: #f1f1f1;">
        </div>

        <div class="form-group">
            <label for="judul">Judul Singkat Komplain</label>
            <input type="text" id="judul" name="judul" required placeholder="Contoh: AC Bocor, Lampu Koridor Mati">
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Detail Masalah</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required></textarea>
        </div>

        <div class="form-group">
            <label for="foto">Foto Bukti (Opsional)</label>
            <input type="file" id="foto" name="foto" accept="image/*">
        </div>
        
        <button type="submit" class="btn-primary" style="background-color: #3498db;">Kirim Komplain</button>
    </form>
</div>

<style>
/* CSS Tambahan untuk Formulir */
.form-group {
    margin-bottom: 15px;
    text-align: left;
}
.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #333;
}
.form-group input[type="text"], 
.form-group textarea, 
.form-group input[type="file"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}
.btn-primary {
    width: 100%;
    padding: 10px;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1em;
    margin-top: 10px;
}
.card { margin-top: 20px; }
</style>