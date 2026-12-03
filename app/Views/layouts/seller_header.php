<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/seller-dashboard.css') ?>">
    <?= $this->renderSection('styles') ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/checkout.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/modal.css') ?>">
</head>

<body>

    <div class="app-layout">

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
                    <a href="<?= base_url('seller') ?>"
                        class="nav-item <?= ($activeMenu ?? '') == 'dashboard' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="3" width="7" height="7" rx="1" />
                            <rect x="3" y="14" width="7" height="7" rx="1" />
                            <rect x="14" y="14" width="7" height="7" rx="1" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="<?= base_url('seller/listings') ?>"
                        class="nav-item <?= ($activeMenu ?? '') == 'listings' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                            <rect x="9" y="3" width="6" height="4" rx="1" />
                        </svg>
                        <span>My Listings</span>
                    </a>
                    <a href="<?= base_url('seller/negosiasi') ?>"
                        class="nav-item <?= ($activeMenu ?? '') == 'negosiasi' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                        <span>Negotiations</span>
                        <?php if (isset($pendingCount) && $pendingCount > 0): ?>
                            <span
                                style="background:#ef4444;color:white;border-radius:50%;padding:1px 6px;font-size:11px;margin-left:auto;"><?= $pendingCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= base_url('seller/orders') ?>"
                        class="nav-item <?= ($activeMenu ?? '') == 'orders' ? 'active' : '' ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="1" y="3" width="15" height="13" rx="1" />
                            <path d="M16 8h4l3 5v3h-7V8z" />
                            <circle cx="5.5" cy="18.5" r="2.5" />
                            <circle cx="18.5" cy="18.5" r="2.5" />
                        </svg>
                        <span>Orders</span>
                    </a>
                    <a href="<?= base_url('seller/reviews') ?>"
                        class="nav-item <?= ($activeMenu ?? '') == 'reviews' ? 'active' : '' ?>">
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
                <a href="<?= base_url('/seller/logout') ?>" class="nav-item-bottom">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    Logout
                </a>
            </div>
        </aside>

        <div class="main-wrap">
            <!-- TOPNAV dengan notif -->
            <header class="topnav">
                <div class="topnav-right">
                    <!-- Notifikasi Bell -->
                    <a href="<?= base_url('/seller/notifikasi') ?>" class="topnav-icon" title="Notifikasi"
                        style="position:relative;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                        </svg>
                        <?php if (($seller_unread ?? 0) > 0): ?>
                            <span class="notif-dot"></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= base_url('chat') ?>" class="topnav-icon" title="Pesan">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                    </a>
                    <a href="<?= base_url('/seller/profile') ?>" class="topnav-avatar" title="Profil">
                        <?php if (!empty(session()->get('foto_profil'))): ?>
                            <img src="<?= base_url('assets/img/profil/' . session()->get('foto_profil')) ?>">
                        <?php else: ?>
                            <?= strtoupper(substr(session()->get('nama') ?? 'S', 0, 1)) ?>
                        <?php endif; ?>
                    </a>
                </div>
            </header>
            <main class="content">
                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        }
    </script>

    <?= $this->renderSection('scripts') ?>
</body>

</html>