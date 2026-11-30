<?php
// 1. Panggil Composer (Sama kayak punya dosen)
require __DIR__ . '/vendor/autoload.php';
require_once 'config/database.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// 2. Tangkap Kode Booking dari payment.php
$kode = $_POST['kode'] ?? '';

if (empty($kode)) {
    die("ERROR: Kode booking tidak ditemukan.");
}

// 3. Ambil Data Booking dari Database
$stmt = $conn->prepare("SELECT * FROM bookings WHERE kode_booking=?");
$stmt->bind_param("s", $kode);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();

if (!$b) {
    die("ERROR: Data booking tidak ada di database.");
}

// 4. Ambil Data Penumpang
$sp = $conn->prepare("SELECT * FROM penumpang WHERE booking_id=?");
$sp->bind_param("i", $b['id']);
$sp->execute();
$penumpang = $sp->get_result()->fetch_all(MYSQLI_ASSOC);

// 5. Siapin Variabel untuk Template
$penumpangList = '';
foreach ($penumpang as $i => $p) {
    $no = $i + 1;
    $penumpangList .= "<tr>
        <td style='padding:8px;border-bottom:1px solid #eee;'>$no</td>
        <td style='padding:8px;border-bottom:1px solid #eee;'>" . htmlspecialchars($p['nama']) . "</td>
        <td style='padding:8px;border-bottom:1px solid #eee;'>" . htmlspecialchars($p['no_telp']) . "</td>
    </tr>";
}

$total = "Rp " . number_format($b['total_harga'], 0, ',', '.');
$tanggal = date('d F Y', strtotime($b['tanggal']));
$qrData = "TRIPNUSA|{$b['kode_booking']}|{$b['rute']}|{$b['tanggal']}|{$b['kursi']}";
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=" . urlencode($qrData);
$linkCetak = "http://localhost/tripnusa/tiket.php?kode=" . $b['kode_booking'];

