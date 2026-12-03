<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SecondChance – Seller Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('assets/css/auth-seller.css') ?>">
</head>
<body>

<div class="auth-wrapper">
<div class="auth-card">

  <!-- ═══ LEFT PANEL ═══ -->
  <div class="auth-left">
    <div class="auth-left-inner">
      <div class="brand">
        <div class="brand-icon">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>
        </div>
        <span>SecondChance</span>
      </div>

      <div class="left-tagline">
        <p> <em>Marketplace pilihan</em> untuk kebutuhan kampusmu agar bisa digunakan kembali dengan <em>makna baru.</em></p>
      </div>

      <div class="left-photo-card">
        <img src="<?= base_url('assets/img/home/login-seller.png') ?>" alt="Mahasiswa SecondChance">
      </div>

      <div class="left-footer">
        <div class="avatar-row">
          <div class="av" style="background:#F97316;">AS</div>
          <div class="av" style="background:#EF4444;">BR</div>
          <div class="av" style="background:#F59E0B;">CW</div>
        </div>
        <p>Bergabung dengan 5.000+ mahasiswa untuk menemukan barang terbaikmu.</p>
        <div class="left-tags">
          <span>SUSTAINABLE</span><span class="dot">•</span>
          <span>AFFORDABLE</span><span class="dot">•</span>
          <span>VERIFIED</span>
        </div>
      </div>
    </div>
  </div>

  <!-- ═══ RIGHT PANEL ═══ -->
  <div class="auth-right">
    <div class="auth-form-wrap">

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
      <?php endif; ?>

      <!-- TAB SWITCHER -->
      <div class="tab-switcher">
        <button class="tab active" id="tab-login" onclick="switchTab('login')">Login</button>
        <button class="tab" id="tab-signup" onclick="switchTab('signup')">Sign up</button>
      </div>

      <!-- ══ LOGIN PANEL ══ -->
      <div id="panel-login" class="auth-panel active">
        <div class="form-header">
          <h1>Welcome back</h1>
          <p>Please enter your student credentials to continue.</p>
        </div>

        <form action="<?= base_url('seller/login') ?>" method="post">
          <?= csrf_field() ?>

          <div class="field-group">
            <label>NOMOR INDUK MAHASISWA (NIM)</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h6"/></svg>
              <input type="text" name="nim" placeholder="Example: 2101XXXXXX" required value="<?= old('nim') ?>" />
            </div>
          </div>

          <div class="field-group">
            <label>
              PASSWORD
            </label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
              <input type="password" name="password" id="pass-login" placeholder="••••••••" required />
              <button type="button" class="eye-btn" onclick="togglePass('pass-login', this)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>

          <div class="remember-row">
            <label class="checkbox-label">
              <input type="checkbox" name="remember" />
              <span class="checkmark"></span>
              Stay logged in on this device
            </label>
          </div>

          <button type="submit" class="btn-submit">Masuk</button>

          <p class="form-note">Belum punya akun seller? <button type="button" class="link-btn" onclick="switchTab('signup')">Daftar sekarang</button></p>
        </form>
      </div>

      <!-- ══ SIGN UP PANEL ══ -->
      <div id="panel-signup" class="auth-panel">
        <div class="form-header">
          <h1>Daftar sebagai Seller</h1>
          <p>Hanya email @polimedia.ac.id yang bisa mendaftar.</p>
        </div>

        <form action="<?= base_url('seller/register') ?>" method="post" id="formRegisterSeller">
          <?= csrf_field() ?>

          <div class="field-group">
            <label>NAMA LENGKAP</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="7" r="4"/><path d="M5.5 21a9 9 0 0113 0"/></svg>
              <input type="text" name="nama" placeholder="Nama lengkap kamu" required value="<?= old('nama') ?>" />
            </div>
          </div>

          <div class="field-group">
            <label>NOMOR INDUK MAHASISWA (NIM)</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h6"/></svg>
              <input type="text" name="nim" placeholder="Example: 2101XXXXXX" required value="<?= old('nim') ?>" />
            </div>
          </div>

          <div class="field-group">
            <label>EMAIL KAMPUS</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              <input type="email" name="email" placeholder="nim@polimedia.ac.id" required value="<?= old('email') ?>" />
            </div>
          </div>

          <div class="field-group">
            <label>PASSWORD</label>
            <div class="input-wrap">
              <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
              <input type="password" name="password" id="pass-reg" placeholder="Minimal 8 karakter" required />
              <button type="button" class="eye-btn" onclick="togglePass('pass-reg', this)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>

          <!-- ══ SYARAT & KETENTUAN BOX ══ -->
          <div class="snk-section">
            <div class="snk-header" onclick="toggleSnK()">
              <span>📋 Syarat & Ketentuan Seller</span>
              <svg id="snk-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="16" height="16"><polyline points="6 9 12 15 18 9"/></svg>
            </div>

            <div class="snk-body" id="snkBody">
              <div class="snk-content">
                <p class="snk-intro">Dengan mendaftar sebagai seller di SecondChance Campus, kamu menyetujui ketentuan berikut:</p>

                <div class="snk-block">
                  <h4>1. Ketentuan Umum</h4>
                  <ul>
                    <li>Seller wajib merupakan mahasiswa aktif Politeknik Negeri Media Kreatif dengan email @polimedia.ac.id.</li>
                    <li>Barang yang dijual harus merupakan barang preloved milik sendiri, bukan barang curian atau hasil kejahatan.</li>
                    <li>Seller bertanggung jawab penuh atas keakuratan deskripsi dan kondisi barang yang dijual.</li>
                    <li>SecondChance berhak menonaktifkan akun seller yang terbukti melanggar ketentuan.</li>
                  </ul>
                </div>

                <div class="snk-block">
                  <h4>2. Biaya Admin</h4>
                  <p>Biaya admin dikenakan per transaksi berhasil berdasarkan harga jual:</p>
                  <table class="snk-table">
                    <thead>
                      <tr><th>Harga Jual</th><th>Biaya Admin</th></tr>
                    </thead>
                    <tbody>
                      <tr><td>Rp 0 – Rp 100.000</td><td>Rp 500</td></tr>
                      <tr><td>Rp 100.001 – Rp 500.000</td><td>Rp 1.000</td></tr>
                      <tr><td>Rp 500.001 – Rp 1.000.000</td><td>Rp 3.000</td></tr>
                      <tr><td>Rp 1.000.001 – Rp 5.000.000</td><td>Rp 5.000</td></tr>
                      <tr><td>Rp 5.000.001 ke atas</td><td>Rp 10.000</td></tr>
                    </tbody>
                  </table>
                  <p class="snk-note">Biaya admin wajib dibayarkan sebelum mengupload produk.</p>
                </div>

                <div class="snk-block">
                  <h4>3. Transaksi & Pengiriman</h4>
                  <ul>
                    <li>Semua transaksi dilakukan secara COD (Cash on Delivery) di lingkungan kampus.</li>
                    <li>Seller wajib merespons chat pembeli maksimal 1×24 jam.</li>
                    <li>Seller wajib hadir tepat waktu sesuai kesepakatan dengan pembeli.</li>
                  </ul>
                </div>

                <div class="snk-block">
                  <h4>4. Larangan</h4>
                  <ul>
                    <li>Dilarang menjual barang ilegal, berbahaya, atau melanggar hukum.</li>
                    <li>Dilarang memposting foto atau deskripsi yang menyesatkan.</li>
                    <li>Dilarang melakukan transaksi di luar platform untuk menghindari biaya admin.</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <!-- Checkbox setuju SnK -->
          <div class="snk-agree-row">
            <label class="checkbox-label" id="snkAgreeLabel">
              <input type="checkbox" id="checkSnK" name="setuju_snk" onchange="toggleDaftarBtn()" />
              <span class="checkmark"></span>
              <span>Saya telah membaca dan menyetujui <strong>Syarat & Ketentuan</strong> seller SecondChance</span>
            </label>
          </div>

          <button type="submit" class="btn-submit" id="btnDaftar" disabled>Daftar</button>
          
          <p class="form-note center">
            Dengan klik Daftar, kamu setuju dengan
            <a href="#" class="link-orange">Terms of Service</a> dan
            <a href="#" class="link-orange">Privacy Policy</a>.
          </p>
        </form>
      </div>

    </div>
  </div><!-- .auth-right -->

