<?php
session_start();
require_once 'config/database.php';

// 1. CEK METHOD (Harus di paling atas)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
    header("Location: booking.php"); 
    exit; 
}

// 2. AMBIL DATA DARI FORM
$nama = $_POST['nama'];
$email = $_POST['email'];
$telp = $_POST['no_telp'];
$rute = $_POST['rute'];
$terminal_asal = $_POST['terminal_asal'];
$terminal_tujuan = $_POST['terminal_tujuan'];
$arm = $_POST['arm_bus'];
$tanggal = $_POST['tanggal'];
$jam_berangkat = $_POST['jam_berangkat'];
$metode = $_POST['metode_pembayaran'] ?? 'Transfer Bank'; 
$penumpangNama = $_POST['penumpang_nama'] ?? []; 
$penumpangTelp = $_POST['penumpang_telp'] ?? [];

if (empty($penumpangNama)) {
    die("<script>alert('Isi minimal 1 penumpang!');history.back();</script>");
}

$jumlah = count($penumpangNama);
// Daftar Harga Sesuai Rute
$daftarHarga = [
    "Jakarta - Surabaya"      => 250000,
    "Jakarta - Yogyakarta"    => 180000,
    "Jakarta - Bali"          => 450000,
    "Bandung - Semarang"      => 150000,
    "Surabaya - Malang"       => 70000,
    "Medan - Padang"          => 200000,
    "Jakarta - Solo"          => 160000,
    "Surabaya - Denpasar"     => 350000,
    "Umroh - Jakarta - Jeddah" => 15000000,
    "Umroh - Surabaya - Madinah" => 14500000
];

// Ambil harga berdasarkan rute yang dipilih user
$hargaPerTiket = $daftarHarga[$rute] ?? 250000; // Kalau rute gak ada di list, default 250rb
$total = $hargaPerTiket * $jumlah;
$kode = "TRIP" . strtoupper(bin2hex(random_bytes(4)));
$status = 'pending'; // Set status awal

// 3. AUTO-ASSIGN KURSI RANDOM
$kursiTerisi = [];
$q = $conn->prepare("SELECT nomor_kursi FROM kursi_terisi WHERE rute=? AND arm_bus=? AND tanggal=?");
$q->bind_param("sss", $rute, $arm, $tanggal);
$q->execute();
$res = $q->get_result();
while ($r = $res->fetch_assoc()) $kursiTerisi[] = (int)$r['nomor_kursi'];

$kursiKosong = [];
for ($i = 1; $i <= 40; $i++) {
    if (!in_array($i, $kursiTerisi)) $kursiKosong[] = $i;
}

if (count($kursiKosong) < $jumlah) {
    // Redirect ke halaman Armada Penuh
    $params = http_build_query([
        'rute' => $rute,
        'arm' => $arm,
        'tanggal' => $tanggal,
        'jumlah' => $jumlah,
        'terminal_asal' => $terminal_asal,
        'terminal_tujuan' => $terminal_tujuan
    ]);
    header("Location: armada_penuh.php?$params");
    exit;
}

shuffle($kursiKosong);
$kursiPilihan = array_slice($kursiKosong, 0, $jumlah);
sort($kursiPilihan);
$kursiString = implode(',', $kursiPilihan);

$status = 'pending';
$userId = $_SESSION['user']['id'] ?? 0; // Ambil ID user yang login

$stmt = $conn->prepare("INSERT INTO bookings 
  (user_id, kode_booking, nama_pemesan, email, no_telp, rute, terminal_asal, terminal_tujuan, arm_bus, tanggal, jam_berangkat, kursi, jumlah_tiket, total_harga, metode_pembayaran, status) 
  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

// Hapus baris bind_param yang pake huruf s dan i, ganti pake cara ajaib ini:
$stmt->bind_param(str_repeat('s', count([$userId, $kode, $nama, $email, $telp, $rute, $terminal_asal, $terminal_tujuan, $arm, $tanggal, $jam_berangkat, $kursiString, $jumlah, $total, $metode, $status])), 
  $userId, $kode, $nama, $email, $telp, 
  $rute, $terminal_asal, $terminal_tujuan, 
  $arm, $tanggal, $jam_berangkat, $kursiString, $jumlah, $total, $metode, $status
);
$stmt->execute();
$bookingId = $conn->insert_id;

// 5. SIMPAN PENUMPANG
$sp = $conn->prepare("INSERT INTO penumpang (booking_id, nama, no_telp) VALUES (?,?,?)");
for ($i = 0; $i < count($penumpangNama); $i++) {
  $n = $penumpangNama[$i]; 
  $t = $penumpangTelp[$i] ?? '';
  $sp->bind_param("iss", $bookingId, $n, $t);
  $sp->execute();
}

// 6. SIMPAN KURSI TERISI
$sk = $conn->prepare("INSERT INTO kursi_terisi (rute, arm_bus, tanggal, nomor_kursi) VALUES (?,?,?,?)");
foreach ($kursiPilihan as $k) {
  $sk->bind_param("sssi", $rute, $arm, $tanggal, $k);
  $sk->execute();
}

// 7. SIMPAN KE SESSION UNTUK PAYMENT
$_SESSION['booking'] = [
  'kode' => $kode, 
  'nama' => $nama, 
  'email' => $email,
  'rute' => $rute,
  'terminal_asal' => $terminal_asal,
  'terminal_tujuan' => $terminal_tujuan,
  'arm' => $arm, 
  'tanggal' => $tanggal,
  'jam' => $jam_berangkat,
  'kursi' => $kursiString, 
  'jumlah' => $jumlah, 
  'total' => $total
];

header("Location: payment.php");
exit;