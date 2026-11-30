<?php
require_once 'config/database.php';

$kode = $_GET['kode'] ?? '';
if (!$kode) {
  header("Location: cek_booking.php");
  exit;
}

$stmt = $conn->prepare("SELECT * FROM bookings WHERE kode_booking=?");
$stmt->bind_param("s", $kode);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();
if (!$b) {
  die("Booking tidak ditemukan");
}

$sp = $conn->prepare("SELECT * FROM penumpang WHERE booking_id=?");
$sp->bind_param("i", $b['id']);
$sp->execute();
$penumpang = $sp->get_result()->fetch_all(MYSQLI_ASSOC);

// Data QR code
$qrData = "TRIPNUSA|{$b['kode_booking']}|{$b['rute']}|{$b['tanggal']}|{$b['kursi']}|" . count($penumpang) . "pax";
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrData);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tiket - <?= $b['kode_booking'] ?> - TRIPNUSA</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', Arial, sans-serif;
    }

    body {
      background: #f5f7fb;
      padding: 20px;
    }

    .toolbar {
      max-width: 700px;
      margin: auto auto 16px;
      display: flex;
      gap: 10px;
      justify-content: flex-end;
      flex-wrap: wrap;
    }

    .btn {
      padding: 10px 20px;
      border-radius: 10px;
      border: none;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      font-size: 14px;
      display: inline-block;
    }

    .btn-print {
      background: #1a5cff;
      color: #fff;
    }

    .btn-back {
      background: #eef2ff;
      color: #1a5cff;
    }

    .tiket {
      max-width: 700px;
      margin: auto;
      background: #fff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 6px 24px rgba(0, 0, 0, .08);
    }

    .tiket-header {
      background: linear-gradient(135deg, #1a5cff, #00c2a8);
      color: #fff;
      padding: 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }

    .tiket-header h1 {
      font-size: 22px;
    }

    .tiket-header .status {
      background: rgba(255, 255, 255, .25);
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
    }

    .tiket-body {
      padding: 28px;
    }

    .kode-box {
      text-align: center;
      background: #eef2ff;
      border-radius: 12px;
      padding: 16px;
      margin-bottom: 20px;
    }

    .kode-box .label {
      font-size: 12px;
      color: #666;
    }

    .kode-box .kode {
      font-size: 26px;
      font-weight: 700;
      color: #1a5cff;
      letter-spacing: 3px;
      margin-top: 4px;
    }

    .grid-info {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-bottom: 20px;
    }

    .info-item {
      background: #f9fbff;
      padding: 12px 14px;
      border-radius: 10px;
      border-left: 3px solid #1a5cff;
    }

    .info-item .lbl {
      font-size: 11px;
      color: #888;
      text-transform: uppercase;
      letter-spacing: .5px;
    }

    .info-item .val {
      font-size: 15px;
      font-weight: 600;
      margin-top: 4px;
    }

    .qr-section {
      text-align: center;
      padding: 20px;
      background: #f9fbff;
      border-radius: 12px;
      margin: 20px 0;
    }

    .qr-section img {
      border: 4px solid #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
    }

    .qr-section p {
      font-size: 12px;
      color: #666;
      margin-top: 10px;
    }

    .penumpang-list {
      margin-top: 20px;
    }

    .penumpang-list table {
      width: 100%;
      font-size: 13px;
      border-collapse: collapse;
    }

    .penumpang-list th {
      background: #eef2ff;
      padding: 10px;
      text-align: left;
      color: #1a5cff;
    }

    .penumpang-list td {
      padding: 10px;
      border-bottom: 1px solid #eee;
    }

    .footer-tiket {
      background: #f5f7fb;
      padding: 16px;
      text-align: center;
      font-size: 11px;
      color: #888;
    }

    .perforated {
      position: relative;
      height: 0;
      border-top: 2px dashed #ccc;
      margin: 20px 0;
    }

    .perforated::before,
    .perforated::after {
      content: '';
      position: absolute;
      top: -10px;
      width: 20px;
      height: 20px;
      background: #f5f7fb;
      border-radius: 50%;
    }

    .perforated::before {
      left: -10px;
    }

    .perforated::after {
      right: -10px;
    }

    @media (max-width:600px) {
      .grid-info {
        grid-template-columns: 1fr;
      }
    }

    @media print {
      body {
        background: #fff;
        padding: 0;
      }

      .toolbar {
        display: none;
      }

      .tiket {
        box-shadow: none;
        border-radius: 0;
        max-width: 100%;
      }
    }
  </style>
</head>

<body>

  <div class="toolbar">
    <a href="cek_booking.php?kode=<?= $b['kode_booking'] ?>" class="btn btn-back">← Kembali</a>
    <button class="btn btn-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
  </div>

  <div class="tiket">
    <div class="tiket-header">
      <div>
        <h1>🌏 TRIPNUSA</h1>
        <p style="font-size:12px; opacity:.9; margin-top:2px;">E-Ticket / Bukti Perjalanan</p>
      </div>
      <div class="status">
        <?= $b['status'] === 'paid' ? '✅ LUNAS' : '⏳ PENDING' ?>
      </div>
    </div>

    <div class="tiket-body">
      <div class="kode-box">
        <div class="label">KODE BOOKING</div>
        <div class="kode"><?= $b['kode_booking'] ?></div>
      </div>

      <div class="grid-info">
        <div class="info-item">
          <div class="lbl">Nama Pemesan</div>
          <div class="val"><?= htmlspecialchars($b['nama_pemesan']) ?></div>
        </div>
        <div class="info-item">
          <div class="lbl">Rute</div>
          <div class="val"><?= htmlspecialchars($b['rute']) ?></div>
        </div>
        <div class="info-item">
          <div class="lbl">Terminal Asal</div>
          <div class="val"><?= htmlspecialchars($b['terminal_asal'] ?? '-') ?></div>
        </div>
        <div class="info-item">
          <div class="lbl">Terminal Tujuan</div>
          <div class="val"><?= htmlspecialchars($b['terminal_tujuan'] ?? '-') ?></div>
        </div>
        <div class="info-item">
          <div class="lbl">Arm Bus</div>
          <div class="val"><?= htmlspecialchars($b['arm_bus']) ?></div>
        </div>
        <div class="info-item">
          <div class="lbl">Tanggal Keberangkatan</div>
          <div class="val"><?= date('d F Y', strtotime($b['tanggal'])) ?></div>
        </div>
        <div class="info-item">
          <div class="lbl">Jam Keberangkatan</div>
          <div class="val"><?= htmlspecialchars($b['jam_keberangkatan'] ?? '-') ?> WIB</div>
        </div>
        <div class="info-item">
          <div class="lbl">Nomor Kursi</div>
          <div class="val"><?= $b['kursi'] ?></div>
        </div>
        <div class="info-item">
          <div class="lbl">Jumlah Tiket</div>
          <div class="val"><?= $b['jumlah_tiket'] ?> orang</div>
        </div>
      </div>

      <div class="perforated"></div>

      <div class="qr-section">
        <p style="font-weight:600; color:#1a5cff; margin-bottom:12px;">SCAN QR CODE DI TERMINAL</p>
        <img src="<?= $qrUrl ?>" alt="QR Code Tiket">
        <p>Tunjukkan QR ini kepada petugas saat boarding</p>
      </div>

      <div class="penumpang-list">
        <h3 style="font-size:15px; margin-bottom:10px; color:#1a5cff;">Daftar Penumpang</h3>
        <table>
          <thead>
            <tr>
              <th style="width:40px;">No</th>
              <th>Nama Penumpang</th>
              <th>No. Telp</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($penumpang as $i => $p): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($p['nama']) ?></td>
                <td><?= htmlspecialchars($p['no_telp']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div
        style="margin-top:20px; padding:16px; background:linear-gradient(135deg,#1a5cff,#00c2a8); color:#fff; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
        <div>
          <div style="font-size:12px; opacity:.9;">TOTAL PEMBAYARAN</div>
          <div style="font-size:24px; font-weight:700;"><?= rupiah($b['total_harga']) ?></div>
        </div>
        <div style="text-align:right; font-size:12px; opacity:.9;">
          Metode<br>
          <b><?= htmlspecialchars($b['metode_pembayaran'] ?? '-') ?></b>
        </div>
      </div>

      <div
        style="margin-top:16px; padding:12px; background:#fff8e1; border-left:3px solid #ffc107; border-radius:6px; font-size:12px; color:#7a5c00;">
        ⚠️ <b>Harap datang 30 menit sebelum keberangkatan.</b> Tunjukkan e-ticket ini (digital atau cetak) kepada
        petugas.
      </div>
    </div>

    <div class="footer-tiket">
      © <?= date('Y') ?> TRIPNUSA Travel & Umroh Online — Terima kasih telah menggunakan layanan kami.
    </div>
  </div>

</body>

</html>