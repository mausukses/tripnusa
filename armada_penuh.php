<?php
require_once 'config/database.php';


$rute = $_GET['rute'] ?? '';
$arm = $_GET['arm'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';
$jumlah = (int) ($_GET['jumlah'] ?? 1);

$info = cekKursiTersedia($conn, $rute, $arm, $tanggal, $jumlah);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Armada Penuh - TRIPNUSA</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .full-container {
            max-width: 720px;
            margin: 40px auto;
            padding: 20px;
        }

        .full-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 0, 0, .12);
            text-align: center;
        }

        .full-header {
            background: linear-gradient(135deg, #f44336, #e91e63);
            padding: 40px 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .full-header::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, .1);
            border-radius: 50%;
            top: -100px;
            right: -50px;
        }

        .full-header::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, .08);
            border-radius: 50%;
            bottom: -80px;
            left: -30px;
        }

        .full-icon {
            font-size: 70px;
            margin-bottom: 12px;
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .full-header h1 {
            font-size: 24px;
            margin-bottom: 8px;
            position: relative;
            z-index: 2;
        }

        .full-header p {
            opacity: 0.95;
            font-size: 14px;
            position: relative;
            z-index: 2;
        }

        .full-body {
            padding: 30px;
        }

        .info-box {
            background: #f9fbff;
            border-left: 4px solid #1a5cff;
            border-radius: 10px;
            padding: 16px;
            text-align: left;
            margin-bottom: 24px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 14px;
        }

        .info-row span:first-child {
            color: #888;
        }

        .info-row span:last-child {
            font-weight: 600;
            color: #222;
        }

        .progress-bar {
            background: #eef2ff;
            height: 12px;
            border-radius: 10px;
            overflow: hidden;
            margin: 16px 0;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #f44336, #e91e63);
            border-radius: 10px;
            width:
                <?= round(($info['terisi'] / 40) * 100) ?>
                %;
            transition: width 1s ease;
        }

        .progress-text {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #888;
            margin-bottom: 4px;
        }

        .section-title-small {
            font-size: 16px;
            font-weight: 700;
            color: #1a5cff;
            text-align: left;
            margin-bottom: 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid #eef2ff;
        }

        .alternatif-grid {
            display: grid;
            gap: 12px;
            text-align: left;
        }

        .alternatif-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #eef2ff, #e0f7f4);
            padding: 16px;
            border-radius: 12px;
            border: 2px solid transparent;
            transition: all .3s;
            text-decoration: none;
            color: inherit;
        }

        .alternatif-item:hover {
            border-color: #1a5cff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 92, 255, .15);
        }

        .alternatif-info h4 {
            font-size: 15px;
            color: #1a5cff;
            margin-bottom: 2px;
        }

        .alternatif-info p {
            font-size: 12px;
            color: #666;
        }

        .alternatif-btn {
            background: #1a5cff;
            color: #fff;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-back-booking {
            display: block;
            margin-top: 24px;
            background: #eef2ff;
            color: #1a5cff;
            padding: 14px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all .3s;
        }

        .btn-back-booking:hover {
            background: #1a5cff;
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="full-container">
        <div class="full-card">

            <div class="full-header">
                <div class="full-icon">🚫</div>
                <h1>Armada Penuh!</h1>
                <p>Maaf, kursi untuk pilihan Anda sudah habis</p>
            </div>

            <div class="full-body">

                <!-- Info detail -->
                <div class="info-box">
                    <div class="info-row">
                        <span>🚏 Rute</span>
                        <span><?= htmlspecialchars($rute) ?></span>
                    </div>
                    <div class="info-row">
                        <span>🚌 Armada</span>
                        <span><?= htmlspecialchars($arm) ?></span>
                    </div>
                    <div class="info-row">
                        <span>📅 Tanggal</span>
                        <span><?= date('d F Y', strtotime($tanggal)) ?></span>
                    </div>
                    <div class="info-row">
                        <span>🎫 Jumlah Tiket</span>
                        <span><?= $jumlah ?> orang</span>
                    </div>
                </div>

                <!-- Progress bar okupansi -->
                <div class="progress-text">
                    <span>Keterisian Kursi</span>
                    <span><?= $info['terisi'] ?> / 40 kursi</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>

                <!-- Rekomendasi alternatif -->
                <?php if (!empty($info['alternatif'])): ?>
                    <div style="margin-top:28px;">
                        <div class="section-title-small">✨ Rekomendasi Alternatif</div>
                        <div class="alternatif-grid">
                            <?php foreach ($info['alternatif'] as $alt):
                                $url = "booking.php?" . http_build_query([
                                    'rute' => $rute,
                                    'arm' => $alt['arm'] ?? $arm,
                                    'tanggal' => $alt['tanggal'] ?? $tanggal,
                                    'terminal_asal' => $_GET['terminal_asal'] ?? '',
                                    'terminal_tujuan' => $_GET['terminal_tujuan'] ?? ''
                                ]);
                                ?>
                                <a href="<?= $url ?>" class="alternatif-item">
                                    <div class="alternatif-info">
                                        <?php if (isset($alt['tanggal'])): ?>
                                            <h4>📅 <?= date('d F Y', strtotime($alt['tanggal'])) ?></h4>
                                            <p>Armada <?= htmlspecialchars($alt['arm']) ?> · Sisa <?= $alt['sisa'] ?> kursi</p>
                                        <?php else: ?>
                                            <h4>🚌 <?= htmlspecialchars($alt['arm']) ?></h4>
                                            <p>Armada lain di tanggal yang sama · Sisa <?= $alt['sisa'] ?> kursi</p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="alternatif-btn">Pilih →</div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div
                        style="margin-top:24px; padding:20px; background:#fff3e0; border-radius:12px; color:#7a5c00; font-size:13px; text-align:left;">
                        💡 <b>Tips:</b> Coba pilih tanggal lain atau hubungi customer service kami di <b>0812-3456-7890</b>
                        untuk ketersediaan khusus.
                    </div>
                <?php endif; ?>

                <a href="booking.php" class="btn-back-booking" onclick="clearForm()">← Kembali ke Form Pemesanan</a>

            </div>
        </div>
    </div>
    <script>
        // Bersihin Session Storage HANYA kalau user klik "Kembali ke Form" (bukan pilih rekomendasi)
        document.querySelectorAll('.alternatif-item').forEach(link => {
            link.addEventListener('click', function (e) {
                // Kalo pindah lewat rekomendasi, biarin data form tetap kesimpen
                // Biar form booking ngebaca data yang tadi
            });
        });
        function clearForm() {
    // Hapus data yang kesimpen kalau user milih balik ke form (mulai dari awal)
    sessionStorage.removeItem('tripnusa_nama');
    sessionStorage.removeItem('tripnusa_email');
    sessionStorage.removeItem('tripnusa_telp');
    sessionStorage.removeItem('tripnusa_terminal_asal');
    sessionStorage.removeItem('tripnusa_terminal_tujuan');
    sessionStorage.removeItem('tripnusa_penumpang');
}
    </script>
</body>

</html>