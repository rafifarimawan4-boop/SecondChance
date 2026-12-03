<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Upload Produk – Seller Studio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/seller-dashboard.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/upload-produk.css') ?>">
</head>

<body>

  <div class="app-layout">

    <!-- SIDEBAR (sama dengan dashboard) -->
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
        <a href="<?= base_url('seller/settings') ?>" class="nav-item-bottom">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="3" />
            <path
              d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06-.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
          </svg>
          Settings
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

        <!-- Flash messages -->
        <?php if (session()->getFlashdata('error')): ?>
          <div class="flash-alert error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <!-- Page header -->
        <div class="page-header">
          <a href="<?= base_url('seller/listings') ?>" class="btn-back-page">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16">
              <path d="M19 12H5M12 5l-7 7 7 7" />
            </svg>
            Kembali
          </a>
          <div>
            <h1 class="page-title">Upload Produk Baru</h1>
            <p class="page-sub">Isi detail produkmu dengan jujur dan lengkap</p>
          </div>
        </div>

        <!-- FORM -->
        <form action="<?= base_url('seller/produk/simpan') ?>" method="post" enctype="multipart/form-data"
          id="uploadForm">
          <?= csrf_field() ?>

          <div class="form-grid">

            <!-- ═══ KOLOM KIRI ═══ -->
            <div class="form-left">

              <!-- Upload Foto -->
              <div class="form-card">
                <div class="card-title-row">
                  <h3>Foto Produk</h3>
                  <span class="card-hint">Maks. 5 foto · JPG/PNG · 5MB</span>
                </div>

                <!-- Drop zone utama -->
                <div class="photo-dropzone" id="dropzone" onclick="document.getElementById('fotoInput').click()">
                  <div class="dropzone-preview" id="dropzonePreview">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="40"
                      height="40">
                      <rect x="3" y="3" width="18" height="18" rx="2" />
                      <circle cx="8.5" cy="8.5" r="1.5" />
                      <polyline points="21 15 16 10 5 21" />
                    </svg>
                    <p class="drop-title">Klik atau drag foto ke sini</p>
                    <p class="drop-sub">Foto pertama jadi foto utama</p>
                  </div>
                  <input type="file" id="fotoInput" name="foto_utama" accept="image/*" hidden
                    onchange="previewFoto(this)" />
                </div>

                <!-- Thumbnail grid foto tambahan -->
                <div class="foto-thumbs" id="fotoThumbs">
                  <div class="thumb-add" onclick="document.getElementById('fotoInput').click()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                      <line x1="12" y1="5" x2="12" y2="19" />
                      <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                  </div>
                </div>
              </div>

              <!-- Preview biaya admin -->
              <div class="form-card biaya-card">
                <h3>Estimasi Biaya Admin</h3>
                <p class="biaya-sub">Dihitung otomatis dari harga jual</p>
                <div class="biaya-display">
                  <span class="biaya-label">Biaya per transaksi</span>
                  <span class="biaya-value" id="biayaValue">—</span>
                </div>
                <div class="biaya-table">
                  <div class="biaya-row"><span>Rp 0 – Rp 100.000</span><span>Rp 500</span></div>
                  <div class="biaya-row"><span>Rp 100.001 – Rp 500.000</span><span>Rp 1.000</span></div>
                  <div class="biaya-row"><span>Rp 500.001 – Rp 1.000.000</span><span>Rp 3.000</span></div>
                  <div class="biaya-row"><span>Rp 1.000.001 – Rp 5.000.000</span><span>Rp 5.000</span></div>
                  <div class="biaya-row"><span>Rp 5.000.001 ke atas</span><span>Rp 10.000</span></div>
                </div>
              </div>

            </div>

            <!-- ═══ KOLOM KANAN ═══ -->
            <div class="form-right">

              <!-- Info dasar -->
              <div class="form-card">
                <h3>Informasi Produk</h3>

                <div class="field-group">
                  <label>Nama Produk <span class="req">*</span></label>
                  <input type="text" name="nama_produk" placeholder="Contoh: MacBook Air M1 2020" required
                    maxlength="200" value="<?= old('nama_produk') ?>" />
                  <span class="char-count" id="namaCount">0/200</span>
                </div>

                <div class="field-row">
                  <div class="field-group">
                    <label>Kategori <span class="req">*</span></label>
                    <select name="kategori" required>
                      <option value="" disabled <?= !old('kategori') ? 'selected' : '' ?>>Pilih kategori</option>
                      <option value="buku" <?= old('kategori') === 'buku' ? 'selected' : '' ?>>📚 Buku</option>
                      <option value="elektronik" <?= old('kategori') === 'elektronik' ? 'selected' : '' ?>>💻 Elektronik
                      </option>
                      <option value="baju" <?= old('kategori') === 'baju' ? 'selected' : '' ?>>👕 Baju</option>
                      <option value="hobi" <?= old('kategori') === 'hobi' ? 'selected' : '' ?>>🎨 Hobi</option>
                      <option value="olahraga" <?= old('kategori') === 'olahraga' ? 'selected' : '' ?>>⚽ Olahraga</option>
                    </select>
                  </div>

                  <div class="field-group">
                    <label>Kondisi <span class="req">*</span></label>
                    <select name="kondisi" required>
                      <option value="" disabled <?= !old('kondisi') ? 'selected' : '' ?>>Pilih kondisi</option>
                      <option value="Like New" <?= old('kondisi') === 'Like New' ? 'selected' : '' ?>>✨ Like New</option>
                      <option value="Good" <?= old('kondisi') === 'Good' ? 'selected' : '' ?>>👍 Good</option>
                      <option value="Fair" <?= old('kondisi') === 'Fair' ? 'selected' : '' ?>>🔧 Fair</option>
                    </select>
                  </div>
                </div>

                <div class="field-group">
                  <label>Harga Jual <span class="req">*</span></label>
                  <div class="input-prefix-wrap">
                    <span class="input-prefix">Rp</span>
                    <input type="number" name="harga" id="hargaInput" placeholder="0" required min="1000"
                      value="<?= old('harga') ?>" oninput="updateBiaya(this.value)" />
                  </div>
                </div>

              </div>

              <!-- DISKON SECTION -->
              <div class="form-section" style="margin-top: 16px;">
                <h3
                  style="font-size:15px;font-weight:700;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #e5e7eb;">
                  Diskon (Opsional)
                </h3>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                  <div class="form-group">
                    <label class="form-label"
                      style="font-size:12px;font-weight:700;letter-spacing:0.05em;color:#6b7280;">
                      PERSENTASE DISKON
                    </label>
                    <div
                      style="display:flex;align-items:center;border:1.5px solid #e5e7eb;border-radius:12px;overflow:hidden;">
                      <input type="number" name="diskon" id="inputDiskon" min="0" max="90" step="5" value="0"
                        style="flex:1;padding:11px 16px;border:none;outline:none;font-size:14px;font-family:'DM Sans',sans-serif;"
                        oninput="hitungDiskon()" />
                      <span
                        style="padding:0 16px;background:#f3f4f6;color:#6b7280;font-weight:700;font-size:14px;border-left:1.5px solid #e5e7eb;">%</span>
                    </div>
                    <p style="font-size:11px;color:#94a3b8;margin-top:4px;">Maksimal diskon 90%</p>
                  </div>

                  <div class="form-group">
                    <label class="form-label"
                      style="font-size:12px;font-weight:700;letter-spacing:0.05em;color:#6b7280;">
                      LABEL DISKON
                    </label>
                    <input type="text" name="label_diskon" id="inputLabelDiskon"
                      placeholder="Contoh: Harbolnas, Lebaran Sale..."
                      style="width:100%;padding:11px 16px;border:1.5px solid #e5e7eb;border-radius:12px;font-size:14px;font-family:'DM Sans',sans-serif;box-sizing:border-box;outline:none;" />
                  </div>
                </div>

                <!-- Preview harga setelah diskon -->
                <div id="diskonPreview"
                  style="display:none;background:#faf5ff;border:1.5px solid #ede9fe;border-radius:12px;padding:14px 16px;">
                  <div style="font-size:12px;color:#7c3aed;font-weight:700;margin-bottom:6px;">Preview Harga</div>
                  <div style="display:flex;align-items:center;gap:12px;">
                    <span id="hargaCoret" style="font-size:14px;color:#94a3b8;text-decoration:line-through;"></span>
                    <span id="hargaDiskon" style="font-size:20px;font-weight:700;color:#7c3aed;"></span>
                    <span id="badgeDiskon"
                      style="background:#7c3aed;color:white;padding:2px 8px;border-radius:20px;font-size:12px;font-weight:700;"></span>
                  </div>
                </div>
              </div>

              <!-- Deskripsi -->
              <div class="form-card">
                <h3>Deskripsi & Detail</h3>

                <div class="field-group">
                  <label>Deskripsi Produk <span class="req">*</span></label>
                  <textarea name="deskripsi" rows="5"
                    placeholder="Ceritakan kondisi detail, berapa lama dipakai, kelengkapan, dll..." required
                    maxlength="1000" oninput="countChar(this, 'descCount', 1000)"><?= old('deskripsi') ?></textarea>
                  <span class="char-count" id="descCount">0/1000</span>
                </div>

                <div class="field-group">
                  <label>Keunggulan Produk</label>
                  <p class="field-hint">Pisah dengan Enter. Contoh: Baterai 95%</p>
                  <div class="keunggulan-wrap" id="keunggulanWrap">
                    <div class="keunggulan-item">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14"
                        height="14">
                        <polyline points="20 6 9 17 4 12" />
                      </svg>
                      <input type="text" name="keunggulan[]" placeholder="Tambah keunggulan..." />
                      <button type="button" class="btn-remove-item" onclick="removeKeunggulan(this)">✕</button>
                    </div>
                  </div>
                  <button type="button" class="btn-add-item" onclick="addKeunggulan()">
                    + Tambah Poin
                  </button>
                </div>

                <div class="field-group">
                  <label>Alasan Jual</label>
                  <input type="text" name="alasan_jual" placeholder="Contoh: Upgrade ke model terbaru"
                    value="<?= old('alasan_jual') ?>" maxlength="200" />
                </div>

                <div class="field-group">
                  <label>Lokasi COD <span class="req">*</span></label>
                  <div class="input-icon-wrap">
                    <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                      <circle cx="12" cy="10" r="3" />
                    </svg>
                    <input type="text" name="lokasi_cod" placeholder="Contoh: Kantin FEB, Perpustakaan Pusat" required
                      value="<?= old('lokasi_cod') ?>" />
                  </div>
                </div>
              </div>

              <!-- Submit -->
              <div class="form-actions">
                <a href="<?= base_url('seller/listings') ?>" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-upload">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16">
                    <polyline points="16 16 12 12 8 16" />
                    <line x1="12" y1="12" x2="12" y2="21" />
                    <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3" />
                  </svg>
                  Upload Produk
                </button>
              </div>

            </div><!-- .form-right -->
          </div><!-- .form-grid -->
        </form>

      </main>
    </div>\
    <!-- MODAL PEMBAYARAN ADMIN -->
    <div class="modal-overlay" id="modalOverlay" onclick="tutupModal(event)">
      <div class="modal-box">

        <!-- Header modal -->
        <div class="modal-header">
          <div>
            <h2>Bayar Biaya Admin</h2>
            <p>Selesaikan pembayaran untuk mempublikasikan produkmu</p>
          </div>
          <button class="modal-close" onclick="tutupModalBtn()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18">
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>
        </div>

        <!-- Info produk + biaya -->
        <div class="modal-summary">
          <div class="summary-row">
            <span>Produk</span>
            <span id="modalNamaProduk" class="summary-val">—</span>
          </div>
          <div class="summary-row">
            <span>Harga jual</span>
            <span id="modalHarga" class="summary-val">—</span>
          </div>
          <div class="summary-row summary-total">
            <span>Biaya admin</span>
            <span id="modalBiaya" class="summary-biaya">—</span>
          </div>
        </div>

        <!-- Pilih metode bayar -->
        <div class="metode-label">Pilih Metode Pembayaran</div>
        <div class="metode-tabs">
          <button class="metode-tab active" onclick="gantiMetode('transfer', this)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
              <rect x="2" y="5" width="20" height="14" rx="2" />
              <line x1="2" y1="10" x2="22" y2="10" />
            </svg>
            Transfer Bank
          </button>
          <button class="metode-tab" onclick="gantiMetode('qris', this)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
              <rect x="3" y="3" width="7" height="7" />
              <rect x="14" y="3" width="7" height="7" />
              <rect x="3" y="14" width="7" height="7" />
              <path d="M14 14h3v3m0 4h4m-4 0v-4m-3 4h-1m1-7h4" />
            </svg>
            QRIS
          </button>
        </div>

        <!-- Panel: Transfer Bank -->
        <div id="panel-transfer" class="metode-panel active">
          <div class="bank-info">
            <div class="bank-row">
              <span class="bank-label">Bank</span>
              <span class="bank-val">BCA</span>
            </div>
            <div class="bank-row">
              <span class="bank-label">No. Rekening</span>
              <div class="bank-copy-wrap">
                <span class="bank-val" id="noRek">1234567890</span>
                <button class="btn-copy" onclick="copyRek()">Salin</button>
              </div>
            </div>
            <div class="bank-row">
              <span class="bank-label">Atas Nama</span>
              <span class="bank-val">SecondChance Campus</span>
            </div>
            <div class="bank-row">
              <span class="bank-label">Jumlah Transfer</span>
              <span class="bank-val bold" id="jumlahTransfer">—</span>
            </div>
          </div>
          <div class="bank-note">
            ⚠️ Transfer tepat sesuai nominal di atas agar verifikasi otomatis berjalan.
          </div>
        </div>

        <!-- Panel: QRIS -->
        <div id="panel-qris" class="metode-panel">
          <div class="qris-wrap">
            <div class="qris-box">
              <!-- Ganti dengan gambar QRIS asli -->
              <div class="qris-placeholder">
                <svg viewBox="0 0 100 100" width="120" height="120">
                  <rect x="10" y="10" width="30" height="30" rx="2" fill="none" stroke="#5B21B6" stroke-width="4" />
                  <rect x="60" y="10" width="30" height="30" rx="2" fill="none" stroke="#5B21B6" stroke-width="4" />
                  <rect x="10" y="60" width="30" height="30" rx="2" fill="none" stroke="#5B21B6" stroke-width="4" />
                  <rect x="18" y="18" width="14" height="14" rx="1" fill="#5B21B6" />
                  <rect x="68" y="18" width="14" height="14" rx="1" fill="#5B21B6" />
                  <rect x="18" y="68" width="14" height="14" rx="1" fill="#5B21B6" />
                  <rect x="60" y="60" width="6" height="6" fill="#5B21B6" />
                  <rect x="70" y="60" width="6" height="6" fill="#5B21B6" />
                  <rect x="60" y="70" width="6" height="6" fill="#5B21B6" />
                  <rect x="70" y="70" width="6" height="6" fill="#5B21B6" />
                  <rect x="80" y="70" width="10" height="6" fill="#5B21B6" />
                </svg>
                <p>QRIS SecondChance</p>
              </div>
            </div>
            <p class="qris-note">Scan QR di atas dengan aplikasi e-wallet atau mobile banking apapun</p>
            <p class="qris-amount">Nominal: <strong id="qrisAmount">—</strong></p>
          </div>
        </div>

        <!-- Upload bukti bayar -->
        <div class="bukti-section">
          <div class="bukti-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
              <polyline points="17 8 12 3 7 8" />
              <line x1="12" y1="3" x2="12" y2="15" />
            </svg>
            Upload Bukti Pembayaran
          </div>
          <div class="bukti-dropzone" id="buktiDropzone" onclick="document.getElementById('buktiBayarInput').click()">
            <div id="buktiPreview">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="28" height="28">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="17 8 12 3 7 8" />
                <line x1="12" y1="3" x2="12" y2="15" />
              </svg>
              <span>Klik untuk upload screenshot bukti</span>
            </div>
            <input type="file" id="buktiBayarInput" name="bukti_bayar" accept="image/*" hidden
              onchange="previewBukti(this)" />
          </div>
        </div>

        <!-- Footer modal -->
        <div class="modal-footer">
          <button type="button" class="btn-modal-cancel" onclick="tutupModalBtn()">Batal</button>
          <button type="button" class="btn-modal-konfirmasi" id="btnKonfirmasi" onclick="submitDenganBayar()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="15" height="15">
              <polyline points="20 6 9 17 4 12" />
            </svg>
            Konfirmasi Pembayaran
          </button>
        </div>

      </div>
    </div>

    <script>
      // Preview foto utama
      function previewFoto(input) {
        if (input.files && input.files[0]) {
          const reader = new FileReader();
          reader.onload = e => {
            const preview = document.getElementById('dropzonePreview');
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width:100%;height:100%;object-fit:cover;border-radius:12px;" />`;
          };
          reader.readAsDataURL(input.files[0]);
        }
      }

      // Drag & drop
      const dropzone = document.getElementById('dropzone');
      dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.classList.add('drag-over'); });
      dropzone.addEventListener('dragleave', () => dropzone.classList.remove('drag-over'));
      dropzone.addEventListener('drop', e => {
        e.preventDefault();
        dropzone.classList.remove('drag-over');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
          const dt = new DataTransfer();
          dt.items.add(file);
          document.getElementById('fotoInput').files = dt.files;
          previewFoto(document.getElementById('fotoInput'));
        }
      });

      // Update biaya admin
      function updateBiaya(harga) {
        const h = parseInt(harga) || 0;
        let biaya = '—';
        if (h > 0 && h <= 100000) biaya = 'Rp 500';
        else if (h <= 500000) biaya = 'Rp 1.000';
        else if (h <= 1000000) biaya = 'Rp 3.000';
        else if (h <= 5000000) biaya = 'Rp 5.000';
        else if (h > 5000000) biaya = 'Rp 10.000';
        document.getElementById('biayaValue').textContent = biaya;

        // Highlight row yang aktif
        document.querySelectorAll('.biaya-row').forEach(r => r.classList.remove('active'));
        const rows = document.querySelectorAll('.biaya-row');
        if (h > 0 && h <= 100000) rows[0].classList.add('active');
        else if (h <= 500000) rows[1].classList.add('active');
        else if (h <= 1000000) rows[2].classList.add('active');
        else if (h <= 5000000) rows[3].classList.add('active');
        else if (h > 5000000) rows[4].classList.add('active');
      }

      // Char counter
      function countChar(el, countId, max) {
        document.getElementById(countId).textContent = `${el.value.length}/${max}`;
      }

      // Nama produk counter
      document.querySelector('[name="nama_produk"]').addEventListener('input', function () {
        document.getElementById('namaCount').textContent = `${this.value.length}/200`;
      });

      // Tambah keunggulan
      function addKeunggulan() {
        const wrap = document.getElementById('keunggulanWrap');
        const div = document.createElement('div');
        div.className = 'keunggulan-item';
        div.innerHTML = `
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><polyline points="20 6 9 17 4 12"/></svg>
    <input type="text" name="keunggulan[]" placeholder="Tambah keunggulan..." />
    <button type="button" class="btn-remove-item" onclick="removeKeunggulan(this)">✕</button>
  `;
        wrap.appendChild(div);
        div.querySelector('input').focus();
      }

      function removeKeunggulan(btn) {
        const wrap = document.getElementById('keunggulanWrap');
        if (wrap.children.length > 1) btn.parentElement.remove();
      }

      function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('collapsed');
      }

      // ── Hitung biaya admin
      function hitungBiaya(harga) {
        const h = parseInt(harga) || 0;
        if (h <= 0) return { label: '—', angka: 0 };
        if (h <= 100000) return { label: 'Rp 500', angka: 500 };
        if (h <= 500000) return { label: 'Rp 1.000', angka: 1000 };
        if (h <= 1000000) return { label: 'Rp 3.000', angka: 3000 };
        if (h <= 5000000) return { label: 'Rp 5.000', angka: 5000 };
        return { label: 'Rp 10.000', angka: 10000 };
      }

      // ── Buka modal — validasi form dulu
      function bukaModalBayar() {
        const form = document.getElementById('uploadForm');

        // Validasi HTML5 native
        if (!form.checkValidity()) {
          form.reportValidity();
          return;
        }

        const harga = document.getElementById('hargaInput').value;
        const nama = document.querySelector('[name="nama_produk"]').value;
        const biaya = hitungBiaya(harga);
        const hargaFmt = 'Rp ' + parseInt(harga).toLocaleString('id-ID');

        // Isi data di modal
        document.getElementById('modalNamaProduk').textContent = nama || '—';
        document.getElementById('modalHarga').textContent = hargaFmt;
        document.getElementById('modalBiaya').textContent = biaya.label;
        document.getElementById('jumlahTransfer').textContent = biaya.label;
        document.getElementById('qrisAmount').textContent = biaya.label;

        // Simpan biaya ke hidden input supaya bisa dikirim ke server
        let hiddenBiaya = document.getElementById('hiddenBiaya');
        if (!hiddenBiaya) {
          hiddenBiaya = document.createElement('input');
          hiddenBiaya.type = 'hidden';
          hiddenBiaya.name = 'biaya_admin';
          hiddenBiaya.id = 'hiddenBiaya';
          form.appendChild(hiddenBiaya);
        }
        hiddenBiaya.value = biaya.angka;

        // Simpan metode bayar ke hidden input
        let hiddenMetode = document.getElementById('hiddenMetode');
        if (!hiddenMetode) {
          hiddenMetode = document.createElement('input');
          hiddenMetode.type = 'hidden';
          hiddenMetode.name = 'metode_bayar';
          hiddenMetode.id = 'hiddenMetode';
          form.appendChild(hiddenMetode);
        }
        hiddenMetode.value = 'transfer';

        document.getElementById('modalOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
      }

      function tutupModalBtn() {
        document.getElementById('modalOverlay').classList.remove('open');
        document.body.style.overflow = '';
      }

      function tutupModal(e) {
        if (e.target === document.getElementById('modalOverlay')) tutupModalBtn();
      }

      // ── Ganti tab metode bayar
      function gantiMetode(metode, btn) {
        document.querySelectorAll('.metode-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.metode-panel').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('panel-' + metode).classList.add('active');
        document.getElementById('hiddenMetode').value = metode;
      }

      // ── Salin nomor rekening
      function copyRek() {
        const noRek = document.getElementById('noRek').textContent;
        navigator.clipboard.writeText(noRek).then(() => {
          const btn = document.querySelector('.btn-copy');
          btn.textContent = '✓ Disalin';
          btn.style.background = '#D1FAE5';
          btn.style.color = '#065F46';
          setTimeout(() => { btn.textContent = 'Salin'; btn.style = ''; }, 2000);
        });
      }
      
      function hitungDiskon() {
        const harga = parseInt(document.querySelector('[name="harga"]').value) || 0;
        const diskon = parseInt(document.getElementById('inputDiskon').value) || 0;
        const preview = document.getElementById('diskonPreview');

        if (diskon > 0 && harga > 0) {
          const hargaAfter = Math.round(harga * (1 - diskon / 100));
          document.getElementById('hargaCoret').textContent = 'Rp ' + harga.toLocaleString('id-ID');
          document.getElementById('hargaDiskon').textContent = 'Rp ' + hargaAfter.toLocaleString('id-ID');
          document.getElementById('badgeDiskon').textContent = '-' + diskon + '%';
          preview.style.display = 'block';
        } else {
          preview.style.display = 'none';
        }
      }

      // Trigger juga saat harga berubah
      document.querySelector('[name="harga"]').addEventListener('input', hitungDiskon);


      // ── Preview bukti bayar
      function previewBukti(input) {
        if (input.files && input.files[0]) {
          const reader = new FileReader();
          reader.onload = e => {
            document.getElementById('buktiPreview').innerHTML =
              `<img src="${e.target.result}" style="max-height:120px;border-radius:8px;object-fit:contain;" />
         <span style="font-size:12px;color:#065F46;font-weight:600;">✓ Bukti terupload</span>`;
          };
          reader.readAsDataURL(input.files[0]);
        }
      }

      // ── Submit form dengan bukti bayar
      function submitDenganBayar() {
        const bukti = document.getElementById('buktiBayarInput');
        if (!bukti.files || bukti.files.length === 0) {
          bukti.closest('.bukti-dropzone').style.borderColor = '#EF4444';
          bukti.closest('.bukti-dropzone').style.background = '#FEF2F2';
          setTimeout(() => {
            bukti.closest('.bukti-dropzone').style.borderColor = '';
            bukti.closest('.bukti-dropzone').style.background = '';
          }, 2000);
          alert('Upload bukti pembayaran dulu ya!');
          return;
        }

        // Disable tombol supaya tidak double submit
        const btn = document.getElementById('btnKonfirmasi');
        btn.disabled = true;
        btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Memproses...`;

        document.getElementById('uploadForm').submit();
      }
    </script>

</body>

</html>