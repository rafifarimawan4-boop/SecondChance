<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= esc($judul ?? 'Admin') ?> – SecondChance Admin</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: 'DM Sans', system-ui, sans-serif; background: #F5F4FC; color: #1F1B3A; }
    a { color: #5B4EE8; text-decoration: none; }
    .top { background: #fff; border-bottom: 1px solid #E2E0F0; padding: 0 24px; display: flex; align-items: center; gap: 28px; height: 60px; position: sticky; top: 0; z-index: 5; }
    .brand { font-weight: 700; font-size: 18px; color: #5B4EE8; }
    .brand span { background: #1F1B3A; color: #fff; font-size: 11px; padding: 2px 8px; border-radius: 20px; margin-left: 6px; vertical-align: middle; }
    .top nav { display: flex; gap: 6px; flex: 1; }
    .top nav a { padding: 8px 14px; border-radius: 8px; color: #6B6580; font-weight: 600; font-size: 14px; }
    .top nav a.active { background: #EEECFD; color: #5B4EE8; }
    .who { font-size: 13px; color: #6B6580; }
    main { max-width: 1180px; margin: 28px auto; padding: 0 20px 60px; }
    h1 { font-size: 24px; margin: 0 0 20px; }
    h2 { font-size: 17px; margin: 32px 0 12px; }
    .flash { padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 14px; }
    .flash.success { background: #D1FAE5; color: #065F46; }
    .flash.error { background: #FEE2E2; color: #B91C1C; }
    .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; }
    .stat { background: #fff; border: 1px solid #E2E0F0; border-radius: 14px; padding: 16px 18px; }
    .stat b { display: block; font-size: 26px; }
    .stat small { color: #6B6580; font-size: 12px; text-transform: uppercase; letter-spacing: .4px; }
    .card { background: #fff; border: 1px solid #E2E0F0; border-radius: 14px; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th, td { padding: 11px 14px; text-align: left; border-bottom: 1px solid #F0EEFA; vertical-align: middle; }
    th { font-size: 12px; text-transform: uppercase; letter-spacing: .4px; color: #6B6580; background: #FAFAFE; }
    tr:last-child td { border-bottom: 0; }
    .thumb { width: 44px; height: 44px; border-radius: 8px; object-fit: cover; background: #F0EEFA; display: block; }
    .row { display: flex; align-items: center; gap: 12px; }
    .muted { color: #6B6580; font-size: 12px; }
    .badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
    .b-tersedia { background: #D1FAE5; color: #065F46; } .b-pending { background: #FEF3C7; color: #92400E; }
    .b-terjual { background: #DBEAFE; color: #1E40AF; } .b-dihapus, .b-diblokir { background: #FEE2E2; color: #B91C1C; }
    .b-penjual { background: #EEECFD; color: #5B4EE8; } .b-pembeli { background: #F3F4F6; color: #374151; } .b-admin { background: #1F1B3A; color: #fff; }
    .btn { border: 1px solid #E2E0F0; background: #fff; border-radius: 8px; padding: 6px 12px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: inherit; }
    .btn.danger { background: #DC2626; border-color: #DC2626; color: #fff; }
    .btn.ok { background: #059669; border-color: #059669; color: #fff; }
    .filters { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; }
    .filters input, .filters select { padding: 9px 12px; border: 1px solid #E2E0F0; border-radius: 8px; font-family: inherit; font-size: 14px; background: #fff; }
    .filters input { min-width: 260px; }
    .pager { display: flex; gap: 10px; align-items: center; justify-content: flex-end; margin-top: 14px; font-size: 14px; }
    .empty { text-align: center; padding: 40px; color: #6B6580; }
    dialog { border: 0; border-radius: 16px; padding: 24px; width: min(440px, 92vw); box-shadow: 0 20px 60px rgba(0,0,0,.25); }
    dialog::backdrop { background: rgba(31,27,58,.5); }
    dialog h3 { margin: 0 0 6px; } dialog p { margin: 0 0 14px; color: #6B6580; font-size: 14px; }
    dialog textarea { width: 100%; min-height: 90px; padding: 10px; border: 1px solid #E2E0F0; border-radius: 8px; font-family: inherit; font-size: 14px; resize: vertical; }
    .dlg-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 14px; }
  </style>
</head>
<body>

<header class="top">
  <div class="brand">SecondChance <span>ADMIN</span></div>
  <nav>
    <a href="<?= base_url('admin') ?>" class="<?= ($menu ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
    <a href="<?= base_url('admin/produk') ?>" class="<?= ($menu ?? '') === 'produk' ? 'active' : '' ?>">Produk</a>
    <a href="<?= base_url('admin/users') ?>" class="<?= ($menu ?? '') === 'users' ? 'active' : '' ?>">Pengguna</a>
  </nav>
  <div class="who"><?= esc(session()->get('user_nama') ?? 'Admin') ?> · <a href="<?= base_url('logout') ?>">Keluar</a></div>
</header>

<main>
  <?php if (session()->getFlashdata('success')): ?>
    <div class="flash success"><?= esc(session()->getFlashdata('success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="flash error"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <?= $this->renderSection('content') ?>
</main>

<!-- Dialog alasan (dipakai untuk hapus produk dan blokir pengguna) -->
<dialog id="dlgAlasan">
  <form method="post" id="frmAlasan">
    <?= csrf_field() ?>
    <h3 id="dlgJudul"></h3>
    <p id="dlgInfo"></p>
    <textarea name="alasan" required minlength="5" maxlength="250" placeholder="Alasan (wajib, tercatat di log dan dikirim ke penjual)"></textarea>
    <div class="dlg-actions">
      <button type="button" class="btn" onclick="document.getElementById('dlgAlasan').close()">Batal</button>
      <button type="submit" class="btn danger" id="dlgKonfirmasi">Konfirmasi</button>
    </div>
  </form>
</dialog>
<script>
  function mintaAlasan(tombol) {
    document.getElementById('frmAlasan').action = tombol.dataset.url;
    document.getElementById('dlgJudul').textContent = tombol.dataset.judul;
    document.getElementById('dlgInfo').textContent = tombol.dataset.info;
    document.getElementById('dlgKonfirmasi').textContent = tombol.dataset.judul;
    document.querySelector('#frmAlasan textarea').value = '';
    document.getElementById('dlgAlasan').showModal();
  }
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
