<?php
session_start(); // <--- TAMBAHIN INI
require_once 'config/database.php';
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}
if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}
include 'includes/header.php';

$ruteList = [
  "Jakarta - Surabaya",
  "Jakarta - Yogyakarta",
  "Jakarta - Bali",
  "Bandung - Semarang",
  "Surabaya - Malang",
  "Medan - Padang",
  "Jakarta - Solo",
  "Surabaya - Denpasar",
  "Umroh - Jakarta - Jeddah",
  "Umroh - Surabaya - Madinah"
];
$armList = ["Rosalia Indah", "27Trans", "Agramas", "Juragan99", "Gunung Harta", "Ramayana"];

// Data Terminal per Rute
$dataTerminal = [
  "Jakarta - Surabaya" => [
    "asal" => ["Terminal Pulo Gebang, Jakarta", "Terminal Kampung Rambutan, Jakarta"],
    "tujuan" => ["Terminal Purabaya (Bungurasih), Surabaya"]
  ],
  "Jakarta - Yogyakarta" => [
    "asal" => ["Terminal Pulo Gebang, Jakarta", "Terminal Kampung Rambutan, Jakarta"],
    "tujuan" => ["Terminal Giwangan, Yogyakarta"]
  ],
  "Jakarta - Bali" => [
    "asal" => ["Terminal Pulo Gebang, Jakarta"],
    "tujuan" => ["Terminal Mengwi, Bali"]
  ],
  "Bandung - Semarang" => [
    "asal" => ["Terminal Leuwi Panjang, Bandung"],
    "tujuan" => ["Terminal Terboyo, Semarang"]
  ],
  "Surabaya - Malang" => [
    "asal" => ["Terminal Purabaya (Bungurasih), Surabaya"],
    "tujuan" => ["Terminal Arjosari, Malang"]
  ],
  "Medan - Padang" => [
    "asal" => ["Terminal Amplas, Medan"],
    "tujuan" => ["Terminal Batoh, Aceh"] // Bisa disesuaiin
  ],
  "Jakarta - Solo" => [
    "asal" => ["Terminal Pulo Gebang, Jakarta"],
    "tujuan" => ["Terminal Tirtonadi, Solo"]
  ],
  "Surabaya - Denpasar" => [
    "asal" => ["Terminal Purabaya (Bungurasih), Surabaya"],
    "tujuan" => ["Terminal Mengwi, Bali"]
  ],
  "Jakarta - Jeddah" => [
    "asal" => ["Bandara Soekarno-Hatta (JKT)"],
    "tujuan" => ["Bandara Jeddah (Arab Saudi)"]
  ],
  "Surabaya - Madinah" => [
    "asal" => ["Terminal Purabaya (Bungurasih), Surabaya"],
    "tujuan" => ["Bandara Madinah (Arab Saudi)"]
  ]
];
// Encode ke JSON biar bisa dibaca JavaScript
$dataTerminalJson = json_encode($dataTerminal);

$terminalAsal = [
  "Terminal Pulo Gebang, Jakarta",
  "Terminal Kampung Rambutan, Jakarta",
  "Terminal Tanjung Priok, Jakarta",
  "Terminal Leuwi Panjang, Bandung",
  "Terminal Purabaya (Bungurasih), Surabaya",
  "Terminal Tirtonadi, Solo",
  "Terminal Giwangan, Yogyakarta",
  "Terminal Amplas, Medan",
  "Terminal Mengwi, Bali",
  "Terminal Arjosari, Malang",
  "Bandara Soekarno-Hatta (JKT)",
  "Bandara Jeddah (Arab Saudi)",
  "Bandara Madinah (Arab Saudi)"
];

