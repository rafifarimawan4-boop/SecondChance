<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Order Berhasil – SecondChance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
  <style>
    .sukses-page {
      min-height: calc(100vh - 60px);
      display: flex; align-items: center; justify-content: center;
      padding: 40px 24px;
      background: var(--bg);
    }
    .sukses-card {
      background: white;
      border-radius: 24px;
      padding: 48px 40px;
      max-width: 480px; width: 100%;
      text-align: center;
      box-shadow: 0 8px 40px rgba(91,33,182,0.12);
      border: 1px solid var(--border);
      animation: fadeUp 0.5s ease both;
    }
    .sukses-icon {
      width: 80px; height: 80px;
      background: linear-gradient(135deg, var(--purple) 0%, #7C3AED 100%);
      border-radius: 50%; display: flex;
      align-items: center; justify-content: center;
      margin: 0 auto 24px;
      box-shadow: 0 8px 24px rgba(91,33,182,0.35);
      animation: popIn 0.5s 0.2s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    @keyframes popIn {
      from { transform: scale(0); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
    .sukses-icon svg { width: 36px; height: 36px; color: white; }
    .sukses-card h1 { font-family: 'Fraunces', serif; font-size: 28px; font-weight: 700; color: var(--text); margin-bottom: 8px; }
    .sukses-card > p { font-size: 14px; color: var(--muted); margin-bottom: 28px; line-height: 1.6; }
    .order-summary {
      background: var(--bg); border-radius: 14px;
      padding: 16px 20px; margin-bottom: 24px;
      text-align: left; border: 1px solid var(--border);
    }
    .sum-row { display: flex; justify-content: space-between; font-size: 13px; color: var(--muted); margin-bottom: 8px; }
    .sum-row:last-child { margin-bottom: 0; font-weight: 700; color: var(--text); font-size: 15px; }
    .sum-row span:last-child { color: var(--purple); font-weight: 700; }
    .info-box {
      background: #EDE9FE; border-radius: 12px;
      padding: 14px 16px; margin-bottom: 24px;
      font-size: 13px; color: #5B21B6; line-height: 1.6;
      text-align: left;
    }
    .sukses-actions { display: flex; gap: 10px; }
    .btn-myorder {
      flex: 1; padding: 13px;
      background: var(--purple); color: white;
      border: none; border-radius: 50px;
      font-size: 14px; font-weight: 700;
      font-family: 'DM Sans', sans-serif;
      text-decoration: none; text-align: center;
      transition: var(--transition);
      box-shadow: 0 4px 14px rgba(91,33,182,0.3);
    }
    .btn-myorder:hover { background: #7C3AED; transform: translateY(-2px); }
    .btn-lanjut {
      flex: 1; padding: 13px;
      background: white; color: var(--text);
      border: 1.5px solid var(--border);
      border-radius: 50px;
      font-size: 14px; font-weight: 600;
      font-family: 'DM Sans', sans-serif;
      text-decoration: none; text-align: center;
      transition: var(--transition);
    }
    .btn-lanjut:hover { border-color: var(--text); }
  </style>
</head>
<body>

<nav class="navbar">
  <div class="nav-inner">
    <a href="<?= base_url('dashboard') ?>" class="nav-logo">SecondChance</a>
    <div class="nav-links">
      <a href="<?= base_url('dashboard') ?>" class="nav-link active">Marketplace</a>
      <a href="<?= base_url('orders') ?>" class="nav-link">My Order</a>
    </div>
  </div>
</nav>

<div class="sukses-page">
  <div class="sukses-card">
    <div class="sukses-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
    </div>
    <h1>Order Berhasil!</h1>
    <p>Pesananmu sudah masuk. Hubungi seller untuk atur waktu dan tempat COD di kampus.</p>

    <div class="order-summary">
      <div class="sum-row">
        <span>Kode Order</span>
        <span>#<?= esc($order['kode_order']) ?></span>
      </div>
      <div class="sum-row">
        <span>Produk</span>
        <span><?= esc($produk['nama_produk']) ?></span>
      </div>
      <div class="sum-row">
        <span>Metode Bayar</span>
        <span><?= strtoupper(esc($order['metode_bayar'])) ?></span>
      </div>
      <div class="sum-row">
        <span>Total</span>
        <span>Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
      </div>
    </div>

    <div class="info-box">
      💡 <strong>Selanjutnya:</strong> Chat seller untuk konfirmasi jadwal COD. Jangan transfer uang sebelum barang dicek langsung ya!
    </div>

    <div class="sukses-actions">
      <a href="<?= base_url('orders') ?>" class="btn-myorder">My Orders</a>
      <a href="<?= base_url('dashboard') ?>" class="btn-lanjut">Lanjut Belanja</a>
    </div>
  </div>
</div>

</body>
</html>