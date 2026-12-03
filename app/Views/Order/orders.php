<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Orders – SecondChance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/order-view.css') ?>">

</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="nav-inner">
      <a href="<?= base_url('dashboard') ?>" class="nav-logo">SecondChance</a>
      <div class="nav-links">
        <a href="<?= base_url('dashboard') ?>" class="nav-link">Marketplace</a>
        <a href="<?= base_url('orders') ?>" class="nav-link active">My Order</a>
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
  <main class="orders-page">
    <div class="orders-container">

      <!-- Hero -->
      <div class="orders-hero">
        <h1>Track Your <span>Treasures</span></h1>
        <p>Curating the journey of your preloved acquisitions.</p>
      </div>

      <!-- Filter tabs -->
      <div class="filter-tabs">
        <?php
        $tabs = [
          '' => 'Semua',
          'menunggu' => 'Menunggu Verifikasi',
          'verifikasi' => 'Menunggu Verifikasi',
          'dikirim' => 'Dikirim',
          'selesai' => 'Selesai',
          'dibatalkan' => 'Dibatalkan',
        ];
        $tabLabels = [
          '' => 'Semua',
          'verifikasi' => 'Menunggu Verifikasi',
          'dikirim' => 'Dikirim',
          'selesai' => 'Selesai',
          'dibatalkan' => 'Dibatalkan',
        ];
        $activeTab = $filterStatus ?? '';
        foreach ($tabLabels as $val => $label):
          ?>
          <button class="filter-tab <?= $activeTab === $val ? 'active' : '' ?>" onclick="filterOrders('<?= $val ?>')">
            <?= $label ?>
          </button>
        <?php endforeach; ?>
      </div>

      <!-- Orders list -->
      <div class="orders-list" id="ordersList">

        <?php if (empty($orders)): ?>
          <div class="empty-state">
            <div class="empty-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="36" height="36">
                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                <line x1="3" y1="6" x2="21" y2="6" />
                <path d="M16 10a4 4 0 0 1-8 0" />
              </svg>
            </div>
            <h3>Belum ada pesanan</h3>
            <p>Mulai eksplorasi barang preloved berkualitas di marketplace kami!</p>
            <a href="<?= base_url('dashboard') ?>" class="btn-go-shop">Mulai Belanja</a>
          </div>

        <?php else: ?>
          <?php foreach ($orders as $order): ?>
            <?php
            $statusMap = [
              'menunggu' => ['label' => 'MENUNGGU PEMBAYARAN', 'class' => 'badge-menunggu'],
              'verifikasi' => ['label' => 'MENUNGGU VERIFIKASI', 'class' => 'badge-verifikasi'],
              'dikirim' => ['label' => 'DIKIRIM', 'class' => 'badge-dikirim'],
              'selesai' => ['label' => 'SELESAI', 'class' => 'badge-selesai'],
              'dibatalkan' => ['label' => 'DIBATALKAN', 'class' => 'badge-dibatalkan'],
            ];
            $st = $statusMap[$order['status']] ?? ['label' => strtoupper($order['status']), 'class' => 'badge-menunggu'];
            $total = ($order['harga'] ?? 0) + ($order['biaya_admin'] ?? 0);
            ?>
            <div class="order-card" data-status="<?= esc($order['status']) ?>" data-order-id="<?= $order['id'] ?>">

              <!-- Thumbnail -->
              <div class="order-thumb">
                <?php if (!empty($order['foto_utama'])): ?>
                  <img src="<?= base_url('assets/img/produk/' . esc($order['foto_utama'])) ?>"
                    alt="<?= esc($order['nama_produk']) ?>"
                    onerror="this.parentElement.innerHTML='<div class=\'order-thumb-placeholder\'>📦</div>'" />
                <?php else: ?>
                  <div class="order-thumb-placeholder">📦</div>
                <?php endif; ?>
              </div>

              <!-- Info -->
              <div class="order-info">
                <span class="status-badge <?= $st['class'] ?>"><?= $st['label'] ?></span>
                <h3 class="order-nama"><?= esc($order['nama_produk']) ?></h3>
                <p class="order-id-text">Order ID: #<?= esc($order['kode_order']) ?></p>

                <?php if ($order['status'] === 'dibatalkan' && !empty($order['alasan_batal'])): ?>
                  <p class="order-cancel-reason">Reason: <?= esc($order['alasan_batal']) ?></p>
                <?php elseif (!empty($order['deskripsi'])): ?>
                  <p class="order-desc"><?= esc($order['deskripsi']) ?></p>
                <?php endif; ?>

                <!-- Action buttons berdasarkan status -->
                <div class="order-actions">

                  <?php if ($order['status'] === 'menunggu' && $order['metode_bayar'] === 'qris'): ?>
                    <!-- Belum bayar QRIS: arahkan ke payment -->
                    <a href="<?= base_url('payment/' . $order['kode_order']) ?>" class="btn-order-action btn-primary-action">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <rect x="3" y="3" width="7" height="7" />
                        <rect x="14" y="3" width="7" height="7" />
                        <rect x="3" y="14" width="7" height="7" />
                        <path d="M14 14h3v3m0 4h4m-4 0v-4m-3 4h-1" />
                      </svg>
                      Bayar Sekarang
                    </a>
                    <button class="btn-order-action btn-danger-outline"
                      onclick="openCancelModal('<?= $order['id'] ?>', '<?= esc($order['kode_order']) ?>')">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                      </svg>
                      Batalkan
                    </button>

                  <?php elseif ($order['status'] === 'verifikasi'): ?>
                    <!-- Sudah upload bukti, nunggu seller verif -->
                    <button class="btn-order-action btn-outline-action"
                      onclick="lihatBukti('<?= esc($order['bukti_bayar'] ?? '') ?>')">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                        <circle cx="12" cy="12" r="3" />
                      </svg>
                      Lihat Bukti
                    </button>
                    <a href="<?= base_url('chat/' . $order['penjual_id']) ?>" class="btn-order-action btn-outline-action">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                      </svg>
                      Hubungi Penjual
                    </a>
                    <button class="btn-order-action btn-danger-outline"
                      onclick="openCancelModal('<?= $order['id'] ?>', '<?= esc($order['kode_order']) ?>')">
                      Batalkan Pesanan
                    </button>

                  <?php elseif ($order['status'] === 'dikirim'): ?>
                    <!-- Sudah dikirim: tombol terima barang -->
                    <button class="btn-order-action btn-primary-action"
                      onclick="konfirmasiTerima('<?= $order['id'] ?>', '<?= esc($order['kode_order']) ?>')">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <polyline points="20 6 9 17 4 12" />
                      </svg>
                      Terima Barang
                    </button>
                    <a href="<?= base_url('chat/' . $order['penjual_id']) ?>" class="btn-order-action btn-outline-action">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                      </svg>
                      Hubungi Penjual
                    </a>

                  <?php elseif ($order['status'] === 'selesai'): ?>
                    <!-- Selesai: beri rating & beli lagi -->
                    <?php if (empty($order['sudah_review'])): ?>
                      <button class="btn-order-action btn-gold-action"
                        onclick="openRatingModal('<?= $order['id'] ?>', '<?= esc($order['penjual_id']) ?>', '<?= esc($order['kode_order']) ?>')">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                          <polygon
                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                        </svg>
                        Beri Rating
                      </button>
                    <?php endif; ?>
                    <a href="<?= base_url('produk/' . $order['produk_id']) ?>" class="btn-order-action btn-outline-action">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <path d="M16 10a4 4 0 0 1-8 0" />
                      </svg>
                      Beli Lagi
                    </a>

                  <?php elseif ($order['status'] === 'dibatalkan'): ?>
                    <a href="<?= base_url('help') ?>" class="btn-order-action btn-outline-action">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                      </svg>
                      Bantuan
                    </a>
                  <?php endif; ?>

                </div>
              </div><!-- .order-info -->

              <!-- Price -->
              <div class="order-price-box">
                <div class="order-price-label">Total Payment</div>
                <div class="order-price-val">Rp <?= number_format($total, 0, ',', '.') ?></div>
              </div>

              <!-- Alert icon untuk dikirim (urgent action) -->
              <?php if ($order['status'] === 'dikirim'): ?>
                <div class="order-alert-icon" title="Konfirmasi penerimaan barang">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16">
                    <line x1="12" y1="5" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                  </svg>
                </div>
              <?php endif; ?>

            </div><!-- .order-card -->
          <?php endforeach; ?>
        <?php endif; ?>

      </div><!-- .orders-list -->
    </div>
  </main>

  <!-- Cancel Modal -->
  <div class="modal-overlay" id="cancelModal">
    ...

  </div><!-- .orders-list -->
  </div><!-- .orders-container -->
  </main>

  <!-- FOOTER -->
  <?= view('partials/footer') ?>

  <!-- Modal Lihat Bukti -->
  <div class="modal-overlay" id="buktModal">
    <div class="modal-box" style="max-width:480px;text-align:center;">
      <h3 style="margin-bottom:16px;">Bukti Pembayaran</h3>
      <img id="buktiFoto" src="" style="max-width:100%;max-height:360px;border-radius:12px;display:none;" />
      <p id="buktiNone" style="color:#6B7280;">Belum ada bukti tersimpan.</p>
      <div class="modal-actions" style="margin-top:20px;">
        <button class="btn-cancel-modal"
          onclick="document.getElementById('buktModal').classList.remove('show')">Tutup</button>
      </div>
    </div>
  </div>

  <!-- Cancel Modal -->
  <div class="modal-overlay" id="cancelModal">
    <div class="modal-box">
      <h3>Batalkan Pesanan?</h3>
      <p>Tindakan ini tidak bisa dibatalkan. Apakah kamu yakin ingin membatalkan pesanan ini?</p>
      <div class="modal-actions">
        <button class="btn-cancel-modal" onclick="closeCancelModal()">Tidak, Kembali</button>
        <button class="btn-confirm-cancel" id="btnConfirmCancel" onclick="doCancel()">Ya, Batalkan</button>
      </div>
    </div>
  </div>

  <!-- Rating Modal -->
  <div class="modal-overlay" id="ratingModal">
    <div class="modal-box">
      <h3>Beri Rating Penjual</h3>
      <p>Bagaimana pengalamanmu bertransaksi dengan seller ini?</p>
      <div style="display:flex;justify-content:center;gap:8px;margin-bottom:20px;" id="starContainer">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <button onclick="setRating(<?= $i ?>)" class="star-btn" data-star="<?= $i ?>"
            style="font-size:28px;background:none;border:none;cursor:pointer;color:#E5E7EB;transition:color 0.15s;">★</button>
        <?php endfor; ?>
      </div>
      <textarea id="reviewText" placeholder="Ceritakan pengalamanmu (opsional)..."
        style="width:100%;padding:12px;border:1.5px solid #E5E7EB;border-radius:12px;font-size:13px;font-family:'DM Sans',sans-serif;resize:none;margin-bottom:16px;box-sizing:border-box;"
        rows="3"></textarea>
      <div class="modal-actions">
        <button class="btn-cancel-modal" onclick="closeRatingModal()">Batal</button>
        <button class="btn-confirm-cancel" style="background:var(--gold);" onclick="submitRating()">Kirim
          Rating</button>
      </div>
    </div>
  </div>

  <script>
    // ── Filter tabs
    function filterOrders(status) {
      document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
      event.target.classList.add('active');
      document.querySelectorAll('.order-card').forEach(card => {
        if (!status || card.dataset.status === status ||
          (status === 'verifikasi' && (card.dataset.status === 'menunggu' || card.dataset.status === 'verifikasi'))) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // ── Lihat Bukti
    function lihatBukti(namaBukti) {
      const modal = document.getElementById('buktModal');
      const img = document.getElementById('buktiFoto');
      const none = document.getElementById('buktiNone');
      if (namaBukti) {
        img.src = '<?= base_url('assets/img/bukti_bayar/') ?>' + namaBukti;
        img.style.display = 'block';
        none.style.display = 'none';
      } else {
        img.style.display = 'none';
        none.style.display = 'block';
      }
      modal.classList.add('show');
    }

    // ── Cancel order
    let cancelOrderId = null, cancelKode = null;
    function openCancelModal(orderId, kodeOrder) {
      cancelOrderId = orderId; cancelKode = kodeOrder;
      document.getElementById('cancelModal').classList.add('show');
    }
    function closeCancelModal() {
      document.getElementById('cancelModal').classList.remove('show');
      cancelOrderId = null; cancelKode = null;
    }
    async function doCancel() {
      if (!cancelOrderId) return;
      const btn = document.getElementById('btnConfirmCancel');
      btn.disabled = true; btn.textContent = 'Membatalkan...';
      try {
        const fd = new FormData();
        fd.append('order_id', cancelOrderId);
        fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        const res = await fetch('<?= base_url('orders/batalkan') ?>', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd });
        const result = await res.json();
        if (result.success) location.reload();
        else alert('❌ ' + (result.message || 'Gagal membatalkan.'));
      } catch (e) { alert('❌ Terjadi kesalahan.'); }
      finally { btn.disabled = false; btn.textContent = 'Ya, Batalkan'; closeCancelModal(); }
    }

    // ── Konfirmasi terima barang
    async function konfirmasiTerima(orderId, kodeOrder) {
      if (!confirm('Konfirmasi bahwa kamu sudah menerima barang dengan kondisi sesuai?')) return;
      try {
        const fd = new FormData();
        fd.append('order_id', orderId);
        fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        const res = await fetch('<?= base_url('orders/terima') ?>', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd });
        const result = await res.json();
        if (result.success) location.reload();
        else alert('❌ ' + (result.message || 'Gagal konfirmasi.'));
      } catch (e) { alert('❌ Terjadi kesalahan.'); }
    }

    // ── Rating modal
    let ratingOrderId = null, ratingPenjualId = null, selectedRating = 0;
    function openRatingModal(orderId, penjualId, kodeOrder) {
      ratingOrderId = orderId; ratingPenjualId = penjualId;
      selectedRating = 0;
      document.querySelectorAll('.star-btn').forEach(s => s.style.color = '#E5E7EB');
      document.getElementById('reviewText').value = '';
      document.getElementById('ratingModal').classList.add('show');
    }
    function closeRatingModal() { document.getElementById('ratingModal').classList.remove('show'); }
    function setRating(n) {
      selectedRating = n;
      document.querySelectorAll('.star-btn').forEach(s => {
        s.style.color = parseInt(s.dataset.star) <= n ? '#F59E0B' : '#E5E7EB';
      });
    }
    async function submitRating() {
      if (!selectedRating) { alert('Pilih rating dulu ya!'); return; }
      try {
        const fd = new FormData();
        fd.append('order_id', ratingOrderId);
        fd.append('penjual_id', ratingPenjualId);
        fd.append('rating', selectedRating);
        fd.append('review', document.getElementById('reviewText').value);
        fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        const res = await fetch('<?= base_url('orders/rating') ?>', { method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd });
        const result = await res.json();
        if (result.success) { closeRatingModal(); location.reload(); }
        else alert('❌ ' + (result.message || 'Gagal kirim rating.'));
      } catch (e) { alert('❌ Terjadi kesalahan.'); }
    }

    // ── Tutup modal klik luar
    document.querySelectorAll('.modal-overlay').forEach(m => {
      m.addEventListener('click', function (e) { if (e.target === this) this.classList.remove('show'); });
    });

    // ── Polling status order setiap 5 detik
    const statusAwal = {};
    document.querySelectorAll('.order-card').forEach(card => {
      const id = card.dataset.orderId;
      if (id) statusAwal[id] = card.dataset.status;
    });

    function pollOrderStatus() {
      if (Object.keys(statusAwal).length === 0) return;
      setInterval(async () => {
        try {
          const res = await fetch('<?= base_url('orders/cek-status') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
          const data = await res.json();
          let berubah = false;
          data.orders.forEach(o => {
            if (statusAwal[o.id] && statusAwal[o.id] !== o.status) berubah = true;
          });
          if (berubah) location.reload();
        } catch (e) { }
      }, 5000);
    }
    pollOrderStatus();
  </script>
</body>

</html>