$terminalTujuan = [
  "Terminal Pulo Gebang, Jakarta",
  "Terminal Kampung Rambutan, Jakarta",
  "Terminal Leuwi Panjang, Bandung",
  "Terminal Purabaya (Bungurasih), Surabaya",
  "Terminal Tirtonadi, Solo",
  "Terminal Giwangan, Yogyakarta",
  "Terminal Amplas, Medan",
  "Terminal Mengwi, Bali",
  "Terminal Arjosari, Malang",
  "Terminal Batoh, Aceh",
  "Bandara Soekarno-Hatta (JKT)",
  "Bandara Jeddah (Arab Saudi)",
  "Bandara Madinah (Arab Saudi)"
];

// Prefill dari URL (promo)
$ruteSelected = $_GET['rute'] ?? $ruteList[0];
$terminalAsalSelected = $_GET['terminal_asal'] ?? '';
$terminalTujuanSelected = $_GET['terminal_tujuan'] ?? '';
$armSelected = $_GET['arm'] ?? 'Rosalia Indah';
$promoTitle = $_GET['promo'] ?? '';
$tglSelected = $_GET['tanggal'] ?? date('Y-m-d');

?>

<div class="container">
  <h2 class="section-title">Form Pemesanan Tiket</h2>
  <?php if ($promoTitle): ?>
    <div
      style="background:linear-gradient(135deg,#ffdd57,#ff9800);color:#7a5c00;padding:14px 20px;border-radius:10px;margin-bottom:16px;font-weight:600;font-size:14px;">
      🎉 Anda memesan <b>Promo: <?= htmlspecialchars($promoTitle) ?></b>
    </div>
  <?php endif; ?>
  <form action="process_booking.php" method="POST" class="card" id="formBooking">
    <div class="grid-2">
      <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
      <div class="form-group">
        <label>No. Telepon</label>
        <input type="tel" name="no_telp" required>
      </div>
      <div class="form-group">
        <label>Pilih Rute Tujuan</label>
        <select name="rute" id="rute" required onchange="updateTerminal()">
          <?php foreach ($ruteList as $r): ?>
            <option value="<?= $r ?>" <?= $r == $ruteSelected ? 'selected' : '' ?>><?= $r ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <!-- Terminal Asal -->
      <div class="form-group">
        <label>🚏 Terminal Keberangkatan</label>
        <select name="terminal_asal" id="terminalAsal" required>
          <option value="">-- Pilih Rute Dulu --</option>
        </select>
      </div>

      <!-- Terminal Tujuan -->
      <div class="form-group">
        <label>🏁 Terminal Tujuan</label>
        <select name="terminal_tujuan" id="terminalTujuan" required>
          <option value="">-- Pilih Rute Dulu --</option>
        </select>
      </div>
      <div class="form-group">
        <label>Pilih Arm Bus</label>
        <select name="arm_bus" id="armBus" required>
          <?php foreach ($armList as $a): ?>
            <option value="<?= $a ?>" <?= $a == $armSelected ? 'selected' : '' ?>><?= $a ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>⏰ Jam Keberangkatan</label>
        <select name="jam_berangkat" required>
          <option value="">-- Pilih Jam --</option>
          <option value="06:00:00">06:00 WIB (Pagi)</option>
          <option value="08:00:00">08:00 WIB (Pagi)</option>
          <option value="10:00:00">10:00 WIB (Siang)</option>
          <option value="13:00:00">13:00 WIB (Siang)</option>
          <option value="15:00:00">15:00 WIB (Sore)</option>
          <option value="17:00:00">17:00 WIB (Sore)</option>
          <option value="19:00:00">19:00 WIB (Malam)</option>
          <option value="21:00:00">21:00 WIB (Malam)</option>
        </select>
      </div>
      <!-- Notifikasi ketersediaan -->
      <div id="infoKursi"
        style="display:none; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:13px; font-weight:600;">
      </div>
      <div class="form-group">
        <label>Tanggal Keberangkatan</label>
        <input type="date" name="tanggal" id="tgl" value="<?= $tglSelected ?>" required min="<?= date('Y-m-d') ?>">
      </div>
    </div>
    <h3 style="margin-top:24px; margin-bottom:12px;">Data Penumpang</h3>
    <div id="penumpangList">
      <div class="penumpang-item">
        <div class="grid-2">
          <div class="form-group"><label>Nama Penumpang 1</label><input type="text" name="penumpang_nama[]" required>
          </div>
          <div class="form-group"><label>No. Telp</label><input type="tel" name="penumpang_telp[]" required></div>
        </div>
      </div>
    </div>
    <button type="button" class="btn-secondary" onclick="addPenumpang()">+ Tambah Penumpang</button>

    <div style="margin-top:24px;">
      <button type="submit" class="btn-primary">NEXT →</button>
    </div>
  </form>
