<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($seller['nama']) ?> – SecondChance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
  <style>
    .profile-page { max-width: 1060px; margin: 0 auto; padding: 40px 24px 80px; }

    /* ── HERO ── */
    .profile-hero {
      display: flex; align-items: flex-start; gap: 24px;
      background: white; border-radius: 20px;
      padding: 28px 32px; margin-bottom: 28px;
      border: 1px solid var(--border); box-shadow: var(--shadow);
      animation: fadeUp 0.4s ease both;
    }
    .hero-avatar {
      width: 90px; height: 90px; border-radius: 50%;
      border: 3px solid var(--purple-light); overflow: hidden;
      flex-shrink: 0; background: var(--purple);
      display: flex; align-items: center; justify-content: center;
      color: white; font-size: 34px; font-weight: 700;
      font-family: 'Fraunces', serif;
      position: relative;
    }
    .hero-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .hero-verified-badge {
      position: absolute; bottom: 0; right: 0;
      width: 22px; height: 22px;
      background: var(--purple); border-radius: 50%;
      border: 2px solid white;
      display: flex; align-items: center; justify-content: center;
    }
    .hero-verified-badge svg { color: white; }

    .hero-info { flex: 1; }
    .hero-name-row {
      display: flex; align-items: center; gap: 10px;
      margin-bottom: 4px; flex-wrap: wrap;
    }
    .hero-name {
      font-family: 'Fraunces', serif;
      font-size: 24px; font-weight: 700; color: var(--text);
    }
    .badge-trusted {
      background: #FEF3C7; color: #92400E;
      font-size: 11px; font-weight: 700;
      padding: 4px 10px; border-radius: 50px;
      border: 1px solid #FDE68A;
      letter-spacing: 0.04em;
    }
    .hero-nim { font-size: 13px; color: var(--muted); margin-bottom: 10px; }

    .hero-rating-row {
      display: flex; align-items: center; gap: 10px;
      margin-bottom: 14px; flex-wrap: wrap;
    }
    .hero-stars { color: var(--gold); font-size: 18px; letter-spacing: 1px; }
    .hero-rating-num { font-size: 18px; font-weight: 700; color: var(--text); }
    .hero-review-count { font-size: 13px; color: var(--muted); }
    .hero-dot { color: var(--border); }
    .hero-transaksi { font-size: 13px; color: var(--muted); }

    .hero-tags { display: flex; gap: 8px; flex-wrap: wrap; }
    .hero-tag {
      background: var(--bg); border: 1px solid var(--border);
      color: var(--muted); font-size: 12px; font-weight: 600;
      padding: 5px 12px; border-radius: 50px;
    }

    /* ── MAIN LAYOUT ── */
    .main-section-title {
      font-family: 'Fraunces', serif;
      font-size: 24px; font-weight: 700;
      color: var(--text); margin-bottom: 4px;
    }
    .main-section-sub { font-size: 13px; color: var(--muted); margin-bottom: 20px; }

    /* Two-column grid: Reviews | Produk */
    .content-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      align-items: start;
      animation: fadeUp 0.4s 0.1s ease both;
    }

    /* ── REVIEWS COLUMN ── */
    .rating-summary-card {
      background: white; border-radius: 18px; padding: 24px;
      border: 1px solid var(--border); box-shadow: var(--shadow);
      margin-bottom: 16px;
    }
    .rating-big-num {
      font-family: 'Fraunces', serif;
      font-size: 52px; font-weight: 700; color: var(--purple); line-height: 1;
    }
    .rating-big-stars { font-size: 20px; color: var(--gold); margin: 6px 0; }
    .rating-total-text { font-size: 13px; color: var(--muted); margin-bottom: 18px; }

    .bar-row { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }
    .bar-lbl { font-size: 12px; color: var(--muted); width: 10px; text-align: right; }
    .bar-track { flex: 1; height: 7px; background: var(--bg); border-radius: 50px; overflow: hidden; }
    .bar-fill { height: 100%; background: var(--gold); border-radius: 50px; transition: width 0.6s; }
    .bar-pct { font-size: 11px; color: var(--muted); width: 28px; text-align: right; }

    .filter-group { display: flex; flex-direction: column; gap: 8px; margin-top: 16px; }
    .filter-btn {
      padding: 9px 16px; border-radius: 50px; font-size: 13px; font-weight: 600;
      cursor: pointer; transition: all 0.2s; font-family: 'DM Sans', sans-serif;
      border: 1.5px solid var(--border); background: white; color: var(--muted);
      display: flex; justify-content: space-between; align-items: center;
    }
    .filter-btn.active { background: var(--purple); color: white; border-color: var(--purple); }
    .filter-btn span { font-size: 11px; background: rgba(255,255,255,0.2); padding: 2px 7px; border-radius: 50px; }
    .filter-btn:not(.active) span { background: var(--bg); color: var(--muted); }

    /* Review cards */
    .review-card {
      background: white; border-radius: 14px; padding: 18px 20px;
      margin-bottom: 12px; border: 1px solid var(--border); box-shadow: var(--shadow);
      transition: var(--transition);
    }
    .review-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.09); }
    .review-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; }
    .reviewer { display: flex; align-items: center; gap: 10px; }
    .reviewer-av {
      width: 38px; height: 38px; border-radius: 50%;
      background: linear-gradient(135deg, #6C5CE7, #a29bfe);
      color: white; font-weight: 700; font-size: 14px;
      display: flex; align-items: center; justify-content: center; flex-shrink: 0;
      overflow: hidden;
    }
    .reviewer-av img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
    .reviewer-name { font-size: 14px; font-weight: 700; color: var(--text); }
    .reviewer-meta { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .reviewer-meta a { color: var(--purple); font-weight: 600; text-decoration: none; }
    .review-stars { color: var(--gold); font-size: 15px; flex-shrink: 0; }
    .review-tag {
      display: inline-block; padding: 3px 10px; border-radius: 20px;
      background: var(--purple-light); color: var(--purple);
      font-size: 11px; font-weight: 600; margin-bottom: 8px;
    }
    .review-text { font-size: 14px; color: #374151; line-height: 1.7; }

    .btn-load {
      display: flex; align-items: center; justify-content: center;
      margin: 16px auto 0; padding: 11px 28px;
      border: 2px solid var(--purple); background: white; color: var(--purple);
      border-radius: 50px; font-size: 14px; font-weight: 700;
      cursor: pointer; transition: all 0.2s; font-family: 'DM Sans', sans-serif;
      width: fit-content;
    }
    .btn-load:hover { background: var(--purple); color: white; }

    /* ── PRODUK COLUMN ── */
    .produk-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .produk-card {
      background: white; border-radius: 16px;
      border: 1px solid var(--border); box-shadow: var(--shadow);
      overflow: hidden; text-decoration: none;
      transition: var(--transition);
      display: block;
    }
    .produk-card:hover { transform: translateY(-4px); box-shadow: 0 10px 32px rgba(0,0,0,0.12); }

    .produk-img {
      position: relative; aspect-ratio: 1;
      background: #1A1A2E; overflow: hidden;
    }
    .produk-img img {
      width: 100%; height: 100%; object-fit: cover;
      transition: transform 0.4s ease;
    }
    .produk-card:hover .produk-img img { transform: scale(1.06); }
    .produk-img-placeholder {
      width: 100%; height: 100%;
      display: flex; align-items: center; justify-content: center;
      font-size: 32px; background: var(--bg);
    }

    .status-chip {
      position: absolute; top: 10px; left: 10px;
      padding: 4px 10px; border-radius: 50px;
      font-size: 11px; font-weight: 700;
      letter-spacing: 0.04em;
    }
    .status-tersedia { background: #10B981; color: white; }
    .status-pending  { background: var(--gold); color: white; }
    .status-terjual  { background: #6B7280; color: white; }

    .produk-body { padding: 12px 14px; }
    .produk-nama {
      font-family: 'Fraunces', serif;
      font-size: 14px; font-weight: 700; color: var(--text);
      margin-bottom: 4px;
      display: -webkit-box; -webkit-line-clamp: 2;
      -webkit-box-orient: vertical; overflow: hidden;
      line-height: 1.3;
    }
    .produk-harga {
      font-size: 16px; font-weight: 700; color: var(--purple);
      margin-bottom: 8px;
    }
    .btn-beli-produk {
      display: block; width: 100%;
      padding: 9px; text-align: center;
      background: var(--gold); color: white;
      border: none; border-radius: 50px;
      font-size: 13px; font-weight: 700;
      font-family: 'DM Sans', sans-serif;
      text-decoration: none; cursor: pointer;
      transition: var(--transition);
    }
    .btn-beli-produk:hover { background: #D97706; }

    /* Empty produk */
    .produk-empty {
      grid-column: 1/-1; text-align: center;
      padding: 40px 20px; background: white;
      border-radius: 16px; border: 1px solid var(--border); color: var(--muted);
    }

    /* Section headers */
    .col-header { margin-bottom: 16px; }
    .col-header h2 {
      font-family: 'Fraunces', serif;
      font-size: 22px; font-weight: 700; color: var(--text); margin-bottom: 2px;
    }
    .col-header p { font-size: 13px; color: var(--muted); }

    .empty-reviews {
      text-align: center; padding: 40px 20px;
      background: white; border-radius: 14px;
      border: 1px solid var(--border); color: var(--muted);
    }

    @media (max-width: 768px) {
      .content-grid { grid-template-columns: 1fr; }
      .profile-hero { flex-direction: column; }
      .produk-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 480px) {
      .produk-grid { grid-template-columns: 1fr; }
    }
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
    </div>
    <div class="nav-right">
      <div class="search-bar">
        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" placeholder="Search treasures...">
      </div>
      <a href="<?= base_url('notifikasi') ?>" class="nav-icon-btn" style="position:relative;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <?php if(($unreadNotif ?? 0) > 0): ?>
          <span class="notif-badge"><?= $unreadNotif ?></span>
        <?php endif; ?>
      </a>
      <a href="<?= base_url('wishlist') ?>" class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
      </a>
      <a href="<?= base_url('profile') ?>" class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </a>
    </div>
  </div>
</nav>

<div class="profile-page">

  <!-- ── HERO ── -->
  <div class="profile-hero">
    <div class="hero-avatar">
      <?php if(!empty($seller['foto_profil'])): ?>
        <img src="<?= base_url('assets/img/profil/' . esc($seller['foto_profil'])) ?>" alt="<?= esc($seller['nama']) ?>">
      <?php else: ?>
        <?= strtoupper(substr($seller['nama'], 0, 1)) ?>
      <?php endif; ?>
      <div class="hero-verified-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" width="10" height="10"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
    </div>

    <div class="hero-info">
      <div class="hero-name-row">
        <h1 class="hero-name"><?= esc($seller['nama']) ?></h1>
        <?php if(!empty($seller['is_trusted'])): ?>
          <span class="badge-trusted">TRUSTED SELLER</span>
        <?php endif; ?>
      </div>
      <p class="hero-nim">NIM: <?= esc(substr($seller['nim'], 0, 4) . '******' . substr($seller['nim'], -2)) ?></p>

      <div class="hero-rating-row">
        <span class="hero-stars">
          <?php for($i=1;$i<=5;$i++) echo $i <= floor($avgRating) ? '★' : '☆'; ?>
        </span>
        <span class="hero-rating-num"><?= $avgRating ?></span>
        <span class="hero-review-count">(<?= $totalReview ?> Review)</span>
        <span class="hero-dot">•</span>
        <span class="hero-transaksi"><?= $itemsSold ?> Transaksi Berhasil</span>
      </div>

      <div class="hero-tags">
        <span class="hero-tag">⚡ Respon Cepat</span>
        <span class="hero-tag">✓ Barang Sesuai</span>
        <span class="hero-tag">Member since <?= date('Y', strtotime($seller['created_at'])) ?></span>
      </div>
    </div>
  </div>

  <!-- ── CONTENT GRID ── -->
  <div class="content-grid">

    <!-- ═══ KOLOM KIRI: REVIEWS ═══ -->
    <div>
      <div class="col-header">
        <h2>Seller Reviews</h2>
        <p>Verified campus treasures and curated experiences.</p>
      </div>

      <!-- Rating summary -->
      <div class="rating-summary-card">
        <div class="rating-big-num"><?= $avgRating ?></div>
        <div class="rating-big-stars">
          <?php for($i=1;$i<=5;$i++) echo $i <= floor($avgRating) ? '★' : '☆'; ?>
        </div>
        <div class="rating-total-text"><?= $totalReview ?> Total Reviews</div>

        <?php foreach([5,4,3,2,1] as $star):
          $pct = $totalReview > 0 ? round(($ratingDist[$star] / $totalReview) * 100) : 0;
        ?>
          <div class="bar-row">
            <span class="bar-lbl"><?= $star ?></span>
            <div class="bar-track">
              <div class="bar-fill" style="width:<?= $pct ?>%"></div>
            </div>
            <span class="bar-pct"><?= $pct ?>%</span>
          </div>
        <?php endforeach; ?>

        <div class="filter-group">
          <button class="filter-btn active" onclick="filterReviews('all', this)">
            All Reviews <span><?= $totalReview ?></span>
          </button>
          <button class="filter-btn" onclick="filterReviews('5', this)">
            5 Stars Only <span><?= $ratingDist[5] ?></span>
          </button>
        </div>
      </div>

      <!-- Review list -->
      <?php if(empty($reviews)): ?>
        <div class="empty-reviews">
          <div style="font-size:36px;margin-bottom:8px;">⭐</div>
          <p>Belum ada review untuk seller ini.</p>
        </div>
      <?php else: ?>
        <?php foreach($reviews as $i => $r): ?>
          <div class="review-card" data-rating="<?= $r['rating'] ?>"
               style="<?= $i >= 3 ? 'display:none;' : '' ?>">
            <div class="review-top">
              <div class="reviewer">
                <div class="reviewer-av">
                  <?php if(!empty($r['foto_pembeli'])): ?>
                    <img src="<?= base_url('assets/img/profil/' . esc($r['foto_pembeli'])) ?>">
                  <?php else: ?>
                    <?= strtoupper(substr($r['nama_pembeli'] ?? 'B', 0, 1)) ?>
                  <?php endif; ?>
                </div>
                <div>
                  <div class="reviewer-name"><?= esc($r['nama_pembeli'] ?? 'Buyer') ?></div>
                  <div class="reviewer-meta">
                    <?= date('F d, Y', strtotime($r['created_at'])) ?>
                    · <a href="#">Verified Purchase</a>
                  </div>
                </div>
              </div>
              <div class="review-stars">
                <?php for($s=1;$s<=5;$s++) echo $s <= $r['rating'] ? '★' : '☆'; ?>
              </div>
            </div>
            <?php if(!empty($r['nama_produk'])): ?>
              <div class="review-tag"><?= esc($r['nama_produk']) ?></div>
            <?php endif; ?>
            <div class="review-text">
              <?= !empty($r['komentar']) ? esc($r['komentar']) : '<em style="color:var(--muted)">Tidak ada komentar.</em>' ?>
            </div>
          </div>
        <?php endforeach; ?>

        <?php if(count($reviews) > 3): ?>
          <button class="btn-load" id="btnLoad" onclick="loadMore()">
            See Reviews <span id="loadCount"><?= count($reviews) - 3 ?></span> More ∨
          </button>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <!-- ═══ KOLOM KANAN: PRODUK ═══ -->
    <div>
      <div class="col-header">
        <h2>Produk</h2>
        <p>Barang yang sedang dijual oleh seller ini.</p>
      </div>

      <div class="produk-grid">
        <?php if(empty($produkAktif)): ?>
          <div class="produk-empty">
            <div style="font-size:36px;margin-bottom:8px;">📦</div>
            <p>Belum ada produk aktif.</p>
          </div>
        <?php else: ?>
          <?php foreach($produkAktif as $p): ?>
            <a href="<?= base_url('produk/' . $p['id']) ?>" class="produk-card">
              <div class="produk-img">
                <?php if(!empty($p['foto_utama'])): ?>
                  <img src="<?= base_url('assets/img/produk/' . esc($p['foto_utama'])) ?>"
                       alt="<?= esc($p['nama_produk']) ?>"
                       onerror="this.parentElement.innerHTML='<div class=\'produk-img-placeholder\'>📦</div>'" />
                <?php else: ?>
                  <div class="produk-img-placeholder">📦</div>
                <?php endif; ?>
                <span class="status-chip status-<?= $p['status'] ?>">
                  <?= ucfirst($p['status']) ?>
                </span>
              </div>
              <div class="produk-body">
                <div class="produk-nama"><?= esc($p['nama_produk']) ?></div>
                <div class="produk-harga">Rp <?= number_format($p['harga'], 0, ',', '.') ?></div>
                <span class="btn-beli-produk">Beli Sekarang →</span>
              </div>
            </a>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </div><!-- .content-grid -->
</div>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-inner">
    <a href="/" class="footer-logo">SecondChance Campus</a>
    <div class="footer-links">
      <a href="#">About Us</a>
      <a href="#">Safety Tips</a>
      <a href="#">Privacy Policy</a>
      <a href="#">Contact Support</a>
    </div>
    <p class="footer-copy">© 2026 SecondChance Campus. Curating the next generation of preloved university treasures.</p>
  </div>
</footer>

<script>
// Filter reviews
function filterReviews(type, btn) {
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  let shown = 0;
  document.querySelectorAll('.review-card').forEach(card => {
    const match = type === 'all' || card.dataset.rating === type;
    card.style.display = (match && shown < 3) ? '' : 'none';
    if (match && shown < 3) shown++;
  });

  const loadBtn = document.getElementById('btnLoad');
  if (loadBtn) {
    const hidden = Array.from(document.querySelectorAll('.review-card'))
      .filter(c => c.style.display === 'none' &&
        (type === 'all' || c.dataset.rating === type)).length;
    if (hidden > 0) {
      loadBtn.style.display = 'flex';
      document.getElementById('loadCount').textContent = hidden;
    } else {
      loadBtn.style.display = 'none';
    }
  }
}

// Load more reviews
let shownCount = 3;
function loadMore() {
  const cards = Array.from(document.querySelectorAll('.review-card'));
  let added = 0;
  cards.forEach(card => {
    if (card.style.display === 'none' && added < 3) {
      card.style.display = '';
      added++; shownCount++;
    }
  });
  const remaining = cards.filter(c => c.style.display === 'none').length;
  const loadBtn = document.getElementById('btnLoad');
  if (remaining === 0) {
    loadBtn.style.display = 'none';
  } else {
    document.getElementById('loadCount').textContent = remaining;
  }
}
</script>

</body>
</html>