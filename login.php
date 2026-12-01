<?php
session_start();
require_once 'config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $role  = $_POST['role'];
    $usia  = (int) $_POST['usia'];
    $idAdminInput = trim($_POST['id_admin_input'] ?? '');
    $passkey      = trim($_POST['passkey'] ?? '');

    // Validasi Dasar
    if ($nama && $email && $role && $usia) {
        
        // Cek user udah ada
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user) {
            // --- LOGIKA JIKA USER UDAH ADA ---
            if ($role === 'admin' && $user['role'] !== 'admin') {
                $error = "Email ini sudah terdaftar sebagai User biasa, tidak bisa login sebagai Admin!";
            } elseif ($role === 'admin' && $user['role'] === 'admin') {
                // Cek passkey untuk login admin lama
                if ($passkey !== 'TRIPNUSA2026') {
                    $error = "Kode Rahasia Admin salah!";
                } elseif (!empty($idAdminInput) && $idAdminInput !== $user['id_admin']) {
                    $error = "ID Admin tidak cocok dengan email Anda!";
                } else {
                    $_SESSION['user'] = $user;
                    header("Location: admin_booking.php"); exit;
                }
            } else {
                // Login sebagai user biasa
                $_SESSION['user'] = $user;
                 
                // Redirect balik ke halaman awal
                if (isset($_SESSION['redirect_after_login'])) {
                    $redirect = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header("Location: $redirect");
                } else {
                    header("Location: index.php");
                }
                exit;
            }
        } else {
            // --- LOGIKA JIKA USER BARU ---
            if ($role === 'admin') {
                // Validasi Passkey Admin
                if ($passkey !== 'TRIPNUSA2026') {
                    $error = "Kode Rahasia Admin salah! Anda tidak bisa mendaftar sebagai Admin.";
                } elseif (empty($idAdminInput)) {
                    $error = "ID Admin wajib diisi untuk mendaftar Admin baru.";
                } else {
                    // Cek apakah ID Admin udah dipake
                    $cekId = $conn->prepare("SELECT id FROM users WHERE id_admin=?");
                    $cekId->bind_param("s", $idAdminInput);
                    $cekId->execute();
                    if ($cekId->get_result()->num_rows > 0) {
                        $error = "ID Admin sudah digunakan, ganti dengan yang lain!";
                    } else {
                        // Daftar sebagai admin
                        $foto = "https://ui-avatars.com/api/?name=" . urlencode($nama) . "&background=1a5cff&color=fff&size=200";
                        $ins = $conn->prepare("INSERT INTO users (id_admin, nama, email, role, usia, foto) VALUES (?,?,?,?,?,?)");
                        $ins->bind_param("ssssis", $idAdminInput, $nama, $email, $role, $usia, $foto);
                        $ins->execute();
                        
                        $stmt->execute();
                        $_SESSION['user'] = $stmt->get_result()->fetch_assoc();
                        header("Location: admin_booking.php"); exit;
                    }
                }
            } else {
                // Daftar sebagai user biasa
                $foto = "https://ui-avatars.com/api/?name=" . urlencode($nama) . "&background=1a5cff&color=fff&size=200";
                $ins = $conn->prepare("INSERT INTO users (nama, email, role, usia, foto) VALUES (?,?,?,?,?)");
                $ins->bind_param("sssis", $nama, $email, $role, $usia, $foto);
                $ins->execute();
                
                $stmt->execute();
                $_SESSION['user'] = $stmt->get_result()->fetch_assoc();
                
                if (isset($_SESSION['redirect_after_login'])) {
                    $redirect = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                    header("Location: $redirect");
                } else {
                    header("Location: index.php");
                }
                exit;
            }
        }
    } else {
        $error = "Semua field wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - TRIPNUSA</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container" style="margin-top:60px;">
  <div class="card" style="max-width:440px; margin:auto;">
    <h2 style="text-align:center; color:#1a5cff; margin-bottom:8px;">🔐 Login TRIPNUSA</h2>
    <p style="text-align:center; color:#888; font-size:13px; margin-bottom:24px;">Masuk sebagai User atau Admin</p>

    <?php if ($error): ?>
      <div style="background:#ffe0e0; color:#c00; padding:10px; border-radius:8px; margin-bottom:14px; font-size:13px;">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required placeholder="Masukkan nama Anda" 
               value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required placeholder="email@example.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Role</label>
        <select name="role" id="roleSelect" required onchange="toggleAdminForm()">
          <option value="">-- Pilih Role --</option>
          <option value="user" <?= ($_POST['role'] ?? '')=='user'?'selected':'' ?>>👤 User Biasa</option>
          <option value="admin" <?= ($_POST['role'] ?? '')=='admin'?'selected':'' ?>>🔧 Admin</option>
        </select>
      </div>
      <div class="form-group">
        <label>Usia</label>
        <input type="number" name="usia" required min="1" max="120" placeholder="Contoh: 22"
               value="<?= htmlspecialchars($_POST['usia'] ?? '') ?>">
      </div>

      <!-- 🛡️ FORM KHUSUS ADMIN (MUNCUL OTOMATIS) -->
      <div id="adminFields" style="display:none; background:#f9fbff; border:1px dashed #1a5cff; padding:16px; border-radius:10px; margin-bottom:18px;">
        <p style="font-size:12px; color:#1a5cff; font-weight:600; margin-bottom:12px;">🔒Admin</p>
        
        <div class="form-group">
          <label>ID Admin</label>
          <input type="text" name="id_admin_input" placeholder="101*****001"
                 value="<?= htmlspecialchars($_POST['id_admin_input'] ?? '') ?>">
        </div>
        
        <div class="form-group" style="margin-bottom:0;">
          <label>Kode</label>
          <input type="password" name="passkey" placeholder="Masukkan kode rahasia">
        </div>
      </div>

      <button type="submit" class="btn-primary">Login / Daftar</button>
    </form>

    <div style="text-align:center; margin-top:20px;">
      <a href="index.php" style="color:#888; font-size:13px; text-decoration:none;">← Kembali ke Beranda</a>
    </div>
  </div>
</div>

<script>
// Script buat nampilin/nyembunyiin form admin
function toggleAdminForm() {
  const role = document.getElementById('roleSelect').value;
  const adminFields = document.getElementById('adminFields');
  
  if (role === 'admin') {
    adminFields.style.display = 'block';
  } else {
    adminFields.style.display = 'none';
    // Clear value biar gak error
    document.querySelector('[name="id_admin_input"]').value = '';
    document.querySelector('[name="passkey"]').value = '';
  }
}

// Jalanin pas pertama kali load (kalau misal error, form admin tetep kebuka)
document.addEventListener('DOMContentLoaded', function() {
  if (document.getElementById('roleSelect').value === 'admin') {
    toggleAdminForm();
  }
});
</script>
</body>
</html>