</div>

<script>
  function reloadSeat() {
    const rute = document.getElementById('rute').value;
    const arm = document.getElementById('armBus').value;
    const tgl = document.getElementById('tgl').value;

    const infoEl = document.getElementById('infoKursi');
    infoEl.style.display = 'none';

    fetch(`get_kursi.php?rute=${encodeURIComponent(rute)}&arm=${encodeURIComponent(arm)}&tanggal=${tgl}`)
      .then(res => res.json())
      .then(data => {
        const terisi = data.kursi_terisi.length;
        const sisa = 40 - terisi;

        infoEl.style.display = 'block';

        if (sisa === 0) {
          infoEl.style.background = 'linear-gradient(135deg,#ffebee,#ffcdd2)';
          infoEl.style.color = '#c62828';
          infoEl.style.borderLeft = '4px solid #f44336';
          infoEl.innerHTML = `🚫 <b>Armada penuh!</b> Semua kursi sudah terisi. Silakan pilih tanggal/armada lain.`;
        } else if (sisa <= 5) {
          infoEl.style.background = 'linear-gradient(135deg,#fff3e0,#ffe0b2)';
          infoEl.style.color = '#e65100';
          infoEl.style.borderLeft = '4px solid #ff9800';
          infoEl.innerHTML = `⚠️ <b>Hampir penuh!</b> Sisa ${sisa} kursi lagi. Buruan pesan!`;
        } else {
          infoEl.style.background = 'linear-gradient(135deg,#e8f5e9,#c8e6c9)';
          infoEl.style.color = '#2e7d32';
          infoEl.style.borderLeft = '4px solid #4caf50';
          infoEl.innerHTML = `✅ <b>Tersedia!</b> ${sisa} kursi kosong untuk armada ini.`;
        }
      })
      .catch(err => console.error(err));
  }

  function addPenumpang() {
    const list = document.getElementById('penumpangList');
    const count = list.children.length + 1;
    if (count > 5) return alert('Maksimal 5 penumpang.');
    const div = document.createElement('div');
    div.className = 'penumpang-item';
    div.innerHTML = `
      <div class="grid-2">
        <div class="form-group"><label>Nama Penumpang ${count}</label><input type="text" name="penumpang_nama[]" required></div>
        <div class="form-group"><label>No. Telp</label><input type="tel" name="penumpang_telp[]" required></div>
      </div>`;
    list.appendChild(div);
  }
  // ==========================================
  // 🛡️ PELINDUNG FORM TRIPNUSA (ANTI-RESET)
  // ==========================================
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formBooking');
    if (!form) return;

    // 1. DAFTAR KOLOM YANG MAU DISIMPAN
    const fields = ['nama', 'email', 'no_telp', 'terminal_asal', 'terminal_tujuan', 'arm_bus', 'tanggal'];

    // 2. RESTORE DATA (Pas halaman selesai loading)
    fields.forEach(name => {
      const saved = sessionStorage.getItem('tripnusa_' + name);
      if (saved) {
        const el = form.querySelector(`[name="${name}"]`);
        if (el) el.value = saved;
      }
    });

    // Restore Data Penumpang
    const savedPenumpang = sessionStorage.getItem('tripnusa_penumpang');
    if (savedPenumpang) {
      try {
        const arr = JSON.parse(savedPenumpang);
        const list = document.getElementById('penumpangList');
        if (arr.length > 1) { // Kalau lebih dari 1, render ulang
          list.innerHTML = '';
          arr.forEach((p, i) => {
            const div = document.createElement('div');
            div.className = 'penumpang-item';
            div.innerHTML = `
                          <div class="grid-2">
                              <div class="form-group"><label>Nama Penumpang ${i + 1}</label>
                                  <input type="text" name="penumpang_nama[]" value="${p.nama || ''}" required>
                              </div>
                              <div class="form-group"><label>No. Telp</label>
                                  <input type="tel" name="penumpang_telp[]" value="${p.telp || ''}" required>
                              </div>
                          </div>`;
            list.appendChild(div);
          });
        } else if (arr.length === 1) {
          // Kalau cuma 1, isi form penumpang pertama
          const inputs = list.querySelectorAll('input');
          if (inputs[0]) inputs[0].value = arr[0].nama || '';
          if (inputs[1]) inputs[1].value = arr[0].telp || '';
        }
      } catch (e) { console.error('Gagal restore penumpang', e); }
    }

    // 3. AUTO-SAVE (Setiap kali user ngetik / milih)
    form.addEventListener('input', () => {
      fields.forEach(name => {
        const el = form.querySelector(`[name="${name}"]`);
        if (el) sessionStorage.setItem('tripnusa_' + name, el.value);
      });

      // Simpan penumpang
      const names = form.querySelectorAll('[name="penumpang_nama[]"]');
      const telps = form.querySelectorAll('[name="penumpang_telp[]"]');
      const arr = [];
      names.forEach((el, i) => {
        arr.push({ nama: el.value, telp: telps[i] ? telps[i].value : '' });
      });
      sessionStorage.setItem('tripnusa_penumpang', JSON.stringify(arr));
    });

    // 4. BERSIHKAN DATA (Pas form di-submit ke payment)
    form.addEventListener('submit', () => {
      fields.forEach(name => sessionStorage.removeItem('tripnusa_' + name));
      sessionStorage.removeItem('tripnusa_penumpang');
    });
  });

  // Simpan data sebelum submit / pindah halaman
  document.getElementById('formBooking').addEventListener('submit', function () {
    sessionStorage.setItem('tripnusa_nama', document.querySelector('[name="nama"]').value);
    sessionStorage.setItem('tripnusa_email', document.querySelector('[name="email"]').value);
    sessionStorage.setItem('tripnusa_telp', document.querySelector('[name="no_telp"]').value);

    // Simpan penumpang
    const names = document.querySelectorAll('[name="penumpang_nama[]"]');
    const telps = document.querySelectorAll('[name="penumpang_telp[]"]');
    const arr = [];
    names.forEach((el, i) => arr.push({ nama: el.value, telp: telps[i].value }));
    sessionStorage.setItem('tripnusa_penumpang', JSON.stringify(arr));
  });

  // Data Terminal dari PHP
  const dataTerminal = <?= $dataTerminalJson ?>;

  function updateTerminal() {
    const rute = document.getElementById('rute').value;
    const asalSelect = document.getElementById('terminalAsal');
    const tujuanSelect = document.getElementById('terminalTujuan');

    // Kosongin dulu
    asalSelect.innerHTML = '<option value="">-- Pilih Terminal Asal --</option>';
    tujuanSelect.innerHTML = '<option value="">-- Pilih Terminal Tujuan --</option>';

    if (rute && dataTerminal[rute]) {
      // Isi Terminal Asal
      dataTerminal[rute].asal.forEach(function (terminal) {
        const opt = document.createElement('option');
        opt.value = terminal;
        opt.textContent = terminal;
        asalSelect.appendChild(opt);
      });

      // Isi Terminal Tujuan
      dataTerminal[rute].tujuan.forEach(function (terminal) {
        const opt = document.createElement('option');
        opt.value = terminal;
        opt.textContent = terminal;
        tujuanSelect.appendChild(opt);
      });
    }
  }

  // Jalanin otomatis pas halaman pertama kali dibuka (kalau rute udah kepilih dari promo)
  document.addEventListener('DOMContentLoaded', function () {
    updateTerminal();
  });

</script>

<?php include 'includes/footer.php'; ?>