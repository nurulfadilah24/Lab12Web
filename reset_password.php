<?php
// reset_password.php
session_start();
include "config.php";
include "class/Database.php";

// Hanya untuk debugging, hapus file ini di production!

echo "<h2>Reset/Test Password</h2>";

$db = new Database();

// 1. Cek data di database
echo "<h3>Data Users di Database:</h3>";
$result = $db->query("SELECT id, username, password, nama, LENGTH(password) as pass_length FROM users");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Username</th><th>Password Hash</th><th>Length</th><th>Nama</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . substr($row['password'], 0, 30) . "...</td>";
        echo "<td>" . $row['pass_length'] . "</td>";
        echo "<td>" . $row['nama'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Tidak ada data users!";
}

// 2. Test password verification
echo "<h3>Test Password Verification:</h3>";
$test_password = 'admin123';
echo "Test password: " . $test_password . "<br>";

$result = $db->query("SELECT password FROM users WHERE username = 'admin'");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $hash = $row['password'];
    echo "Hash from DB: " . $hash . "<br>";
    
    $verified = password_verify($test_password, $hash);
    echo "Password verify result: " . ($verified ? '<span style="color:green">SUCCESS</span>' : '<span style="color:red">FAILED</span>') . "<br>";
    
    if (!$verified) {
        echo "<h4>Generate new hash:</h4>";
        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        echo "New hash: " . $new_hash . "<br>";
        
        echo "<h4>SQL untuk update:</h4>";
        echo "<code>UPDATE users SET password = '$new_hash' WHERE username = 'admin';</code>";
    }
}

// 3. Option untuk reset password
echo "<h3>Reset Password Admin:</h3>";
?>
<form method="POST">
    <input type="hidden" name="reset" value="1">
    <button type="submit" class="btn btn-danger">Reset Password Admin ke 'admin123'</button>
</form>

<?php
if (isset($_POST['reset'])) {
    $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password = '$new_hash' WHERE username = 'admin'";
    
    if ($db->query($sql)) {
        echo "<div style='color:green'>Password berhasil direset!</div>";
        echo "Hash baru: " . $new_hash . "<br>";
        
        // Test verifikasi
        $test = password_verify('admin123', $new_hash);
        echo "Verifikasi dengan 'admin123': " . ($test ? 'SUCCESS' : 'FAILED');
    } else {
        echo "<div style='color:red'>Gagal reset password: " . $db->getConnection()->error . "</div>";
    }
}
?>