<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Favorite – SecondChance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
  <style>
    .wishlist-page {
      min-height: calc(100vh - var(--nav-h));
      background: var(--bg);
      padding: 48px 24px 80px;
    }
    .wishlist-container { max-width: 1100px; margin: 0 auto; }

    /* ── HEADER ── */
    .wishlist-header {
      margin-bottom: 40px;
      animation: fadeUp 0.4s ease both;
    }
    .wishlist-header h1 {
      font-family: 'Fraunces', serif;
      font-size: clamp(36px, 5vw, 52px);
      font-weight: 700;
      color: var(--text);
      margin-bottom: 8px;
    }
    .wishlist-header p {
      font-size: 15px; color: var(--muted);
      line-height: 1.6; max-width: 500px;
    }

    /* ── GRID ── */
    .wishlist-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 24px;
      animation: fadeUp 0.4s 0.1s ease both;
    }

    /* ── PRODUCT CARD ── */
    .wish-card {
      background: white;
      border-radius: 20px;
      overflow: hidden;
      border: 1px solid var(--border);
      box-shadow: var(--shadow);
      transition: var(--transition);
      position: relative;
      display: flex;
      flex-direction: column;
    }
    .wish-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 40px rgba(0,0,0,0.12);
    }

    /* Image */
    .wish-img {
      position: relative;
      aspect-ratio: 4/3;
      overflow: hidden;
      background: #1A1A2E;
    }
    .wish-img img {
      width: 100%; height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }
    .wish-card:hover .wish-img img { transform: scale(1.05); }

    /* Category badge on image */
    .wish-category {
      position: absolute;
      bottom: 10px; left: 10px;
      background: var(--purple);
      color: white;
      font-size: 10px; font-weight: 700;
      letter-spacing: 0.08em;
      padding: 4px 10px;
      border-radius: 50px;
      text-transform: uppercase;
    }

    /* Remove wishlist button */
    .wish-remove-btn {
      position: absolute;
      top: 10px; right: 10px;
      width: 36px; height: 36px;
      background: white;
      border: none; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
      transition: var(--transition);
      z-index: 2;
    }
    .wish-remove-btn svg { color: var(--purple); fill: var(--purple); }
    .wish-remove-btn:hover {
      background: #FEE2E2;
      transform: scale(1.1);
    }
    .wish-remove-btn:hover svg { color: #DC2626; fill: #DC2626; }

    /* Card body */
    .wish-body {
      padding: 16px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .wish-name {
      font-family: 'Fraunces', serif;
      font-size: 16px; font-weight: 700;
      color: var(--text);
      margin-bottom: 6px;
      line-height: 1.3;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .wish-price {
      font-size: 20px; font-weight: 700;
      color: var(--gold);
      margin-bottom: 8px;
    }
    .wish-meta {
      display: flex; align-items: center; gap: 8px;
      font-size: 12px; color: var(--muted);
      margin-bottom: 16px;
    }
    .wish-rating { color: var(--gold); font-weight: 600; }
    .wish-dot { color: var(--border); }
    .wish-location {
      display: flex; align-items: center; gap: 3px;
    }
    .wish-location svg { width: 11px; height: 11px; }

    /* Buy button */
    .btn-beli-wish {
      display: flex; align-items: center; justify-content: center; gap: 8px;
      width: 100%;
      padding: 13px;
      background: var(--gold);
      color: white;
      border: none; border-radius: 50px;
      font-size: 14px; font-weight: 700;
      font-family: 'DM Sans', sans-serif;
      text-decoration: none;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 4px 14px rgba(245,158,11,0.3);
      margin-top: auto;
    }
    .btn-beli-wish:hover { background: #D97706; transform: translateY(-2px); }

    /* ── EMPTY STATE ── */
    .wishlist-empty {
      grid-column: 1 / -1;
      text-align: center;
      padding: 80px 20px;
      animation: fadeUp 0.4s ease both;
    }
    .empty-heart {
      width: 80px; height: 80px;
      background: var(--bg);
      border: 2px dashed var(--border);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 20px;
    }
    .empty-heart svg { color: var(--muted); }
    .wishlist-empty h3 {
      font-family: 'Fraunces', serif;
      font-size: 24px; color: var(--text);
      margin-bottom: 8px;
    }
    .wishlist-empty p { font-size: 14px; color: var(--muted); margin-bottom: 24px; line-height: 1.6; }
    .btn-explore {
      display: inline-block;
      padding: 13px 32px;
      background: var(--purple); color: white;
      border-radius: 50px;
      font-weight: 700; font-size: 14px;
      text-decoration: none;
      box-shadow: 0 4px 14px rgba(108,92,231,0.3);
      transition: var(--transition);
    }
    .btn-explore:hover { background: #7C3AED; transform: translateY(-2px); }

    /* Toast */
    .toast {
      position: fixed; bottom: 32px; left: 50%;
      transform: translateX(-50%) translateY(100px);
      background: var(--text);
      color: white;
      padding: 12px 24px;
      border-radius: 50px;
      font-size: 14px; font-weight: 600;
      z-index: 9999;
      transition: transform 0.3s ease;
      white-space: nowrap;
    }
    .toast.show { transform: translateX(-50%) translateY(0); }

    /* Card removing animation */
    .wish-card.removing {
      animation: fadeOut 0.3s ease forwards;
    }
    @keyframes fadeOut {
      to { opacity: 0; transform: scale(0.9); }
    }

    @media (max-width: 640px) {
      .wishlist-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
    }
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
      <!-- Heart icon active karena di halaman wishlist -->
      <a href="<?= base_url('wishlist') ?>" class="nav-icon-btn" style="color:var(--purple);">
        <svg viewBox="0 0 24 24" fill="currentColor" stroke="none" width="22" height="22">
          <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
        </svg>
      </a>
      <a href="<?= base_url('profile') ?>" class="nav-icon-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </a>
    </div>
  </div>
</nav>

<!-- MAIN -->
<main class="wishlist-page">
  <div class="wishlist-container">

    <div class="wishlist-header">
      <h1>Favorite</h1>
      <p>The treasures you've bookmarked for your next big upgrade. Grab them before another student beats you to it.</p>
    </div>

    <div class="wishlist-grid" id="wishlistGrid">

      <?php if (empty($wishlist)): ?>
        <div class="wishlist-empty">
          <div class="empty-heart">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="36" height="36">
              <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
            </svg>
          </div>
          <h3>Wishlist masih kosong</h3>
          <p>Kamu belum menyimpan produk apapun. Tekan ikon ❤ di produk yang kamu suka untuk menyimpannya di sini!</p>
          <a href="<?= base_url('dashboard') ?>" class="btn-explore">Explore Marketplace</a>
        </div>

      <?php else: ?>
        <?php foreach ($wishlist as $item): ?>
          <div class="wish-card" id="card-<?= $item['produk_id'] ?>">

            <!-- Image -->
            <div class="wish-img">
              <a href="<?= base_url('produk/' . $item['produk_id']) ?>">
                <?php if (!empty($item['foto_utama'])): ?>
                  <img src="<?= base_url('assets/img/produk/' . esc($item['foto_utama'])) ?>"
                       alt="<?= esc($item['nama_produk']) ?>"
                       onerror="this.parentElement.style.background='#2D2D44'" />
                <?php endif; ?>
              </a>
              <span class="wish-category"><?= esc(strtoupper($item['kategori'])) ?></span>

              <!-- Remove from wishlist -->
              <button class="wish-remove-btn"
                      onclick="removeWishlist(<?= $item['produk_id'] ?>, this)"
                      title="Hapus dari wishlist">
                <svg viewBox="0 0 24 24" fill="currentColor" stroke="none" width="16" height="16">
                  <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
              </button>
            </div>

            <!-- Body -->
            <div class="wish-body">
              <a href="<?= base_url('produk/' . $item['produk_id']) ?>" style="text-decoration:none;">
                <h3 class="wish-name"><?= esc($item['nama_produk']) ?></h3>
              </a>
              <div class="wish-price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
              <div class="wish-meta">
                <span class="wish-rating">★ <?= number_format($item['rating'] ?? 0, 1) ?></span>
                <?php if (!empty($item['lokasi_cod'])): ?>
                  <span class="wish-dot">•</span>
                  <span class="wish-location">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <?= esc($item['lokasi_cod']) ?>
                  </span>
                <?php endif; ?>
              </div>

              <a href="<?= base_url('beli/' . $item['produk_id']) ?>" class="btn-beli-wish">
                Beli Sekarang →
              </a>
            </div>

          </div>
        <?php endforeach; ?>
      <?php endif; ?>

    </div>
  </div>
</main>

<!-- FOOTER -->
<?= view('partials/footer') ?>


<!-- Toast -->
<div class="toast" id="toast"></div>

<script>
function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2500);
}

async function removeWishlist(produkId, btn) {
  btn.disabled = true;

  try {
    const fd = new FormData();
    fd.append('produk_id', produkId);
    fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    const res = await fetch('<?= base_url('wishlist/toggle') ?>', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    });
    const result = await res.json();

    if (result.success) {
      const card = document.getElementById('card-' + produkId);
      card.classList.add('removing');
      setTimeout(() => {
        card.remove();
        showToast('Dihapus dari wishlist');
        // Cek kalau grid sudah kosong
        const grid = document.getElementById('wishlistGrid');
        if (grid.querySelectorAll('.wish-card').length === 0) {
          grid.innerHTML = `
            <div class="wishlist-empty">
              <div class="empty-heart">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="36" height="36">
                  <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
              </div>
              <h3>Wishlist masih kosong</h3>
              <p>Belum ada produk yang kamu simpan.</p>
              <a href="<?= base_url('dashboard') ?>" class="btn-explore">Explore Marketplace</a>
            </div>`;
        }
      }, 300);
    }
  } catch(e) {
    showToast('Gagal menghapus.');
  } finally {
    btn.disabled = false;
  }
}
</script>

</body>
</html>