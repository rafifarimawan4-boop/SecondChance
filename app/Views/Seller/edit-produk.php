<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Produk – SecondChance</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/seller-dashboard.css') ?>">
  <style>
    .form-section {
      background: white; border-radius: 20px; padding: 28px 32px;
      border: 1px solid var(--border); box-shadow: 0 2px 12px rgba(0,0,0,0.05);
      margin-bottom: 20px;
    }
    .form-section h3 {
      font-size: 17px; font-weight: 700; color: var(--text);
      margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border);
    }
    .form-group { margin-bottom: 18px; }
    .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
    .form-label span { color: #EF4444; }
    .form-control {
      width: 100%; padding: 11px 16px; border: 1.5px solid var(--border);
      border-radius: 12px; font-size: 14px; font-family: 'DM Sans', sans-serif;
      color: var(--text); transition: all 0.2s; box-sizing: border-box; background: white;
    }
    .form-control:focus { outline: none; border-color: var(--purple); box-shadow: 0 0 0 3px rgba(108,92,231,0.1); }
    select.form-control { cursor: pointer; }
    textarea.form-control { resize: vertical; min-height: 100px; line-height: 1.6; }
    .form-hint { font-size: 12px; color: var(--muted); margin-top: 4px; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .photo-current {
      width: 120px; height: 120px; border-radius: 14px; overflow: hidden;
      border: 2px solid var(--border); margin-bottom: 12px; background: var(--bg);
      display: flex; align-items: center; justify-content: center;
    }
    .photo-current img { width: 100%; height: 100%; object-fit: cover; }
    .photo-current-placeholder { font-size: 32px; }
    .drop-zone {
      border: 2px dashed var(--border); border-radius: 14px; padding: 24px 20px;
      text-align: center; cursor: pointer; transition: all 0.2s; position: relative; background: var(--bg);
    }
    .drop-zone:hover, .drop-zone.dragover { border-color: var(--purple); background: var(--purple-light); }
    .drop-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
    .drop-zone p { font-size: 13px; color: var(--muted); margin: 0; }
    .drop-zone p strong { color: var(--purple); }
    .preview-new {
      display: none; margin-top: 10px; width: 100px; height: 100px;
      border-radius: 12px; overflow: hidden; border: 2px solid var(--purple); position: relative;
    }
    .preview-new img { width: 100%; height: 100%; object-fit: cover; }
    .preview-new .remove-preview {
      position: absolute; top: 4px; right: 4px; width: 20px; height: 20px;
      background: rgba(0,0,0,0.6); border: none; border-radius: 50%; color: white;
      cursor: pointer; font-size: 12px; display: flex; align-items: center; justify-content: center;
    }
    .keunggulan-list { display: flex; flex-direction: column; gap: 8px; }
    .keunggulan-item { display: flex; align-items: center; gap: 8px; }
    .keunggulan-item input {
      flex: 1; padding: 10px 14px; border: 1.5px solid var(--border);
      border-radius: 10px; font-size: 13px; font-family: 'DM Sans', sans-serif; transition: border-color 0.2s;
    }
    .keunggulan-item input:focus { outline: none; border-color: var(--purple); }
    .btn-remove-keunggulan {
      width: 32px; height: 32px; flex-shrink: 0; background: #FEE2E2; border: none;
      border-radius: 8px; color: #DC2626; cursor: pointer; font-size: 16px;
      display: flex; align-items: center; justify-content: center; transition: all 0.2s;
    }
    .btn-remove-keunggulan:hover { background: #FECACA; }
    .btn-add-keunggulan {
      display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px;
      background: var(--purple-light); color: var(--purple); border: 1.5px dashed var(--purple);
      border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer;
      font-family: 'DM Sans', sans-serif; transition: all 0.2s; margin-top: 8px;
    }
    .btn-add-keunggulan:hover { background: var(--purple); color: white; }
    .form-actions { display: flex; gap: 12px; align-items: center; margin-top: 8px; }
    .btn-simpan {
      padding: 13px 32px; background: var(--purple); color: white; border: none;
      border-radius: 50px; font-size: 14px; font-weight: 700; font-family: 'DM Sans', sans-serif;
      cursor: pointer; transition: all 0.2s; box-shadow: 0 4px 14px rgba(108,92,231,0.3);
      display: flex; align-items: center; gap: 8px;
    }
    .btn-simpan:hover { background: #7C3AED; transform: translateY(-2px); }
    .btn-simpan:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
    .btn-batal {
      padding: 13px 24px; background: white; color: var(--text); border: 1.5px solid var(--border);
      border-radius: 50px; font-size: 14px; font-weight: 600; font-family: 'DM Sans', sans-serif;
      cursor: pointer; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center;
    }
    .btn-batal:hover { border-color: var(--text); }
    .page-header { margin-bottom: 28px; }
    .page-header h1 { font-size: 28px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
    .page-header p { font-size: 14px; color: var(--muted); }
    .alert-success {
      background: #D1FAE5; border: 1px solid #6EE7B7; border-radius: 12px;
      padding: 12px 16px; font-size: 14px; color: #065F46; margin-bottom: 20px;
    }
    .alert-error {
      background: #FEE2E2; border: 1px solid #FCA5A5; border-radius: 12px;
      padding: 12px 16px; font-size: 14px; color: #991B1B; margin-bottom: 20px;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
  </style>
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
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
          <span>Dashboard</span>
        </a>
        <a href="<?= base_url('seller/listings') ?>" class="nav-item active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
          <span>My Listings</span>
        </a>
        <a href="<?= base_url('seller/negosiasi') ?>" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
          <span>Negotiations</span>
        </a>
        <a href="<?= base_url('seller/orders') ?>" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h4l3 5v3h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
          <span>Orders</span>
        </a>
        <a href="<?= base_url('seller/reviews') ?>" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          <span>Reviews</span>
        </a>
      </nav>
    </div>
    <div class="sidebar-bottom">
      <a href="<?= base_url('seller/produk/tambah') ?>" class="btn-list-new">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        List New Item
      </a>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="main-wrap">
    <header class="topnav">
      <div class="topnav-right">
        <a href="<?= base_url('seller/notifikasi') ?>" class="topnav-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        </a>
        <button class="topnav-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </button>
        <a href="<?= base_url('seller/profile') ?>" class="topnav-avatar">
          <span><?= strtoupper(substr(session()->get('user_nama') ?? 'S', 0, 1)) ?></span>
        </a>
      </div>
    </header>

    <main class="content">

      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert-success">✓ <?= session()->getFlashdata('success') ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert-error">❌ <?= session()->getFlashdata('error') ?></div>
      <?php endif; ?>

      <div class="page-header">
        <h1>Edit Produk</h1>
        <p>Perbarui informasi produk <strong><?= esc($produk['nama_produk']) ?></strong></p>
      </div>

      <form action="<?= base_url('seller/produk/update/' . $produk['id']) ?>" method="post" enctype="multipart/form-data" id="editForm">
        <?= csrf_field() ?>

        <div class="form-section">
          <h3>Informasi Dasar</h3>
          <div class="form-group">
            <label class="form-label">Nama Produk <span>*</span></label>
            <input type="text" name="nama_produk" class="form-control" value="<?= esc($produk['nama_produk']) ?>" required maxlength="200" />
          </div>
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Kategori <span>*</span></label>
              <select name="kategori" class="form-control" required>
                <?php foreach (['buku','baju','elektronik','hobi','olahraga','lainnya'] as $k): ?>
                  <option value="<?= $k ?>" <?= $produk['kategori'] === $k ? 'selected' : '' ?>><?= ucfirst($k) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Kondisi <span>*</span></label>
              <select name="kondisi" class="form-control" required>
                <?php foreach (['Like New','Good','Fair','Bekas'] as $k): ?>
                  <option value="<?= $k ?>" <?= $produk['kondisi'] === $k ? 'selected' : '' ?>><?= $k ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Harga (Rp) <span>*</span></label>
              <input type="number" name="harga" class="form-control" value="<?= $produk['harga'] ?>" required min="1000" step="500" />
            </div>
            <div class="form-group">
              <label class="form-label">Lokasi COD</label>
              <input type="text" name="lokasi_cod" class="form-control" value="<?= esc($produk['lokasi_cod'] ?? '') ?>" placeholder="Contoh: Gedung A Lantai 2" />
            </div>
          </div>
        </div>

        <div class="form-section">
          <h3>Deskripsi Produk</h3>
          <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Ceritakan kondisi dan detail produk..."><?= esc($produk['deskripsi'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Alasan Jual</label>
            <input type="text" name="alasan_jual" class="form-control" value="<?= esc($produk['alasan_jual'] ?? '') ?>" placeholder="Contoh: Sudah tidak dipakai" />
          </div>
          <div class="form-group">
            <label class="form-label">Keunggulan Produk</label>
            <div class="keunggulan-list" id="keunggulanList">
              <?php
              $keunggulan = json_decode($produk['keunggulan'] ?? '[]', true) ?? [];
              if (empty($keunggulan)) $keunggulan = [''];
              foreach ($keunggulan as $poin):
              ?>
                <div class="keunggulan-item">
                  <input type="text" name="keunggulan[]" value="<?= esc($poin) ?>" placeholder="Contoh: Masih bergaransi" />
                  <button type="button" class="btn-remove-keunggulan" onclick="removeKeunggulan(this)">×</button>
                </div>
              <?php endforeach; ?>
            </div>
            <button type="button" class="btn-add-keunggulan" onclick="addKeunggulan()">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              Tambah Keunggulan
            </button>
          </div>
        </div>

        <div class="form-section">
          <h3>Foto Produk</h3>
          <p class="form-label" style="margin-bottom:10px;">Foto saat ini:</p>
          <div class="photo-current">
            <?php if (!empty($produk['foto_utama'])): ?>
              <img src="<?= base_url('assets/img/produk/' . esc($produk['foto_utama'])) ?>" alt="Foto produk" />
            <?php else: ?>
              <div class="photo-current-placeholder">📷</div>
            <?php endif; ?>
          </div>
          <div class="form-group">
            <label class="form-label">Ganti Foto (opsional)</label>
            <div class="drop-zone" id="dropZone">
              <input type="file" name="foto_utama" id="fotoInput" accept="image/jpeg,image/png,image/webp" />
              <p><strong>Klik</strong> atau seret foto ke sini</p>
              <p style="margin-top:4px;">JPG, PNG, WebP — Maks 5MB</p>
            </div>
            <div class="preview-new" id="previewNew">
              <img id="previewImg" src="" alt="Preview" />
              <button type="button" class="remove-preview" onclick="removePreview()">×</button>
            </div>
            <p class="form-hint">Kosongkan jika tidak ingin mengganti foto.</p>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn-simpan" id="btnSimpan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16"><polyline points="20 6 9 17 4 12"/></svg>
            Simpan Perubahan
          </button>
          <a href="<?= base_url('seller/listings') ?>" class="btn-batal">Batal</a>
        </div>

      </form>
    </main>
  </div><!-- .main-wrap -->
</div><!-- .app-layout -->

<script>
function toggleSidebar() { document.querySelector('.sidebar').classList.toggle('collapsed'); }

function addKeunggulan() {
  const list = document.getElementById('keunggulanList');
  const item = document.createElement('div');
  item.className = 'keunggulan-item';
  item.innerHTML = `<input type="text" name="keunggulan[]" placeholder="Contoh: Masih bergaransi" /><button type="button" class="btn-remove-keunggulan" onclick="removeKeunggulan(this)">×</button>`;
  list.appendChild(item);
  item.querySelector('input').focus();
}

function removeKeunggulan(btn) {
  const list = document.getElementById('keunggulanList');
  if (list.children.length > 1) btn.closest('.keunggulan-item').remove();
  else btn.closest('.keunggulan-item').querySelector('input').value = '';
}

document.getElementById('fotoInput').addEventListener('change', function() {
  if (this.files && this.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('previewImg').src = e.target.result;
      document.getElementById('previewNew').style.display = 'block';
      document.getElementById('dropZone').style.display = 'none';
    };
    reader.readAsDataURL(this.files[0]);
  }
});

function removePreview() {
  document.getElementById('fotoInput').value = '';
  document.getElementById('previewNew').style.display = 'none';
  document.getElementById('dropZone').style.display = 'block';
}

const dz = document.getElementById('dropZone');
dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('dragover'); });
dz.addEventListener('dragleave', () => dz.classList.remove('dragover'));
dz.addEventListener('drop', e => {
  e.preventDefault(); dz.classList.remove('dragover');
  const file = e.dataTransfer.files[0];
  if (file) {
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('fotoInput').files = dt.files;
    document.getElementById('fotoInput').dispatchEvent(new Event('change'));
  }
});

document.getElementById('editForm').addEventListener('submit', function() {
  const btn = document.getElementById('btnSimpan');
  btn.disabled = true;
  btn.textContent = 'Menyimpan...';
});
</script>

</body>
</html>