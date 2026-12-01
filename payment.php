<?php
session_start(); // <--- TAMBAHIN INI
require_once 'config/database.php';
if (!isset($_SESSION['booking'])) {
  header("Location: booking.php");
  exit;
}
$b = $_SESSION['booking'];
include 'includes/header.php';
?>

<div class="container">
  <h2 class="section-title">Pembayaran</h2>
  <div class="total-box">
    <h3>Total Pembayaran (<?= $b['jumlah'] ?> tiket)</h3>
    <div class="amount"><?= rupiah($b['total']) ?></div>
    <p style="margin-top:8px; opacity:.9; font-size:13px;">Kode Booking: <?= $b['kode'] ?></p>
  </div>

  <div class="card">
    <h3 style="margin-bottom:16px;">Detail Pesanan</h3>
    <div class="profile-info" style="max-width:100%;">
      <div class="row"><span>Nama</span><span><?= htmlspecialchars($b['nama']) ?></span></div>
      <div class="row"><span>Email</span><span><?= htmlspecialchars($b['email']) ?></span></div>
      <div class="row"><span>Rute</span><span><?= $b['rute'] ?></span></div>
      <div class="row"><span>Arm Bus</span><span><?= $b['arm'] ?></span></div>
      <div class="row"><span>Tanggal</span><span><?= date('d M Y', strtotime($b['tanggal'])) ?></span></div>
      <div class="row"><span>Jam Keberangkatan</span><span><?= htmlspecialchars($b['jam'] ?? '-') ?> WIB</span></div>
      <div class="row"><span>Kursi</span><span><?= $b['kursi'] ?></span></div>
    </div>

    <h3 style="margin:24px 0 14px;">Metode Pembayaran</h3>
    <div class="pay-method">
      <div class="pay-option" onclick="pilihMetode(this, 'DANA', '081234567890')">
        <div class="icon">💙</div>DANA
      </div>
      <div class="pay-option" onclick="pilihMetode(this, 'GoPay', '081298765432')">
        <div class="icon">💚</div>GoPay
      </div>
      <div class="pay-option" onclick="pilihMetode(this, 'BCA', '1234567890')">
        <div class="icon">🏦</div>BCA
      </div>
      <div class="pay-option" onclick="pilihMetode(this, 'QRIS', '')">
        <div class="icon">📱</div>QRIS
      </div>
    </div>

    <!-- Peringatan Merah -->
    <div id="peringatanMetode" style="display: none; background: #ffebee; color: #c62828; padding: 12px 16px; border-radius: 8px; border-left: 4px solid #f44336; margin-top: 20px; font-size: 14px; font-weight: 700;">
      <span style="font-weight: 900; font-size: 20px; margin-right: 5px; vertical-align: middle;">!</span> 
      <span style="vertical-align: middle;">Silakan pilih metode pembayaran terlebih dahulu!</span>
    </div>

    <div style="margin-top:24px; margin-bottom:10px;">
      <button type="button" class="btn-primary" onclick="tombolBayarDiklik()">BAYAR SEKARANG</button>
    </div>
  </div>
</div>

<!-- MODAL VA -->
<div class="modal-overlay" id="modalVA">
  <div class="modal">
    <h3>Pembayaran <span id="metodeText"></span></h3>
    <p style="color:#888; font-size:13px; margin-top:8px;">Transfer ke nomor berikut:</p>
    <div class="va-number" id="vaNumber"></div>
    <p style="font-size:13px; color:#888;">Setelah transfer, klik tombol di bawah</p>
    <form action="update_status.php" method="POST" style="margin-top:16px;">
    <input type="hidden" name="kode" value="<?= $b['kode'] ?>">
    <input type="hidden" name="metode" value="DANA">
    <button type="submit" class="btn-primary" style="width:100%;">✅ Saya Sudah Transfer</button>
</form>
  </div>
</div>

<!-- MODAL QRIS -->
<div class="modal-overlay" id="modalQRIS">
  <div class="modal">
    <h3>Scan QRIS</h3>
    <div class="qris-box">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=TRIPNUSA-<?= $b['kode'] ?>-<?= $b['total'] ?>" alt="QRIS">
    </div>
    <p style="font-size:13px; color:#888;">Scan dengan aplikasi apapun yang mendukung QRIS</p>
    <form action="update_status.php" method="POST" style="margin-top:16px;">
    <input type="hidden" name="kode" value="<?= $b['kode'] ?>">
    <input type="hidden" name="metode" value="QRIS">
    <button type="submit" class="btn-primary" style="width:100%;">✅ Simulasi Scan Berhasil</button>
