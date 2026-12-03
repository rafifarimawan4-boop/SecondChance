<?= $this->extend('Admin/layout') ?>

<?= $this->section('content') ?>
<h1>Dashboard</h1>

<div class="stats">
  <div class="stat"><b><?= $stat['pengguna'] ?></b><small>Pengguna</small></div>
  <div class="stat"><b><?= $stat['penjual'] ?></b><small>Penjual</small></div>
  <div class="stat"><b><?= $stat['diblokir'] ?></b><small>Diblokir</small></div>
  <div class="stat"><b><?= $stat['produk_aktif'] ?></b><small>Produk aktif</small></div>
  <div class="stat"><b><?= $stat['produk_dihapus'] ?></b><small>Produk dihapus</small></div>
  <div class="stat"><b><?= $stat['laporan'] ?></b><small>Laporan baru</small></div>
</div>

<h2>Laporan masuk</h2>
<div class="card">
  <?php if (empty($laporan)): ?>
    <div class="empty">Tidak ada laporan yang perlu ditindaklanjuti.</div>
  <?php else: ?>
    <table>
      <tr><th>Pelapor</th><th>Alasan</th><th>Kronologi</th><th>Bukti</th><th>Tanggal</th><th></th></tr>
      <?php foreach ($laporan as $l): ?>
        <tr>
          <td><?= esc($l['pelapor'] ?? '-') ?><div class="muted"><?= esc($l['pelapor_nim'] ?? '') ?></div></td>
          <td><?= esc($l['alasan']) ?></td>
          <td style="max-width:320px"><?= esc(mb_strimwidth((string) $l['kronologi'], 0, 160, '…')) ?></td>
          <td>
            <?php if (!empty($l['bukti'])): ?>
              <a href="<?= base_url('assets/img/laporan/' . esc($l['bukti'], 'url')) ?>" target="_blank" rel="noopener">Lihat</a>
            <?php else: ?>-<?php endif; ?>
          </td>
          <td class="muted"><?= esc(date('d M Y H:i', strtotime($l['created_at']))) ?></td>
          <td>
            <form method="post" action="<?= base_url('admin/laporan/' . (int) $l['id'] . '/selesai') ?>">
              <?= csrf_field() ?><button class="btn ok">Tandai selesai</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>

<h2>Aktivitas admin terbaru</h2>
<div class="card">
  <?php if (empty($log)): ?>
    <div class="empty">Belum ada tindakan admin.</div>
  <?php else: ?>
    <table>
      <tr><th>Waktu</th><th>Admin</th><th>Aksi</th><th>Target</th><th>Alasan</th></tr>
      <?php foreach ($log as $r): ?>
        <tr>
          <td class="muted"><?= esc(date('d M Y H:i', strtotime($r['created_at']))) ?></td>
          <td><?= esc($r['admin_nama'] ?? '#' . $r['admin_id']) ?></td>
          <td><?= esc($r['aksi']) ?></td>
          <td><?= esc($r['target_tipe']) ?> #<?= (int) $r['target_id'] ?></td>
          <td><?= esc($r['alasan'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
