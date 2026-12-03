<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Notifikasi – SecondChance</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cust-notifikasi.css') ?>">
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
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                    <input type="text" placeholder="Search treasures..." />
                </div>
                <a href="<?= base_url('notifikasi') ?>" class="nav-icon-btn" style="position:relative;"
                    title="Notifikasi">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                    </svg>
                    <?php if (($unread_count ?? 0) > 0): ?>
                        <span class="notif-badge"><?= $unread_count ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= base_url('chat') ?>" class="nav-icon-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                </a>
                <a href="<?= base_url('profile') ?>" class="nav-icon-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </a>
            </div>
        </div>
    </nav>

    <!-- MAIN -->
    <main class="notif-page">
        <div class="notif-page-container">

            <!-- Header -->
            <div class="notif-page-header">
                <div>
                    <h1>Your Activity</h1>
                    <p>Stay updated on your recent negotiations, orders, and community feedback.</p>
                </div>
                <div class="header-actions">
                    <?php if (($unread_count ?? 0) > 0): ?>
                        <button class="btn-mark-all" onclick="markAllRead()">Mark all as read</button>
                    <?php endif; ?>
                    <span class="btn-notif-settings">Notification Settings</span>
                </div>
            </div>

            <div class="notif-layout">

                <!-- ═══ SIDEBAR ═══ -->
                <div class="notif-sidebar">
                    <div class="sidebar-card">
                        <h3>Categories</h3>
                        <div class="category-list">
                            <button class="category-btn active" onclick="filterCategory('all', this)">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 20V10M12 20V4M6 20v-6" />
                                </svg>
                                All Notifications
                            </button>
                            <button class="category-btn" onclick="filterCategory('nego', this)">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path
                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                </svg>
                                Negotiations
                            </button>
                            <button class="category-btn" onclick="filterCategory('payment', this)">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="1" y="4" width="22" height="16" rx="2" />
                                    <line x1="1" y1="10" x2="23" y2="10" />
                                </svg>
                                Payment
                            </button>
                            <button class="category-btn" onclick="filterCategory('ship', this)">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="1" y="3" width="15" height="13" />
                                    <path d="M16 8h4l3 5v3h-7V8z" />
                                    <circle cx="5.5" cy="18.5" r="2.5" />
                                    <circle cx="18.5" cy="18.5" r="2.5" />
                                </svg>
                                Shipping
                            </button>
                            <button class="category-btn" onclick="filterCategory('review', this)">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polygon
                                        points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                </svg>
                                Reviews
                            </button>
                        </div>
                    </div>

                    <!-- Tip card -->
                    <div class="tip-card">
                        <span class="tip-label">SELLER TIP</span>
                        <h4>Fast response increases sales!</h4>
                        <p>Sellers who respond to negotiations within 2 hours are 60% more likely to close the deal.</p>
                    </div>
                </div>

                <!-- ═══ NOTIF FEED ═══ -->
                <div class="notif-feed" id="notifFeed">

                    <?php if (empty($notifikasi)): ?>
                        <div class="notif-empty-state">
                            <p>Belum ada notifikasi.</p>
                        </div>
                    <?php else: ?>
                        <?php
                        if (!function_exists('timeAgoIndonesia')) {
                            function timeAgoIndonesia($datetime)
                            {
                                $now = new DateTime();
                                $ago = new DateTime($datetime);
                                $diff = $now->diff($ago);
                                if ($diff->i < 1 && $diff->h < 1 && $diff->d < 1)
                                    return 'Baru saja';
                                if ($diff->h < 1)
                                    return $diff->i . ' menit lalu';
                                if ($diff->d < 1)
                                    return $diff->h . ' jam lalu';
                                if ($diff->d < 7)
                                    return $diff->d . ' hari lalu';
                                return $ago->format('d M Y');
                            }
                        }
                        ?>
                        <?php foreach ($notifikasi as $notif):
                            $tipe = $notif['tipe'] ?? 'default';
                            $isUnread = !$notif['is_read'];
                            $timeAgo = timeAgoIndonesia($notif['created_at']);

                            // Tentukan icon & kategori filter
                            $iconClass = 'icon-default';
                            $emoji = '🔔';
                            $filterKey = 'all';
                            if (in_array($tipe, ['new_offer', 'accepted', 'declined', 'countered'])) {
                                $iconClass = 'icon-nego';
                                $emoji = '🤝';
                                $filterKey = 'nego';
                            } elseif (in_array($tipe, ['pembayaran', 'payment'])) {
                                $iconClass = 'icon-payment';
                                $emoji = '✅';
                                $filterKey = 'payment';
                            } elseif ($tipe === 'pengiriman') {
                                $iconClass = 'icon-ship';
                                $emoji = '🚚';
                                $filterKey = 'ship';
                            } elseif ($tipe === 'review') {
                                $iconClass = 'icon-review';
                                $emoji = '⭐';
                                $filterKey = 'review';
                            }
                            ?>
                            <div class="notif-feed-item <?= $isUnread ? 'unread' : '' ?>" data-id="<?= $notif['id'] ?>"
                                data-category="<?= $filterKey ?>" onclick="readNotifItem(<?= $notif['id'] ?>, this)">

                                <div class="notif-feed-icon <?= $iconClass ?>"><?= $emoji ?></div>

                                <div class="notif-feed-body">
                                    <div class="notif-feed-top">
                                        <div class="notif-feed-title"><?= esc($notif['judul']) ?></div>
                                        <div class="notif-feed-time"><?= $timeAgo ?></div>
                                    </div>
                                    <div class="notif-feed-msg"><?= esc($notif['pesan']) ?></div>

                                    <!-- Action buttons berdasarkan tipe -->
                                    <?php if ($tipe === 'accepted'): ?>
                                        <div class="notif-feed-actions">
                                            <a href="<?= base_url('orders') ?>" class="btn-notif-primary">Buy Now</a>
                                            <a href="<?= base_url('orders') ?>" class="btn-notif-outline">Message Seller</a>
                                        </div>

                                    <?php elseif ($tipe === 'pembayaran'): ?>
                                        <div class="notif-feed-actions">
                                            <a href="<?= base_url('orders') ?>" class="btn-notif-outline"
                                                style="color:var(--purple);border-color:var(--purple);">
                                                Download Invoice ↓
                                            </a>
                                        </div>

                                    <?php elseif ($tipe === 'pengiriman'): ?>
                                        <div class="notif-feed-actions">
                                            <a href="<?= base_url('orders') ?>" class="btn-notif-primary">View Order</a>
                                        </div>
                                    <?php endif; ?>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div><!-- .notif-feed -->
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <?= view('partials/footer') ?>

    <script>
        // ── Filter kategori
        function filterCategory(cat, btn) {
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.notif-feed-item').forEach(item => {
                if (cat === 'all' || item.dataset.category === cat) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // ── Mark notif as read on click
        async function readNotifItem(id, el) {
            if (el.classList.contains('unread')) {
                el.classList.remove('unread');
                try {
                    await fetch('<?= base_url('notifikasi/read/') ?>' + id, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                        }
                    });
                    // Update badge di navbar
                    const badge = document.querySelector('.notif-badge');
                    if (badge) {
                        const count = parseInt(badge.textContent) - 1;
                        if (count <= 0) badge.remove();
                        else badge.textContent = count;
                    }
                } catch (e) { }
            }
        }

        // ── Mark all as read
        async function markAllRead() {
            try {
                await fetch('<?= base_url('notifikasi/read-all') ?>', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                    }
                });
                document.querySelectorAll('.notif-feed-item.unread').forEach(el => el.classList.remove('unread'));
                document.querySelector('.notif-badge')?.remove();
                document.querySelector('.btn-mark-all')?.remove();
            } catch (e) { }
        }
    </script>

</body>

</html>