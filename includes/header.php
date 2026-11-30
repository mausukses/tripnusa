<?php require_once __DIR__ . '/../config/database.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TRIPNUSA - Travel & Umroh Online</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
 
</head>

<body>
  <nav class="navbar">
    <div class="nav-container">
      <a href="index.php" class="logo">🌏 TRIP<span>NUSA</span></a>
      <button class="menu-toggle" onclick="toggleMenu()">☰</button>
      <ul class="nav-menu" id="navMenu">
        <li><a href="index.php">Beranda</a></li>

        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
          <!-- MENU ADMIN -->
          <li><a href="admin_booking.php">📋 Data Booking</a></li>
          <li><a href="promo.php">Promo</a></li>
          <li><a href="profile.php">Profile</a></li>
        <?php else: ?>
          <!-- MENU USER -->
          <li><a href="booking.php">Pemesanan</a></li>

          <?php if (isset($_SESSION['user'])): ?>
            <li><a href="cek_booking.php">Cek Booking</a></li>
          <?php endif; ?>

          <li><a href="promo.php">Promo</a></li>
          <li><a href="profile.php">Profile</a></li>
          <li><a href="inbox.php">📥 Inbox</a></li>

        <?php endif; ?>
      </ul>
      <div class="nav-right">
        <?php if (isset($_SESSION['user'])): ?>
          <img src="<?= $_SESSION['user']['foto'] ?: 'assets/img/default.png' ?>" class="avatar">
          <span><?= htmlspecialchars($_SESSION['user']['nama']) ?>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
              <small
                style="background:#ffdd57; color:#000; padding:2px 8px; border-radius:10px; font-size:10px; margin-left:6px;">
                <?= $_SESSION['user']['id_admin'] ?>
              </small>
            <?php endif; ?>
          </span>
          <a href="logout.php" class="btn-login">Logout</a>
        <?php else: ?>
          <a href="login.php" class="btn-login">🔐 Login</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>