<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help – SecondChance</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@1,9..144,700&family=DM+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
    <style>
        .help-page {
            max-width: 1100px;
            margin: 0 auto;
            padding: 48px 24px;
        }

        .safety-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: var(--purple);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .help-title {
            font-size: clamp(32px, 4vw, 44px);
            font-weight: 700;
            color: var(--text);
            letter-spacing: -1px;
            margin-bottom: 12px;
        }

        .help-desc {
            font-size: 15px;
            color: var(--muted);
            line-height: 1.6;
            max-width: 560px;
            margin-bottom: 40px;
        }

        .help-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 32px;
            align-items: start;
        }

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 32px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
        }

        .form-select {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: white;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236B6580' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 18px;
            outline: none;
            transition: border-color 0.2s;
            cursor: pointer;
        }

        .form-select:focus {
            border-color: var(--purple);
        }

        .form-textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            resize: vertical;
            min-height: 140px;
            outline: none;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }

        .form-textarea:focus {
            border-color: var(--purple);
        }

        .form-textarea::placeholder {
            color: var(--muted);
        }

        /* Upload zone */
        .upload-zone {
            border: 2px dashed var(--border);
            border-radius: 14px;
            padding: 36px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }

        .upload-zone:hover,
        .upload-zone.dragover {
            border-color: var(--purple);
            background: var(--purple-light);
        }

        .upload-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-icon {
            width: 48px;
            height: 48px;
            background: var(--purple-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            color: var(--purple);
        }

        .upload-icon svg {
            width: 22px;
            height: 22px;
        }

        .upload-zone h4 {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 4px;
        }

        .upload-zone p {
            font-size: 12px;
            color: var(--muted);
        }

        /* Preview thumbnails */
        .preview-list {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .preview-thumb {
            width: 64px;
            height: 64px;
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            flex-shrink: 0;
            border: 1.5px solid var(--border);
        }

        .preview-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-thumb .remove-thumb {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 18px;
            height: 18px;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .add-thumb {
            width: 64px;
            height: 64px;
            border-radius: 10px;
            border: 2px dashed var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--muted);
            font-size: 24px;
            transition: all 0.2s;
            background: none;
        }

        .add-thumb:hover {
            border-color: var(--purple);
            color: var(--purple);
        }

        /* Submit button */
        .btn-kirim-laporan {
            width: 100%;
            padding: 16px;
            background: #B91C1C;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 8px;
        }

        .btn-kirim-laporan:hover {
            background: #991B1B;
            transform: translateY(-1px);
        }

        .btn-kirim-laporan svg {
            width: 18px;
            height: 18px;
        }

        .submit-note {
            text-align: center;
            font-size: 12px;
            color: var(--muted);
            margin-top: 10px;
        }

        /* Sidebar cards */
        .sidebar-cards {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .warning-card {
            background: #F97316;
            border-radius: 16px;
            padding: 20px;
            color: white;
        }

        .warning-card-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .warning-card ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .warning-card li {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 13px;
            line-height: 1.5;
            opacity: 0.95;
        }

        .warning-card li svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .support-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid var(--border);
        }

        .support-card h4 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .support-card p {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 16px;
            line-height: 1.5;
        }

        .btn-support {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 16px;
            background: white;
            color: var(--text);
            border: 1.5px solid var(--border);
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-support:hover {
            border-color: var(--purple);
            color: var(--purple);
        }

        .btn-support svg {
            width: 16px;
            height: 16px;
        }

        .verified-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border-radius: 14px;
            padding: 14px 16px;
            border: 1px solid var(--border);
        }

        .verified-icon {
            width: 36px;
            height: 36px;
            background: var(--purple-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--purple);
            flex-shrink: 0;
        }

        .verified-icon svg {
            width: 18px;
            height: 18px;
        }

        .verified-text strong {
            font-size: 13px;
            font-weight: 700;
            display: block;
        }

        .verified-text span {
            font-size: 12px;
            color: var(--muted);
        }

        /* Success overlay */
        .success-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 500;
            align-items: center;
            justify-content: center;
        }

        .success-overlay.show {
            display: flex;
        }

        .success-popup {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            max-width: 380px;
            width: 90%;
        }

        .success-popup-icon {
            width: 64px;
            height: 64px;
            background: #D1FAE5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            color: #059669;
        }

        .success-popup-icon svg {
            width: 32px;
            height: 32px;
        }

        .success-popup h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .success-popup p {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .btn-back-orders {
            display: inline-block;
            padding: 12px 28px;
            background: var(--purple);
            color: white;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-back-orders:hover {
            background: var(--purple-dark);
        }

        @media (max-width: 768px) {
            .help-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-inner">
            <a href="<?= base_url('dashboard') ?>" class="nav-logo">SecondChance</a>
            <div class="nav-links">
                <a href="<?= base_url('dashboard') ?>" class="nav-link">Marketplace</a>
                <a href="<?= base_url('orders') ?>" class="nav-link">My Order</a>
                <a href="<?= base_url('help') ?>" class="nav-link active">Help</a>
            </div>
            <div class="nav-right">
                <div class="search-bar">
                    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                    <input type="text" placeholder="Search treasures...">
                </div>
                <a href="<?= base_url('notifikasi') ?>" class="nav-icon-btn" style="position:relative;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                    </svg>
                </a>
                <button class="nav-icon-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                </button>
                <a href="<?= base_url('profile') ?>" class="nav-icon-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </a>
            </div>
        </div>
    </nav>

    <main class="help-page">

        <!-- Header -->
        <div class="safety-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
            </svg>
            SAFETY CENTER
        </div>
        <h1 class="help-title">Laporkan Masalah</h1>
        <p class="help-desc">Kami menjaga komunitas SecondChance Campus tetap aman. Jika Anda mengalami penipuan atau
            perilaku mencurigakan, beritahu kami segera.</p>

        <div class="help-grid">

            <!-- FORM -->
            <div class="form-card">
                <form id="laporanForm">
                    <?= csrf_field() ?>

                    <!-- Alasan -->
                    <div class="form-group">
                        <label class="form-label">Alasan Pelaporan</label>
                        <select name="alasan" class="form-select" required>
                            <option value="" disabled selected>Pilih alasan...</option>
                            <option value="penipuan">Penipuan / Scam</option>
                            <option value="barang_palsu">Barang Tidak Sesuai Deskripsi</option>
                            <option value="tidak_kirim">Penjual Tidak Mengirim Barang</option>
                            <option value="pembayaran">Masalah Pembayaran</option>
                            <option value="akun_mencurigakan">Akun Mencurigakan</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <!-- Kronologi -->
                    <div class="form-group">
                        <label class="form-label">Kronologi Kejadian</label>
                        <textarea name="kronologi" class="form-textarea"
                            placeholder="Jelaskan secara detail apa yang terjadi..." required></textarea>
                    </div>

                    <!-- Upload bukti -->
                    <div class="form-group">
                        <label class="form-label">Bukti Pendukung (Screenshot Chat/Transfer)</label>
                        <div class="upload-zone" id="uploadZone">
                            <input type="file" id="fileBukti" name="bukti" accept="image/png,image/jpeg" multiple>
                            <div class="upload-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="16 16 12 12 8 16" />
                                    <line x1="12" y1="12" x2="12" y2="21" />
                                    <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3" />
                                </svg>
                            </div>
                            <h4>Klik untuk unggah atau seret file ke sini</h4>
                            <p>PNG, JPG up to 10MB</p>
                        </div>
                        <div class="preview-list" id="previewList"></div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-kirim-laporan">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13" />
                            <polygon points="22 2 15 22 11 13 2 9 22 2" />
                        </svg>
                        Kirim Laporan Sekarang
                    </button>
                    <p class="submit-note">Laporan Anda akan diproses dalam waktu maksimal 1×24 jam kerja.</p>
                </form>
            </div>

            <!-- SIDEBAR -->
            <div class="sidebar-cards">

                <!-- Warning -->
                <div class="warning-card">
                    <div class="warning-card-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="18"
                            height="18">
                            <path
                                d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                            <line x1="12" y1="9" x2="12" y2="13" />
                            <line x1="12" y1="17" x2="12.01" y2="17" />
                        </svg>
                        Peringatan Penting
                    </div>
                    <ul>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="4.93" y1="4.93" x2="19.07" y2="19.07" />
                            </svg>
                            Pemblokiran akun permanen tanpa kompromi.
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6" />
                                <path
                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                            </svg>
                            Pelaporan data identitas ke pihak berwajib dan kampus terkait.
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="1" y1="1" x2="23" y2="23" />
                                <path d="M9 9v3a3 3 0 0 0 5.12 2.12M15 9.34V4a3 3 0 0 0-5.94-.6" />
                                <path d="M17 16.95A7 7 0 0 1 5 12v-2m14 0v2a7 7 0 0 1-.11 1.23" />
                                <line x1="12" y1="19" x2="12" y2="23" />
                                <line x1="8" y1="23" x2="16" y2="23" />
                            </svg>
                            Pencekalan akses ke fitur marketplace di masa depan.
                        </li>
                    </ul>
                </div>

                <!-- Support -->
                <div class="support-card">
                    <h4>Butuh Bantuan Cepat?</h4>
                    <p>Jika ini adalah keadaan darurat finansial, Anda juga dapat menghubungi tim keamanan kami via Live
                        Chat.</p>
                    <a href="#" class="btn-support">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                        Hubungi Support
                    </a>
                </div>

                <!-- Verified badge -->
                <div class="verified-badge">
                    <div class="verified-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <polyline points="9 12 11 14 15 10" />
                        </svg>
                    </div>
                    <div class="verified-text">
                        <strong>Verified Safety</strong>
                        <span>Laporan Anda terenkripsi aman.</span>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <?= view('partials/footer') ?>


    <!-- Success Overlay -->
    <div class="success-overlay" id="successOverlay">
        <div class="success-popup">
            <div class="success-popup-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
            </div>
            <h3>Laporan Terkirim!</h3>
            <p>Laporan kamu sudah kami terima. Tim kami akan memproses dalam 1×24 jam kerja. Terima kasih telah menjaga
                komunitas SecondChance.</p>
            <a href="<?= base_url('dashboard') ?>" class="btn-back-orders">Kembali ke Marketplace</a>
        </div>
    </div>

    <script>
        // Upload preview
        const fileInput = document.getElementById('fileBukti');
        const previewList = document.getElementById('previewList');
        const uploadZone = document.getElementById('uploadZone');
        let selectedFiles = [];

        fileInput.addEventListener('change', function () {
            Array.from(this.files).forEach(addPreview);
        });

        uploadZone.addEventListener('dragover', e => {
            e.preventDefault();
            uploadZone.classList.add('dragover');
        });
        uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('dragover'));
        uploadZone.addEventListener('drop', e => {
            e.preventDefault();
            uploadZone.classList.remove('dragover');
            Array.from(e.dataTransfer.files).forEach(addPreview);
        });

        function addPreview(file) {
            if (!file.type.startsWith('image/')) return;
            selectedFiles.push(file);

            const reader = new FileReader();
            reader.onload = e => {
                const idx = selectedFiles.length - 1;
                const div = document.createElement('div');
                div.className = 'preview-thumb';
                div.innerHTML = `
            <img src="${e.target.result}" alt="bukti">
            <button class="remove-thumb" onclick="removeThumb(${idx}, this.parentElement)">×</button>
        `;
                previewList.appendChild(div);
            };
            reader.readAsDataURL(file);
        }

        function removeThumb(idx, el) {
            selectedFiles.splice(idx, 1);
            el.remove();
        }

        // Form submit
        document.getElementById('laporanForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const alasan = this.querySelector('[name="alasan"]').value;
            const kronologi = this.querySelector('[name="kronologi"]').value;

            if (!alasan || !kronologi) {
                alert('⚠️ Lengkapi semua field yang wajib diisi.');
                return;
            }

            const btn = this.querySelector('.btn-kirim-laporan');
            btn.disabled = true;
            btn.innerHTML = '<span>Mengirim...</span>';

            try {
                const fd = new FormData();
                fd.append('alasan', alasan);
                fd.append('kronologi', kronologi);
                if (selectedFiles.length > 0) {
                    fd.append('bukti', selectedFiles[0]); // kirim foto pertama
                }
                fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

                const res = await fetch('<?= base_url('help/laporan') ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: fd
                });
                const result = await res.json();

                if (result.success) {
                    document.getElementById('successOverlay').classList.add('show');
                } else {
                    alert('❌ Gagal mengirim laporan.');
                }
            } catch (err) {
                alert('❌ Terjadi kesalahan.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> Kirim Laporan Sekarang`;
            }
        });
    </script>

</body>

</html>