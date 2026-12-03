<?= $this->extend('Admin/layout') ?>

<?= $this->section('content') ?>
<h1>Produk <span class="muted">(<?= $total ?>)</span></h1>

<form class="filters" method="get" action="<?= base_url('admin/produk') ?>">
  <input type="search" name="q" value="<?= esc($query['q'] ?? '') ?>" placeholder="Cari nama produk, penjual, atau NIM…">
  <select name="status">
    <option value="">Semua status</option>
    <?php foreach (['tersedia', 'pending', 'terjual', 'dihapus'] as $s): ?>
      <option value="<?= $s ?>" <?= ($query['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn">Cari</button>
</form>

<div class="card">
  <?php if (empty($produk)): ?>
    <div class="empty">Tidak ada produk yang cocok.</div>
  <?php else: ?>
    <table>
      <tr><th>Produk</th><th>Penjual</th><th>Harga</th><th>Status</th><th>Dibuat</th><th></th></tr>
      <?php foreach ($produk as $p): ?>
        <tr>
          <td>
            <div class="row">
              <img class="thumb" src="<?= base_url('assets/img/produk/' . esc((string) $p['foto_utama'], 'url')) ?>" alt="" onerror="this.style.visibility='hidden'">
              <div>
                <?php if ($p['status'] === 'dihapus'): ?>
                  <?= esc($p['nama_produk']) ?>
                <?php else: ?>
                  <a href="<?= base_url('produk/' . (int) $p['id']) ?>" target="_blank"><?= esc($p['nama_produk']) ?></a>
                <?php endif; ?>
                <div class="muted"><?= esc($p['kategori']) ?> · #<?= (int) $p['id'] ?></div>
              </div>
            </div>
          </td>
          <td>
            <?= esc($p['penjual_nama'] ?? '-') ?>
            <?php if (!empty($p['is_banned'])): ?><span class="badge b-diblokir">Diblokir</span><?php endif; ?>
            <div class="muted"><?= esc($p['penjual_nim'] ?? '') ?></div>
          </td>
          <td>
            Rp <?= number_format($p['harga'], 0, ',', '.') ?>
            <?php if ((int) $p['diskon'] > 0): ?><div class="muted">diskon <?= (int) $p['diskon'] ?>%</div><?php endif; ?>
          </td>
          <td>
            <span class="badge b-<?= esc($p['status'] ?: 'pending', 'attr') ?>"><?= esc($p['status'] ?: 'pending') ?></span>
            <?php if ($p['status'] === 'dihapus' && !empty($p['alasan_hapus'])): ?>
              <div class="muted" style="max-width:220px"><?= esc($p['alasan_hapus']) ?></div>
            <?php endif; ?>
          </td>
          <td class="muted"><?= $p['created_at'] ? esc(date('d M Y', strtotime($p['created_at']))) : '-' ?></td>
          <td>
            <?php if ($p['status'] !== 'dihapus'): ?>
              <button type="button" class="btn danger"
                data-url="<?= base_url('admin/produk/hapus/' . (int) $p['id']) ?>"
                data-judul="Hapus produk"
                data-info="<?= esc($p['nama_produk'], 'attr') ?>"
                onclick="mintaAlasan(this)">Hapus</button>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>

<?php if ($totalHalaman > 1): ?>
  <?php $link = fn($pg) => base_url('admin/produk') . '?' . http_build_query($query + ['page' => $pg]); ?>
  <div class="pager">
    <?php if ($page > 1): ?><a href="<?= $link($page - 1) ?>">← Sebelumnya</a><?php endif; ?>
    <span class="muted">Halaman <?= $page ?> dari <?= $totalHalaman ?></span>
    <?php if ($page < $totalHalaman): ?><a href="<?= $link($page + 1) ?>">Berikutnya →</a><?php endif; ?>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
