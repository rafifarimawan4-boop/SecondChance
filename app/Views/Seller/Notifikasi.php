<?= $this->extend('layouts/seller_header') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/seller-notifikasi.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="notif-page">

    <!-- HEADER -->
    <div class="notif-page-header">
        <div>
            <h1>Seller Notifications</h1>
            <p>Manage your university marketplace activity and keep track of your preloved treasures.</p>
        </div>
        <div class="notif-page-actions">
            <button class="btn-mark-all" onclick="markAllRead()">
                ✓✓ Mark all as read
            </button>
            <button class="btn-filter">
                ≡ Filter
            </button>
        </div>
    </div>

    <div class="notif-layout">

        <!-- SIDEBAR ACTIVITY -->
        <div class="notif-sidebar">
            <h3>Activity Overview</h3>
            <div class="notif-stat-label">UNREAD</div>
            <div class="notif-stat-val" id="unreadCount"><?= $unread_count ?? 0 ?></div>
            <div class="notif-stat-label">TOTAL SALES</div>
            <div class="notif-stat-val gold"><?= $total_sales ?? 0 ?></div>
            <div class="notif-trust">Student trust rating is looking great!</div>
        </div>

        <!-- NOTIF FEED -->
        <div class="notif-feed" id="notifFeed">
            <?php if(empty($notifikasi)): ?>
                <div class="empty-notif">
                    <div style="font-size:40px;">🔔</div>
                    <p>Belum ada notifikasi</p>
                </div>
            <?php else: ?>
                <?php foreach($notifikasi as $notif): ?>
                    <?php
                        $iconClass = 'gray-bg';
                        $iconEmoji = '🔔';
                        $isAlert = false;
                        switch($notif['tipe']) {
                            case 'new_offer':
                                $iconClass = 'gold-bg'; $iconEmoji = '💰'; break;
                            case 'payment':
                                $iconClass = 'gold-bg'; $iconEmoji = '📄'; break;
                            case 'completed':
                                $iconClass = 'green-bg'; $iconEmoji = '✅'; break;
                            case 'low_rating':
                                $iconClass = 'red-bg'; $iconEmoji = '⚠️'; $isAlert = true; break;
                            case 'expired':
                                $iconClass = 'gray-bg'; $iconEmoji = '💸'; break;
                        }
                    ?>
                    <div class="notif-card <?= !$notif['is_read'] ? 'unread' : '' ?> <?= $isAlert ? 'alert' : '' ?>"
                         id="notif-<?= $notif['id'] ?>">
                        <div class="notif-card-icon <?= $iconClass ?>"><?= $iconEmoji ?></div>
                        <div class="notif-card-body">
                            <div class="notif-card-title"><?= esc($notif['judul']) ?></div>
                            <div class="notif-card-desc"><?= $notif['pesan'] ?></div>
                            <?php if($notif['tipe'] == 'new_offer'): ?>
                                <div class="notif-actions">
                                    <a href="<?= base_url('/seller/negosiasi') ?>" class="btn-notif-primary">Review Offer</a>
                                    <button class="btn-notif-outline" onclick="dismissNotif(<?= $notif['id'] ?>)">Dismiss</button>
                                </div>
                            <?php elseif($notif['tipe'] == 'low_rating'): ?>
                                <div class="notif-actions">
                                    <button class="btn-notif-primary">View Review</button>
                                    <button class="btn-notif-outline">Appeal</button>
                                </div>
                            <?php elseif($notif['tipe'] == 'payment'): ?>
                                <div class="notif-actions">
                                    <button class="btn-notif-primary">Verify Payment</button>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="notif-card-time"><?= date('d M H:i', strtotime($notif['created_at'])) ?></div>
                    </div>
                <?php endforeach; ?>

                <button class="btn-see-more">See Older Notifications ∨</button>
            <?php endif; ?>
        </div>

    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function markAllRead() {
    fetch('/seller/notifikasi/read-all', { method: 'POST' })
        .then(() => {
            document.querySelectorAll('.notif-card.unread').forEach(el => el.classList.remove('unread'));
            document.getElementById('unreadCount').textContent = '0';
            document.querySelector('.seller-notif-badge')?.remove();
        });
}

function dismissNotif(id) {
    fetch('/seller/notifikasi/read/' + id, { method: 'POST' });
    document.getElementById('notif-' + id).style.opacity = '0.5';
}
</script>

<?= $this->endSection() ?>