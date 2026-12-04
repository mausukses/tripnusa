<?php
session_start();
require_once 'config/database.php'; // Panggil koneksi database lu
include 'includes/header.php';
?>

<section class="hero">
  <div class="slide slide1 active">
    <div class="slide-content">
      <h1>Jelajahi Nusantara Bersama TRIPNUSA</h1>
      <p>Pesan tiket bus & paket Umroh dengan mudah, cepat, dan aman.</p>
      <p>PESAN TIKET SEKARANG JANGAN SAMPAI TERLEWAT DISKONNYA</p>
      <a href="booking.php" class="btn-cta">Pesan Sekarang →</a>
    </div>
  </div>
  <div class="slide slide2">
    <div class="slide-content">
      <h1>Paket Umroh Terpercaya 2025</h1>
      <p>Perjalanan ibadah nyaman dengan arm & pemandu profesional.</p>
      <a href="promo.php" class="btn-cta">Lihat Promo →</a>
    </div>
  </div>
  <div class="slide slide3">
    <div class="slide-content">
      <h1>Diskon s/d 40% Tiket Bus</h1>
      <p>Rute Jawa, Sumatera, Bali — arm premium & harga terjangkau.</p>
      <a href="booking.php" class="btn-cta">Booking Sekarang →</a>
    </div>
  </div>
  <div class="dots">
    <span class="active" onclick="showSlide(0)"></span>
    <span onclick="showSlide(1)"></span>
    <span onclick="showSlide(2)"></span>
  </div>
</section>

<div class="container">
  <h2 class="section-title">Mengapa TRIPNUSA?</h2>
  <div class="promo-grid">
    <div class="card" style="text-align:center;">
      <div style="font-size:40px;">🚌</div>
      <h3>Arm Premium</h3>
      <p>Rosalia Indah, 27Trans, Agramas, Juragan99, Gunung Harta, Ramayana.</p>
    </div>
    <div class="card" style="text-align:center;">
      <div style="font-size:40px;">🕌</div>
      <h3>Paket Umroh</h3>
      <p>Perjalanan ibadah nyaman dengan fasilitas lengkap & bimbingan.</p>
    </div>
    <div class="card" style="text-align:center;">
      <div style="font-size:40px;">💳</div>
      <h3>Bayar Mudah</h3>
      <p>DANA, GoPay, BCA, dan QRIS. Konfirmasi instan ke email Anda.</p>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>