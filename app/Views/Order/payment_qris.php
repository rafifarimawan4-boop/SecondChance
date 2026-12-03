<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pembayaran QRIS – SecondChance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/payment-qris.css') ?>">
  <style>
    .pay-status-box { display:flex; align-items:center; gap:14px; padding:18px 20px; border-radius:14px; background:#F5F4FC; border:1px solid #E2E0F0; margin-bottom:20px; }
    .pay-status-box .pulse { width:14px; height:14px; border-radius:50%; background:#F59E0B; flex-shrink:0; animation:payPulse 1.4s ease-in-out infinite; }
    .pay-status-box h4 { margin:0 0 2px; font-size:15px; }
    .pay-status-box p { margin:0; font-size:13px; color:#6B6580; }
    .pay-detail { border:1px solid #E2E0F0; border-radius:14px; padding:16px 20px; margin-bottom:20px; }
    .pay-detail .row { display:flex; justify-content:space-between; font-size:14px; padding:6px 0; }
    .pay-detail .row.total { border-top:1px dashed #E2E0F0; margin-top:6px; padding-top:12px; font-weight:700; }
    @keyframes payPulse { 0%,100% { opacity:1; transform:scale(1); } 50% { opacity:.4; transform:scale(.8); } }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-inner">
    <a href="<?= base_url('dashboard') ?>" class="nav-logo">SecondChance</a>
    <div class="nav-links">
      <a href="<?= base_url('dashboard') ?>" class="nav-link active">Marketplace</a>
      <a href="<?= base_url('orders') ?>" class="nav-link">My Order</a>
      <a href="<?= base_url('help') ?>" class="nav-link">Help</a>
        <?php if (session()->get('user_role') === 'penjual'): ?><a href="<?= base_url('seller') ?>" class="nav-link">Seller Studio</a><?php elseif (session()->get('user_role') === 'admin'): ?><a href="<?= base_url('admin') ?>" class="nav-link">Panel Admin</a><?php endif; ?>
    </div>
    <div class="nav-right">
      <div class="search-bar">
        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" placeholder="Search treasures..." />
      </div>
      <a href="<?= base_url('orders') ?>" class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
      </a>
      <a href="<?= base_url('profile') ?>" class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </a>
    </div>
  </div>
</nav>

<!-- MAIN -->
<main class="payment-page">
  <div class="payment-container">

    <!-- Header -->
    <div class="payment-header">
      <a href="<?= base_url('orders') ?>" class="btn-back-pay">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
      </a>
      <div>
        <h1>Pembayaran</h1>
        <p>Order #<?= esc($order['kode_order']) ?> · <?= esc($produk['nama_produk']) ?></p>
      </div>
    </div>

    <div class="payment-grid">

      <!-- ═══ KOLOM KIRI: QR CODE ═══ -->
      <div class="qris-card">

        <div class="order-status-badge" id="statusBadge">Menunggu Pembayaran</div>

        <div class="order-total">
          <div class="amount">Rp <?= number_format($order['total'], 0, ',', '.') ?></div>
          <div class="order-id">Order ID: #<?= esc($order['kode_order']) ?></div>
        </div>

        <!-- QR Code dari Midtrans -->
        <div class="qr-wrapper">
          <img src="<?= esc($qrUrl, 'attr') ?>" alt="QRIS Code" id="qrImage" width="220" height="220" />
          <div class="qr-corner-br"></div>
          <div class="qr-corner-bl"></div>
        </div>

        <div class="qr-label">
          <h4>Scan to Pay via QRIS</h4>
          <p>Works with GoPay, OVO, Dana, ShopeePay, and all Mobile Banking</p>
        </div>

        <div class="wallet-logos">
          <span class="wallet-chip">GoPay</span>
          <span class="wallet-chip">OVO</span>
          <span class="wallet-chip">Dana</span>
          <span class="wallet-chip">ShopeePay</span>
          <span class="wallet-chip">M-Banking</span>
        </div>

        <a href="<?= esc($qrUrl, 'attr') ?>" target="_blank" rel="noopener" class="btn-save-qr">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Buka / Simpan QR Code
        </a>

        <!-- Timer -->
        <div class="timer-box" style="width:100%">
          <span class="timer-label">⏱ Batas waktu pembayaran</span>
          <span class="timer-count" id="timer">--:--:--</span>
        </div>

        <!-- Cara bayar -->
        <div class="cara-bayar">
          <h4>Cara Membayar</h4>
          <div class="step-list">
            <div class="step-item">
              <div class="step-num">1</div>
              <div class="step-text">Buka aplikasi pembayaran pilihanmu (Gopay, OVO, ShopeePay, Dana, atau Mobile Banking).</div>
            </div>
            <div class="step-item">
              <div class="step-num">2</div>
              <div class="step-text">Pilih menu <strong>Scan QR</strong> atau <strong>Bayar</strong> di dalam aplikasi tersebut.</div>
            </div>
            <div class="step-item">
              <div class="step-num">3</div>
              <div class="step-text">Arahkan kamera ke QR Code di atas, atau unggah gambar QR yang sudah kamu simpan.</div>
            </div>
            <div class="step-item">
              <div class="step-num">4</div>
              <div class="step-text">Periksa detail pembayaran lalu masukkan PIN aplikasi untuk menyelesaikan transaksi.</div>
            </div>
          </div>
        </div>

      </div><!-- .qris-card -->

      <!-- ═══ KOLOM KANAN: STATUS PEMBAYARAN OTOMATIS ═══ -->
      <div class="upload-card">

        <div class="pay-status-box" id="payStatusBox">
          <div class="pulse" id="payPulse"></div>
          <div>
            <h4 id="payStatusTitle">Menunggu pembayaran</h4>
            <p id="payStatusText">Halaman ini otomatis berubah setelah pembayaranmu terdeteksi. Tidak perlu upload bukti.</p>
          </div>
        </div>

        <div class="pay-detail">
          <div class="row"><span>Harga Barang</span><span>Rp <?= number_format($order['harga'], 0, ',', '.') ?></span></div>
          <div class="row"><span>Biaya Layanan</span><span>Rp <?= number_format($order['biaya_admin'], 0, ',', '.') ?></span></div>
          <div class="row total"><span>Total Bayar</span><span>Rp <?= number_format($order['total'], 0, ',', '.') ?></span></div>
        </div>

        <div class="action-banner">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
            <line x1="12" y1="9" x2="12" y2="13"/>
            <line x1="12" y1="17" x2="12.01" y2="17"/>
          </svg>
          <div class="action-banner-text">
            <h5>Bayar sesuai nominal</h5>
            <p>Scan QR di samping dan bayar sesuai total di atas. QR hanya berlaku sekali dan akan kedaluwarsa pada batas waktu yang tertera.</p>
          </div>
        </div>

        <button type="button" class="btn-kirim" id="btnCek" style="margin-top:16px;">
          Cek Status Pembayaran
        </button>

        <p class="fine-print">
          Pembayaran diverifikasi otomatis oleh Midtrans. Kalau sudah membayar tapi status belum berubah,
          tunggu beberapa saat lalu tekan tombol di atas atau hubungi penjual.
        </p>

      </div><!-- .upload-card -->

    </div><!-- .payment-grid -->
  </div>
</main>

<!-- FOOTER -->
<?= view('Partials/footer') ?>

<!-- Success Overlay -->
<div class="success-overlay" id="successOverlay">
  <div class="success-popup">
    <div class="success-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="36" height="36"><polyline points="20 6 9 17 4 12"/></svg>
    </div>
    <h3>Pembayaran Berhasil!</h3>
    <p>Pembayaranmu sudah kami terima. Penjual akan segera memproses pesananmu.</p>
    <a href="<?= base_url('orders') ?>" class="btn-to-orders" id="btnToOrders">Lihat My Orders</a>
  </div>
</div>

<script>
const STATUS_URL = '<?= base_url('payment/status/' . $order['kode_order']) ?>';
let sisaDetik = <?= (int) $sisaDetik ?>;
let selesai = false;

// ── Hitung mundur (sisa waktu dihitung server, jadi tidak bergantung jam perangkat)
const timerEl = document.getElementById('timer');
function renderTimer() {
  const s = Math.max(0, sisaDetik);
  const h = String(Math.floor(s / 3600)).padStart(2, '0');
  const m = String(Math.floor((s % 3600) / 60)).padStart(2, '0');
  const d = String(s % 60).padStart(2, '0');
  timerEl.textContent = h + ':' + m + ':' + d;
}
renderTimer();
setInterval(() => {
  if (sisaDetik > 0) sisaDetik--;
  renderTimer();
  if (sisaDetik === 0 && !selesai) {
    document.getElementById('payStatusTitle').textContent = 'Waktu pembayaran habis';
    document.getElementById('payStatusText').textContent = 'Memeriksa status terakhir ke Midtrans...';
  }
}, 1000);

// ── Cek status ke server (server yang menghubungi Midtrans)
async function cekStatus(manual) {
  if (selesai) return;
  const btn = document.getElementById('btnCek');
  if (manual) { btn.disabled = true; btn.textContent = 'Memeriksa...'; }

  try {
    const res = await fetch(STATUS_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    if (res.status === 401) { window.location.href = '<?= base_url('login') ?>'; return; }
    const data = await res.json();

    if (data.paid) {
      selesai = true;
      document.getElementById('successOverlay').classList.add('show');
      setTimeout(() => { window.location.href = data.redirect || '<?= base_url('orders') ?>'; }, 2500);
      return;
    }
    if (data.cancelled) {
      selesai = true;
      alert('Waktu pembayaran habis atau pembayaran dibatalkan. Order ini dibatalkan.');
      window.location.href = data.redirect || '<?= base_url('orders') ?>';
      return;
    }
    if (manual) alert('Pembayaran belum terdeteksi. Coba lagi beberapa saat setelah membayar.');
  } catch (e) {
    console.error(e);
    if (manual) alert('Gagal memeriksa status. Periksa koneksi internetmu.');
  } finally {
    if (manual) { btn.disabled = false; btn.textContent = 'Cek Status Pembayaran'; }
  }
}

document.getElementById('btnCek').addEventListener('click', () => cekStatus(true));
setInterval(() => cekStatus(false), 4000);
</script>

</body>
</html>