// 6. Template HTML Invoice
$htmlBody = "
<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'></head>
<body style='font-family:Arial,sans-serif;background:#f5f7fb;padding:20px;margin:0;'>
  <div style='max-width:600px;margin:auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,.08);'>
    <div style='background:linear-gradient(135deg,#1a5cff,#00c2a8);padding:30px;text-align:center;color:#fff;'>
      <h1 style='margin:0;font-size:26px;'>🌏 TRIPNUSA</h1>
      <p style='margin:8px 0 0;font-size:14px;opacity:.9;'>Invoice Pemesanan Tiket</p>
    </div>
    <div style='padding:30px;'>
      <p style='font-size:15px;'>Halo <b>" . htmlspecialchars($b['nama_pemesan']) . "</b>,</p>
      <p style='color:#666;font-size:14px;line-height:1.6;'>Terima kasih telah memesan tiket di <b>TRIPNUSA</b>. Berikut detail pemesanan Anda:</p>
      <div style='background:#eef2ff;border-radius:10px;padding:16px;margin:20px 0;text-align:center;'>
        <div style='font-size:12px;color:#666;'>KODE BOOKING</div>
        <div style='font-size:24px;font-weight:700;color:#1a5cff;letter-spacing:2px;'>{$b['kode_booking']}</div>
      </div>
      <h3 style='color:#1a5cff;border-bottom:2px solid #eef2ff;padding-bottom:8px;'>Detail Perjalanan</h3>
      <table style='width:100%;font-size:14px;border-collapse:collapse;'>
        <tr><td style='padding:8px 0;color:#888;width:180px;'>Rute</td><td style='padding:8px 0;'><b>" . htmlspecialchars($b['rute']) . "</b></td></tr>
        <tr><td style='padding:8px 0;color:#888;'>Arm Bus</td><td style='padding:8px 0;'>" . htmlspecialchars($b['arm_bus']) . "</td></tr>
        <tr><td style='padding:8px 0;color:#888;'>Tanggal Keberangkatan</td><td style='padding:8px 0;'><b>$tanggal</b></td></tr>
        <tr><td style='padding:8px 0;color:#888;'>Jam Keberangkatan</td><td style='padding:8px 0;'><b>" . htmlspecialchars($b['jam_keberangkatan'] ?? '-') . " WIB</b></td></tr>
        <tr><td style='padding:8px 0;color:#888;'>Nomor Kursi</td><td style='padding:8px 0;'><b>{$b['kursi']}</b></td></tr>
        <tr><td style='padding:8px 0;color:#888;'>Jumlah Tiket</td><td style='padding:8px 0;'>{$b['jumlah_tiket']} tiket</td></tr>
        <tr><td style='padding:8px 0;color:#888;'>Status</td><td style='padding:8px 0;'><span style='background:#4caf50;color:#fff;padding:4px 10px;border-radius:20px;font-size:12px;'>LUNAS</span></td></tr>
      </table>
      <h3 style='color:#1a5cff;border-bottom:2px solid #eef2ff;padding-bottom:8px;margin-top:24px;'>Daftar Penumpang</h3>
      <table style='width:100%;font-size:14px;border-collapse:collapse;'>
        <tr style='background:#f9fbff;'>
          <th style='padding:8px;text-align:left;'>No</th>
          <th style='padding:8px;text-align:left;'>Nama</th>
          <th style='padding:8px;text-align:left;'>No. Telp</th>
        </tr>
        $penumpangList
      </table>
      <div style='background:linear-gradient(135deg,#1a5cff,#00c2a8);color:#fff;padding:20px;border-radius:10px;text-align:center;margin-top:24px;'>
        <div style='font-size:13px;opacity:.9;'>TOTAL PEMBAYARAN</div>
        <div style='font-size:28px;font-weight:700;margin-top:4px;'>$total</div>
      </div>
      <h3 style='color:#1a5cff;border-bottom:2px solid #eef2ff;padding-bottom:8px;margin-top:24px;'>QR Code Tiket</h3>
      <div style='text-align:center;padding:20px;background:#f9fbff;border-radius:12px;margin-top:12px;'>
        <img src='$qrUrl' alt='QR Code' style='border:4px solid #fff;border-radius:10px;'>
        <p style='font-size:12px;color:#666;margin-top:8px;'>Tunjukkan QR ini kepada petugas saat boarding</p>
        <a href='$linkCetak' style='display:inline-block;background:#1a5cff;color:#fff;padding:12px 24px;border-radius:8px;text-decoration:none;font-weight:600;margin-top:12px;'>
          🎟️ Lihat & Cetak E-Ticket
        </a>
      </div>
    </div>
    <div style='background:#f5f7fb;padding:20px;text-align:center;color:#888;font-size:12px;'>
      © " . date('Y') . " TRIPNUSA Travel & Umroh Online<br>
      Email ini dikirim otomatis, mohon tidak dibalas.
    </div>
  </div>
</body>
</html>
";

// 7. KONFIGURASI SMTP (Sama kayak punya dosen)
$smtpHost = 'smtp.gmail.com';
$smtpPort = 587;
$smtpUsername = 'benayayoyada34@gmail.com'; 
$smtpPassword = 'tpzo nfjr dbku twep'; // 🔥 UDAH GUA GANTI PAKE PUNYA LU
$fromEmail = 'benayayoyada34@gmail.com'; 
$fromName = 'TRIPNUSA Travel';

// 8. EKSEKUSI KIRIM
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUsername;
    $mail->Password = $smtpPassword;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $smtpPort;
    $mail->CharSet = 'UTF-8';

    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($b['email'], $b['nama_pemesan']); // PENERIMA: Email User yang pesen
    $mail->Subject = "🎫 Invoice TRIPNUSA - {$b['kode_booking']}";
    $mail->Body = $htmlBody;
    $mail->AltBody = "Invoice TRIPNUSA\nKode: {$b['kode_booking']}\nRute: {$b['rute']}\nTotal: $total";
    $mail->isHTML(true);

        $mail->send();
    // echo "sent"; // Matiin ini biar gak ngerusak header redirect
} catch (Exception $e) {
    // echo "gagal: " . $mail->ErrorInfo; // Matiin ini juga
    file_put_contents('email_error.log', $mail->ErrorInfo, FILE_APPEND);
}
?>