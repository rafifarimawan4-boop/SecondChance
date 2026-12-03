<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SecondChance Campus – Preloved Mahasiswa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;1,700&family=DM+Sans:wght@400;500;600&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/home.css') ?>">
</head>

<body>

  <!-- NAV -->
  <nav>
    <div class="nav-inner">
      <a href="/" class="logo">
        <div class="logo-icon">
          <svg viewBox="0 0 24 24">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z" />
          </svg>
        </div>
        SecondChance
      </a>
      <div class="nav-links">
        <a href="#">Bantuan</a>
        <a href="#">Tentang Kami</a>
        <a href="<?= base_url('login') ?>" class="btn-masuk">Masuk</a>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-left">
      <div class="hero-label">
        <svg width="10" height="10" viewBox="0 0 10 10" fill="currentColor">
          <circle cx="5" cy="5" r="5" />
        </svg>
        Polimedia Exclusive Marketplace
      </div>
      <h1>
        From<br>
        <em>Preloved</em><br>
        to Re-Loved
      </h1>
      <p class="hero-desc">
        Jual beli preloved aman di kampus. Temukan buku, fashion, hingga gadget berkualitas dari sesama mahasiswa di
        lingkungan kampus Polimedia.
      </p>
      <div class="hero-actions">
        <a href="<?= base_url('register') ?>" class="btn-primary">
          Mulai sebagai Pembeli
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M5 12h14M12 5l7 7-7 7" />
          </svg>
        </a>
        <a href="<?= base_url('seller/login') ?>" class="btn-ghost">Mulai sebagai Penjual</a>
      </div>
      <div class="hero-social">
        <div class="avatar-stack">
          <div class="av">AS</div>
          <div class="av" style="background:#9D96F0;">HS</div>
          <div class="av" style="background:#E8A020;">CW</div>
          <div class="av" style="background:#22c55e;">KR</div>
        </div>
        <span><strong>3.000+</strong> mahasiswa sudah bergabung hari ini</span>
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-img-wrap">
        <img src="<?= base_url('assets/img/home/hero.png') ?>" alt="Mahasiswa SecondChance">
        <div class="hero-badge">
          <div class="hero-badge-dot"></div>
          Terjual baru-baru ini · Fujifilm X-T30 II
        </div>
      </div>
      <div class="hero-product-card">
        <div class="product-cat">Kategori Populer</div>
        <div class="product-card-row">
          <h4>Textbook Skenario Semester 2</h4>
          <div class="product-price">Rp 150.000</div>
        </div>
        <p class="product-desc">Kondisi 95% mulus, tanpa coretan.</p>
        <div class="product-seller">
          <div class="seller-dot"></div>
          Dijual oleh Bagas · Multimedia
        </div>
      </div>
    </div>
  </section>

  <!-- GET TO KNOW SECTION -->
  <section class="gettoknow-section">
    <div class="gtk-container">

      <!-- Foto kiri -->
      <div class="gtk-image">
        <img src="<?= base_url('assets/img/home/gettoknow.png') ?>" alt="Get to Know SecondChance" />
      </div>

      <!-- Konten kanan -->
      <div class="gtk-content">
        <p class="gtk-eyebrow">Get to Know</p>
        <h2 class="gtk-title">SecondChance</h2>

        <div class="gtk-item">
          <div class="gtk-icon gtk-icon-check">
            <svg viewBox="0 0 24 24" fill="white" width="20" height="20">
              <path
                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5l-4-4 1.41-1.41L10 13.67l6.59-6.59L18 8.5l-8 8z" />
            </svg>
          </div>
          <div>
            <h4>About SecondChance</h4>
            <p>SecondChance adalah platform jual beli preloved khusus mahasiswa yang mempertemukan penjual dan pembeli
              dalam satu komunitas kampus yang aman dan terpercaya.</p>
          </div>
        </div>

        <div class="gtk-item">
          <div class="gtk-icon gtk-icon-shop">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" width="20" height="20">
              <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
              <line x1="3" y1="6" x2="21" y2="6" />
              <path d="M16 10a4 4 0 0 1-8 0" />
            </svg>
          </div>
          <div>
            <h4>A Smarter Way to Shop</h4>
            <p>Kami membantu mahasiswa menjual barang yang masih layak pakai sekaligus menemukan kebutuhan berkualitas
              dengan harga yang lebih terjangkau.</p>
          </div>
        </div>

        <div class="gtk-item">
          <div class="gtk-icon gtk-icon-eco">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" width="20" height="20">
              <polyline points="1 4 1 10 7 10" />
              <polyline points="23 20 23 14 17 14" />
              <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10m22 4l-4.64 4.36A9 9 0 0 1 3.51 15" />
            </svg>
          </div>
          <div>
            <h4>Sustainable Campus Living</h4>
            <p>Dengan memberikan kesempatan kedua pada setiap barang, SecondChance mendukung gaya hidup hemat sekaligus
              ramah lingkungan di lingkungan kampus.</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- FEATURES -->
  <section class="features-section">
    <div class="section-header">
      <h2>Kenapa Belanja di<br>SecondChance?</h2>
      <p>Keamanan dan kenyamanan transaksi antar mahasiswa adalah prioritas kami.</p>
    </div>
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon icon-purple">🛡️</div>
        <h3>Verifikasi Kampus</h3>
        <p>Hanya pemilik email @polimedia.ac.id yang bisa bergabung. Tidak ada scammer luar.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon icon-gold">🤝</div>
        <h3>COD Aman</h3>
        <p>Ketemuan langsung di Kanbar, Kanlam, atau Perpustakaan. Cek barang sepuasnya.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon icon-green">🌿</div>
        <h3>Ramah Lingkungan</h3>
        <p>Beri kesempatan kedua untuk barang yang masih layak pakai. Kurangi limbah kampus.</p>
      </div>
    </div>
  </section>

  <!-- NIM VERIFICATION -->
  <section class="nim-section">
    <div class="nim-card">
      <div class="nim-content">
        <div class="nim-badge-small">Keamanan Utama</div>
        <h2>NIM Verification – Studentito Community</h2>
        <p>Keamanan prioritas utama. Hanya mahasiswa terverifikasi dengan Nomor Induk Mahasiswa yang bisa bertransaksi.
        </p>
        <a href="<?= base_url('register') ?>" class="btn-white">
          Mulai Sekarang
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M5 12h14M12 5l7 7-7 7" />
          </svg>
        </a>
        <p class="nim-already-have">Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
      </div>
      <div class="nim-visual">
        <div class="nim-visual-inner">
          <div class="nim-shield">✓</div>
          <h4>NIM Verification</h4>
          <p>Studentito Community</p>
        </div>
      </div>
    </div>
    
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-inner">
      <a href="/" class="logo" style="font-size: 15px;">
        <div class="logo-icon" style="width:28px;height:28px;">
          <svg viewBox="0 0 24 24">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z" />
          </svg>
        </div>
        SecondChance
      </a>
      <div class="footer-copy">© 2026 SecondChance.</div>
    </div>
  </footer>

</body>

</html>