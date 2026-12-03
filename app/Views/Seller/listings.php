<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Listings – Seller Studio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/seller-dashboard.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/listings.css') ?>">
</head>

<body>

  <div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="sidebar-top">
        <div class="sidebar-brand">
          <button class="hamburger" onclick="toggleSidebar()">
            <span></span><span></span><span></span>
          </button>
          <span class="brand-name">SecondChance</span>
        </div>
        <div class="sidebar-label">Seller Studio</div>
        <nav class="sidebar-nav">
          <a href="<?= base_url('seller') ?>" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="3" width="7" height="7" rx="1" />
              <rect x="3" y="14" width="7" height="7" rx="1" />
              <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>
            <span>Dashboard</span>
          </a>
          <a href="<?= base_url('seller/listings') ?>" class="nav-item active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
              <rect x="9" y="3" width="6" height="4" rx="1" />
            </svg>
            <span>My Listings</span>
          </a>
          <a href="<?= base_url('seller/negotiations') ?>" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
            </svg>
            <span>Negotiations</span>
          </a>
          <a href="<?= base_url('seller/orders') ?>" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="1" y="3" width="15" height="13" rx="1" />
              <path d="M16 8h4l3 5v3h-7V8z" />
              <circle cx="5.5" cy="18.5" r="2.5" />
              <circle cx="18.5" cy="18.5" r="2.5" />
            </svg>
            <span>Orders</span>
          </a>
          <a href="<?= base_url('seller/reviews') ?>" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polygon
                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
            </svg>
            <span>Reviews</span>
          </a>
          <a href="<?= base_url('dashboard') ?>" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
      <line x1="3" y1="6" x2="21" y2="6" />
      <path d="M16 10a4 4 0 0 1-8 0" />
    </svg>
    <span>Marketplace</span>
  </a>
