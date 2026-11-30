<?php
require_once 'config/database.php';
session_start();

$kode = $_POST['kode'] ?? '';
$metode = $_POST['metode'] ?? 'QRIS';

if ($kode) {
    // 1. Update status di database jadi PAID
    $stmt = $conn->prepare("UPDATE bookings SET status='paid', metode_pembayaran=? WHERE kode_booking=?");
    $stmt->bind_param("ss", $metode, $kode);
    $stmt->execute();
    
    // 2. LANGSUNG TEMBAK SEND_EMAIL.PHP PAKE CURL (Atau panggil langsung)
    // Karena kita udah di PHP, kita bisa langsung eksekusi script send_email.php
    $_POST['kode'] = $kode; // Set variabel buat send_email.php
    include 'send_email.php'; 
    
    // 3. Hapus session biar gak nyangkut
    unset($_SESSION['booking']);
}

// 4. Lempar ke halaman sukses
header("Location: index.php?status=success");
exit;
?>