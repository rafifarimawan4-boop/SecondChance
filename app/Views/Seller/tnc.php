<?= $this->extend('layouts/seller_header') ?>

<?= $this->section('styles') ?>
<style>
    .tnc-page {
        max-width: 780px;
        margin: 0 auto;
    }

    .tnc-hero {
        text-align: center;
        padding: 40px 0 32px;
        margin-bottom: 8px;
    }

    .tnc-hero-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.12em;
        color: #f59e0b;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .tnc-hero-title {
        font-size: clamp(32px, 4vw, 48px);
        font-weight: 700;
        color: var(--text);
        letter-spacing: -1px;
        line-height: 1.1;
    }

    .tnc-hero-title span {
        color: var(--purple);
    }

    .tnc-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: white;
        color: var(--muted);
        border: 1.5px solid var(--border);
        border-radius: 50px;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
        margin-bottom: 32px;
    }

    .tnc-back:hover {
        border-color: var(--purple);
        color: var(--purple);
    }

    .tnc-back svg {
        width: 14px;
        height: 14px;
    }

    .tnc-body {
        font-size: 14px;
        color: #374151;
        line-height: 1.7;
    }

    .tnc-intro {
        margin-bottom: 28px;
    }

    .tnc-intro p {
        margin-bottom: 12px;
    }

    .tnc-section {
        margin-bottom: 32px;
    }

    .tnc-section-title {
        font-size: 22px;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 14px;
    }

    .tnc-section-title.purple {
        color: var(--purple);
    }

    /* Info box - purple border */
    .tnc-info-box {
        background: #fafafa;
        border-left: 4px solid var(--purple);
        border-radius: 0 12px 12px 0;
        padding: 18px 22px;
        font-size: 14px;
        line-height: 1.7;
    }

    .tnc-info-box ul {
        padding-left: 16px;
        margin: 8px 0 0;
    }

    .tnc-info-box li {
        margin-bottom: 4px;
    }

    /* Warning box - red border */
    .tnc-warning-box {
        background: #fff5f5;
        border-left: 4px solid #ef4444;
        border-radius: 0 12px 12px 0;
        padding: 18px 22px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .tnc-warn-icon {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        background: #fee2e2;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ef4444;
    }

    .tnc-warn-icon svg {
        width: 16px;
        height: 16px;
    }

    .tnc-warning-text {
        font-size: 14px;
        color: #7f1d1d;
        line-height: 1.7;
        font-weight: 500;
    }

    /* Numbered list */
    .tnc-numbered {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .tnc-numbered-item {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    .tnc-num {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        background: var(--purple);
        color: white;
        border-radius: 50%;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 1px;
    }

    .tnc-footer-note {
        font-size: 14px;
        font-weight: 700;
        color: var(--text);
        line-height: 1.6;
        padding-top: 24px;
        border-top: 1px solid var(--border);
        margin-top: 32px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="tnc-page">

    <!-- Hero -->
    <div class="tnc-hero">
        <div class="tnc-hero-label">LEGAL DOCUMENTATION</div>
        <h1 class="tnc-hero-title">
            Terms of Service<br>
            <span>Seller</span>
        </h1>
    </div>

    <!-- Back button -->
    <a href="<?= base_url('/seller/profile') ?>" class="tnc-back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M19 12H5M12 5l-7 7 7 7" />
        </svg>
        Kembali ke Profile
    </a>

    <div class="tnc-body">

        <!-- Intro -->
        <div class="tnc-intro">
            <p>Dengan menjual di SecondChance Campus, Anda setuju untuk memberikan informasi produk yang akurat,
                menggunakan foto asli, dan memastikan barang yang dijual adalah milik pribadi serta layak pakai. Penjual
                bertanggung jawab atas kualitas, keaslian, dan kesesuaian barang dengan deskripsi yang ditampilkan.</p>
            <p>Semua transaksi harus dilakukan melalui platform untuk menjaga keamanan bersama. Dilarang menjual barang
                terlarang, palsu, atau yang melanggar hukum dan kebijakan kampus. Pelanggaran dapat mengakibatkan
                penghapusan listing atau penangguhan akun.</p>
        </div>

        <!-- Biaya Layanan -->
        <div class="tnc-section">
            <h2 class="tnc-section-title">Biaya Layanan</h2>
            <div class="tnc-info-box">
                Untuk mendukung operasional platform, keamanan transaksi, dan pengembangan layanan,
                setiap penjualan dikenakan biaya layanan berdasarkan harga barang.
                <ul>
                    <li>Rp0 – Rp100.000 → Biaya layanan Rp500</li>
                    <li>Rp100.001 – Rp500.000 → Biaya layanan Rp1.000</li>
                    <li>Rp500.001 – Rp1.000.000 → Biaya layanan Rp3.000</li>
                    <li>Rp1.000.001 – Rp5.000.000 → Biaya layanan Rp5.000</li>
                    <li>Di atas Rp5.000.000 → Biaya layanan Rp10.000</li>
                </ul>
                Biaya ini dipotong otomatis dari hasil penjualan saat transaksi berhasil diselesaikan.
            </div>
        </div>

        <!-- Barang yang Dilarang -->
        <div class="tnc-section">
            <h2 class="tnc-section-title">Barang yang Dilarang Diperjualbelikan</h2>
            <div class="tnc-info-box">
                Untuk menjaga keamanan dan kenyamanan seluruh pengguna, SecondChance melarang
                penjualan maupun distribusi barang-barang berikut:
                <ul>
                    <li>Narkotika, obat terlarang, dan zat adiktif lainnya</li>
                    <li>Senjata api, senjata tajam, bahan peledak, atau alat berbahaya lainnya</li>
                    <li>Barang hasil curian atau ilegal</li>
                    <li>Produk pornografi dan konten dewasa</li>
                    <li>Produk palsu, replika ilegal, atau barang yang melanggar hak cipta/merek dagang</li>
                    <li>Segala jenis barang yang melanggar hukum dan peraturan yang berlaku di Indonesia</li>
                </ul>
                SecondChance berhak menghapus produk, membatasi akun, atau melakukan penangguhan
                permanen apabila ditemukan pelanggaran terhadap ketentuan ini.
            </div>
        </div>

        <!-- Kewajiban Penjual -->
        <div class="tnc-section">
            <h2 class="tnc-section-title">Kewajiban Penjual</h2>
            <div class="tnc-numbered">
                <div class="tnc-numbered-item">
                    <div class="tnc-num">1</div>
                    <div>Penjual wajib merespons tawaran dan pertanyaan pembeli dalam waktu maksimal 24 jam.
                        Keterlambatan berulang dapat memengaruhi reputasi dan visibilitas listing.</div>
                </div>
                <div class="tnc-numbered-item">
                    <div class="tnc-num">2</div>
                    <div>Penjual wajib hadir tepat waktu pada lokasi COD yang disepakati. Pembatalan mendadak tanpa
                        alasan yang valid dapat dikenakan penalti reputasi.</div>
                </div>
                <div class="tnc-numbered-item">
                    <div class="tnc-num">3</div>
                    <div>Foto produk harus asli dan menggambarkan kondisi barang secara akurat. Penggunaan foto palsu
                        atau hasil edit berlebihan akan mengakibatkan penghapusan listing.</div>
                </div>
                <div class="tnc-numbered-item">
                    <div class="tnc-num">4</div>
                    <div>Penjual dilarang menarik transaksi yang sudah disepakati kecuali ada alasan yang dapat
                        diverifikasi oleh tim SecondChance.</div>
                </div>
            </div>
        </div>

        <!-- Sanksi -->
        <div class="tnc-section">
            <h2 class="tnc-section-title">Sanksi Penipuan & Pelaporan</h2>
            <div class="tnc-warning-box">
                <div class="tnc-warn-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                        <line x1="12" y1="9" x2="12" y2="13" />
                        <line x1="12" y1="17" x2="12.01" y2="17" />
                    </svg>
                </div>
                <div class="tnc-warning-text">
                    Setiap bentuk penipuan, termasuk deskripsi palsu, transaksi fiktif, atau tindakan yang merugikan
                    pengguna lain, akan dikenakan sanksi tegas. Selain penangguhan atau pemblokiran akun permanen, kasus
                    pelanggaran juga dapat ditindaklanjuti melalui pelaporan kepada pihak kampus menggunakan data
                    identitas mahasiswa, termasuk NIM, untuk proses lebih lanjut sesuai kebijakan yang berlaku.
                </div>
            </div>
        </div>

        <div class="tnc-footer-note">
            Dengan melanjutkan penggunaan fitur penjualan, Anda menyetujui seluruh syarat, ketentuan,
            dan struktur biaya yang berlaku di SecondChance.
        </div>

    </div>
</div>

<?= $this->endSection() ?>