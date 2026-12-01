<?php
session_start();
include 'includes/header.php';
if (!isset($_SESSION['user'])) {
  echo "<div class='container'><div class='card' style='text-align:center;'>
    <h2>Anda belum login</h2>
    <p style='margin:16px 0; color:#888;'>Silakan login menggunakan Google terlebih dahulu.</p>
    <a href='login.php' class='btn-primary' style='display:inline-block; text-decoration:none; padding:12px 30px;'>Login dengan Google</a>
  </div></div>";
  include 'includes/footer.php';
  exit;
}
$u = $_SESSION['user'];
?>

<div class="container">
  <div class="card">
    <div class="profile-header">
      <img
        src="<?= $u['foto'] ?: 'https://ui-avatars.com/api/?name=' . urlencode($u['nama']) . '&background=1a5cff&color=fff&size=200' ?>">
      <h2><?= htmlspecialchars($u['nama']) ?></h2>
      <p style="color:#888;"><?= htmlspecialchars($u['email']) ?></p>
    </div>
    <div class="profile-info">
      <?php if ($u['role'] === 'admin' && !empty($u['id_admin'])): ?>
        <div class="row">
          <span>🆔 ID Admin</span>
          <span>
            <b
              style="background:#ffdd57; color:#7a5c00; padding:4px 12px; border-radius:20px; font-weight:700; letter-spacing:1px;">
              <?= htmlspecialchars($u['id_admin']) ?>
            </b>
          </span>
        </div>
      <?php endif; ?>

      <div class="row"><span>Nama Pengguna</span><span><?= htmlspecialchars($u['nama']) ?></span></div>
      <div class="row"><span>Email</span><span><?= htmlspecialchars($u['email']) ?></span></div>
      <?php if ($u['role'] === 'admin'): ?>
        <div class="row"><span>Role</span><span><span
              style="background:#1a5cff; color:#fff; padding:4px 10px; border-radius:10px; font-size:12px;">🔧
              ADMIN</span></span></div>
      <?php else: ?>
        <div class="row"><span>Role</span><span><span
              style="background:#888; color:#fff; padding:4px 10px; border-radius:10px; font-size:12px;">👤
              USER</span></span></div>
      <?php endif; ?>
      <div class="row"><span>Usia</span><span><?= $u['usia'] ?? '-' ?> tahun</span></div>
      <div class="row"><span>Bergabung</span><span><?= date('d M Y', strtotime($u['created_at'])) ?></span></div>
      <div class="row"><span>Nama Pengguna</span><span><?= htmlspecialchars($u['nama']) ?></span></div>
      <div class="row"><span>Email</span><span><?= htmlspecialchars($u['email']) ?></span></div>
      <div class="row"><span>ID Google</span><span><?= htmlspecialchars($u['google_id'] ?? '-') ?></span></div>
      <div class="row"><span>Bergabung</span><span><?= date('d M Y', strtotime($u['created_at'])) ?></span></div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>