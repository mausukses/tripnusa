<?php
session_start();
require_once 'config/database.php';
// Paksa login dulu
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
// ... sisa kode ...
include 'includes/header.php';

$booking = null;
$penumpang = [];
$error = '';

if (isset($_GET['kode']) && $_GET['kode']) {
    $kode = trim($_GET['kode']);
    
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE kode_booking=?");
    $stmt->bind_param("s", $kode);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
    
    if ($booking) {
        $sp = $conn->prepare("SELECT * FROM penumpang WHERE booking_id=?");
        $sp->bind_param("i", $booking['id']);
        $sp->execute();
        $penumpang = $sp->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $error = "Kode booking <b>" . htmlspecialchars($kode) . "</b> tidak ditemukan. Cek kembali kode Anda.";
    }
}
?>

<div class="container">
  <h2 class="section-title">🔍 Cek Booking</h2>
  
  <div class="card" style="max-width:520px; margin:auto;">
    <p style="color:#666; font-size:14px; margin-bottom:16px; text-align:center;">
      Masukkan kode booking Anda (contoh: <b>TRIP1234ABCD</b>) untuk melihat detail tiket.
    </p>
    <form method="GET">
      <div class="form-group">
        <label>Kode Booking</label>
        <input type="text" name="kode" placeholder="TRIPXXXXXXXX" required 
               value="<?= htmlspecialchars($_GET['kode'] ?? '') ?>" 
               style="text-transform:uppercase; letter-spacing:1px;">
      </div>
      <button type="submit" class="btn-primary">Cari Booking</button>
    </form>
  </div>

  <?php if ($error): ?>
    <div class="card" style="max-width:520px; margin:20px auto; background:#ffe0e0; border-left:4px solid #f44336;">
      <p style="color:#c00;"><?= $error ?></p>
    </div>
  <?php endif; ?>

  <?php if ($booking): ?>
    <div class="card" style="margin-top:24px;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
        <div>
          <div style="font-size:13px; color:#888;">KODE BOOKING</div>
          <div style="font-size:26px; font-weight:700; color:#1a5cff; letter-spacing:2px;">
            <?= $booking['kode_booking'] ?>
          </div>
        </div>
        <div>
          <?php if ($booking['status'] === 'paid'): ?>
            <span style="background:#4caf50; color:#fff; padding:6px 16px; border-radius:20px; font-weight:600; font-size:13px;">
              ✅ LUNAS
            </span>
          <?php else: ?>
            <span style="background:#ff9800; color:#fff; padding:6px 16px; border-radius:20px; font-weight:600; font-size:13px;">
              ⏳ PENDING
            </span>
          <?php endif; ?>
        </div>
      </div>

      <h3 style="color:#1a5cff; border-bottom:2px solid #eef2ff; padding-bottom:8px;">Detail Perjalanan</h3>
      <table style="width:100%; font-size:14px; border-collapse:collapse;">
        <tr><td style="padding:8px 0; color:#888; width:200px;">Nama Pemesan</td><td><b><?= htmlspecialchars($booking['nama_pemesan']) ?></b></td></tr>
        <tr><td style="padding:8px 0; color:#888;">Email</td><td><?= htmlspecialchars($booking['email']) ?></td></tr>
        <tr><td style="padding:8px 0; color:#888;">No. Telp</td><td><?= htmlspecialchars($booking['no_telp']) ?></td></tr>
        <tr><td style="padding:8px 0; color:#888;">Rute</td><td><b><?= htmlspecialchars($booking['rute']) ?></b></td></tr>
        <tr><td style="padding:8px 0; color:#888;">Terminal Asal</td><td><?= htmlspecialchars($booking['terminal_asal'] ?? '-') ?></td></tr>
        <tr><td style="padding:8px 0; color:#888;">Terminal Tujuan</td><td><?= htmlspecialchars($booking['terminal_tujuan'] ?? '-') ?></td></tr>
        <tr><td style="padding:8px 0; color:#888;">Arm Bus</td><td><?= htmlspecialchars($booking['arm_bus']) ?></td></tr>
        <tr><td style="padding:8px 0; color:#888;">Tanggal</td><td><b><?= date('d F Y', strtotime($booking['tanggal'])) ?></b></td></tr>
        <tr><td style="padding:8px 0; color:#888;">Kursi</td><td><b><?= $booking['kursi'] ?></b></td></tr>
        <tr><td style="padding:8px 0; color:#888;">Jumlah Tiket</td><td><?= $booking['jumlah_tiket'] ?> tiket</td></tr>
        <tr><td style="padding:8px 0; color:#888;">Total</td><td><b style="color:#00c2a8; font-size:18px;"><?= rupiah($booking['total_harga']) ?></b></td></tr>
      </table>

      <h3 style="color:#1a5cff; border-bottom:2px solid #eef2ff; padding-bottom:8px; margin-top:20px;">Daftar Penumpang</h3>
      <table style="width:100%; font-size:14px; border-collapse:collapse;">
        <tr style="background:#f9fbff;">
          <th style="padding:8px; text-align:left;">No</th>
          <th style="padding:8px; text-align:left;">Nama</th>
          <th style="padding:8px; text-align:left;">No. Telp</th>
        </tr>
        <?php foreach ($penumpang as $i => $p): ?>
          <tr>
            <td style="padding:8px; border-bottom:1px solid #eee;"><?= $i+1 ?></td>
            <td style="padding:8px; border-bottom:1px solid #eee;"><?= htmlspecialchars($p['nama']) ?></td>
            <td style="padding:8px; border-bottom:1px solid #eee;"><?= htmlspecialchars($p['no_telp']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>

      <div style="margin-top:24px; display:flex; gap:12px; flex-wrap:wrap;">
        <a href="tiket.php?kode=<?= $booking['kode_booking'] ?>" class="btn-primary" 
           style="flex:1; text-align:center; text-decoration:none; min-width:200px;">
          🎟️ Lihat Tiket & QR Code
        </a>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>