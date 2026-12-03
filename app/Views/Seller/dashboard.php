<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Seller Studio – SecondChance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/seller-dashboard.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/modal.css') ?>">
</head>

<body>

  <div class="app-layout">

    <!--SIDEBAR-->
    <aside class="sidebar">
      <div class="sidebar-top">
        <!-- Hamburger + Logo -->
        <div class="sidebar-brand">
          <button class="hamburger" onclick="toggleSidebar()">
            <span></span><span></span><span></span>
          </button>
          <span class="brand-name">SecondChance</span>
        </div>

        <div class="sidebar-label">Seller Studio</div>

        <!-- Nav items -->
        <nav class="sidebar-nav">
          <a href="<?= base_url('seller') ?>" class="nav-item active">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="7" height="7" rx="1" />
              <rect x="14" y="3" width="7" height="7" rx="1" />
              <rect x="3" y="14" width="7" height="7" rx="1" />
              <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>
            <span>Dashboard</span>
          </a>
          <a href="<?= base_url('seller/listings') ?>" class="nav-item">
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

    <!--MAIN CONTENT-->
    <div class="main-wrap">

      <!-- TOP NAV -->
      <header class="topnav">
        <div class="topnav-right">

          <a href="<?= base_url('seller/notifikasi') ?>" class="topnav-icon" title="Notifikasi">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
              <path d="M13.73 21a2 2 0 0 1-3.46 0" />
            </svg>
          </a>

          <a href="<?= base_url('chat') ?>" class="topnav-icon" title="Pesan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
            </svg>
          </a>

          <a href="<?= base_url('seller/profile') ?>" class="topnav-avatar" title="Profil">
            <?php if (!empty(session()->get('foto_profil'))): ?>
              <img src="<?= base_url('assets/img/profil/' . session()->get('foto_profil')) ?>">
            <?php else: ?>
              <?= strtoupper(substr(session()->get('nama') ?? 'S', 0, 1)) ?>
            <?php endif; ?>
          </a>

        </div>
      </header>

      <!-- CONTENT -->
      <main class="content">

        <!-- ── PROFILE BANNER ── -->
        <div class="profile-banner">
          <div class="banner-left">
            <div class="banner-avatar">
              <?php if (!empty($seller['foto_profil'])): ?>
                <img src="<?= base_url('assets/img/profil/' . esc($seller['foto_profil'])) ?>" alt="Foto Profil" />
              <?php else: ?>
                <div class="avatar-initials"><?= strtoupper(substr($seller['nama'], 0, 1)) ?></div>
              <?php endif; ?>
            </div>
            <div class="banner-info">
              <h2><?= esc($seller['nama']) ?></h2>
              <p>
                ★ <?= number_format($seller['rating'] ?? 0, 1) ?> Seller Rating
                &nbsp;•&nbsp;
                Member since <?= date('Y', strtotime($seller['created_at'])) ?>
              </p>
            </div>
          </div>
          <a href="<?= base_url('seller/profile') ?>" class="btn-edit-profile">Edit Profile</a>
        </div>

        <!-- ── STAT CARDS ── -->
        <div class="stat-grid">

          <!-- Active Listings -->
          <div class="stat-card">
            <div class="stat-icon purple">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                <line x1="3" y1="6" x2="21" y2="6" />
                <path d="M16 10a4 4 0 0 1-8 0" />
              </svg>
            </div>
            <p class="stat-label">ACTIVE LISTINGS</p>
            <p class="stat-value"><?= str_pad($stats['active_listings'] ?? 0, 2, '0', STR_PAD_LEFT) ?></p>
          </div>

          <!-- Add New Product (CTA card) -->
          <a href="<?= base_url('seller/produk/tambah') ?>" class="stat-card cta-card">
            <div class="stat-icon cta-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="16" />
                <line x1="8" y1="12" x2="16" y2="12" />
              </svg>
            </div>
            <p class="stat-label cta-label">ADD NEW PRODUCT</p>
            <p class="cta-sub">Turn your treasures into cash</p>
          </a>

          <!-- Pending Approval -->
          <div class="stat-card">
            <div class="stat-icon gold">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
              </svg>
            </div>
            <p class="stat-label">PENDING APPROVAL</p>
            <div class="stat-row">
              <p class="stat-value gold"><?= str_pad($stats['pending_approval'] ?? 0, 2, '0', STR_PAD_LEFT) ?></p>
              <?php if (($stats['pending_approval'] ?? 0) > 0): ?>
                <span class="badge-urgent">URGENT</span>
              <?php endif; ?>
            </div>
          </div>

          <!-- Ready to Ship -->
          <div class="stat-card">
            <div class="stat-icon teal">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="1" y="3" width="15" height="13" rx="1" />
                <path d="M16 8h4l3 5v3h-7V8z" />
                <circle cx="5.5" cy="18.5" r="2.5" />
                <circle cx="18.5" cy="18.5" r="2.5" />
              </svg>
            </div>
            <p class="stat-label">READY TO SHIP</p>
            <p class="stat-value teal"><?= str_pad($stats['ready_to_ship'] ?? 0, 2, '0', STR_PAD_LEFT) ?></p>
          </div>

        </div>

        <!-- ── RECENT ORDERS ── -->
        <div class="orders-section">
          <div class="orders-header">
            <h3>Recent Orders Needing Action</h3>
            <a href="<?= base_url('seller/orders') ?>" class="link-viewall">View All Orders</a>
          </div>

          <div class="orders-list">
            <?php if (empty($orders)): ?>
              <div class="orders-empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="48" height="48">
                  <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                  <line x1="3" y1="6" x2="21" y2="6" />
                  <path d="M16 10a4 4 0 0 1-8 0" />
                </svg>
                <p>Belum ada order yang perlu ditindaklanjuti.</p>
              </div>
            <?php else: ?>
              <?php foreach ($orders as $order): ?>
                <div class="order-row">
                  <!-- Foto produk -->
                  <div class="order-img">
                    <?php if (!empty($order['foto_produk'])): ?>
                      <img src="<?= base_url('assets/img/produk/' . esc($order['foto_produk'])) ?>"
                        alt="<?= esc($order['nama_produk']) ?>" />
                    <?php else: ?>
                      <div class="order-img-placeholder">📦</div>
                    <?php endif; ?>
                  </div>

                  <!-- Info order -->
                  <div class="order-info">
                    <h4><?= esc($order['nama_produk']) ?></h4>
                    <p class="order-meta">Order #<?= esc($order['kode_order']) ?> •
                      <?= date('M d, Y', strtotime($order['created_at'])) ?>
                    </p>
                    <div class="order-status-row">
                      <?php
                      $statusClass = match ($order['status']) {
                        'menunggu' => 'status-waiting',
                        'verifikasi' => 'status-verify',
                        'selesai' => 'status-done',
                        default => 'status-waiting'
                      };
                      $statusLabel = match ($order['status']) {
                        'menunggu' => 'Waiting for Delivery',
                        'verifikasi' => 'Needs Verification',
                        'selesai' => 'Completed',
                        default => 'Waiting for Delivery'
                      };
                      ?>
                      <span class="order-status <?= $statusClass ?>"><?= $statusLabel ?></span>
                      <span class="order-buyer">👤 Buyer: <?= esc($order['nama_pembeli']) ?></span>
                    </div>
                  </div>

                  <!-- Harga & aksi -->
                  <div class="order-right">
                    <div class="order-price-wrap">
                      <p class="order-price">Rp <?= number_format($order['harga'], 0, ',', '.') ?></p>
                      <p class="order-pay-method">PAID VIA <?= strtoupper($order['metode_bayar'] ?? 'COD') ?></p>
                    </div>
                    <div class="order-actions">
                      <?php if ($order['status'] !== 'selesai'): ?>
                        <a href="<?= base_url('seller/orders/verify/' . $order['id']) ?>"
                          class="btn-verify <?= $order['status'] === 'verifikasi' ? 'active' : '' ?>">
                          Verify Payment
                        </a>
                      <?php endif; ?>
                      <?php if ($order['status'] === 'selesai'): ?>
                        <a href="<?= base_url('seller/orders/archive/' . $order['id']) ?>" class="btn-archive">Archive</a>
                      <?php else: ?>
                        <a href="<?= base_url('seller/orders/detail/' . $order['id']) ?>" class="btn-details">Details</a>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

      </main><!-- .content -->

      <!-- FOOTER -->
      <?= view('partials/footer') ?>

    </div><!-- .main-wrap -->
  </div><!-- .app-layout -->

  <script>
    function toggleSidebar() {
      document.querySelector('.sidebar').classList.toggle('collapsed');
    }
  </script>

</body>

</html>