<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SecondChance – Marketplace</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
</head>

<body>

  <!--NAVBAR-->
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
          <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8" />
            <path d="m21 21-4.35-4.35" />
          </svg>
          <input type="text" placeholder="Search treasures..." id="searchInput" />
        </div>

        <!-- Notifikasi -->
        <a href="<?= base_url('notifikasi') ?>" class="nav-icon-btn" style="position:relative;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
          </svg>
          <?php if (($unread_count ?? 0) > 0): ?>
            <span class="notif-badge"><?= $unread_count ?></span>
          <?php endif; ?>
        </a>

        <!-- Pesan -->
        <a href="<?= base_url('chat') ?>" class="nav-icon-btn" title="Pesan">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
          </svg>
        </a>

        <!-- Wishlist → link ke halaman wishlist -->
        <a href="<?= base_url('wishlist') ?>" class="nav-icon-btn" title="Wishlist">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path
              d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
          </svg>
        </a>

        <!-- Profil -->
        <a href="<?= base_url('profile') ?>" class="nav-icon-btn" title="Profil">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
            <circle cx="12" cy="7" r="4" />
          </svg>
        </a>

      </div><!-- tutup nav-right -->
    </div><!-- tutup nav-inner -->
  </nav>
  <!-- END NOTIFIKASI -->

  <!--HERO BANNER-->
  <section class="hero-banner">
    <div class="hero-content">
      <span class="hero-label">EXCLUSIVE CAMPUS DEALS</span>
      <h1 class="hero-title">
        Give your gear a<br>
        <em>Second Life.</em>
      </h1>
      <p class="hero-desc">The curated marketplace for university students. Find premium preloved textbooks, tech, and
        style from your peers.</p>
      <div class="hero-actions">
        <a href="#produk" class="btn-hero-primary">Shop Collection →</a>
        <a href="<?= base_url('seller/login') ?>" class="btn-hero-ghost">Start Selling</a>
      </div>
    </div>
    <div class="hero-overlay"></div>
  </section>

  <!--KATEGORI FILTER-->
  <section class="kategori-section" id="produk">
    <div class="container">
      <div class="kategori-pills">
        <button class="pill active" data-kategori="semua">Semua</button>
        <button class="pill" data-kategori="buku">Buku</button>
        <button class="pill" data-kategori="baju">Baju</button>
        <button class="pill" data-kategori="elektronik">Elektronik</button>
        <button class="pill" data-kategori="hobi">Hobi</button>
        <button class="pill" data-kategori="olahraga">Olahraga</button>
      </div>
    </div>
  </section>

  <!--GRID PRODUK-->

  <div class="produk-grid" id="produkGrid">
    <?php if (empty($produk)): ?>
      <div style="grid-column: 1/-1; text-align:center; padding: 60px; color: #6B6580;">
        Belum ada produk tersedia.
      </div>
    <?php else: ?>
      <?php foreach ($produk as $p): ?>
        <a href="<?= base_url('produk/' . $p['id']) ?>" class="produk-card" data-kategori="<?= esc($p['kategori']) ?>">

          <div class="card-img-wrap">
            <img src="<?= base_url('assets/img/produk/' . esc($p['foto_utama'])) ?>" alt="<?= esc($p['nama_produk']) ?>"
              onerror="this.style.display='none'" />
            <button class="wishlist-btn" data-produk-id="<?= $p['id'] ?>" onclick="toggleWishlist(event, this)"
              title="Wishlist">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path
                  d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
              </svg>
            </button>
          </div>

          <div class="card-body">
            <?php if (($p['diskon'] ?? 0) > 0): ?>
              <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;">
                <span
                  style="background:#7c3aed;color:white;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:700;">
                  -<?= $p['diskon'] ?>%
                </span>
                <?php if (!empty($p['label_diskon'])): ?>
                  <span style="font-size:10px;color:#7c3aed;font-weight:600;"><?= esc($p['label_diskon']) ?></span>
                <?php endif; ?>
              </div>
              <h3 class="card-title"><?= esc($p['nama_produk']) ?></h3>
              <p style="font-size:12px;color:#94a3b8;text-decoration:line-through;margin-bottom:2px;">
                Rp <?= number_format($p['harga'], 0, ',', '.') ?>
              </p>
              <p class="card-price" style="color:#7c3aed;">
                Rp <?= number_format($p['harga'] * (1 - $p['diskon'] / 100), 0, ',', '.') ?>
              </p>
            <?php else: ?>
              <h3 class="card-title"><?= esc($p['nama_produk']) ?></h3>
              <p class="card-price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
            <?php endif; ?>
            <div class="card-meta">
              <span class="card-cond"><?= esc($p['kondisi']) ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="show-more-wrap">
    <button class="btn-show-more">Show More Treasures</button>
  </div>


  <!--TERBARU DARI KAMPUSMU-->
  <section class="terbaru-section">
    <div class="container">
      <div class="terbaru-header">
        <div>
          <h2>Terbaru dari kampusmu</h2>
          <p>Politeknik Negeri Media Kreatif</p>
        </div>
        <button class="btn-refresh" title="Refresh">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="23 4 23 10 17 10" />
            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10" />
          </svg>
        </button>
      </div>
      <div class="flash-banner">
        <div class="flash-content">
          <span class="flash-label">FLASH SALE</span>
          <h3>Borong Alat Lukis Sisa Tugas Akhir</h3>
          <p>Potongan hingga 70% untuk cat akrilik & kuas premium.</p>
          <a href="#" class="btn-flash">Cek Sekarang</a>
        </div>
        <div class="flash-icon">🎨</div>
      </div>
    </div>
  </section>

  <!--FOOTER-->
  <?= view('partials/footer') ?>

  <script>
    // Filter kategori
    function toggleNotif() {
      document.getElementById('notifDropdown').classList.toggle('show');
    }

    function readNotif(id, el) {
      fetch('/notifikasi/read/' + id, { method: 'POST' });
      el.classList.remove('unread');
    }

    function markAllRead() {
      fetch('/notifikasi/read-all', { method: 'POST' })
        .then(() => {
          document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
          document.querySelector('.notif-badge')?.remove();
          document.querySelector('.notif-readall')?.remove();
        });
    }

    document.addEventListener('click', function (e) {
      if (!e.target.closest('.notif-wrapper')) {
        document.getElementById('notifDropdown')?.classList.remove('show');
      }
    });
    document.querySelectorAll('.pill').forEach(pill => {
      pill.addEventListener('click', () => {
        document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        const kat = pill.dataset.kategori;
        document.querySelectorAll('.produk-card').forEach(card => {
          if (kat === 'semua' || card.dataset.kategori === kat) {
            card.style.display = '';
            card.style.animation = 'fadeUp 0.3s ease both';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });


    // Wishlist toggle
    async function toggleWishlist(e, btn) {
      e.preventDefault();
      e.stopPropagation();

      if (!<?= session()->get('logged_in') ? 'true' : 'false' ?>) {
        window.location.href = '<?= base_url('login') ?>';
        return;
      }

      const produkId = btn.dataset.produkId;
      const fd = new FormData();
      fd.append('produk_id', produkId);
      fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

      try {
        const res = await fetch('<?= base_url('wishlist/toggle') ?>', {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: fd
        });
        const result = await res.json();
        if (result.action === 'added') btn.classList.add('active');
        else btn.classList.remove('active');
      } catch (e) {
        console.error('Wishlist error:', e);
      }
    }

    // Search filter
    document.getElementById('searchInput').addEventListener('input', function () {
      const q = this.value.toLowerCase();
      document.querySelectorAll('.produk-card').forEach(card => {
        const title = card.querySelector('.card-title').textContent.toLowerCase();
        card.style.display = title.includes(q) ? '' : 'none';
      });
    });
  </script>

</body>

</html>