<?= $this->extend('layouts/seller_header') ?>

<?= $this->section('styles') ?>
<style>
.reviews-wrap { max-width: 860px; }

/* Rating hero card */
.rating-hero {
    display: grid;
    grid-template-columns: auto 1fr 1fr 1fr;
    gap: 16px;
    margin-bottom: 32px;
    align-items: center;
}

.rating-big-card {
    background: var(--purple);
    border-radius: 20px;
    padding: 28px 32px;
    color: white;
    min-width: 200px;
}
.rating-big-label {
    font-size: 11px; font-weight: 700;
    letter-spacing: 0.1em; opacity: 0.75;
    margin-bottom: 8px;
}
.rating-big-score {
    font-size: 56px; font-weight: 700;
    font-family: 'Fraunces', serif;
    line-height: 1; margin-bottom: 4px;
    display: flex; align-items: baseline; gap: 6px;
}
.rating-big-score span {
    font-size: 20px; font-weight: 500; opacity: 0.7;
}
.rating-stars { font-size: 22px; margin-bottom: 12px; color: #F59E0B; }
.rating-base  { font-size: 13px; opacity: 0.8; line-height: 1.4; }

.stat-mini {
    background: white;
    border-radius: 16px;
    padding: 20px 24px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
}
.stat-mini-label { font-size: 12px; color: var(--muted); margin-bottom: 6px; }
.stat-mini-val   { font-size: 28px; font-weight: 700; color: var(--text); }

/* Section header */
.reviews-section-header {
    display: flex; justify-content: space-between;
    align-items: center; margin-bottom: 20px;
}
.reviews-section-header h2 { font-size: 20px; font-weight: 700; }

.sort-pills { display: flex; gap: 8px; }
.sort-pill {
    padding: 6px 16px; border-radius: 50px;
    font-size: 13px; font-weight: 600;
    cursor: pointer; transition: all 0.2s;
    border: 1.5px solid var(--border);
    background: white; color: var(--muted);
    font-family: 'DM Sans', sans-serif;
}
.sort-pill.active { background: #1e293b; color: white; border-color: #1e293b; }

/* Review card */
.review-card {
    background: white;
    border-radius: 16px;
    padding: 20px 24px;
    margin-bottom: 12px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
}

.review-card::after {
    content: '"';
    position: absolute; right: 20px; bottom: -10px;
    font-size: 80px; font-weight: 700;
    color: #f1f5f9; line-height: 1;
    font-family: Georgia, serif;
    pointer-events: none;
}

.review-card-header {
    display: flex; justify-content: space-between;
    align-items: flex-start; margin-bottom: 10px;
}

.reviewer-info { display: flex; align-items: center; gap: 12px; }

.reviewer-avatar {
    width: 44px; height: 44px; border-radius: 50%;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white; font-weight: 700; font-size: 18px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

.reviewer-name { font-size: 15px; font-weight: 700; color: var(--text); }
.reviewer-meta {
    display: flex; align-items: center; gap: 8px;
    font-size: 12px; color: var(--muted); margin-top: 2px;
}
.reviewer-stars { color: #F59E0B; font-size: 14px; }
.reviewer-dot { color: var(--border); }

.product-tag {
    display: inline-block;
    padding: 4px 12px; border-radius: 20px;
    background: var(--purple-light); color: var(--purple);
    font-size: 12px; font-weight: 600;
    white-space: nowrap; flex-shrink: 0;
}

.review-text {
    font-size: 14px; color: #374151;
    line-height: 1.6; margin-top: 8px;
    position: relative; z-index: 1;
}

/* Load more */
.btn-load-more {
    display: flex; align-items: center; justify-content: center;
    gap: 8px; margin: 20px auto 0;
    padding: 12px 32px;
    background: white; color: var(--muted);
    border: 1.5px solid var(--border); border-radius: 50px;
    font-size: 14px; font-weight: 600;
    cursor: pointer; transition: all 0.2s;
    font-family: 'DM Sans', sans-serif;
    width: fit-content;
}
.btn-load-more:hover { border-color: var(--purple); color: var(--purple); }

.empty-reviews {
    text-align: center; padding: 60px 20px;
    background: white; border-radius: 16px;
    border: 1px solid var(--border);
}
.empty-reviews p { font-size: 14px; color: var(--muted); margin-top: 12px; }

@media (max-width: 768px) {
    .rating-hero { grid-template-columns: 1fr 1fr; }
    .rating-big-card { grid-column: 1 / -1; }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="reviews-wrap">

    <!-- RATING HERO -->
    <div class="rating-hero">
        <div class="rating-big-card">
            <div class="rating-big-label">CAMPUS REPUTATION</div>
            <div class="rating-big-score">
                <?= $avgRating ?> <span>/ 5.0</span>
            </div>
            <div class="rating-stars">
                <?php
                $full = floor($avgRating);
                for($i=1; $i<=5; $i++) echo $i <= $full ? '★' : '☆';
                ?>
            </div>
            <div class="rating-base">
                Based on <?= $totalReview ?> successful exchange<?= $totalReview != 1 ? 's' : '' ?>.
            </div>
        </div>

        <div class="stat-mini">
            <div class="stat-mini-label">Response Time</div>
            <div class="stat-mini-val">~15 mins</div>
        </div>

        <div class="stat-mini">
            <div class="stat-mini-label">Items Sold</div>
            <div class="stat-mini-val"><?= $itemsSold ?></div>
        </div>

        <div class="stat-mini">
            <div class="stat-mini-label">Reliability</div>
            <div class="stat-mini-val" style="color:var(--teal);">
                <?= $itemsSold > 0 ? '100%' : 'N/A' ?>
            </div>
        </div>
    </div>

    <!-- REVIEWS LIST -->
    <div class="reviews-section-header">
        <h2>Recent Feedback</h2>
        <div class="sort-pills">
            <button class="sort-pill active" onclick="sortReviews('latest', this)">Latest</button>
            <button class="sort-pill" onclick="sortReviews('highest', this)">Highest Rated</button>
        </div>
    </div>

    <div id="reviewsFeed">
        <?php if(empty($reviews)): ?>
            <div class="empty-reviews">
                <div style="font-size:40px;">⭐</div>
                <p>Belum ada review. Selesaikan transaksi untuk mendapat feedback dari pembeli!</p>
            </div>
        <?php else: ?>
            <?php foreach($reviews as $i => $r): ?>
                <div class="review-card" data-rating="<?= $r['rating'] ?>" data-date="<?= $r['created_at'] ?>"
                     style="<?= $i >= 5 ? 'display:none;' : '' ?>">
                    <div class="review-card-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">
                                <?= strtoupper(substr($r['nama_pembeli'], 0, 1)) ?>
                            </div>
                            <div>
                                <div class="reviewer-name"><?= esc($r['nama_pembeli']) ?></div>
                                <div class="reviewer-meta">
                                    <span class="reviewer-stars">
                                        <?php for($s=1; $s<=5; $s++) echo $s <= $r['rating'] ? '★' : '☆'; ?>
                                    </span>
                                    <span class="reviewer-dot">•</span>
                                    <span>VERIFIED BUYER</span>
                                    <span class="reviewer-dot">•</span>
                                    <span><?= date('d M Y', strtotime($r['created_at'])) ?></span>
                                </div>
                            </div>
                        </div>
                        <span class="product-tag"><?= esc($r['nama_produk']) ?></span>
                    </div>
                    <?php if(!empty($r['komentar'])): ?>
                        <p class="review-text"><?= esc($r['komentar']) ?></p>
                    <?php else: ?>
                        <p class="review-text" style="color:#94a3b8;font-style:italic;">Tidak ada komentar.</p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <?php if(count($reviews) > 5): ?>
                <button class="btn-load-more" id="btnLoadMore" onclick="loadMore()">
                    Load More Reviews ∨
                </button>
            <?php endif; ?>
        <?php endif; ?>
    </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let showing = 5;

function loadMore() {
    const cards = document.querySelectorAll('.review-card');
    let shown = 0;
    cards.forEach(card => {
        if (card.style.display === 'none' && shown < 3) {
            card.style.display = 'block';
            shown++;
        }
    });
    // Sembunyikan tombol kalau semua sudah tampil
    const remaining = Array.from(cards).filter(c => c.style.display === 'none').length;
    if (remaining === 0) {
        document.getElementById('btnLoadMore')?.remove();
    }
}

function sortReviews(type, btn) {
    document.querySelectorAll('.sort-pill').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');

    const feed = document.getElementById('reviewsFeed');
    const cards = Array.from(feed.querySelectorAll('.review-card'));

    cards.sort((a, b) => {
        if (type === 'highest') {
            return parseInt(b.dataset.rating) - parseInt(a.dataset.rating);
        } else {
            return new Date(b.dataset.date) - new Date(a.dataset.date);
        }
    });

    cards.forEach(c => feed.appendChild(c));
}
</script>
<?= $this->endSection() ?>