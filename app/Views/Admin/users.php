<?= $this->extend('Admin/layout') ?>

<?= $this->section('content') ?>
<h1>Pengguna <span class="muted">(<?= $total ?>)</span></h1>

<form class="filters" method="get" action="<?= base_url('admin/users') ?>">
  <input type="search" name="q" value="<?= esc($query['q'] ?? '') ?>" placeholder="Cari nama, NIM, atau email…">
  <select name="filter">
    <option value="">Semua pengguna</option>
    <?php foreach (['diblokir' => 'Diblokir', 'penjual' => 'Penjual', 'pembeli' => 'Pembeli', 'admin' => 'Admin'] as $v => $label): ?>
      <option value="<?= $v ?>" <?= ($query['filter'] ?? '') === $v ? 'selected' : '' ?>><?= $label ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn">Cari</button>
</form>

<div class="card">
  <?php if (empty($users)): ?>
    <div class="empty">Tidak ada pengguna yang cocok.</div>
  <?php else: ?>
    <table>
      <tr><th>Pengguna</th><th>Role</th><th>Produk aktif</th><th>Rating</th><th>Status</th><th></th></tr>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= esc($u['nama']) ?><div class="muted"><?= esc($u['nim']) ?> · <?= esc($u['email']) ?></div></td>
          <td><span class="badge b-<?= esc($u['role'], 'attr') ?>"><?= esc($u['role']) ?></span></td>
          <td><?= (int) $u['produk_aktif'] ?></td>
          <td><?= number_format((float) $u['rating'], 1) ?> <span class="muted">(<?= (int) $u['jumlah_review'] ?>)</span></td>
          <td>
            <?php if (!empty($u['is_banned'])): ?>
              <span class="badge b-diblokir">Diblokir</span>
              <div class="muted" style="max-width:240px"><?= esc($u['ban_reason'] ?? '') ?></div>
            <?php else: ?>
              <span class="muted">Aktif</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($u['role'] === 'admin' || (int) $u['id'] === (int) session()->get('user_id')): ?>
              <span class="muted">—</span>
            <?php elseif (!empty($u['is_banned'])): ?>
              <form method="post" action="<?= base_url('admin/users/unban/' . (int) $u['id']) ?>"
                    onsubmit="return confirm('Buka blokir <?= esc($u['nama'], 'js') ?>?')">
                <?= csrf_field() ?><button class="btn ok">Buka blokir</button>
              </form>
            <?php else: ?>
              <button type="button" class="btn danger"
                data-url="<?= base_url('admin/users/ban/' . (int) $u['id']) ?>"
                data-judul="Blokir pengguna"
                data-info="<?= esc($u['nama'] . ' (' . $u['nim'] . ') tidak bisa login lagi dan semua produk aktifnya dihapus.', 'attr') ?>"
                onclick="mintaAlasan(this)">Blokir</button>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>

<?php if ($totalHalaman > 1): ?>
  <?php $link = fn($pg) => base_url('admin/users') . '?' . http_build_query($query + ['page' => $pg]); ?>
  <div class="pager">
    <?php if ($page > 1): ?><a href="<?= $link($page - 1) ?>">← Sebelumnya</a><?php endif; ?>
    <span class="muted">Halaman <?= $page ?> dari <?= $totalHalaman ?></span>
    <?php if ($page < $totalHalaman): ?><a href="<?= $link($page + 1) ?>">Berikutnya →</a><?php endif; ?>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