</form>
  </div>
</div>

<!-- 🔥 MODAL CUSTOM (BUAT LOADING & SUKSES) -->
<div id="popupPeringatan" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9999999; justify-content:center; align-items:center; backdrop-filter: blur(3px);">
  <div style="background:#fff; padding:30px; border-radius:20px; max-width:400px; width:90%; text-align:center; box-shadow:0 15px 50px rgba(0,0,0,0.3);">
    <div id="modalIcon" style="font-size:60px; margin-bottom:15px;">⚠️</div>
    <h3 id="modalTitle" style="margin-bottom:10px; color:#1a5cff; font-size:24px;">Oops...</h3>
    <p id="modalText" style="color:#666; font-size:15px; margin-bottom:25px;">Silakan pilih metode pembayaran terlebih dahulu!</p>
    <button id="modalBtn" onclick="document.getElementById('popupPeringatan').style.display='none';" style="background:linear-gradient(135deg, #1a5cff, #00c2a8); color:#fff; border:none; padding:14px 24px; border-radius:10px; font-weight:600; font-size:15px; cursor:pointer; width:100%;">Oke, Mengerti</button>
  </div>
</div>

<script>
  let metodeTerpilih = null;
  let vaTerpilih = null;

  function pilihMetode(elemen, nama, va) {
    let semuaKotak = document.querySelectorAll('.pay-option');
    semuaKotak.forEach(function(kotak) { kotak.classList.remove('selected'); });
    elemen.classList.add('selected');
    metodeTerpilih = nama;
    vaTerpilih = va;
    
    // Sembunyiin peringatan merah kalau udah milih
    document.getElementById('peringatanMetode').style.display = 'none';
  }

  function tombolBayarDiklik() {
    if (document.activeElement) document.activeElement.blur();

    // Kalau belum milih, munculin teks merah
    if (!metodeTerpilih) {
      document.getElementById('peringatanMetode').style.display = 'block';
      return;
    }

    // Kalau udah milih, buka modal VA / QRIS
    if (metodeTerpilih === 'QRIS') {
      document.getElementById('modalQRIS').classList.add('show');
    } else {
      document.getElementById('metodeText').textContent = metodeTerpilih;
      document.getElementById('vaNumber').textContent = vaTerpilih;
      document.getElementById('modalVA').classList.add('show');
    }
  }

  function selesaiBayar() {
    // 1. Tutup modal VA/QRIS
    document.querySelectorAll('.modal-overlay').forEach(m => m.classList.remove('show'));

    // 2. Ambil elemen modal custom
    let overlay = document.getElementById('popupPeringatan');
    let icon = document.getElementById('modalIcon');
    let title = document.getElementById('modalTitle');
    let text = document.getElementById('modalText');
    let btn = document.getElementById('modalBtn');

    // 3. Ubah jadi Loading
    icon.innerText = '⏳';
    title.innerText = 'Memproses Pembayaran...';
    title.style.color = '#1a5cff';
    text.innerText = 'Mohon tunggu sebentar, sistem sedang memverifikasi.';
    btn.style.display = 'none';
    overlay.style.display = 'flex';

    // 4. Tembak API ke database
    fetch('update_status.php', {
      method: 'POST',
      headers: {'Content-Type':'application/x-www-form-urlencoded'},
      body: 'kode=<?= $b['kode'] ?>&metode=' + (metodeTerpilih || 'QRIS')
    })
    .then(res => res.text())
    .then(res => {
      console.log("Respon DB:", res);
      
       return fetch('send_email.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'kode=<?= $b['kode'] ?>'
    });

      // 5. Ubah jadi Sukses
      icon.innerText = '✅';
      title.innerText = 'Pembayaran Berhasil!';
      title.style.color = '#4caf50';
      text.innerHTML = 'Invoice telah dikirim ke email <b><?= htmlspecialchars($b['email']) ?></b>';
      
      btn.style.display = 'block';
      btn.innerText = 'Selesai';
      btn.style.background = '#4caf50';
      btn.onclick = function() {
          window.location.href = 'index.php';
      };
    })
    .catch(err => {
      icon.innerText = '❌';
      title.innerText = 'Gagal Memproses';
      title.style.color = '#f44336';
      text.innerText = 'Terjadi kesalahan sistem. Silakan coba lagi.';
      
      btn.style.display = 'block';
      btn.innerText = 'Tutup';
      btn.onclick = function() {
          overlay.style.display = 'none';
      };
    });
  }
</script>

<?php include 'includes/footer.php'; ?>