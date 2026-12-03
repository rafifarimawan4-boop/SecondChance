<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Terms of Service – SecondChance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
  <style>
    .tnc-page {
      min-height: calc(100vh - var(--nav-h));
      background: var(--bg);
      padding: 0 0 80px;
    }

    /* ── HERO ── */
    .tnc-hero {
      background: white;
      border-bottom: 1px solid var(--border);
      padding: 60px 24px 52px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .tnc-hero::before {
      content: '';
      position: absolute;
      top: -80px; left: 50%;
      transform: translateX(-50%);
      width: 500px; height: 300px;
      background: radial-gradient(ellipse, rgba(108,92,231,0.08) 0%, transparent 70%);
      pointer-events: none;
    }
    .tnc-hero::after {
      content: '';
      position: absolute;
      bottom: -60px; right: -60px;
      width: 200px; height: 200px;
      background: radial-gradient(ellipse, rgba(108,92,231,0.05) 0%, transparent 70%);
      pointer-events: none;
    }

    .tnc-label {
      font-size: 11px; font-weight: 700;
      letter-spacing: 0.12em;
      color: var(--gold);
      text-transform: uppercase;
      margin-bottom: 16px;
      display: block;
    }

    .tnc-hero h1 {
      font-family: 'Fraunces', serif;
      font-size: clamp(36px, 5vw, 56px);
      font-weight: 700;
      color: var(--text);
      line-height: 1.1;
      margin-bottom: 4px;
    }
    .tnc-hero h1 span { color: var(--purple); display: block; }

    /* ── CONTENT ── */
    .tnc-content {
      max-width: 820px;
      margin: 0 auto;
      padding: 52px 24px 0;
      animation: fadeUp 0.5s ease both;
    }

    /* Intro paragraphs */
    .tnc-intro {
      font-size: 15px;
      color: var(--muted);
      line-height: 1.8;
      margin-bottom: 20px;
    }

    /* Section heading */
    .tnc-section { margin-top: 48px; }
    .tnc-section-title {
      font-family: 'Fraunces', serif;
      font-size: 26px; font-weight: 700;
      color: var(--text);
      margin-bottom: 20px;
    }

    /* Purple blockquote box */
    .tnc-blockquote {
      background: white;
      border-left: 4px solid var(--purple);
      border-radius: 0 16px 16px 0;
      padding: 24px 28px;
      box-shadow: var(--shadow);
    }
    .tnc-blockquote p {
      font-size: 14px;
      color: var(--muted);
      line-height: 1.8;
      margin-bottom: 10px;
    }
    .tnc-blockquote p:last-child { margin-bottom: 0; }
    .tnc-blockquote p::before {
      content: '• ';
      color: var(--purple);
      font-weight: 700;
    }

    /* Red warning box */
    .tnc-warning {
      background: #FFF5F5;
      border-left: 4px solid #DC2626;
      border-radius: 0 16px 16px 0;
      padding: 24px 28px;
      display: flex;
      gap: 16px;
      align-items: flex-start;
      box-shadow: 0 2px 12px rgba(220,38,38,0.07);
    }
    .tnc-warning-icon {
      flex-shrink: 0;
      margin-top: 2px;
    }
    .tnc-warning-icon svg { color: #DC2626; }
    .tnc-warning p {
      font-size: 14px;
      color: #7F1D1D;
      line-height: 1.8;
      margin: 0;
    }

    /* Info box */
    .tnc-info {
      background: var(--purple-light);
      border-radius: 16px;
      padding: 20px 24px;
      display: flex; gap: 14px; align-items: flex-start;
    }
    .tnc-info svg { color: var(--purple); flex-shrink: 0; margin-top: 2px; }
    .tnc-info p { font-size: 14px; color: #4C1D95; line-height: 1.7; margin: 0; }

    /* Numbered list */
    .tnc-numbered {
      display: flex; flex-direction: column; gap: 14px;
    }
    .tnc-num-item {
      display: flex; gap: 16px; align-items: flex-start;
    }
    .num-badge {
      width: 28px; height: 28px;
      background: var(--purple);
      color: white;
      border-radius: 50%;
      font-size: 13px; font-weight: 700;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .tnc-num-item p { font-size: 14px; color: var(--muted); line-height: 1.7; margin: 0; padding-top: 3px; }

    /* Divider */
    .tnc-divider {
      height: 1px;
      background: var(--border);
      margin: 48px 0 0;
    }

    /* Last updated */
    .tnc-meta {
      text-align: center;
      font-size: 13px; color: var(--muted);
      margin-top: 40px;
      padding-bottom: 8px;
    }

    /* Back button */
    .btn-back-tnc {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 10px 20px;
      background: white;
      border: 1.5px solid var(--border);
      border-radius: 50px;
      font-size: 13px; font-weight: 600;
      color: var(--text);
      text-decoration: none;
      transition: var(--transition);
      margin-bottom: 36px;
    }
    .btn-back-tnc:hover { border-color: var(--purple); color: var(--purple); }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-inner">
    <a href="<?= base_url('dashboard') ?>" class="nav-logo">SecondChance</a>
    <div class="nav-links">
      <a href="<?= base_url('dashboard') ?>" class="nav-link">Marketplace</a>
      <a href="<?= base_url('orders') ?>" class="nav-link">My Order</a>
      <a href="<?= base_url('help') ?>" class="nav-link">Help</a>
    </div>
    <div class="nav-right">
      <div class="search-bar">
        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" placeholder="Search treasures..." />
      </div>
      <a href="<?= base_url('notifikasi') ?>" class="nav-icon-btn" style="position:relative;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
      </a>
      <button class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      </button>
      <a href="<?= base_url('profile') ?>" class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </a>
    </div>
  </div>
</nav>

<!-- HERO -->
<div class="tnc-hero">
  <span class="tnc-label">Legal Documentation</span>
  <h1>Terms of Service<span>Customer</span></h1>
</div>

<!-- CONTENT -->
<main class="tnc-page">
  <div class="tnc-content">

    <a href="<?= base_url('profile') ?>" class="btn-back-tnc">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
      Kembali ke Profile
    </a>

    <!-- Intro -->
    <p class="tnc-intro">
      Dengan melakukan pembelian di SecondChance, Anda setuju untuk membaca deskripsi produk dengan teliti, berkomunikasi dengan sopan, dan menyelesaikan transaksi melalui platform. Pembeli bertanggung jawab untuk memastikan detail barang, harga, dan kondisi sebelum melakukan pembayaran.
    </p>
    <p class="tnc-intro">
      Semua transaksi yang telah diselesaikan bersifat final, kecuali terdapat kesepakatan lain antara pembeli dan penjual. Pembeli dilarang melakukan pembatalan sepihak, memberikan informasi palsu, atau melakukan tindakan yang merugikan penjual maupun pengguna lain.
    </p>

    <!-- Section 1 -->
    <div class="tnc-section">
      <h2 class="tnc-section-title">Keamanan Transaksi</h2>
      <div class="tnc-blockquote">
        <p>Untuk keamanan bersama, pembeli disarankan melakukan pertemuan di area publik kampus atau lokasi yang telah ditentukan bersama.</p>
        <p>Untuk transaksi bernilai tinggi, disarankan membawa teman saat bertemu dengan penjual.</p>
        <p>Jangan melakukan pembayaran di luar platform atau sebelum memastikan keaslian dan kondisi barang sesuai deskripsi.</p>
        <p>Gunakan fitur chat dalam platform untuk semua komunikasi dengan penjual agar terdokumentasi dengan baik.</p>
      </div>
    </div>

    <!-- Section 2 -->
    <div class="tnc-section">
      <h2 class="tnc-section-title">Perlindungan Pengguna</h2>
      <div class="tnc-warning">
        <div class="tnc-warning-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="22" height="22">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
            <line x1="12" y1="9" x2="12" y2="13"/>
            <line x1="12" y1="17" x2="12.01" y2="17"/>
          </svg>
        </div>
        <p>Setiap bentuk penyalahgunaan, penipuan, atau tindakan yang melanggar kebijakan akan dikenakan sanksi. Akun yang terlibat dapat ditangguhkan atau diblokir secara permanen. Dalam kasus serius, pelanggaran juga dapat dilaporkan kepada pihak kampus menggunakan data identitas mahasiswa, termasuk NIM, untuk tindak lanjut sesuai peraturan yang berlaku.</p>
      </div>
    </div>

    <!-- Section 3 -->
    <div class="tnc-section">
      <h2 class="tnc-section-title">Hak & Kewajiban Pembeli</h2>
      <div class="tnc-numbered">
        <div class="tnc-num-item">
          <div class="num-badge">1</div>
          <p>Pembeli berhak mendapatkan barang sesuai dengan deskripsi yang tertera di halaman produk. Jika barang tidak sesuai, pembeli dapat mengajukan laporan melalui halaman Help.</p>
        </div>
        <div class="tnc-num-item">
          <div class="num-badge">2</div>
          <p>Pembeli wajib melakukan konfirmasi penerimaan barang setelah COD atau setelah barang diterima. Kegagalan konfirmasi dalam 3×24 jam akan dianggap transaksi selesai secara otomatis.</p>
        </div>
        <div class="tnc-num-item">
          <div class="num-badge">3</div>
          <p>Pembeli dilarang menekan atau mengancam penjual dengan cara apapun. Setiap komunikasi harus berjalan dengan sopan dan profesional.</p>
        </div>
        <div class="tnc-num-item">
          <div class="num-badge">4</div>
          <p>Pembeli bertanggung jawab atas keamanan akun pribadi. Jangan bagikan kata sandi atau informasi login kepada siapapun.</p>
        </div>
      </div>
    </div>

    <!-- Section 4 -->
    <div class="tnc-section">
      <h2 class="tnc-section-title">Kebijakan Pembayaran</h2>
      <div class="tnc-info">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
          <circle cx="12" cy="12" r="10"/>
          <line x1="12" y1="8" x2="12" y2="12"/>
          <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <p>SecondChance mendukung pembayaran melalui QRIS (GoPay, OVO, Dana, ShopeePay, M-Banking) dan COD Kampus. Semua pembayaran QRIS dilindungi sistem escrow dan hanya diteruskan ke penjual setelah pembeli mengkonfirmasi penerimaan barang. Biaya layanan dikenakan sesuai nilai transaksi untuk menjaga keberlangsungan platform.</p>
      </div>
    </div>

    <!-- Section 5 -->
    <div class="tnc-section">
      <h2 class="tnc-section-title">Tips Keamanan Berbelanja</h2>
      <div class="tnc-blockquote">
        <p>Selalu verifikasi identitas penjual melalui profil dan riwayat transaksi sebelum melakukan pembelian.</p>
        <p>Waspadai harga yang terlalu murah di bawah pasaran — bisa menjadi indikasi penipuan.</p>
        <p>Simpan semua bukti komunikasi dan transaksi sebagai dokumentasi jika terjadi sengketa.</p>
        <p>Laporkan segera ke tim SecondChance jika menemukan aktivitas mencurigakan melalui halaman Help.</p>
      </div>
    </div>

    <div class="tnc-divider"></div>
    <p class="tnc-meta">Terakhir diperbarui: Januari 2024 · SecondChance Campus · Versi 1.2</p>

  </div>
</main>

<!-- FOOTER -->
<?= view('partials/footer') ?>

</body>
</html>