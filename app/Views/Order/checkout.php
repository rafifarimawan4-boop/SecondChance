<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Payment Details – SecondChance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/checkout.css') ?>">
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
      <button class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
      </button>
      <button class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      </button>
      <button class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
      </button>
      <a href="<?= base_url('profile') ?>" class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </a>
    </div>
  </div>
</nav>

<!-- MAIN -->
<main class="checkout-main">
  <div class="checkout-container">

    <!-- Page header -->
    <div class="checkout-header">
      <a href="javascript:history.back()" class="btn-back-checkout">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
      </a>
      <div>
        <h1>Payment Details</h1>
        <p>Complete your purchase for Order #<?= esc($kodeOrder) ?></p>
      </div>
    </div>

    <form action="<?= base_url('beli/konfirmasi') ?>" method="post" id="checkoutForm">
      <?= csrf_field() ?>
      <input type="hidden" name="produk_id"   value="<?= $produk['id'] ?>" />
      <input type="hidden" name="kode_order"  value="<?= esc($kodeOrder) ?>" />
      <input type="hidden" name="metode_bayar" id="metodeBayarInput" value="qris" />

      <div class="checkout-grid">

        <!-- ═══ KOLOM KIRI ═══ -->
        <div class="checkout-left">

          <!-- Order detail card -->
          <div class="order-card">
            <div class="order-card-header">
              <div>
                <p class="order-number">ORDER #<?= esc($kodeOrder) ?></p>
                <h3>Detail Pesanan</h3>
              </div>
              <span class="status-badge">Menunggu Pembayaran</span>
            </div>

            <!-- Produk info -->
            <div class="produk-row">
              <div class="produk-thumb">
                <?php if (!empty($produk['foto_utama'])): ?>
                  <img src="<?= base_url('assets/img/produk/' . esc($produk['foto_utama'])) ?>"
                       alt="<?= esc($produk['nama_produk']) ?>"
                       onerror="this.style.display='none'" />
                <?php else: ?>
                  <div class="thumb-placeholder">📦</div>
                <?php endif; ?>
              </div>
              <div class="produk-info">
                <h4><?= esc($produk['nama_produk']) ?></h4>
                <p>Bekas <?= esc($produk['kondisi']) ?> • Polimedia</p>
                <span class="produk-harga">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></span>
              </div>
            </div>

            <div class="order-divider"></div>

            <!-- Rincian harga -->
            <div class="harga-rincian">
              <div class="harga-row">
                <span>Harga Barang</span>
                <span>Rp <?= number_format($produk['harga'], 0, ',', '.') ?></span>
              </div>
              <div class="harga-row">
                <span>Biaya Layanan</span>
                <span>Rp <?= number_format($biayaLayanan, 0, ',', '.') ?></span>
              </div>
              <div class="harga-row">
                <span>Promo Khusus</span>
                <span>Rp 0</span>
              </div>
              <div class="harga-row harga-total">
                <span>Total Tagihan</span>
                <span class="total-val">Rp <?= number_format($produk['harga'] + $biayaLayanan, 0, ',', '.') ?></span>
              </div>
            </div>
          </div>

        </div>

        <!-- ═══ KOLOM KANAN ═══ -->
        <div class="checkout-right">

          <!-- Pilih metode pembayaran -->
          <div class="metode-section">
            <h3>Pilih Metode Pembayaran</h3>

            <!-- QRIS -->
            <label class="metode-option active" id="opt-qris" onclick="pilihMetode('qris')">
              <div class="metode-icon purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="22" height="22"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3m0 4h4m-4 0v-4m-3 4h-1"/></svg>
              </div>
              <div class="metode-info">
                <h4>QRIS Application</h4>
                <p>Bayar via e-wallet (Gopay, OVO, Dana) atau M-Banking.</p>
                <div class="metode-tags">
                  <span class="tag-green">✓ Aman</span>
                  <span class="tag-blue">🔒 Escrow</span>
                </div>
              </div>
              <div class="metode-radio" id="radio-qris">
                <div class="radio-inner active"></div>
              </div>
            </label>

            <!-- COD -->
            <label class="metode-option" id="opt-cod" onclick="pilihMetode('cod')">
              <div class="metode-icon gray">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="22" height="22"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
              </div>
              <div class="metode-info">
                <h4>COD Kampus</h4>
                <p>Ketemuan langsung di area kampus Polimedia Jakarta atau di tempat yang kamu mau.</p>
                <div class="metode-tags">
                  <span class="tag-gold">★ Special for seller rating >4.0</span>
                </div>
              </div>
              <div class="metode-radio" id="radio-cod">
                <div class="radio-inner"></div>
              </div>
            </label>
          </div>

          <!-- Konfirmasi -->
          <p class="syarat-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Dengan menekan tombol, kamu menyetujui syarat & ketentuan transaksi.
          </p>

          <button type="submit" class="btn-konfirmasi">
            Konfirmasi & Lanjutkan
          </button>

        </div>
      </div>
    </form>

  </div>
</main>

<!-- FOOTER -->
  <?= view('partials/footer') ?>

<script>
function pilihMetode(metode) {
  // Reset semua
  document.querySelectorAll('.metode-option').forEach(o => o.classList.remove('active'));
  document.querySelectorAll('.radio-inner').forEach(r => r.classList.remove('active'));

  // Aktifkan yang dipilih
  document.getElementById('opt-' + metode).classList.add('active');
  document.getElementById('radio-' + metode).querySelector('.radio-inner').classList.add('active');
  document.getElementById('metodeBayarInput').value = metode;
}
</script>

</body>
</html>