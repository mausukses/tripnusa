<?php include 'includes/header.php'; 

// Data promo — setiap promo punya rute, terminal, arm & harga
$promos = [
  [
    "judul" => "Jakarta - Bali",
    "diskon" => "Diskon 40%",
    "harga" => 450000,
    "harga_asli" => 750000,
    "rute" => "Jakarta - Bali",
    "terminal_asal" => "Terminal Pulo Gebang, Jakarta",
    "terminal_tujuan" => "Terminal Mengwi, Bali",
    "arm" => "Agramas",
    "img" => "https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=800"
  ],
  [
    "judul" => "Jakarta - Yogyakarta",
    "diskon" => "Diskon 25%",
    "harga" => 180000,
    "harga_asli" => 240000,
    "rute" => "Jakarta - Yogyakarta",
    "terminal_asal" => "Terminal Kampung Rambutan, Jakarta",
    "terminal_tujuan" => "Terminal Giwangan, Yogyakarta",
    "arm" => "27Trans",
    "img" => "https://images.unsplash.com/photo-1565019011521-b0575cbb57b3?w=800"
  ],
  [
    "judul" => "Umroh 9 Hari",
    "diskon" => "Diskon 15%",
    "harga" => 21250000,
    "harga_asli" => 25000000,
    "rute" => "Umroh - Jakarta - Jeddah",
    "terminal_asal" => "Bandara Soekarno-Hatta (Umroh)",
    "terminal_tujuan" => "Bandara Juanda (Umroh)",
    "arm" => "Rosalia Indah",
    "img" => "https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?w=800"
  ],
  [
    "judul" => "Surabaya - Malang",
    "diskon" => "Diskon 30%",
    "harga" => 70000,
    "harga_asli" => 100000,
    "rute" => "Surabaya - Malang",
    "terminal_asal" => "Terminal Purabaya (Bungurasih), Surabaya",
    "terminal_tujuan" => "Terminal Arjosari, Malang",
    "arm" => "Gunung Harta",
    "img" => "https://images.unsplash.com/photo-1596423731181-b6a7b9b7d2e0?w=800"
  ],
  [
    "judul" => "Medan - Padang",
    "diskon" => "Diskon 20%",
    "harga" => 200000,
    "harga_asli" => 250000,
    "rute" => "Medan - Padang",
    "terminal_asal" => "Terminal Amplas, Medan",
    "terminal_tujuan" => "Terminal Batoh, Aceh",
    "arm" => "Ramayana",
    "img" => "https://images.unsplash.com/photo-1509316785289-025f5b846b35?w=800"
  ],
  [
    "judul" => "Umroh 12 Hari VIP",
    "diskon" => "Diskon 10%",
    "harga" => 31500000,
    "harga_asli" => 35000000,
    "rute" => "Umroh - Surabaya - Madinah",
    "terminal_asal" => "Bandara Juanda (Umroh)",
    "terminal_tujuan" => "Bandara Soekarno-Hatta (Umroh)",
    "arm" => "Rosalia Indah",
    "img" => "https://images.unsplash.com/photo-1537449333749-e2ae4ec4bf2e?w=800"
  ]
];
?>

<div class="container">
  <h2 class="section-title">🔥 Promo Menarik</h2>
  <div class="promo-grid">
    <?php foreach ($promos as $p): 
      // Bikin URL booking dengan data promo ter-prefill
      $params = http_build_query([
        'rute' => $p['rute'],
        'terminal_asal' => $p['terminal_asal'],
        'terminal_tujuan' => $p['terminal_tujuan'],
        'arm' => $p['arm'],
        'promo' => $p['judul']
      ]);
      $linkBooking = "booking.php?" . $params;
    ?>
      <div class="promo-card">
        <img src="<?= $p['img'] ?>" alt="<?= $p['judul'] ?>">
        <div class="promo-body">
          <h3><?= $p['judul'] ?></h3>
          <p style="color:#666; font-size:13px;"><?= $p['diskon'] ?></p>
          <div class="promo-price">
            <?= rupiah($p['harga']) ?> <s><?= rupiah($p['harga_asli']) ?></s>
          </div>
          <a href="<?= $linkBooking ?>" class="btn-primary" 
             style="display:block; text-align:center; text-decoration:none; padding:10px;">
            🎫 Pesan Sekarang
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>