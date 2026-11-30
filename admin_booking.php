<?php
require_once 'config/database.php';

// Cek login & role admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

include 'includes/header.php';

// Filter
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$where = "WHERE 1=1";
$params = [];
$types = "";

if ($search) {
    $where .= " AND (kode_booking LIKE ? OR nama_pemesan LIKE ? OR email LIKE ?)";
    $s = "%$search%";
    $params[] = $s; $params[] = $s; $params[] = $s;
    $types .= "sss";
}
if ($status) {
    $where .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql = "SELECT * FROM bookings $where ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Statistik
$total = count($bookings);
$totalPaid = 0;
$totalRevenue = 0;
foreach ($bookings as $b) {
    if ($b['status'] === 'paid') { $totalPaid++; $totalRevenue += $b['total_harga']; }
}
?>

<div class="container" style="max-width:1200px;">
  <h2 class="section-title">📋 Dashboard Admin — Data Booking</h2>
  
  <!-- Info Admin -->
  <div class="card" style="margin-bottom:20px; background:linear-gradient(135deg,#1a5cff,#00c2a8); color:#fff;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <p style="font-size:12px; opacity:.9;">Login sebagai Admin</p>
        <h3 style="margin:4px 0;"><?= htmlspecialchars($_SESSION['user']['nama']) ?></h3>
        <p style="font-size:13px; opacity:.9;">ID Admin: <b><?= $_SESSION['user']['id_admin'] ?></b></p>
      </div>
      <div style="text-align:right;">
        <p style="font-size:12px; opacity:.9;"><?= date('d F Y') ?></p>
      </div>
    </div>
  </div>

  <!-- Statistik -->
  <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; margin-bottom:20px;">
    <div class="card" style="text-align:center; border-left:4px solid #1a5cff;">
      <div style="font-size:28px; font-weight:700; color:#1a5cff;"><?= $total ?></div>
      <div style="font-size:12px; color:#888; margin-top:4px;">Total Booking</div>
    </div>
    <div class="card" style="text-align:center; border-left:4px solid #4caf50;">
      <div style="font-size:28px; font-weight:700; color:#4caf50;"><?= $totalPaid ?></div>
      <div style="font-size:12px; color:#888; margin-top:4px;">Sudah Bayar</div>
    </div>
    <div class="card" style="text-align:center; border-left:4px solid #ff9800;">
      <div style="font-size:28px; font-weight:700; color:#ff9800;"><?= $total - $totalPaid ?></div>
      <div style="font-size:12px; color:#888; margin-top:4px;">Pending</div>
    </div>
    <div class="card" style="text-align:center; border-left:4px solid #00c2a8;">
      <div style="font-size:20px; font-weight:700; color:#00c2a8;"><?= rupiah($totalRevenue) ?></div>
      <div style="font-size:12px; color:#888; margin-top:4px;">Total Revenue</div>
    </div>
  </div>

  <!-- Filter -->
  <div class="card" style="margin-bottom:20px;">
    <form method="GET" style="display:flex; gap:12px; flex-wrap:wrap; align-items:end;">
      <div class="form-group" style="flex:1; min-width:200px; margin:0;">
        <label>Cari</label>
        <input type="text" name="search" placeholder="Kode booking / nama / email" 
               value="<?= htmlspecialchars($search) ?>">
      </div>
      <div class="form-group" style="min-width:150px; margin:0;">
        <label>Status</label>
        <select name="status">
          <option value="">Semua</option>
          <option value="paid" <?= $status=='paid'?'selected':'' ?>>✅ Lunas</option>
          <option value="pending" <?= $status=='pending'?'selected':'' ?>>⏳ Pending</option>
        </select>
      </div>
      <button type="submit" class="btn-primary" style="width:auto; padding:12px 24px;">🔍 Filter</button>
      <a href="admin_booking.php" class="btn-secondary" style="padding:12px 24px; text-decoration:none;">Reset</a>
    </form>
  </div>

  <!-- Tabel Booking -->
  <div class="card" style="overflow-x:auto;">
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
      <thead>
        <tr style="background:#eef2ff;">
          <th style="padding:12px; text-align:left;">Kode</th>
          <th style="padding:12px; text-align:left;">Pemesan</th>
          <th style="padding:12px; text-align:left;">Rute</th>
          <th style="padding:12px; text-align:left;">Arm</th>
          <th style="padding:12px; text-align:left;">Tanggal</th>
          <th style="padding:12px; text-align:center;">Kursi</th>
          <th style="padding:12px; text-align:center;">Tiket</th>
          <th style="padding:12px; text-align:right;">Total</th>
          <th style="padding:12px; text-align:center;">Status</th>
          <th style="padding:12px; text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($bookings)): ?>
          <tr><td colspan="10" style="padding:40px; text-align:center; color:#888;">
            📭 Belum ada bookingan masuk.
          </td></tr>
        <?php else: ?>
          <?php foreach ($bookings as $b): ?>
            <tr style="border-bottom:1px solid #eee;">
              <td style="padding:10px;">
                <b style="color:#1a5cff;"><?= $b['kode_booking'] ?></b>
              </td>
              <td style="padding:10px;">
                <div><?= htmlspecialchars($b['nama_pemesan']) ?></div>
                <small style="color:#888;"><?= htmlspecialchars($b['email']) ?></small>
              </td>
              <td style="padding:10px; font-size:12px;"><?= htmlspecialchars($b['rute']) ?></td>
              <td style="padding:10px; font-size:12px;"><?= htmlspecialchars($b['arm_bus']) ?></td>
              <td style="padding:10px; font-size:12px;">
                <?= date('d M Y', strtotime($b['tanggal'])) ?>
              </td>
              <td style="padding:10px; text-align:center;">
                <span style="background:#eef2ff; padding:4px 8px; border-radius:6px; font-weight:600; color:#1a5cff;">
                  <?= $b['kursi'] ?>
                </span>
              </td>
              <td style="padding:10px; text-align:center;"><?= $b['jumlah_tiket'] ?></td>
              <td style="padding:10px; text-align:right; font-weight:600;">
                <?= rupiah($b['total_harga']) ?>
              </td>
              <td style="padding:10px; text-align:center;">
                <?php if ($b['status'] === 'paid'): ?>
                  <span style="background:#4caf50; color:#fff; padding:4px 10px; border-radius:20px; font-size:11px;">LUNAS</span>
                <?php else: ?>
                  <span style="background:#ff9800; color:#fff; padding:4px 10px; border-radius:20px; font-size:11px;">PENDING</span>
                <?php endif; ?>
              </td>
              <td style="padding:10px; text-align:center;">
                <a href="tiket.php?kode=<?= $b['kode_booking'] ?>" target="_blank" 
                   style="background:#1a5cff; color:#fff; padding:6px 12px; border-radius:6px; text-decoration:none; font-size:11px;">
                  👁️ Detail
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/footer.php'; ?>