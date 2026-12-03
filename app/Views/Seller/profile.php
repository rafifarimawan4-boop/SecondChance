<?= $this->extend('layouts/seller_header') ?>

<?= $this->section('styles') ?>
<style>
.profile-page {
    padding: 40px 24px 80px;
}
.profile-container {
    max-width: 1000px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: 24px;
    align-items: start;
}

/* LEFT CARD */
.profile-left-card {
    background: white;
    border-radius: 24px;
    padding: 36px 28px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    text-align: center;
    position: relative;
    overflow: hidden;
}
.profile-left-card::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 160px; height: 160px;
    background: var(--purple-light);
    border-radius: 50%;
    opacity: 0.5;
}

.avatar-wrapper {
    position: relative;
    width: 100px; height: 100px;
    margin: 0 auto 16px;
}
.avatar-circle {
    width: 100px; height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--purple-light) 0%, #E0D9FF 100%);
    border: 3px solid white;
    box-shadow: 0 4px 16px rgba(108,92,231,0.2);
    display: flex; align-items: center; justify-content: center;
    overflow: hidden;
}
.avatar-circle img { width: 100%; height: 100%; object-fit: cover; }
.avatar-initial {
    font-family: 'Fraunces', serif;
    font-size: 36px; font-weight: 700;
    color: var(--purple);
}
.avatar-verified {
    position: absolute;
    bottom: 2px; right: 2px;
    width: 24px; height: 24px;
    background: var(--purple);
    border-radius: 50%;
    border: 2px solid white;
    display: flex; align-items: center; justify-content: center;
}
.avatar-verified svg { color: white; }
.btn-edit-avatar {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: rgba(0,0,0,0.4);
    display: flex; align-items: center; justify-content: center;
    opacity: 0;
    transition: opacity 0.2s;
    cursor: pointer;
    border: none;
}
.avatar-wrapper:hover .btn-edit-avatar { opacity: 1; }
.btn-edit-avatar svg { color: white; }

.profile-name {
    font-family: 'Fraunces', serif;
      font-style: normal;
    font-size: 22px; font-weight: 700;
    color: var(--text); margin-bottom: 4px;
}
.profile-nim { font-size: 14px; color: var(--muted); margin-bottom: 14px; }

.rating-chip {
    display: inline-flex; align-items: center; gap: 6px;
    background: #FEF3C7; color: #92400E;
    font-size: 13px; font-weight: 600;
    padding: 6px 14px; border-radius: 50px;
    margin-bottom: 24px;
}
.rating-chip span { color: var(--gold); }

.profile-stats {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 1px; background: var(--border);
    border-radius: 16px; overflow: hidden;
    margin-bottom: 20px;
}
.stat-item { background: white; padding: 16px 12px; text-align: center; }
.stat-val {
    font-family: 'Fraunces', serif;
    font-size: 28px; font-weight: 700;
    color: var(--purple); display: block;
}
.stat-label {
    font-size: 10px; font-weight: 700;
    letter-spacing: 0.08em; color: var(--muted);
    text-transform: uppercase;
}

