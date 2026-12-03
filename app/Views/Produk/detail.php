<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= esc($produk['nama_produk']) ?> – SecondChance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/produk-detail.css') ?>">
</head>

<body>

  <!--NAVBAR (sama dengan dashboard)-->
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
          <input type="text" placeholder="Search treasures..." />
        </div>
        <a href="<?= base_url('notifikasi') ?>" class="nav-icon-btn" style="position:relative;">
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
        <a href="<?= base_url('wishlist') ?>" class="nav-icon-btn" title="Wishlist">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path
              d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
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

  <!--MAIN CONTENT-->
  <main class="detail-main">
    <div class="detail-container">

      <!-- ── BREADCRUMB + ACTION BUTTONS ── -->
      <div class="detail-topbar">
        <div class="topbar-left">
          <a href="javascript:history.back()" class="btn-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <path d="M19 12H5M12 5l-7 7 7 7" />
            </svg>
          </a>
          <nav class="breadcrumb">
            <a href="<?= base_url('dashboard') ?>">Marketplace</a>
            <span>›</span>
            <a
              href="<?= base_url('dashboard?kategori=' . esc($produk['kategori'])) ?>"><?= esc(ucfirst($produk['kategori'])) ?></a>
            <span>›</span>
            <span class="bc-current"><?= esc($produk['nama_produk']) ?></span>
          </nav>
        </div>
        <div class="topbar-right">
          <button class="btn-action-round" id="btnShare" title="Bagikan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="18" cy="5" r="3" />
              <circle cx="6" cy="12" r="3" />
              <circle cx="18" cy="19" r="3" />
              <line x1="8.59" y1="13.51" x2="15.42" y2="17.49" />
              <line x1="15.41" y1="6.51" x2="8.59" y2="10.49" />
            </svg>
          </button>
          <button class="btn-action-round btn-wishlist-detail" id="btnWishlist" title="Wishlist">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path
                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
            </svg>
          </button>
        </div>
      </div>

      <!-- ── GRID UTAMA ── -->
      <div class="detail-grid">

        <!-- KOLOM KIRI: Foto -->
        <div class="detail-left">
          <div class="main-photo">
            <?php if (!empty($produk['foto_utama'])): ?>
              <img src="<?= base_url('assets/img/produk/' . esc($produk['foto_utama'])) ?>"
                alt="<?= esc($produk['nama_produk']) ?>" id="mainPhoto" />
            <?php else: ?>
              <div class="photo-placeholder">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                  <rect x="3" y="3" width="18" height="18" rx="2" />
                  <circle cx="8.5" cy="8.5" r="1.5" />
                  <polyline points="21 15 16 10 5 21" />
                </svg>
                <span>Foto tidak tersedia</span>
              </div>
            <?php endif; ?>
          </div>

          <!-- Thumbnail gallery -->
          <div class="thumb-gallery">
            <?php
            // Ambil semua foto dari database (foto_utama + foto_tambahan)
            $semuaFoto = [];
            if (!empty($produk['foto_utama']))
              $semuaFoto[] = $produk['foto_utama'];
            if (!empty($produk['foto_tambahan'])) {
              $extras = json_decode($produk['foto_tambahan'], true) ?? [];
              $semuaFoto = array_merge($semuaFoto, $extras);
            }
            $totalFoto = count($semuaFoto);
            $tampilMax = 4; // Maksimal thumbnail ditampilkan
            ?>

            <?php foreach (array_slice($semuaFoto, 0, $tampilMax) as $i => $foto): ?>
              <?php $isLast = ($i === $tampilMax - 1) && ($totalFoto > $tampilMax); ?>
              <div class="thumb <?= $i === 0 ? 'active' : '' ?>"
                onclick="gantiPhoto('<?= base_url('assets/img/produk/' . esc($foto)) ?>', this)">
                <img src="<?= base_url('assets/img/produk/' . esc($foto)) ?>" alt="Foto <?= $i + 1 ?>" />
                <?php if ($isLast): ?>
                  <div class="thumb-overlay">+<?= $totalFoto - $tampilMax ?></div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>

            <!-- Fallback kalau tidak ada foto sama sekali -->
            <?php if (empty($semuaFoto)): ?>
              <?php for ($i = 0; $i < 4; $i++): ?>
                <div class="thumb <?= $i === 0 ? 'active' : '' ?>">
                  <div class="thumb-placeholder"></div>
                </div>
              <?php endfor; ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- KOLOM KANAN: Info Produk -->
        <div class="detail-right">

          <!-- Badge kondisi & kategori -->
          <div class="detail-badges">
            <span class="badge-kategori"><?= esc(strtoupper($produk['kategori'])) ?></span>
            <span class="badge-kondisi">
              <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="20 6 9 17 4 12" />
              </svg>
              <?= esc(strtoupper($produk['kondisi'])) ?>
            </span>
          </div>

          <!-- Nama & Harga -->
          <h1 class="detail-nama"><?= esc($produk['nama_produk']) ?></h1>
          <p class="detail-harga">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>

          <!-- Deskripsi -->
          <div class="detail-desc-box">
            <h3>Item Description</h3>
            <p class="desc-text"><?= esc($produk['deskripsi']) ?></p>

            <?php if (!empty($produk['keunggulan'])): ?>
              <ul class="detail-checklist">
                <?php foreach (json_decode($produk['keunggulan'], true) ?? [] as $poin): ?>
                  <li>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                      <circle cx="12" cy="12" r="10" />
                      <polyline points="16 10 11 15 8 12" />
                    </svg>
                    <?= esc($poin) ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>

            <?php if (!empty($produk['alasan_jual'])): ?>
              <p class="detail-alasan"><em>Reason for selling: <?= esc($produk['alasan_jual']) ?></em></p>
            <?php endif; ?>
          </div>

          <?php if (($produk['diskon'] ?? 0) > 0):
            $hargaDiskon = $produk['harga'] * (1 - $produk['diskon'] / 100);
            ?>
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
              <span
                style="background:#7c3aed;color:white;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700;">
                -
                <?= $produk['diskon'] ?>%
              </span>
              <?php if (!empty($produk['label_diskon'])): ?>
                <span style="font-size:12px;color:#7c3aed;font-weight:600;">
                  <?= esc($produk['label_diskon']) ?>
                </span>
              <?php endif; ?>
            </div>
            <p style="font-size:15px;color:#94a3b8;text-decoration:line-through;">
              Rp
              <?= number_format($produk['harga'], 0, ',', '.') ?>
            </p>
            <p class="detail-harga">Rp
              <?= number_format($hargaDiskon, 0, ',', '.') ?>
            </p>
          <?php else: ?>
            <p class="detail-harga">Rp
              <?= number_format($produk['harga'], 0, ',', '.') ?>
            </p>
          <?php endif; ?>

          <!-- Pickup info -->
          <div class="detail-pickup">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="1" y="3" width="15" height="13" rx="1" />
              <path d="M16 8h4l3 5v3h-7V8z" />
              <circle cx="5.5" cy="18.5" r="2.5" />
              <circle cx="18.5" cy="18.5" r="2.5" />
            </svg>
            Campus Pickup Only
          </div>

          <!-- Action buttons -->
          <div class="detail-actions">
            <button type="button" class="btn-nego" data-produk-id="<?= $produk['id'] ?>"
              data-penjual-id="<?= $produk['user_id'] ?>" data-harga-asli="<?= $produk['harga'] ?>"
              data-nama-produk="<?= esc($produk['nama_produk']) ?>">
              NEGO
            </button>
            <a href="<?= base_url('beli/' . $produk['id']) ?>" class="btn-beli">
              BELI SEKARANG
            </a>
          </div>

        </div><!-- .detail-right -->
      </div><!-- .detail-grid -->

      <!-- ── INFO PENJUAL ── -->
      <div class="seller-card">
        <div class="seller-left">
          <div class="seller-avatar">
            <?php if (!empty($penjual['foto_profil'])): ?>
              <img src="<?= base_url('assets/img/profil/' . esc($penjual['foto_profil'])) ?>"
                alt="<?= esc($penjual['nama']) ?>" />
            <?php else: ?>
              <div class="avatar-placeholder"><?= strtoupper(substr($penjual['nama'], 0, 1)) ?></div>
            <?php endif; ?>
            <span class="seller-verified" title="Terverifikasi">
              <svg viewBox="0 0 24 24" fill="white" width="10" height="10">
                <polyline points="20 6 9 17 4 12" />
              </svg>
            </span>
          </div>
          <div class="seller-info">
            <div class="seller-name-row">
              <h4><?= esc($penjual['nama']) ?></h4>
              <?php if (!empty($penjual['is_trusted'])): ?>
                <span class="badge-trusted">TRUSTED SELLER</span>
              <?php endif; ?>
            </div>
            <p class="seller-nim">NIM:
              <?= esc(substr($penjual['nim'], 0, 4) . '******' . substr($penjual['nim'], -2)) ?>
            </p>
            <div class="seller-stats">
              <span class="seller-rating">★ <?= number_format($penjual['rating'] ?? 0, 1) ?></span>
              <span>(<?= $penjual['jumlah_review'] ?? 0 ?> Review)</span>
              <span class="seller-dot">·</span>
              <span><?= $penjual['jumlah_transaksi'] ?? 0 ?> Transaksi Berhasil</span>
            </div>
          </div>
        </div>
        <div class="seller-actions">
          <a href="<?= base_url('chat/' . $penjual['id']) ?>" class="btn-chat">Chat Penjual</a>
          <a href="<?= base_url('profil/' . $penjual['id']) ?>" class="btn-profil">Lihat Profil</a>
        </div>
      </div>

    </div><!-- .detail-container -->

    <!-- MODAL NEGOSIASI -->
    <div id="negoModal" class="modal">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5>Negosiasi Harga</h5>
            <button type="button" class="btn-close" onclick="closeModal()">&times;</button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="modalProdukId">
            <input type="hidden" id="modalPenjualId">
            <input type="hidden" id="modalHargaAsli">

            <div class="form-group">
              <label class="form-label">Produk</label>
              <input type="text" class="form-control" id="modalNamaProduk" readonly>
            </div>

            <div class="form-group">
              <label class="form-label">Harga Asli</label>
              <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="text" class="form-control" id="modalHargaAsliDisplay" readonly>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Harga Tawaran Anda <span class="text-danger">*</span></label>
              <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" class="form-control" id="hargaTawar" placeholder="Masukkan harga tawaran"
                  min="50000" step="50000">
              </div>
              <small class="text-muted">Minimal tawaran: Rp 50.000</small>
            </div>

            <div class="form-group">
              <label class="form-label">Pesan (Opsional)</label>
              <textarea class="form-control" id="pesanNego" rows="3"
                placeholder="Contoh: Kak boleh kurang dikit? Budget saya terbatas"></textarea>
            </div>

            <div class="alert-info">
              <span>Penjual akan mendapat notifikasi tawaran Anda dan bisa menerima/menolak/menawar balik.</span>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="closeModal()">Batal</button>
            <button type="button" class="btn-success" id="btnKirimNego">
              Kirim Tawaran
            </button>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- ── FOOTER ── -->
  <?= view('partials/footer') ?>

  <script>
    // Ganti foto utama saat thumbnail diklik
    function gantiPhoto(src, thumbEl) {
      document.getElementById('mainPhoto').src = src;
      document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
      thumbEl.classList.add('active');
    }

    // Wishlist toggle
    document.getElementById('btnWishlist').addEventListener('click', function () {
      this.classList.toggle('active');
    });

    // Share
    document.getElementById('btnShare').addEventListener('click', function () {
      if (navigator.share) {
        navigator.share({ title: document.title, url: window.location.href });
      } else {
        navigator.clipboard.writeText(window.location.href);
        alert('Link disalin!');
      }
    });

    // ========== NEGOSIASI MODAL ==========
    let currentProdukId = null;
    let currentPenjualId = null;
    let currentHargaAsli = null;

    function formatRupiah(angka) {
      return new Intl.NumberFormat('id-ID').format(angka);
    }

    function openModal(produkId, penjualId, hargaAsli, namaProduk) {
      currentProdukId = produkId;
      currentPenjualId = penjualId;
      currentHargaAsli = parseInt(hargaAsli);

      const minTawar = Math.floor(currentHargaAsli * 0.1);

      document.getElementById('modalProdukId').value = produkId;
      document.getElementById('modalPenjualId').value = penjualId;
      document.getElementById('modalHargaAsli').value = hargaAsli;
      document.getElementById('modalNamaProduk').value = namaProduk;
      document.getElementById('modalHargaAsliDisplay').value = formatRupiah(hargaAsli);
      document.getElementById('hargaTawar').value = '';
      document.getElementById('hargaTawar').min = minTawar;
      document.getElementById('pesanNego').value = '';

      // Update hint teks minimal
      document.querySelector('small.text-muted').textContent =
        'Minimal tawaran: Rp ' + new Intl.NumberFormat('id-ID').format(minTawar);

      document.getElementById('negoModal').classList.add('show');
    }

    function closeModal() {
      document.getElementById('negoModal').classList.remove('show');
    }

    // Event listener untuk tombol NEGO
    document.querySelectorAll('.btn-nego').forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation(); // Prevent event bubbling

        const produkId = this.getAttribute('data-produk-id');
        const penjualId = this.getAttribute('data-penjual-id');
        const hargaAsli = this.getAttribute('data-harga-asli');
        const namaProduk = this.getAttribute('data-nama-produk');

        console.log('Nego clicked:', { produkId, penjualId, hargaAsli, namaProduk }); // Debugging

        if (produkId && penjualId && hargaAsli) {
          openModal(produkId, penjualId, hargaAsli, namaProduk);
        } else {
          alert('Data produk tidak lengkap');
        }
      });
    });

    // Kirim tawaran
    const btnKirim = document.getElementById('btnKirimNego');
    if (btnKirim) {
      btnKirim.addEventListener('click', async function () {
        const hargaTawar = document.getElementById('hargaTawar').value;

        const minTawar = Math.floor(currentHargaAsli * 0.1);
        if (!hargaTawar || parseInt(hargaTawar) < minTawar) {
          alert('⚠️ Harga tawaran minimal Rp ' + new Intl.NumberFormat('id-ID').format(minTawar));
          return;
        }

        if (parseInt(hargaTawar) >= currentHargaAsli) {
          alert('⚠️ Harga tawaran harus lebih rendah dari harga asli');
          return;
        }

        const data = {
          produk_id: currentProdukId,
          penjual_id: currentPenjualId,
          harga_asli: currentHargaAsli,
          harga_tawar: parseInt(hargaTawar),
          pesan: document.getElementById('pesanNego').value || ''
        };

        // Disable button while loading
        this.disabled = true;
        this.innerHTML = 'Mengirim...';

        try {
          const response = await fetch('<?= base_url("negosiasi/kirim") ?>', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(data)
          });

          const result = await response.json();

          if (result.success) {
            alert('✅ ' + result.message);
            closeModal();
            // Optional: reset form
            document.getElementById('hargaTawar').value = '';
            document.getElementById('pesanNego').value = '';
          } else {
            alert('❌ ' + (result.message || 'Gagal mengirim tawaran'));
          }
        } catch (error) {
          console.error('Error:', error);
          alert('❌ Gagal mengirim tawaran. Silakan coba lagi.');
        } finally {
          this.disabled = false;
          this.innerHTML = 'Kirim Tawaran';
        }
      });
    }

    // Tutup modal klik di luar
    const modal = document.getElementById('negoModal');
    if (modal) {
      modal.addEventListener('click', function (e) {
        if (e.target === this) {
          closeModal();
        }
      });
    }

    // Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        const modal = document.getElementById('negoModal');
        if (modal && modal.classList.contains('show')) {
          closeModal();
        }
      }
    });
  </script>

</body>

</html>