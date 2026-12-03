<?= $this->extend('layouts/seller_header') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/nego.css') ?>">
<style>
    /* Override untuk match desain referensi */
    body {
        background: #f8f9fc;
    }

    .nego-wrapper {
        max-width: 900px;
    }

    .hero-card {
        background: white;
        border-radius: 16px;
        padding: 28px 32px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
    }

    .hero-card .active-count {
        font-size: 48px;
        font-weight: 700;
        color: #7c3aed;
        line-height: 1;
    }

    .hero-card .active-label {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .hero-card .active-sub {
        font-size: 13px;
        color: #f59e0b;
        font-weight: 500;
    }

    .hero-revenue {
        background: linear-gradient(135deg, #7c3aed, #6d28d9);
        color: white;
        border-radius: 14px;
        padding: 20px 28px;
        min-width: 220px;
        text-align: left;
    }

    .hero-revenue .rev-label {
        font-size: 13px;
        opacity: 0.85;
        margin-bottom: 6px;
    }

    .hero-revenue .rev-amount {
        font-size: 26px;
        font-weight: 700;
    }

    .hero-revenue .rev-sub {
        font-size: 12px;
        opacity: 0.75;
        margin-top: 4px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
    }

    .filter-pills {
        display: flex;
        gap: 8px;
    }

    .filter-pill {
        padding: 6px 18px;
        border-radius: 20px;
        border: 1.5px solid #e2e8f0;
        background: white;
        font-size: 13px;
        font-weight: 500;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s;
    }

    .filter-pill.active {
        background: #1e293b;
        color: white;
        border-color: #1e293b;
    }

    .offer-card {
        background: white;
        border-radius: 14px;
        padding: 20px 24px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 20px;
        transition: all 0.2s;
        position: relative;
    }

    .offer-card:hover {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transform: translateY(-1px);
    }

    .offer-card.pending {
        border-left: 4px solid #f59e0b;
    }

    .offer-card.accepted {
        border-left: 4px solid #10b981;
        opacity: 0.75;
    }

    .offer-card.declined {
        border-left: 4px solid #ef4444;
        opacity: 0.6;
    }

    .offer-card.countered {
        border-left: 4px solid #3b82f6;
    }

    .product-img {
        width: 72px;
        height: 72px;
        border-radius: 10px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        flex-shrink: 0;
        overflow: hidden;
    }

    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    .offer-info {
        flex: 1;
        min-width: 0;
    }

    .offer-kategori {
        font-size: 11px;
        font-weight: 700;
        color: #7c3aed;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .offer-produk {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .offer-harga-asli {
        font-size: 12px;
        color: #94a3b8;
        text-decoration: line-through;
    }

    .offer-harga-tawar {
        font-size: 18px;
        font-weight: 700;
        color: #7c3aed;
    }

    .offer-countered-label {
        font-size: 13px;
        color: #3b82f6;
        font-weight: 600;
    }

    .buyer-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        min-width: 110px;
        text-align: center;
    }

    .buyer-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        font-weight: 700;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .buyer-name {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
    }

    .buyer-msg {
        font-size: 11px;
        color: #64748b;
        font-style: italic;
        max-width: 100px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .action-section {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 130px;
    }

    .btn-accept {
        background: #7c3aed;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-accept:hover {
        background: #6d28d9;
    }

    .btn-decline {
        background: white;
        color: #64748b;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-decline:hover {
        border-color: #ef4444;
        color: #ef4444;
    }

    .btn-counter {
        background: white;
        color: #3b82f6;
        border: 1.5px solid #3b82f6;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-counter:hover {
        background: #3b82f6;
        color: white;
    }

    .status-pill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .status-pill.pending {
        background: #fef3c7;
        color: #d97706;
    }

    .status-pill.accepted {
        background: #d1fae5;
        color: #059669;
    }

    .status-pill.declined {
        background: #fee2e2;
        color: #dc2626;
    }

    .status-pill.countered {
        background: #dbeafe;
        color: #2563eb;
    }

    .status-pill.waiting {
        background: #f1f5f9;
        color: #94a3b8;
    }

    .pro-tip {
        background: #fff7ed;
        border-radius: 14px;
        padding: 16px 20px;
        margin-top: 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        border: 1px solid #fed7aa;
    }

    .pro-tip-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #1e293b;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .pro-tip-title {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 2px;
    }

    .pro-tip-desc {
        font-size: 13px;
        color: #64748b;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="nego-wrapper">

    <!-- HERO ROW -->
    <div class="hero-card">
        <div>
            <div class="active-label">Active Offers</div>
            <div class="active-count"><?= $pendingCount ?? 0 ?></div>
            <?php if (($pendingCount ?? 0) > 0): ?>
                <div class="active-sub"><?= $pendingCount ?> requiring immediate action</div>
            <?php endif; ?>
        </div>
        <div class="hero-revenue">
            <div class="rev-label">Potential Revenue</div>
            <div class="rev-amount">Rp <?= number_format($potentialRevenue ?? 0, 0, '.', '.') ?></div>
            <div class="rev-sub">From pending negotiations</div>
        </div>
    </div>

    <!-- SECTION HEADER + FILTER -->
    <div class="section-header">
        <div class="section-title">Recent Offers</div>
        <div class="filter-pills">
            <button class="filter-pill active" data-filter="all">All</button>
            <button class="filter-pill" data-filter="pending">Pending Action</button>
        </div>
    </div>

    <!-- LIST -->
    <div id="negotiationsList">
        <?php if (empty($negotiations)): ?>
            <div style="text-align:center; padding:60px 20px; background:white; border-radius:16px;">
                <div style="font-size:40px; margin-bottom:12px;">🤝</div>
                <h5>Belum ada negosiasi</h5>
                <p style="color:#94a3b8;">Produk kamu belum ditawar oleh pembeli</p>
            </div>
        <?php else: ?>
            <?php foreach ($negotiations as $nego): ?>
                <div class="offer-card <?= $nego['status'] ?>" data-status="<?= $nego['status'] ?>">

                    <!-- GAMBAR PRODUK -->
                    <div class="product-img">
                        <?php if (!empty($nego['foto'])): ?>
                            <img src="<?= base_url('assets/img/produk/' . esc($nego['foto'])) ?>"
                                alt="<?= esc($nego['nama_produk']) ?>"
                                onerror="this.style.display='none'; this.parentElement.innerHTML='📦';" />
                        <?php else: ?>
                            📦
                        <?php endif; ?>
                    </div>

                    <!-- INFO PRODUK -->
                    <div class="offer-info">
                        <div class="offer-kategori"><?= esc($nego['kategori'] ?? '-') ?></div>
                        <div class="offer-produk"><?= esc($nego['nama_produk']) ?></div>
                        <div class="offer-harga-asli">Rp<?= number_format($nego['harga_asli'], 0, '.', '.') ?></div>
                        <div class="offer-harga-tawar">
                            Rp<?= number_format($nego['harga_tawar'], 0, '.', '.') ?>
                            <?php if ($nego['status'] == 'countered'): ?>
                                <span class="offer-countered-label"> Countered</span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($nego['harga_counter'])): ?>
                            <div style="font-size:12px; color:#3b82f6; margin-top:2px;">
                                Your counter: Rp<?= number_format($nego['harga_counter'], 0, '.', '.') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- BUYER -->
                    <div class="buyer-section">
                        <div class="buyer-avatar">
                            <?= strtoupper(substr($nego['pembeli_nama'] ?? 'B', 0, 1)) ?>
                        </div>
                        <div class="buyer-name"><?= esc($nego['pembeli_nama'] ?? 'Buyer') ?></div>
                        <?php if (!empty($nego['pesan'])): ?>
                            <div class="buyer-msg" title="<?= esc($nego['pesan']) ?>">
                                "<?= esc($nego['pesan']) ?>"
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- ACTION -->
                    <div class="action-section">
                        <?php if ($nego['status'] == 'pending'): ?>
                            <button class="btn-accept" onclick="acceptOffer(<?= $nego['id'] ?>)">Accept Offer</button>
                            <button class="btn-decline" onclick="declineOffer(<?= $nego['id'] ?>)">Decline</button>
                        <?php elseif ($nego['status'] == 'countered'): ?>
                            <span class="status-pill waiting">Waiting for Buyer</span>
                        <?php else: ?>
                            <span class="status-pill <?= $nego['status'] ?>"><?= strtoupper($nego['status']) ?></span>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- PRO TIP -->
    <div class="pro-tip">
        <div class="pro-tip-icon">💡</div>
        <div>
            <div class="pro-tip-title">Curator's Pro Tip</div>
            <div class="pro-tip-desc">Accepting an offer within 2 hours increases your "Quick Responder" badge
                probability by 40%.</div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.querySelectorAll('.filter-pill').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            let filter = this.dataset.filter;
            document.querySelectorAll('.offer-card').forEach(card => {
                if (filter === 'all' || card.dataset.status === filter) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    function acceptOffer(id) {
        if (confirm('Terima penawaran ini?')) {
            window.location.href = '/negosiasi/terima/' + id;
        }
    }

    function declineOffer(id) {
        if (confirm('Tolak penawaran ini?')) {
            window.location.href = '/negosiasi/tolak/' + id;
        }
    }

</script>
<?= $this->endSection() ?>