</nav>
      </div>
      <div class="sidebar-bottom">
        <a href="<?= base_url('seller/produk/tambah') ?>" class="btn-list-new">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
          </svg>
          List New Item
        </a>
      </div>
    </aside>

    <!-- MAIN -->
    <div class="main-wrap">

      <header class="topnav">
        <div class="topnav-right">
          <a href="<?= base_url('seller/notifikasi') ?>" class="topnav-icon" title="Notifikasi">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
              <path d="M13.73 21a2 2 0 0 1-3.46 0" />
            </svg>
          </a>

          <button class="topnav-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
            </svg>
          </button>

          <a href="<?= base_url('seller/profile') ?>" class="topnav-avatar">
            <span><?= strtoupper(substr(session()->get('user_nama') ?? 'S', 0, 1)) ?></span>
          </a>

        </div>
      </header>

      <main class="content">

        <?php if (session()->getFlashdata('success')): ?>
          <div class="flash-alert success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
          <div class="flash-alert error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <!-- ── PAGE HEADER ── -->
        <div class="listings-header">
          <div>
            <h1>My Listings</h1>
            <p>Managing <strong><?= count($produk) ?></strong> item<?= count($produk) !== 1 ? 's' : '' ?> across campus.
            </p>
          </div>

          <!-- Filter tabs -->
          <div class="filter-tabs">
            <button class="filter-tab active" onclick="filterListings('all', this)">All Items</button>
            <button class="filter-tab" onclick="filterListings('tersedia', this)">Active</button>
            <button class="filter-tab" onclick="filterListings('terjual', this)">Sold</button>
            <button class="filter-tab" onclick="filterListings('pending', this)">Drafts</button>
          </div>
        </div>

        <!-- ── PRODUK GRID ── -->
        <?php if (empty($produk)): ?>
          <div class="listings-empty">
            <div class="empty-icon">📦</div>
            <h3>Belum ada produk</h3>
            <p>Mulai jual barang preloved kamu sekarang!</p>
            <a href="<?= base_url('seller/produk/tambah') ?>" class="btn-empty-upload">
              + Upload Produk Pertama
            </a>
          </div>

        <?php else: ?>
          <div class="listings-grid" id="listingsGrid">

            <?php foreach ($produk as $i => $p): ?>
              <?php
              $statusClass = match ($p['status']) {
                'tersedia' => 'badge-active',
                'terjual' => 'badge-sold',
                'pending' => 'badge-pending',
                default => 'badge-active'
              };
              $statusLabel = match ($p['status']) {
                'tersedia' => 'ACTIVE',
                'terjual' => 'SOLD',
                'pending' => 'PENDING VERIFICATION',
                default => 'ACTIVE'
              };
              ?>
              <div class="listing-card" data-status="<?= esc($p['status']) ?>" style="animation-delay: <?= $i * 0.06 ?>s">

                <!-- Foto -->
                <div class="listing-img">
                  <?php if (!empty($p['foto_utama'])): ?>
                    <img src="<?= base_url('assets/img/produk/' . esc($p['foto_utama'])) ?>"
                      alt="<?= esc($p['nama_produk']) ?>"
                      onerror="this.parentElement.innerHTML='<div class=\'img-placeholder\'>📷</div>'" />
                  <?php else: ?>
                    <div class="img-placeholder">📷</div>
                  <?php endif; ?>

                  <!-- Status badge -->
                  <span class="listing-badge <?= $statusClass ?>"><?= $statusLabel ?></span>

                  <!-- Menu titik tiga -->
                  <div class="listing-menu-wrap">
                    <button class="listing-menu-btn" onclick="toggleMenu(this)">
                      <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16">
                        <circle cx="12" cy="5" r="1.5" />
                        <circle cx="12" cy="12" r="1.5" />
                        <circle cx="12" cy="19" r="1.5" />
                      </svg>
                    </button>
                    <div class="listing-dropdown">
                      <a href="<?= base_url('seller/produk/edit/' . $p['id']) ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                          <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                          <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                        Edit Produk
                      </a>
                      <a href="<?= base_url('produk/' . $p['id']) ?>" target="_blank">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                          <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                          <polyline points="15 3 21 3 21 9" />
                          <line x1="10" y1="14" x2="21" y2="3" />
                        </svg>
                        Lihat di Marketplace
                      </a>
                      <?php if ($p['status'] === 'tersedia'): ?>
                        <a href="<?= base_url('seller/produk/tandai-terjual/' . $p['id']) ?>"
                          onclick="return confirm('Tandai produk ini sebagai terjual?')">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                            <polyline points="20 6 9 17 4 12" />
                          </svg>
                          Tandai Terjual
                        </a>
                      <?php endif; ?>
                      <a href="<?= base_url('seller/produk/hapus/' . $p['id']) ?>" class="menu-danger"
                        onclick="return confirm('Hapus produk ini? Tindakan tidak bisa dibatalkan.')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                          <polyline points="3 6 5 6 21 6" />
                          <path d="M19 6l-1 14H6L5 6" />
                          <path d="M10 11v6M14 11v6" />
                          <path d="M9 6V4h6v2" />
                        </svg>
                        Hapus
                      </a>
                    </div>
                  </div>
                </div>

                <!-- Info -->
                <div class="listing-body">
                  <h3 class="listing-name"><?= esc($p['nama_produk']) ?></h3>
                  <p class="listing-desc"><?= esc(substr($p['deskripsi'] ?? '', 0, 50)) ?>...</p>

                  <div class="listing-price-row">
                    <span class="listing-price <?= $p['status'] === 'terjual' ? 'price-sold' : '' ?>">
                      Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                    </span>
                    <?php if ($p['status'] === 'terjual'): ?>
                      <span class="listing-shipped">Shipped <?= date('M d', strtotime($p['updated_at'])) ?></span>
                    <?php elseif ($p['status'] === 'pending'): ?>
                      <a href="<?= base_url('seller/produk/edit/' . $p['id']) ?>" class="listing-edit-link">Edit details</a>
                    <?php else: ?>
                      <span class="listing-views">
                        <?= $p['views'] ?? 0 ?> views
                      </span>
                    <?php endif; ?>
                  </div>
                </div>

              </div>
            <?php endforeach; ?>

          </div><!-- .listings-grid -->
        <?php endif; ?>

        <!-- ── BOTTOM STATS ── -->
        <?php if (!empty($produk)): ?>
          <div class="listings-stats-row">

            <!-- Sales reach card -->
            <div class="stats-card sales-card">
              <div class="sales-content">
                <p class="sales-eyebrow">Your Curated</p>
                <h2 class="sales-title">Sales Reach</h2>
                <div class="sales-numbers">
                  <div>
                    <p class="sales-sub">TOTAL SALES</p>
                    <p class="sales-val">Rp
                      <?= number_format(array_sum(array_column(array_filter($produk, fn($p) => $p['status'] === 'terjual'), 'harga')), 0, ',', '.') ?>
                    </p>
                  </div>
                  <div>
                    <p class="sales-sub">ACTIVE</p>
                    <p class="sales-val"><?= count(array_filter($produk, fn($p) => $p['status'] === 'tersedia')) ?> items
                    </p>
                  </div>
                </div>
              </div>
              <div class="sales-deco">
                <svg viewBox="0 0 80 80" width="80" height="80" opacity="0.15">
                  <circle cx="40" cy="40" r="35" fill="none" stroke="white" stroke-width="3" />
                  <circle cx="40" cy="40" r="20" fill="none" stroke="white" stroke-width="3" />
                  <circle cx="40" cy="40" r="5" fill="white" />
                </svg>
              </div>
            </div>

            <!-- Top categories card -->
            <div class="stats-card categories-card">
              <div class="categories-header">
                <h3>Top Categories</h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                  <circle cx="12" cy="12" r="10" />
                  <polyline points="12 6 12 12 16 14" />
                </svg>
              </div>

              <?php
              // Hitung kategori dari produk yang ada
              $kategoriCount = [];
              foreach ($produk as $p) {
                $kat = $p['kategori'] ?? 'lainnya';
                $kategoriCount[$kat] = ($kategoriCount[$kat] ?? 0) + 1;
              }
              arsort($kategoriCount);
              $total = count($produk);
              $colors = ['#5B21B6', '#D97706', '#0D9488', '#DC2626', '#7C3AED'];
              $ci = 0;
              ?>

              <div class="categories-list">
                <?php foreach (array_slice($kategoriCount, 0, 4, true) as $kat => $jumlah): ?>
                  <?php $pct = $total > 0 ? round(($jumlah / $total) * 100) : 0; ?>
                  <div class="cat-item">
                    <div class="cat-top">
                      <span class="cat-name"><?= ucfirst(esc($kat)) ?></span>
                      <span class="cat-pct"><?= $pct ?>%</span>
                    </div>
                    <div class="cat-bar-wrap">
                      <div class="cat-bar" style="width:<?= $pct ?>%; background:<?= $colors[$ci % count($colors)] ?>">
                      </div>
                    </div>
                  </div>
                  <?php $ci++; endforeach; ?>
              </div>

              <p class="categories-updated">
                Updated just now &nbsp;
                <a href="<?= base_url('seller/reports') ?>">View full reports →</a>
              </p>
            </div>

          </div>
        <?php endif; ?>

      </main>
    </div>
  </div>

  <script>
    // Filter tabs
    function filterListings(status, btn) {
      document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
      btn.classList.add('active');

      document.querySelectorAll('.listing-card').forEach(card => {
        if (status === 'all' || card.dataset.status === status) {
          card.style.display = '';
          card.style.animation = 'fadeUp 0.3s ease both';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // Menu dropdown titik tiga
    function toggleMenu(btn) {
      const dropdown = btn.nextElementSibling;
      const isOpen = dropdown.classList.contains('open');
      // Tutup semua dropdown dulu
      document.querySelectorAll('.listing-dropdown.open').forEach(d => d.classList.remove('open'));
      if (!isOpen) dropdown.classList.add('open');
    }

    // Tutup dropdown kalau klik di luar
    document.addEventListener('click', e => {
      if (!e.target.closest('.listing-menu-wrap')) {
        document.querySelectorAll('.listing-dropdown.open').forEach(d => d.classList.remove('open'));
      }
    });

    function toggleSidebar() {
      document.querySelector('.sidebar').classList.toggle('collapsed');
    }
  </script>

</body>

</html>