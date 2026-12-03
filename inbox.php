<?php
session_start();
require_once 'config/database.php';


if (!isset($_SESSION['user'])) {
    header("Location: login.php"); exit;
}

include 'includes/header.php';

$user = $_SESSION['user'];
$role = $user['role']; // TAMBAHIN INI BIAR GAK ERROR

if ($role === 'admin') {
    // Kalau ADMIN: Tampilin SEMUA tagihan pending
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE status = 'pending' ORDER BY created_at DESC");
} else {
    // Kalau USER BIASA: Cari berdasarkan ID user yang login (bukan email)
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id = ? AND status = 'pending' ORDER BY created_at DESC");
    $stmt->bind_param("i", $user['id']);
}

$stmt->execute();
$pendingBookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<div class="container">
  <h2 class="section-title">📥 Inbox Tagihan</h2>
  <?php if (empty($pendingBookings)): ?>
    <div class="card" style="text-align:center; padding:40px;">
      <div style="font-size:60px; margin-bottom:10px;">🎉</div>
      <h3 style="color:#1a5cff;">Aman! Gak ada tagihan tertunda.</h3>
      <p style="color:#888; font-size:14px; margin-top:8px;">
        Sistem tidak menemukan tagihan pending untuk akun Anda.
      </p>
    </div>
  <?php else: ?>
    <?php foreach ($pendingBookings as $b): ?>
      <div class="card" style="margin-bottom:20px; border-left:4px solid #ff9800; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
          <span style="background:#ff9800; color:#fff; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:600;">MENUNGGU PEMBAYARAN</span>
          
          <p style="font-size:12px; color:#888; margin-top:8px; margin-bottom:0;">Pemesan: <b><?= htmlspecialchars($b['nama_pemesan']) ?></b> (<?= htmlspecialchars($b['email']) ?>)</p>
          
          <h3 style="margin:6px 0 4px; color:#1a5cff; font-size:18px;"><?= htmlspecialchars($b['rute']) ?></h3>
          <p style="color:#666; font-size:13px;">
            Kode: <b><?= $b['kode_booking'] ?></b> · <?= $b['jumlah_tiket'] ?> Tiket · Tanggal: <?= date('d M Y', strtotime($b['tanggal'])) ?>
          </p>
        </div>
        <div style="text-align:right;">
          <div style="font-size:12px; color:#888; margin-bottom:4px;">Total Tagihan</div>
          <div style="font-size:22px; font-weight:700; color:#f44336; margin-bottom:10px;"><?= rupiah($b['total_harga']) ?></div>
          
          <a href="payment.php?kode=<?= $b['kode_booking'] ?>" class="btn-primary" style="display:inline-block; width:auto; padding:10px 24px; text-decoration:none; font-size:13px;">
            💳 Bayar Sekarang
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>