</div><!-- .auth-card -->
</div><!-- .auth-wrapper -->

<script>
function switchTab(tab) {
  document.querySelectorAll('.auth-panel').forEach(p => p.classList.remove('active'));
  document.getElementById('tab-login').classList.remove('active');
  document.getElementById('tab-signup').classList.remove('active');
  document.getElementById('panel-' + tab).classList.add('active');
  document.getElementById('tab-' + tab).classList.add('active');
  history.pushState(null, '', tab === 'login' ? '/seller/login' : '/seller/register');
}

function togglePass(id, btn) {
  const input = document.getElementById(id);
  input.type = input.type === 'password' ? 'text' : 'password';
  btn.style.opacity = input.type === 'text' ? '1' : '0.5';
}

// Buka/tutup SnK accordion
function toggleSnK() {
  const body = document.getElementById('snkBody');
  const chevron = document.getElementById('snk-chevron');
  body.classList.toggle('open');
  chevron.style.transform = body.classList.contains('open') ? 'rotate(180deg)' : 'rotate(0)';
}

// Enable/disable tombol Daftar berdasarkan checkbox
function toggleDaftarBtn() {
  const checked = document.getElementById('checkSnK').checked;
  const btn = document.getElementById('btnDaftar');
  btn.disabled = !checked;
  btn.classList.toggle('enabled', checked);
}

// Auto buka tab sign up kalau URL /seller/register
if (window.location.pathname.includes('register')) {
  switchTab('signup');
}
</script>

</body>
</html>