.identity-box {
    background: var(--bg); border: 1px solid var(--border);
    border-radius: 14px; padding: 14px 16px;
    display: flex; align-items: center; gap: 12px; text-align: left;
}
.identity-icon {
    width: 40px; height: 40px;
    background: var(--purple-light); border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.identity-icon svg { color: var(--purple); }
.identity-info h5 { font-size: 13px; font-weight: 700; color: var(--text); margin-bottom: 2px; }
.identity-info p  { font-size: 12px; color: var(--muted); }

/* RIGHT CARD */
.profile-right-card {
    background: white; border-radius: 24px;
    padding: 36px 32px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
}
.account-title {
    font-family: 'Fraunces', serif;
    font-size: 24px; font-weight: 700;
    color: var(--text); margin-bottom: 28px;
    padding-left: 16px; border-left: 4px solid var(--purple);
}

.menu-list { display: flex; flex-direction: column; gap: 4px; }
.menu-item {
    display: flex; align-items: center;
    padding: 16px 20px; border-radius: 16px;
    cursor: pointer; transition: var(--transition);
    text-decoration: none;
    border: none; background: transparent;
    width: 100%; font-family: 'DM Sans', sans-serif;
}
.menu-item:hover { background: var(--bg); }
.menu-item.danger:hover { background: #FEE2E2; }

.menu-icon {
    width: 44px; height: 44px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; margin-right: 16px;
}
.icon-gold   { background: #FEF3C7; }
.icon-purple { background: var(--purple-light); }
.icon-blue   { background: #DBEAFE; }
.icon-pink   { background: #FCE7F3; }
.icon-red    { background: #FEE2E2; }
.icon-teal   { background: var(--teal-light, #CCFBF1); }

.menu-icon svg { width: 20px; height: 20px; }
.icon-gold   svg { color: #D97706; }
.icon-purple svg { color: var(--purple); }
.icon-blue   svg { color: #2563EB; }
.icon-pink   svg { color: #DB2777; }
.icon-red    svg { color: #DC2626; }
.icon-teal   svg { color: #0D9488; }

.menu-text { flex: 1; text-align: left; }
.menu-text h4 { font-size: 15px; font-weight: 700; color: var(--text); margin-bottom: 2px; }
.menu-text p  { font-size: 13px; color: var(--muted); }
.menu-item.danger .menu-text h4 { color: #DC2626; }
.menu-item.danger .menu-text p  { color: #EF4444; }

.toggle-switch {
    position: relative; width: 48px; height: 26px; flex-shrink: 0;
}
.toggle-switch input { opacity: 0; width: 0; height: 0; }
.toggle-slider {
    position: absolute; inset: 0;
    background: #E5E7EB; border-radius: 50px;
    transition: 0.3s; cursor: pointer;
}
.toggle-slider::before {
    content: ''; position: absolute;
    width: 20px; height: 20px;
    left: 3px; bottom: 3px;
    background: white; border-radius: 50%;
    transition: 0.3s; box-shadow: 0 1px 4px rgba(0,0,0,0.2);
}
.toggle-switch input:checked + .toggle-slider { background: var(--purple); }
.toggle-switch input:checked + .toggle-slider::before { transform: translateX(22px); }

.menu-divider { height: 1px; background: var(--border); margin: 8px 0; }

/* MODAL */
.modal-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 999; align-items: center; justify-content: center;
}
.modal-overlay.show { display: flex; }
.edit-modal {
    background: white; border-radius: 24px;
    padding: 36px; max-width: 480px; width: 90%;
    animation: popIn 0.3s cubic-bezier(0.34,1.56,0.64,1) both;
}
@keyframes popIn {
    from { transform: scale(0.85); opacity: 0; }
    to   { transform: scale(1);   opacity: 1; }
}
.edit-modal h3 {
    font-family: 'Fraunces', serif;
    font-size: 22px; color: var(--text); margin-bottom: 24px;
}
.form-group { margin-bottom: 18px; }
.form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
.form-input {
    width: 100%; padding: 12px 16px;
    border: 1.5px solid var(--border); border-radius: 12px;
    font-size: 14px; font-family: 'DM Sans', sans-serif;
    color: var(--text); transition: var(--transition);
    box-sizing: border-box;
}
.form-input:focus { outline: none; border-color: var(--purple); box-shadow: 0 0 0 3px rgba(108,92,231,0.1); }
.form-input:disabled { background: var(--bg); color: var(--muted); cursor: not-allowed; }
.form-hint { font-size: 12px; color: var(--muted); margin-top: 4px; }

.modal-actions { display: flex; gap: 10px; margin-top: 24px; }
.btn-modal-cancel {
    flex: 1; padding: 13px;
    background: var(--bg); border: 1.5px solid var(--border);
    border-radius: 50px; font-weight: 600; font-size: 14px;
    cursor: pointer; font-family: 'DM Sans', sans-serif;
}
.btn-modal-save {
    flex: 1; padding: 13px;
    background: var(--purple); color: white;
    border: none; border-radius: 50px;
    font-weight: 700; font-size: 14px;
    cursor: pointer; font-family: 'DM Sans', sans-serif;
    box-shadow: 0 4px 14px rgba(108,92,231,0.3);
}
.btn-modal-save:hover { background: #7C3AED; }

/* Flash */
.flash-msg {
    position: fixed; top: 80px; right: 24px;
    background: white; border-radius: 14px;
    padding: 14px 20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    border-left: 4px solid var(--purple);
    font-size: 14px; font-weight: 600;
    color: var(--text); z-index: 9999;
    animation: slideIn 0.3s ease both; display: none;
}
.flash-msg.show { display: block; }
.flash-msg.success { border-color: #10B981; }
.flash-msg.error   { border-color: #EF4444; }
@keyframes slideIn {
    from { transform: translateX(100px); opacity: 0; }
    to   { transform: translateX(0);     opacity: 1; }
}

@media (max-width: 768px) {
    .profile-container { grid-template-columns: 1fr; }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="flash-msg" id="flashMsg"></div>

<div class="profile-page">
  <div class="profile-container">

    <!-- LEFT CARD -->
    <div class="profile-left-card">
      <div class="avatar-wrapper">
        <div class="avatar-circle" id="avatarCircle">
          <?php if (!empty($seller['foto_profil'])): ?>
            <img src="<?= base_url('assets/img/profil/' . esc($seller['foto_profil'])) ?>" alt="Foto profil" />
          <?php else: ?>
            <span class="avatar-initial"><?= strtoupper(substr($seller['nama'], 0, 1)) ?></span>
          <?php endif; ?>
        </div>
        <div class="avatar-verified">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" width="10" height="10"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <button class="btn-edit-avatar" onclick="document.getElementById('avatarInput').click()" title="Ganti foto">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
        </button>
        <input type="file" id="avatarInput" accept="image/*" style="display:none" onchange="uploadAvatar(this)" />
      </div>

      <h2 class="profile-name"><?= esc($seller['nama']) ?></h2>
      <p class="profile-nim">NIM: <?= esc($seller['nim']) ?></p>

      <div class="rating-chip">
        <span>★</span>
        <?= number_format($seller['rating'] ?? 0, 1) ?>
        (<?= $seller['jumlah_review'] ?? 0 ?> reviews)
      </div>

      <div class="profile-stats">
        <div class="stat-item">
          <span class="stat-val"><?= $itemsSold ?? 0 ?></span>
          <span class="stat-label">Items Sold</span>
        </div>
        <div class="stat-item">
          <span class="stat-val"><?= $activeListings ?? 0 ?></span>
          <span class="stat-label">Active</span>
        </div>
      </div>

      <div class="identity-box">
        <div class="identity-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <div class="identity-info">
          <h5>Identity Verified</h5>
          <p>Active since <?= date('F Y', strtotime($seller['created_at'])) ?></p>
        </div>
      </div>
    </div>

    <!-- RIGHT CARD -->
    <div class="profile-right-card">
      <h2 class="account-title">Account Management</h2>

      <div class="menu-list">

        <!-- Mode Seller toggle (ON karena ini halaman seller) -->
        <div class="menu-item" style="cursor:default;">
          <div class="menu-icon icon-gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          </div>
          <div class="menu-text">
            <h4>Mode Seller</h4>
            <p>Manage your inventory and sales</p>
          </div>
          <label class="toggle-switch">
            <input type="checkbox" checked onchange="switchToCustomer(this)" />
            <span class="toggle-slider"></span>
          </label>
        </div>

        <div class="menu-divider"></div>

        <!-- Account Settings -->
        <button class="menu-item" onclick="openEditModal()">
          <div class="menu-icon icon-purple">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          </div>
          <div class="menu-text">
            <h4>Account Settings</h4>
            <p>Privacy, password, and personal info</p>
          </div>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" style="color:var(--muted)"><polyline points="9 18 15 12 9 6"/></svg>
        </button>

        <!-- Transaction History -->
        <a href="<?= base_url('/seller/orders') ?>" class="menu-item">
          <div class="menu-icon icon-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          <div class="menu-text">
            <h4>Transaction History</h4>
            <p>Review your purchases and past sales</p>
          </div>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" style="color:var(--muted)"><polyline points="9 18 15 12 9 6"/></svg>
        </a>

        <!-- T&C -->
        <a href="<?= base_url('/seller/tnc') ?>" class="menu-item">
          <div class="menu-icon icon-pink">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          </div>
          <div class="menu-text">
            <h4>T&C and Safety Tips</h4>
            <p>Rules of the community and marketplace</p>
          </div>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" style="color:var(--muted)"><polyline points="9 18 15 12 9 6"/></svg>
        </a>

        <div class="menu-divider"></div>

        <!-- Logout -->
        <a href="<?= base_url('/seller/logout') ?>" class="menu-item danger"
           onclick="return confirm('Yakin ingin keluar?')">
          <div class="menu-icon icon-red">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          </div>
          <div class="menu-text">
            <h4>Logout</h4>
            <p>Sign out of your seller account</p>
          </div>
        </a>

      </div>
    </div>

  </div>
</div>

<!-- MODAL Account Settings -->
<div class="modal-overlay" id="editModal">
  <div class="edit-modal">
    <h3>Account Settings</h3>
    <form id="editForm">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" class="form-input" value="<?= esc($seller['nama']) ?>" required maxlength="100" />
      </div>
      <div class="form-group">
        <label class="form-label">NIM</label>
        <input type="text" class="form-input" value="<?= esc($seller['nim']) ?>" disabled />
        <p class="form-hint">NIM tidak dapat diubah</p>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-input" value="<?= esc($seller['email']) ?>" required />
        <p class="form-hint">Hanya email @polimedia.ac.id yang diterima</p>
      </div>
      <div class="form-group">
        <label class="form-label">Password Baru <span style="color:var(--muted);font-weight:400">(kosongkan jika tidak ingin ubah)</span></label>
        <input type="password" name="password_baru" class="form-input" placeholder="Minimal 8 karakter" minlength="8" />
      </div>
      <div class="form-group">
        <label class="form-label">Konfirmasi Password Baru</label>
        <input type="password" name="password_konfirmasi" class="form-input" placeholder="Ulangi password baru" />
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-modal-cancel" onclick="closeEditModal()">Batal</button>
        <button type="submit" class="btn-modal-save" id="btnSave">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function showFlash(msg, type = 'success') {
    const el = document.getElementById('flashMsg');
    el.textContent = msg;
    el.className = 'flash-msg show ' + type;
    setTimeout(() => el.classList.remove('show'), 3500);
}

function openEditModal() {
    document.getElementById('editModal').classList.add('show');
}
function closeEditModal() {
    document.getElementById('editModal').classList.remove('show');
}
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});

// Submit Account Settings via AJAX
document.getElementById('editForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    const pwBaru = fd.get('password_baru');
    const pwKonfirmasi = fd.get('password_konfirmasi');

    if (pwBaru && pwBaru !== pwKonfirmasi) {
        showFlash('Password baru dan konfirmasi tidak cocok!', 'error'); return;
    }
    if (pwBaru && pwBaru.length < 8) {
        showFlash('Password minimal 8 karakter!', 'error'); return;
    }
    const email = fd.get('email');
    if (!email.endsWith('@polimedia.ac.id')) {
        showFlash('Hanya email @polimedia.ac.id yang diterima!', 'error'); return;
    }

    const btn = document.getElementById('btnSave');
    btn.disabled = true; btn.textContent = 'Menyimpan...';

    try {
        const res = await fetch('<?= base_url('seller/profile/update') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        });
        const result = await res.json();
        if (result.success) {
            closeEditModal();
            showFlash('✓ Profil berhasil diperbarui!', 'success');
            if (result.nama) document.querySelector('.profile-name').textContent = result.nama;
        } else {
            showFlash('❌ ' + (result.message || 'Gagal menyimpan.'), 'error');
        }
    } catch(err) {
        showFlash('❌ Terjadi kesalahan, coba lagi.', 'error');
    } finally {
        btn.disabled = false; btn.textContent = 'Simpan Perubahan';
    }
});

// Upload avatar via AJAX
async function uploadAvatar(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    if (file.size > 2 * 1024 * 1024) {
        showFlash('❌ Ukuran foto maksimal 2MB.', 'error'); return;
    }
    const fd = new FormData();
    fd.append('foto', file);
    fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    try {
        const res = await fetch('<?= base_url('seller/profile/upload-foto') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        });
        const result = await res.json();
        if (result.success) {
            const circle = document.getElementById('avatarCircle');
            circle.innerHTML = `<img src="${result.url}" style="width:100%;height:100%;object-fit:cover;" />`;
            showFlash('✓ Foto profil diperbarui!', 'success');
        } else {
            showFlash('❌ ' + (result.message || 'Gagal upload foto.'), 'error');
        }
    } catch(err) {
        showFlash('❌ Terjadi kesalahan.', 'error');
    }
}

// Toggle seller mode → kembali ke customer
function switchToCustomer(input) {
    if (!input.checked) {
        if (confirm('Beralih ke mode customer?')) {
            window.location.href = '<?= base_url('/dashboard') ?>';
        } else {
            input.checked = true;
        }
    }
}
</script>
<?= $this->endSection() ?>