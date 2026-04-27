<?php
// Pastikan Model.php sudah ada dan dimuat oleh Autoloader
class UserModel extends model {
    
    // Secara eksplisit definisikan nama tabel agar lebih aman
    protected $table = 'users'; 

    public function __construct() {
        parent::__construct();
        // Disini bisa ditambahkan inisialisasi lain jika diperlukan
    }

    /**
     * Mencari pengguna berdasarkan Email (Wajib untuk Login)
     * @param string $email
     * @return array|false
     */
    public function findByEmail($email) {
        $sql = "SELECT id_user, nama, email, password, role FROM {$this->table} WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        // Menggunakan bindParam untuk mencegah SQL Injection
        $stmt->bindParam(':email', $email, PDO::PARAM_STR); 
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Fungsi dasar untuk menambahkan pengguna baru (Contoh CRUD - CREATE)
     * @param string $nama, $email, $password, $role
     * @return bool
     */
    public function create($nama, $email, $password, $role) {
        // Gunakan password_hash() untuk keamanan password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO {$this->table} (nama, email, password, role) 
                VALUES (:nama, :email, :password, :role)";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':nama' => $nama,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':role' => $role
        ]);
    }
}
?>