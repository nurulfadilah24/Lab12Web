<?php
// module/user/tambah.php
include_once __DIR__ . '/../../class/Database.php';
include_once __DIR__ . '/../../config.php';

$db = new Database();
$message = "";

// Proses simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $hobi = isset($_POST['hobi']) ? implode(', ', $_POST['hobi']) : '';

    // Hash password
    $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

    // Prepare statement untuk keamanan
    $sql = "INSERT INTO users (nama, email, password, jenis_kelamin, agama, hobi, alamat) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->getConnection()->prepare($sql);
    $stmt->bind_param("sssssss", $nama, $email, $hashed_pass, $jenis_kelamin, $agama, $hobi, $alamat);

    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">✅ Data berhasil disimpan! 
                    <a href="'.BASE_URL.'/module/user/list.php">Lihat data</a></div>';
    } else {
        $message = '<div class="alert alert-danger">❌ Gagal menyimpan data: '.$stmt->error.'</div>';
    }

    $stmt->close();
}
?>

<h2 style="color: #667eea; margin-bottom: 20px;">➕ Tambah User Baru</h2>

<?php if($message) echo $message; ?>

<div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
    <p style="margin: 0; color: #6c757d;">
        ℹ️ Isi semua field di bawah ini untuk menambah user baru ke database.
    </p>
</div>

<form action="" method="POST" style="max-width: 800px;">
    <table width="100%" border="0">
        <tr>
            <td align="right" style="width: 200px; padding: 10px;">Nama Lengkap <span style="color: red;">*</span></td>
            <td style="padding: 10px;"><input type="text" name="nama" placeholder="Masukkan nama lengkap" required></td>
        </tr>
        <tr>
            <td align="right" style="padding: 10px;">Email <span style="color: red;">*</span></td>
            <td style="padding: 10px;"><input type="email" name="email" placeholder="contoh@email.com" required></td>
        </tr>
        <tr>
            <td align="right" style="padding: 10px;">Password <span style="color: red;">*</span></td>
            <td style="padding: 10px;"><input type="password" name="pass" placeholder="Masukkan password" required></td>
        </tr>
        <tr>
            <td align="right" style="padding: 10px;">Jenis Kelamin <span style="color: red;">*</span></td>
            <td style="padding: 10px;">
                <label><input type="radio" name="jenis_kelamin" value="L" required> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="P" required> Perempuan</label>
            </td>
        </tr>
        <tr>
            <td align="right" style="padding: 10px;">Agama <span style="color: red;">*</span></td>
            <td style="padding: 10px;">
                <select name="agama" required>
                    <option value="">-- Pilih Agama --</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Konghucu">Konghucu</option>
                </select>
            </td>
        </tr>
        <tr>
            <td align="right" style="padding: 10px;">Hobi</td>
            <td style="padding: 10px;">
                <label><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</label>
                <label><input type="checkbox" name="hobi[]" value="Coding"> Coding</label>
                <label><input type="checkbox" name="hobi[]" value="Traveling"> Traveling</label>
                <label><input type="checkbox" name="hobi[]" value="Gaming"> Gaming</label>
                <label><input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga</label>
            </td>
        </tr>
        <tr>
            <td align="right" style="padding: 10px;">Alamat <span style="color: red;">*</span></td>
            <td style="padding: 10px;"><textarea name="alamat" cols="50" rows="4" placeholder="Masukkan alamat lengkap" required></textarea></td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 20px 10px;">
                <input type="submit" value="💾 Simpan Data">
                <a href="<?php echo BASE_URL; ?>/module/user/list.php" class="btn btn-warning">⬅️ Kembali</a>
            </td>
        </tr>
    </table>
</form>
