<?php
$host = "mysql";
$user = "root";
$pass = "password";
$db   = "tripnusa";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

session_start();

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

/**
 * Cek apakah armada pada rute+tanggal tertentu masih ada kursi kosong
 * Return: ['full' => bool, 'sisa' => int, 'alternatif' => array]
 */
function cekKursiTersedia($conn, $rute, $arm, $tanggal, $jumlah = 1) {
    // Ambil kursi terisi
    $q = $conn->prepare("SELECT nomor_kursi FROM kursi_terisi WHERE rute=? AND arm_bus=? AND tanggal=?");
    $q->bind_param("sss", $rute, $arm, $tanggal);
    $q->execute();
    $res = $q->get_result();
    $terisi = 0;
    while ($res->fetch_assoc()) $terisi++;
    
    $sisa = 40 - $terisi;
    $isFull = $sisa < $jumlah;
    
    $alternatif = [];
    if ($isFull) {
        // Cari arm lain di rute+tanggal yang sama
        $q2 = $conn->prepare("
            SELECT a.arm, (40 - COALESCE(COUNT(k.nomor_kursi), 0)) AS sisa 
            FROM (SELECT 'Rosalia Indah' AS arm UNION SELECT '27Trans' UNION SELECT 'Agramas' 
                  UNION SELECT 'Juragan99' UNION SELECT 'Gunung Harta' UNION SELECT 'Ramayana') a
            LEFT JOIN kursi_terisi k 
              ON k.arm_bus = a.arm AND k.rute = ? AND k.tanggal = ?
            WHERE a.arm != ?
            GROUP BY a.arm
            HAVING sisa >= ?
            ORDER BY sisa DESC
        ");
        $q2->bind_param("sssi", $rute, $tanggal, $arm, $jumlah);
        $q2->execute();
        $res2 = $q2->get_result();
        while ($r = $res2->fetch_assoc()) {
            $alternatif[] = $r;
        }
        
        // Kalau semua arm full, cari tanggal lain (hari berikutnya)
        if (empty($alternatif)) {
            for ($d = 1; $d <= 7; $d++) {
                $tglAlt = date('Y-m-d', strtotime($tanggal . " +$d days"));
                $q3 = $conn->prepare("SELECT COUNT(*) AS terisi FROM kursi_terisi WHERE rute=? AND arm_bus=? AND tanggal=?");
                $q3->bind_param("sss", $rute, $arm, $tglAlt);
                $q3->execute();
                $r3 = $q3->get_result()->fetch_assoc();
                if ((40 - $r3['terisi']) >= $jumlah) {
                    $alternatif[] = [
                        'tanggal' => $tglAlt,
                        'sisa' => 40 - $r3['terisi'],
                        'arm' => $arm
                    ];
                    break;
                }
            }
        }
    }
    
    return [
        'full' => $isFull,
        'sisa' => max(0, $sisa),
        'terisi' => $terisi,
        'alternatif' => $alternatif
    ];
}
?>