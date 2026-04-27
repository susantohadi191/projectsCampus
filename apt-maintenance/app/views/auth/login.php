<div class="login-container">
    <div class="card">
        <h2>Sistem Pemantauan Maintenance</h2>
        <p class="subtitle">Silakan masuk dengan kredensial Anda.</p>

        <?php if (isset($error)): ?>
            <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Form mengarah ke AuthController/authenticate.
             Aksi form harus disesuaikan dengan BASE_URL aplikasi Anda.
             Saat ini diarahkan ke /public/authenticate -->
        <form action="authenticate" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-primary">MASUK</button>
        </form>
    </div>
</div>

<style>
/* Style hanya untuk halaman login */
body {
    background-color: #f4f7f6;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}
.login-container {
    width: 100%;
    max-width: 400px;
    padding: 20px;
}
.card {
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    text-align: center;
}
.card h2 {
    color: #007bff;
    margin-bottom: 5px;
}
.subtitle {
    color: #666;
    margin-bottom: 25px;
    font-size: 0.9em;
}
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
.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}
.btn-primary {
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1em;
    margin-top: 10px;
}
.btn-primary:hover {
    background-color: #0056b3;
}
.alert {
    padding: 10px;
    border-radius: 4px;
    margin-bottom: 15px;
    text-align: left;
}
.alert.error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
</style>