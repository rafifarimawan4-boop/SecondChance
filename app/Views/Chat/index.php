<?php
function timeAgo($datetime)
{
  if (!$datetime)
    return '';
  $now = new DateTime();
  $ago = new DateTime($datetime);
  $diff = $now->diff($ago);

  if ($diff->d == 0 && $diff->h == 0 && $diff->i < 1)
    return 'Baru saja';
  if ($diff->d == 0 && $diff->h == 0)
    return $diff->i . 'm ago';
  if ($diff->d == 0)
    return $diff->h . 'h ago';
  if ($diff->d < 7)
    return $diff->d . 'd ago';
  return date('d/m', strtotime($datetime));
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Messages – SecondChance</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
  <?php if ($isSeller ?? false): ?>
    <link rel="stylesheet" href="<?= base_url('assets/css/seller-dashboard.css') ?>">
  <?php endif; ?>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    .chat-layout {
      display: grid;
      grid-template-columns: 320px 1fr;
      height: calc(100vh - var(--nav-h));
      background: white;
      border-top: 1px solid var(--border);
    }

    /* ── SIDEBAR ── */
    .chat-sidebar {
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    .chat-sidebar-header {
      padding: 20px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .chat-sidebar-header h2 {
      font-family: 'Fraunces', serif;
      font-size: 22px;
      font-weight: 700;
    }

    .chat-search {
      padding: 12px 16px;
      border-bottom: 1px solid var(--border);
    }

    .chat-search input {
      width: 100%;
      padding: 9px 14px;
      background: var(--bg);
      border: 1.5px solid var(--border);
      border-radius: 50px;
      font-size: 13px;
      font-family: 'DM Sans', sans-serif;
      outline: none;
    }

    .chat-search input:focus {
      border-color: var(--purple);
    }

    .conversation-list {
      flex: 1;
      overflow-y: auto;
    }

    .conv-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 14px 16px;
      cursor: pointer;
      transition: background 0.15s;
      text-decoration: none;
      color: inherit;
      border-bottom: 1px solid #f8f8f8;
    }

    .conv-item:hover {
      background: var(--bg);
    }

    .conv-item.active {
      background: var(--purple-light);
    }

    .conv-avatar {
      width: 46px;
      height: 46px;
      border-radius: 50%;
      background: var(--purple-light);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Fraunces', serif;
      font-size: 18px;
      font-weight: 700;
      color: var(--purple);
      flex-shrink: 0;
      overflow: hidden;
      position: relative;
    }

    .conv-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .conv-info {
      flex: 1;
      min-width: 0;
    }

    .conv-name {
      font-size: 14px;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 2px;
    }

    .conv-last {
      font-size: 12px;
      color: var(--muted);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .conv-meta {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 4px;
      flex-shrink: 0;
    }

    .conv-time {
      font-size: 11px;
      color: var(--muted);
    }

    .conv-unread {
      background: var(--purple);
      color: white;
      font-size: 11px;
      font-weight: 700;
      width: 18px;
      height: 18px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .conv-empty {
      text-align: center;
      padding: 40px 20px;
      color: var(--muted);
      font-size: 13px;
    }

    /* ── CHAT AREA ── */
    .chat-area {
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    .chat-header {
      padding: 14px 20px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .chat-header-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: var(--purple-light);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Fraunces', serif;
      font-weight: 700;
      color: var(--purple);
      overflow: hidden;
    }

    .chat-header-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .chat-header-info h4 {
      font-size: 15px;
      font-weight: 700;
    }

    .chat-header-info p {
      font-size: 12px;
      color: var(--muted);
    }

    .chat-messages {
      flex: 1;
      overflow-y: auto;
      padding: 20px;
      display: flex;
      flex-direction: column;
      gap: 12px;
      background: #fafafa;
    }

    /* Date separator */
    .date-sep {
      text-align: center;
      font-size: 11px;
      color: var(--muted);
      font-weight: 600;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      margin: 8px 0;
      position: relative;
    }

    .date-sep::before,
    .date-sep::after {
      content: '';
      position: absolute;
      top: 50%;
      width: calc(50% - 40px);
      height: 1px;
      background: var(--border);
    }

    .date-sep::before {
      left: 0;
    }

    .date-sep::after {
      right: 0;
    }

    /* Message bubble */
    .msg-row {
      display: flex;
      gap: 8px;
      align-items: flex-end;
    }

    .msg-row.mine {
      flex-direction: row-reverse;
    }

    .msg-avatar {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: var(--purple-light);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      font-weight: 700;
      color: var(--purple);
      flex-shrink: 0;
      overflow: hidden;
    }

    .msg-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .msg-bubble {
      max-width: 65%;
      padding: 10px 14px;
      border-radius: 18px;
      font-size: 14px;
      line-height: 1.5;
      position: relative;
    }

    .msg-row:not(.mine) .msg-bubble {
      background: white;
      color: var(--text);
      border: 1px solid var(--border);
      border-bottom-left-radius: 4px;
    }

    .msg-row.mine .msg-bubble {
      background: var(--purple);
      color: white;
      border-bottom-right-radius: 4px;
    }

    .msg-time {
      font-size: 10px;
      margin-top: 4px;
      opacity: 0.6;
      text-align: right;
    }

    /* Input area */
    .chat-input-area {
      padding: 14px 20px;
      border-top: 1px solid var(--border);
      background: white;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .chat-input-area textarea {
      flex: 1;
      padding: 10px 16px;
      border: 1.5px solid var(--border);
      border-radius: 24px;
      font-size: 14px;
      font-family: 'DM Sans', sans-serif;
      resize: none;
      outline: none;
      max-height: 100px;
      line-height: 1.5;
      transition: border-color 0.2s;
    }

    .chat-input-area textarea:focus {
      border-color: var(--purple);
    }

    .btn-send {
      width: 42px;
      height: 42px;
      background: var(--purple);
      border: none;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: background 0.2s, transform 0.1s;
      flex-shrink: 0;
    }

    .btn-send:hover {
      background: #7C3AED;
    }

    .btn-send:active {
      transform: scale(0.93);
    }

    .btn-send svg {
      color: white;
    }

    /* Empty state */
    .chat-empty {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: var(--muted);
      gap: 12px;
    }

    .chat-empty svg {
      opacity: 0.3;
    }

    .chat-empty h3 {
      font-size: 18px;
      font-weight: 700;
      color: var(--text);
    }

    .chat-empty p {
      font-size: 13px;
    }
  </style>
</head>

<body>

  <?php if ($isSeller ?? false): ?>
    <!-- NAVBAR SELLER -->
    <div class="app-layout" style="display:flex;height:100vh;overflow:hidden;">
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
            <a href="<?= base_url('seller/listings') ?>" class="nav-item">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                <rect x="9" y="3" width="6" height="4" rx="1" />
              </svg>
              <span>My Listings</span>
            </a>
            <a href="<?= base_url('seller/negosiasi') ?>" class="nav-item">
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
        </div>
      </aside>

      <div class="main-wrap" style="display:flex;flex-direction:column;flex:1;overflow:hidden;">
        <header class="topnav">
          <div class="topnav-right">
            <a href="<?= base_url('seller/notifikasi') ?>" class="topnav-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
              </svg>
            </a>
            <a href="<?= base_url('chat') ?>" class="topnav-icon" style="color:var(--purple);">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
              </svg>
            </a>
            <a href="<?= base_url('seller/profile') ?>" class="topnav-avatar">
              <?php if (!empty(session()->get('foto_profil'))): ?>
                <img src="<?= base_url('assets/img/profil/' . session()->get('foto_profil')) ?>">
              <?php else: ?>
                <?= strtoupper(substr(session()->get('nama') ?? 'S', 0, 1)) ?>
              <?php endif; ?>
            </a>
          </div>
        </header>

        <!-- Chat content masuk di sini -->
        <div class="chat-layout" style="flex:1;overflow:hidden;">

        <?php else: ?>
          <!-- NAVBAR CUSTOMER -->
          <nav class="navbar">
            <div class="nav-inner">
              <a href="<?= base_url('dashboard') ?>" class="nav-logo">SecondChance</a>
              <div class="nav-links">
                <a href="<?= base_url('dashboard') ?>" class="nav-link">Marketplace</a>
                <a href="<?= base_url('orders') ?>" class="nav-link">My Order</a>
                <a href="<?= base_url('help') ?>" class="nav-link">Help</a>
              </div>
              <div class="nav-right">
                <div class="search-bar">
                  <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.35-4.35" />
                  </svg>
                  <input type="text" placeholder="Search treasures..." />
                </div>
                <a href="<?= base_url('notifikasi') ?>" class="nav-icon-btn">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                    <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                  </svg>
                </a>
                <a href="<?= base_url('chat') ?>" class="nav-icon-btn" style="color:var(--purple);">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                  </svg>
                </a>
                <a href="<?= base_url('wishlist') ?>" class="nav-icon-btn">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                      d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                  </svg>
                </a>
                <a href="<?= base_url('profile') ?>" class="nav-icon-btn">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                  </svg>
                </a>
              </div>
            </div>
          </nav>

          <!-- Chat layout customer -->
          <div class="chat-layout">
          <?php endif; ?>

          <!-- SIDEBAR -->
          <div class="chat-sidebar">
            <div class="chat-sidebar-header">
              <h2>Messages</h2>
            </div>
            <div class="chat-search">
              <input type="text" placeholder="Search conversations..." id="searchConv" />
            </div>
            <div class="conversation-list" id="convList">
              <?php if (empty($conversations)): ?>
                <div class="conv-empty">
                  <p>Belum ada percakapan.</p>
                </div>
              <?php else: ?>
                <?php foreach ($conversations as $conv): ?>
                  <?php
                  $isActive = isset($activeChat) && $activeChat && $activeChat['id'] == $conv['id'];
                  $initial = strtoupper(substr($conv['nama'], 0, 1));
                  $timeAgo = timeAgo($conv['last_time']);
                  ?>
                  <a href="<?= base_url('chat/' . $conv['id']) ?>" class="conv-item <?= $isActive ? 'active' : '' ?>">
                    <div class="conv-avatar">
                      <?php if (!empty($conv['foto_profil'])): ?>
                        <img src="<?= base_url('assets/img/profil/' . esc($conv['foto_profil'])) ?>" />
                      <?php else: ?>
                        <?= $initial ?>
                      <?php endif; ?>
                    </div>
                    <div class="conv-info">
                      <div class="conv-name"><?= esc($conv['nama']) ?></div>
                      <div class="conv-last">
                        <?= $conv['pengirim_id'] == session()->get('user_id') ? 'Kamu: ' : '' ?>
                        <?= esc(strlen($conv['last_message']) > 35 ? substr($conv['last_message'], 0, 35) . '...' : $conv['last_message']) ?>
                      </div>
                    </div>
                    <div class="conv-meta">
                      <span class="conv-time"><?= $timeAgo ?></span>
                      <?php if ($conv['unread'] > 0): ?>
                        <span class="conv-unread"><?= $conv['unread'] ?></span>
                      <?php endif; ?>
                    </div>
                  </a>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>

          <!-- CHAT AREA -->
          <div class="chat-area">
            <?php if (!isset($activeChat) || !$activeChat): ?>
              <!-- Empty state -->
              <div class="chat-empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="64" height="64">
                  <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                </svg>
                <h3>Pilih percakapan</h3>
                <p>Pilih kontak di sidebar untuk mulai chat.</p>
              </div>

            <?php else: ?>
              <!-- Chat header -->
              <div class="chat-header">
                <div class="chat-header-avatar">
                  <?php if (!empty($activeChat['foto_profil'])): ?>
                    <img src="<?= base_url('assets/img/profil/' . esc($activeChat['foto_profil'])) ?>" />
                  <?php else: ?>
                    <?= strtoupper(substr($activeChat['nama'], 0, 1)) ?>
                  <?php endif; ?>
                </div>
                <div class="chat-header-info">
                  <h4><?= esc($activeChat['nama']) ?></h4>
                  <p>SecondChance Member</p>
                </div>
              </div>

              <!-- Messages -->
              <div class="chat-messages" id="chatMessages">
                <?php
                $myId = session()->get('user_id');
                $lastDate = '';
                foreach ($pesan as $p):
                  $date = date('Y-m-d', strtotime($p['created_at']));
                  $isMine = $p['pengirim_id'] == $myId;
                  ?>
                  <?php if ($date !== $lastDate): ?>
                    <div class="date-sep">
                      <?= date('d F Y', strtotime($p['created_at'])) === date('d F Y')
                        ? 'Hari ini'
                        : date('d F Y', strtotime($p['created_at'])) ?>
                    </div>
                    <?php $lastDate = $date; ?>
                  <?php endif; ?>

                  <div class="msg-row <?= $isMine ? 'mine' : '' ?>" data-id="<?= $p['id'] ?>">
                    <?php if (!$isMine): ?>
                      <div class="msg-avatar">
                        <?php if (!empty($p['foto_profil'])): ?>
                          <img src="<?= base_url('assets/img/profil/' . esc($p['foto_profil'])) ?>" />
                        <?php else: ?>
                          <?= strtoupper(substr($p['nama'], 0, 1)) ?>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                    <div class="msg-bubble">
                      <?= nl2br(esc($p['pesan'])) ?>
                      <div class="msg-time"><?= date('H:i', strtotime($p['created_at'])) ?></div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>

              <!-- Input -->
              <div class="chat-input-area">
                <textarea id="msgInput" placeholder="Type your message..." rows="1"
                  onkeydown="handleEnter(event)"></textarea>
                <button class="btn-send" onclick="kirimPesan()">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18" height="18">
                    <polyline points="22 2 15 22 11 13 2 9 22 2" />
                  </svg>
                </button>
              </div>

            <?php endif; ?>
          </div>

        </div>

      </div> <!-- tutup chat-layout -->

      <?php if ($isSeller ?? false): ?>
      </div> <!-- tutup main-wrap -->
    </div> <!-- tutup app-layout -->
    <script>
      function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('collapsed');
      }
    </script>
  <?php endif; ?>

  <script>
    const TARGET_ID = <?= isset($targetId) ? $targetId : 'null' ?>;
    const MY_ID = <?= session()->get('user_id') ?>;
    const CSRF_NAME = '<?= csrf_token() ?>';
    let lastMsgId = <?= !empty($pesan) ? end($pesan)['id'] : 0 ?>;

    // Auto scroll ke bawah
    function scrollBottom() {
      const box = document.getElementById('chatMessages');
      if (box) box.scrollTop = box.scrollHeight;
    }
    scrollBottom();

    // Auto resize textarea
    const textarea = document.getElementById('msgInput');
    if (textarea) {
      textarea.addEventListener('input', function () {
        this.style.height = 'auto';
        this.style.height = Math.min(this.scrollHeight, 100) + 'px';
      });
    }

    // Enter kirim, Shift+Enter newline
    function handleEnter(e) {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        kirimPesan();
      }
    }

    // Kirim pesan
    async function kirimPesan() {
      if (!TARGET_ID) return;
      const input = document.getElementById('msgInput');
      const teks = input.value.trim();
      if (!teks) return;

      input.value = '';
      input.style.height = 'auto';

      // Optimistic UI — tampilkan langsung
      appendBubble({ id: 'tmp', pesan: teks, pengirim_id: MY_ID, created_at: new Date().toISOString(), mine: true });
      scrollBottom();

      try {
        const fd = new FormData();
        fd.append('penerima_id', TARGET_ID);
        fd.append('pesan', teks);
        fd.append(CSRF_NAME, getCsrfToken());

        const res = await fetch('<?= base_url('chat/kirim') ?>', {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: fd
        });
        const result = await res.json();
        if (result.success) {
          lastMsgId = result.id;
          // Update id bubble tmp
          const tmp = document.querySelector('[data-id="tmp"]');
          if (tmp) tmp.dataset.id = result.id;
        }
      } catch (e) {
        console.error('Kirim gagal:', e);
      }
    }

    // Tambah bubble ke DOM
    function appendBubble(p) {
      const box = document.getElementById('chatMessages');
      const isMine = p.pengirim_id == MY_ID || p.mine;
      const time = p.created_at ? new Date(p.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) : '--:--';

      const row = document.createElement('div');
      row.className = 'msg-row' + (isMine ? ' mine' : '');
      row.dataset.id = p.id;

      if (!isMine) {
        row.innerHTML += `<div class="msg-avatar">${p.nama ? p.nama[0].toUpperCase() : '?'}</div>`;
      }

      row.innerHTML += `
    <div class="msg-bubble">
      ${p.pesan.replace(/\n/g, '<br>')}
      <div class="msg-time">${time}</div>
    </div>`;

      box.appendChild(row);
    }

    // Polling setiap 3 detik
    function startPolling() {
      if (!TARGET_ID) return;
      setInterval(async () => {
        try {
          const res = await fetch(`<?= base_url('chat/polling/') ?>${TARGET_ID}?last_id=${lastMsgId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
          });
          const data = await res.json();
          if (data.length > 0) {
            data.forEach(p => {
              // Jangan dobel kalau sudah ada
              if (!document.querySelector(`[data-id="${p.id}"]`)) {
                appendBubble(p);
              }
              lastMsgId = Math.max(lastMsgId, parseInt(p.id));
            });
            scrollBottom();
          }
        } catch (e) { }
      }, 3000);
    }
    startPolling();

    // CSRF token helper
    function getCsrfToken() {
      const meta = document.querySelector('meta[name="csrf-token"]');
      if (meta) return meta.content;
      // Fallback: ambil dari cookie
      const c = document.cookie.split('; ').find(r => r.startsWith('csrf_cookie='));
      return c ? c.split('=')[1] : '';
    }

    // Search conversation
    document.getElementById('searchConv')?.addEventListener('input', function () {
      const q = this.value.toLowerCase();
      document.querySelectorAll('.conv-item').forEach(item => {
        const name = item.querySelector('.conv-name').textContent.toLowerCase();
        item.style.display = name.includes(q) ? '' : 'none';
      });
    });
  </script>

</body>

</html>