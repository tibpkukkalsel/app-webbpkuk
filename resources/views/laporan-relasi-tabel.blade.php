<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relasi Tabel Database & Kamus Data - BALATKOP-UK Prov. Kalsel</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- FontAwesome & Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Mermaid.js for ERD Diagrams -->
    <script src="https://cdn.jsdelivr.net/npm/mermaid/dist/mermaid.min.js"></script>

    <style>
        :root {
            --primary-navy: #0f172a;
            --primary-blue: #2563eb;
            --primary-dark-blue: #1e3a8a;
            --accent-cyan: #06b6d4;
            --accent-emerald: #10b981;
            --accent-amber: #f59e0b;
            --accent-purple: #8b5cf6;
            --bg-light: #f8fafc;
            --border-color: #e2e8f0;
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.65;
            padding-bottom: 90px;
        }

        /* HEADER BANNER */
        .report-header-banner {
            background: linear-gradient(135deg, #090d16 0%, #0f172a 40%, #1e3a8a 100%);
            color: #ffffff;
            padding: 50px 0 40px 0;
            box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.35);
            margin-bottom: 35px;
            position: relative;
            overflow: hidden;
        }

        .report-header-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.15) 0%, transparent 70%);
            pointer-events: none;
        }

        .report-header-banner h1 {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 2.15rem;
        }

        .badge-wita {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #38bdf8;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.85rem;
        }

        /* NAVIGATION PILLS / FILTER */
        .module-nav-wrapper {
            position: sticky;
            top: 15px;
            z-index: 1000;
            margin-bottom: 35px;
        }

        .module-nav-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            border-radius: 18px;
            padding: 12px 18px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .filter-btn {
            border-radius: 30px;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 7px 16px;
            border: 1px solid #e2e8f0;
            color: #475569;
            background: #ffffff;
            transition: all 0.25s ease;
            white-space: nowrap;
        }

        .filter-btn:hover {
            background: #f1f5f9;
            color: var(--primary-blue);
            border-color: #cbd5e1;
        }

        .filter-btn.active {
            background: var(--primary-blue);
            color: #ffffff;
            border-color: var(--primary-blue);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        /* MAIN REPORT CONTAINER */
        .report-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .card-module {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            margin-bottom: 40px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .module-header {
            padding: 24px 32px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .module-header-title {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .module-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #ffffff;
            flex-shrink: 0;
        }

        .module-body {
            padding: 32px;
        }

        .module-desc-box {
            background: #f8fafc;
            border-left: 4px solid var(--primary-blue);
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 28px;
            font-size: 0.95rem;
            color: #334155;
        }

        /* DIAGRAM SECTION */
        .erd-visual-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 30px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.01);
        }

        .mermaid {
            overflow-x: auto;
            text-align: center;
            padding: 10px;
        }

        /* WORD-COMPLIANT TABLES */
        .word-table-wrapper {
            margin-bottom: 35px;
            border-radius: 14px;
            border: 1px solid #cbd5e1;
            overflow: hidden;
            background: #ffffff;
        }

        .table-title-bar {
            background: #f1f5f9;
            padding: 14px 20px;
            border-bottom: 1px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .table-title-bar h5 {
            margin: 0;
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--primary-navy);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-custom {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
            font-size: 0.88rem;
        }

        .table-custom th {
            background-color: #f8fafc;
            color: #0f172a;
            font-weight: 700;
            padding: 12px 14px;
            border-bottom: 2px solid #cbd5e1;
            border-right: 1px solid #e2e8f0;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .table-custom td {
            padding: 11px 14px;
            border-bottom: 1px solid #e2e8f0;
            border-right: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .table-custom tr:last-child td {
            border-bottom: none;
        }

        .table-custom tr:nth-child(even) {
            background-color: #fcfdfe;
        }

        .table-custom tr:hover {
            background-color: #f1f5f9;
        }

        /* BADGES FOR KEYS */
        .badge-pk {
            background: #fee2e2;
            color: #991b1b;
            font-weight: 700;
            font-size: 0.72rem;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #fecaca;
        }

        .badge-fk {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 700;
            font-size: 0.72rem;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #bae6fd;
        }

        .badge-normal {
            background: #f1f5f9;
            color: #475569;
            font-weight: 600;
            font-size: 0.72rem;
            padding: 3px 8px;
            border-radius: 6px;
        }

        .code-col {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            color: #0f172a;
            font-size: 0.86rem;
        }

        .code-type {
            font-family: 'JetBrains Mono', monospace;
            color: #6366f1;
            font-size: 0.82rem;
            font-weight: 500;
        }

        /* BUTTONS FOR WORD ACTIONS */
        .btn-copy-word {
            background-color: #2b579a; /* Word Blue */
            color: #ffffff;
            font-weight: 600;
            font-size: 0.8rem;
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-copy-word:hover {
            background-color: #1e3f73;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(43, 87, 154, 0.3);
        }

        .btn-export-doc {
            background: linear-gradient(135deg, #185abd 0%, #2b579a 100%);
            color: #ffffff;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 50px;
            border: none;
            box-shadow: 0 4px 15px rgba(24, 90, 189, 0.3);
            transition: all 0.25s ease;
        }

        .btn-export-doc:hover {
            background: linear-gradient(135deg, #0e4494 0%, #1a3c74 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(24, 90, 189, 0.4);
            color: #ffffff;
        }

        /* FLOATING ACTIONS */
        .floating-actions {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-action-float {
            padding: 12px 22px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.25);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-action-float:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(15, 23, 42, 0.35);
        }

        /* TOAST NOTIFICATION */
        #toast-notification {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 10000;
            background: #0f172a;
            color: #ffffff;
            padding: 14px 22px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            display: none;
            align-items: center;
            gap: 12px;
            border-left: 5px solid #10b981;
            font-weight: 600;
            font-size: 0.9rem;
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        /* PRINT STYLING */
        @media print {
            .floating-actions, .module-nav-wrapper, .btn-copy-word, .btn-export-doc, .header-action-links {
                display: none !important;
            }
            .report-header-banner {
                background: #0f172a !important;
                color: #ffffff !important;
                padding: 20px 0 !important;
                margin-bottom: 20px !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .card-module {
                box-shadow: none !important;
                border: 1px solid #94a3b8 !important;
                margin-bottom: 30px !important;
                page-break-inside: avoid;
            }
            .word-table-wrapper {
                page-break-inside: avoid;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
                padding-bottom: 0 !important;
            }
        }
    </style>
</head>
<body>

    <!-- TOAST NOTIFICATION -->
    <div id="toast-notification">
        <i class="fa-solid fa-circle-check text-success fs-5"></i>
        <span id="toast-message">Tabel berhasil disalin ke Clipboard!</span>
    </div>

    <!-- HEADER BANNER -->
    <header class="report-header-banner">
        <div class="container text-center">
            <div class="d-inline-flex align-items-center gap-2 mb-3">
                <span class="badge-wita"><i class="fa-solid fa-clock me-1"></i> Standar Zona Waktu: WITA (UTC+8)</span>
                <span class="badge bg-primary text-white rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.85rem;">
                    <i class="fa-solid fa-database me-1"></i> Database Schema & Relations
                </span>
            </div>
            <h1 class="mb-2">Relasi Tabel Database & Kamus Data Sistem</h1>
            <p class="lead opacity-85 mb-3 fs-6">Balai Pelatihan Koperasi dan Usaha Kecil (BALATKOP-UK) Provinsi Kalimantan Selatan</p>
            
            <div class="header-action-links d-flex justify-content-center gap-2 flex-wrap mt-3">
                <a href="{{ url('/laporan-pengembangan') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-file-lines me-1"></i> Buka Laporan Pengembangan
                </a>
                <button onclick="downloadAllWordDoc()" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                    <i class="fa-solid fa-file-word me-1"></i> Download File Word (.doc) Lengkap
                </button>
                <button onclick="copyAllModulesToWord()" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold text-dark">
                    <i class="fa-solid fa-copy me-1"></i> Salin Semua Data untuk Word
                </button>
            </div>
        </div>
    </header>

    <!-- CONTENT WRAPPER -->
    <main class="container report-container">

        <!-- STICKY FILTER NAVIGATION -->
        <div class="module-nav-wrapper">
            <div class="module-nav-container">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2 overflow-auto py-1" style="max-width: 100%;">
                        <span class="text-muted fw-bold small me-1"><i class="fa-solid fa-filter me-1"></i>Filter Modul:</span>
                        <button class="filter-btn active" onclick="filterModule('all', this)">Semua Modul</button>
                        <button class="filter-btn" onclick="filterModule('modul-master-erd', this)"><i class="fa-solid fa-network-wired me-1"></i>Master ERD Global</button>
                        <button class="filter-btn" onclick="filterModule('modul-user', this)">1. User & Login</button>
                        <button class="filter-btn" onclick="filterModule('modul-post', this)">2. Post & Berita</button>
                        <button class="filter-btn" onclick="filterModule('modul-video', this)">3. Video & Media</button>
                        <button class="filter-btn" onclick="filterModule('modul-kontak', this)">4. Kontak & Masuk</button>
                        <button class="filter-btn" onclick="filterModule('modul-fasilitas', this)">5. Fasilitas & Sewa</button>
                        <button class="filter-btn" onclick="filterModule('modul-produk', this)">6. Produk UMKM & Wilayah</button>
                        <button class="filter-btn" onclick="filterModule('modul-pegawai', this)">7. Kepegawaian</button>
                        <button class="filter-btn" onclick="filterModule('modul-info', this)">8. Info & Web</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- PETUNJUK PENGGUNAAN WORD & FITUR GAMBAR -->
        <div class="alert alert-info border-0 rounded-4 shadow-sm mb-4 p-4 d-flex align-items-start gap-3">
            <div class="fs-2 text-primary"><i class="fa-solid fa-circle-info"></i></div>
            <div>
                <h5 class="fw-bold mb-1">Panduan Penggunaan untuk Laporan Microsoft Word</h5>
                <p class="mb-2 text-muted" style="font-size: 0.92rem;">
                    Halaman ini dirancang khusus untuk mempermudah penyusunan Bab Perancangan Basis Data pada laporan Word Anda:
                </p>
                <ul class="mb-0 text-muted ps-3" style="font-size: 0.9rem;">
                    <li><strong>Simpan Diagram sebagai Gambar:</strong> Klik tombol <span class="badge bg-primary"><i class="fa-solid fa-image me-1"></i>Simpan Gambar (PNG)</span> pada setiap diagram relasi untuk mengunduh gambar resolusi tinggi berlatar belakang putih bersih, atau klik <span class="badge bg-success"><i class="fa-solid fa-copy me-1"></i>Salin Gambar (Ctrl+V)</span> lalu langsung paste di Word.</li>
                    <li><strong>Salin Tabel Rapi:</strong> Klik tombol <span class="badge" style="background:#2b579a;"><i class="fa-solid fa-copy me-1"></i>Salin Tabel untuk Word</span> lalu tekan <strong>Ctrl + V</strong> di Word. Garis tabel dan warna header otomatis rapi.</li>
                </ul>
            </div>
        </div>

        <div id="modules-wrapper">

            <!-- ==================================================== -->
            <!-- MASTER ERD GLOBAL (SELURUH TABEL BASIS DATA) -->
            <!-- ==================================================== -->
            <section class="card-module module-section" id="modul-master-erd">
                <div class="module-header" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: #ffffff;">
                    <div class="module-header-title">
                        <div class="module-icon-box" style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(8px);">
                            <i class="fa-solid fa-network-wired text-white"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-white" style="font-size: 1.35rem;">Peta Relasi Basis Data Global (Master ERD All Modules)</h3>
                            <small class="text-white-50">Diagram Arsitektur Relasi Terintegrasi Seluruh Modul Basis Data BALATKOP-UK Prov. Kalsel</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <button class="btn btn-sm btn-light rounded-pill px-3 fw-bold shadow-sm text-primary" onclick="saveDiagramAsImage('mermaid-global', 'Master_ERD_Global_Database_Balatkop-UK', 'png')">
                            <i class="fa-solid fa-download me-1"></i> Simpan Gambar Master (PNG)
                        </button>
                        <button class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm text-white" onclick="copyDiagramImageToClipboard('mermaid-global')">
                            <i class="fa-solid fa-copy me-1"></i> Salin Gambar (Ctrl+V ke Word)
                        </button>
                        <button class="btn btn-sm btn-outline-light rounded-pill px-2" onclick="saveDiagramAsImage('mermaid-global', 'Master_ERD_Global_Database_Balatkop-UK', 'svg')" title="Format Vektor SVG">
                            <i class="fa-solid fa-file-code me-1"></i> SVG
                        </button>
                        <a href="{{ asset('images/relasi-tabel/00_erd_master_global.png') }}" target="_blank" download="Master_ERD_Global_Balatkop-UK.png" class="btn btn-sm btn-outline-light rounded-pill px-2" title="Unduh File Gambar HD Siap Pakai">
                            <i class="fa-solid fa-file-image me-1"></i> File HD
                        </a>
                    </div>
                </div>
                <div class="module-body">
                    <div class="module-desc-box">
                        <strong>Arsitektur Relasi Global:</strong> Diagram relasi entitas berikut menyajikan peta keterhubungan menyeluruh antara seluruh tabel dalam sistem informasi BALATKOP-UK, yang mengintegrasikan pilar utama Portal Informasi Publik (sambutan pimpinan, profil instansi, agenda berstandar WITA, publikasi berita, galeri multimedia, infografis, katalog produk UMKM, dan interaksi helpdesk) dengan layanan tambahan Pemesanan Fasilitas Balai (katalog sarana fisik, tarif retribusi, reservasi online, validasi jadwal anti-bentrok, dan bukti reservasi ber-QR Code).
                    </div>

                    <div class="erd-visual-card p-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                            <span class="fw-bold text-primary"><i class="fa-solid fa-circle-nodes me-2"></i>Master Diagram Relasi Seluruh Entitas Sistem</span>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="saveDiagramAsImage('mermaid-global', 'Master_ERD_Global_Database_Balatkop-UK', 'png')">
                                    <i class="fa-solid fa-image me-1"></i> Simpan PNG
                                </button>
                                <button class="btn btn-sm btn-outline-success rounded-pill px-3" onclick="copyDiagramImageToClipboard('mermaid-global')">
                                    <i class="fa-solid fa-copy me-1"></i> Salin (Ctrl+V)
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="copyMermaid('mermaid-global')">
                                    <i class="fa-regular fa-clipboard me-1"></i> Kode
                                </button>
                            </div>
                        </div>
                        <div class="mermaid" id="mermaid-global">
erDiagram
    PEGAWAI ||--o| USERS : "id_pegawai"
    USERS ||--o{ USER_LOGINS : "user_id"
    ROLES ||--o{ MODEL_HAS_ROLES : "role_id"
    USERS ||--o{ MODEL_HAS_ROLES : "model_id"
    KATEGORI ||--o{ POST : "id_kategori"
    USERS ||--o{ POST : "id_user"
    POST ||--o{ POST_GALERI : "id_post"
    POST ||--o{ POST_HASHTAG : "id_post"
    HASHTAG ||--o{ POST_HASHTAG : "id_hashtag"
    KATEGORI ||--o{ VIDEO : "id_kategori"
    USERS ||--o{ VIDEO : "id_user"
    KONTAK ||--o{ KONTAK_BALASAN : "kontak_id"
    USERS ||--o{ KONTAK_BALASAN : "user_id"
    FASILITAS ||--o{ FASILITAS_FOTO : "id_fasilitas"
    FASILITAS ||--o{ FASILITAS_TARIF : "id_fasilitas"
    FASILITAS ||--o{ FASILITAS_PEMESANAN_DETAIL : "id_fasilitas"
    FASILITAS_PEMESAN ||--|{ FASILITAS_PEMESANAN_DETAIL : "id_pemesanan"
    FASILITAS_PEMESAN ||--o{ FASILITAS_RIWAYAT : "id_pemesanan"
    FASILITAS ||--o{ FASILITAS_RIWAYAT : "id_fasilitas"
    USERS ||--o{ FASILITAS_RIWAYAT : "user_id"
    WILAYAH ||--o{ PRODUK_UMKM : "id_wilayah"
    JABATAN ||--o{ PEGAWAI : "id_jabatan"
    SEKSI ||--o{ PEGAWAI : "id_seksi"
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- 1. MODUL PENGGUNA, LOGIN & HAK AKSES -->
            <!-- ========================================== -->
            <section class="card-module module-section" id="modul-user">
                <div class="module-header" style="background: linear-gradient(to right, #eff6ff, #ffffff);">
                    <div class="module-header-title">
                        <div class="module-icon-box" style="background: #2563eb;">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem;">1. Modul Pengguna, Autentikasi & Riwayat Login</h3>
                            <small class="text-muted">Tabel: <code>users</code>, <code>user_logins</code>, <code>roles</code>, <code>permissions</code>, <code>model_has_roles</code></small>
                        </div>
                    </div>
                    <button class="btn btn-copy-word" onclick="copySectionContent('modul-user', 'Modul 1: Pengguna dan Autentikasi')">
                        <i class="fa-solid fa-file-word"></i> Salin Seluruh Modul Ini ke Word
                    </button>
                </div>
                <div class="module-body">
                    <div class="module-desc-box">
                        <strong>Deskripsi Proses Bisnis:</strong> Modul ini menangani manajemen kredensial admin dan pengelola Balatkop-UK, pembagian hak akses menggunakan RBAC (Role-Based Access Control via Spatie Permission), perekaman jejak audit login komprehensif (mencatat IP, peramban, platform, status, dan timestamp login dalam zona waktu WITA), serta asosiasi akun login ke identitas ASN/Pegawai Balatkop-UK.
                    </div>

                    <!-- Diagram ERD -->
                    <div class="erd-visual-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold text-primary mb-0"><i class="fa-solid fa-diagram-project me-2"></i>Diagram Relasi Entitas (ERD) - Modul Pengguna & Hak Akses</h6>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" onclick="saveDiagramAsImage('mermaid-user', 'ERD_Modul_Pengguna_Balatkop-UK', 'png')">
                                    <i class="fa-solid fa-image me-1"></i> Simpan Gambar (PNG)
                                </button>
                                <button class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm text-white" onclick="copyDiagramImageToClipboard('mermaid-user')">
                                    <i class="fa-solid fa-copy me-1"></i> Salin Gambar (Ctrl+V)
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="saveDiagramAsImage('mermaid-user', 'ERD_Modul_Pengguna_Balatkop-UK', 'svg')" title="Format Vektor SVG">
                                    <i class="fa-solid fa-file-code me-1"></i> SVG
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="copyMermaid('mermaid-user')" title="Salin Kode Mermaid">
                                    <i class="fa-regular fa-clipboard me-1"></i> Kode
                                </button>
                                <a href="{{ asset('images/relasi-tabel/01_erd_modul_pengguna.png') }}" target="_blank" download="ERD_Modul_Pengguna_Balatkop-UK.png" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Unduh File Gambar HD Siap Pakai">
                                    <i class="fa-solid fa-file-image me-1"></i> File HD
                                </a>
                            </div>
                        </div>
                        <div class="mermaid" id="mermaid-user">
erDiagram
    PEGAWAI ||--o| USERS : "id_pegawai: menghubungkan akun dengan profil ASN"
    USERS ||--o{ USER_LOGINS : "user_id: mencatat audit jejak aktivitas login"
    ROLES ||--o{ MODEL_HAS_ROLES : "role_id: memetakan peran pengguna"
    USERS ||--o{ MODEL_HAS_ROLES : "model_id: pengguna yang memiliki peran"
    PERMISSIONS ||--o{ ROLE_HAS_PERMISSIONS : "permission_id: hak akses izin"
    ROLES ||--o{ ROLE_HAS_PERMISSIONS : "role_id: asosiasi izin ke peran"
                        </div>
                    </div>

                    <!-- Matriks Relasi -->
                    <div class="word-table-wrapper" id="relasi-user">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-link text-primary"></i> Tabel 1.1: Matriks Relasi Antar Tabel - Modul Pengguna</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-rel-user', 'Tabel 1.1: Matriks Relasi Modul Pengguna')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-rel-user">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Tabel Asal</th>
                                        <th style="width: 18%;">Foreign Key (FK)</th>
                                        <th style="width: 14%;">Tipe Relasi</th>
                                        <th style="width: 20%;">Tabel Tujuan & Primary Key</th>
                                        <th style="width: 23%;">Deskripsi Keterkaitan & Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><strong>users</strong></td>
                                        <td><code>id_pegawai</code></td>
                                        <td>1 : 1 / 1 : N (Opsional)</td>
                                        <td><strong>pegawai</strong> (<code>id_pegawai</code>)</td>
                                        <td>Menghubungkan akun admin login dengan data kepegawaian Balatkop-UK. On Delete: Set Null.</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><strong>user_logins</strong></td>
                                        <td><code>user_id</code></td>
                                        <td>N : 1</td>
                                        <td><strong>users</strong> (<code>id</code>)</td>
                                        <td>Pencatatan log audit setiap kali pengguna mencoba login ke sistem (berhasil maupun gagal).</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><strong>model_has_roles</strong></td>
                                        <td><code>role_id</code></td>
                                        <td>N : 1</td>
                                        <td><strong>roles</strong> (<code>id</code>)</td>
                                        <td>Menetapkan peran/role (Superadmin, Admin Website, dll.) kepada user yang bersangkutan.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><strong>model_has_roles</strong></td>
                                        <td><code>model_id</code></td>
                                        <td>N : 1</td>
                                        <td><strong>users</strong> (<code>id</code>)</td>
                                        <td>Pemetaan polymorphic Spatie RBAC ke model User (model_type = 'App\Models\User').</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: users -->
                    <div class="word-table-wrapper" id="dict-users">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table text-primary"></i> Tabel 1.2: Kamus Data Tabel <code>users</code></h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-users', 'Tabel 1.2: Kamus Data users')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-users">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Kolom (Field)</th>
                                        <th style="width: 18%;">Tipe Data & Ukuran</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key / Indeks</th>
                                        <th style="width: 35%;">Deskripsi & Contoh Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="code-col">id</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY KEY</span></td>
                                        <td>Identifikator unik data akun pengguna (Auto Increment).</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="code-col">id_pegawai</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-fk">FOREIGN KEY</span></td>
                                        <td>Referensi ke <code>pegawai.id_pegawai</code> jika akun merupakan ASN/Pegawai Balatkop-UK.</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="code-col">name</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Nama lengkap pemilik akun (contoh: 'Administrator Utama').</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><span class="code-col">email</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">UNIQUE</span></td>
                                        <td>Alamat email unik pengguna untuk keperluan login dan notifikasi.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><span class="code-col">foto</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Path/lokasi file foto avatar pengguna di storage.</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><span class="code-col">password</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Kredensial kata sandi yang telah di-hash dengan algoritma Bcrypt.</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><span class="code-col">last_login</span></td>
                                        <td><span class="code-type">timestamp</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Waktu login terakhir pengguna (Tersimpan dalam standar zona waktu WITA).</td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><span class="code-col">last_ip</span></td>
                                        <td><span class="code-type">varchar(45)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Alamat IP terakhir yang digunakan pengguna saat melakukan sesi login.</td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><span class="code-col">created_at, updated_at</span></td>
                                        <td><span class="code-type">timestamp</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Waktu pembuatan data dan pembaharuan terakhir akun pengguna.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: user_logins -->
                    <div class="word-table-wrapper" id="dict-user-logins">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table text-primary"></i> Tabel 1.3: Kamus Data Tabel <code>user_logins</code> (Audit Trail)</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-logins', 'Tabel 1.3: Kamus Data user_logins')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-logins">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Kolom (Field)</th>
                                        <th style="width: 18%;">Tipe Data & Ukuran</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key / Indeks</th>
                                        <th style="width: 35%;">Deskripsi & Contoh Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="code-col">id</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY KEY</span></td>
                                        <td>ID log riwayat login audit (Auto Increment).</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="code-col">user_id</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-fk">FOREIGN KEY</span></td>
                                        <td>Referensi ke <code>users.id</code> (berisi null jika percobaan login email tak terdaftar).</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="code-col">email</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Email yang diinputkan saat upaya autentikasi.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><span class="code-col">ip_address</span></td>
                                        <td><span class="code-type">varchar(45)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Alamat IP publik/lokal perangkat yang melakukan akses.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><span class="code-col">browser</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Peramban yang digunakan (contoh: 'Chrome', 'Firefox', 'Edge').</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><span class="code-col">platform</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Sistem operasi klien (contoh: 'Windows 11', 'Android', 'macOS').</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><span class="code-col">city, region, country</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Perkiraan geolokasi dari IP Address (contoh: 'Banjarbaru', 'South Kalimantan').</td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><span class="code-col">status</span></td>
                                        <td><span class="code-type">varchar(20)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Status hasil login: 'success' atau 'failed'.</td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><span class="code-col">login_at</span></td>
                                        <td><span class="code-type">timestamp</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Waktu tepat terjadinya login (WITA / UTC+8).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- 2. MODUL BERITA & PUBLIKASI KONTEN (POST) -->
            <!-- ========================================== -->
            <section class="card-module module-section" id="modul-post">
                <div class="module-header" style="background: linear-gradient(to right, #ecfdf5, #ffffff);">
                    <div class="module-header-title">
                        <div class="module-icon-box" style="background: #10b981;">
                            <i class="fa-solid fa-newspaper"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem;">2. Modul Publikasi Berita & Manajemen Konten</h3>
                            <small class="text-muted">Tabel: <code>post</code>, <code>kategori</code>, <code>hashtag</code>, <code>post_hashtag</code>, <code>post_galeri</code></small>
                        </div>
                    </div>
                    <button class="btn btn-copy-word" onclick="copySectionContent('modul-post', 'Modul 2: Publikasi Berita dan Konten')">
                        <i class="fa-solid fa-file-word"></i> Salin Seluruh Modul Ini ke Word
                    </button>
                </div>
                <div class="module-body">
                    <div class="module-desc-box">
                        <strong>Deskripsi Proses Bisnis:</strong> Modul ini melayani alur penerbitan siaran berita, artikel kewirausahaan, dan pengumuman resmi Balatkop-UK. Setiap artikel berita diklasifikasikan ke dalam kategori spesifik, memiliki dukungan tagging dinamis melalui relasi Many-to-Many (`post_hashtag`), multi-foto dokumentasi galeri (`post_galeri`), penghitungan jumlah pembaca (`view_count`), serta jejak identitas penulis artikel (`id_user`).
                    </div>

                    <!-- Diagram ERD -->
                    <div class="erd-visual-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold text-success mb-0"><i class="fa-solid fa-diagram-project me-2"></i>Diagram Relasi Entitas (ERD) - Modul Berita & Konten</h6>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" onclick="saveDiagramAsImage('mermaid-post', 'ERD_Modul_Berita_Balatkop-UK', 'png')">
                                    <i class="fa-solid fa-image me-1"></i> Simpan Gambar (PNG)
                                </button>
                                <button class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm text-white" onclick="copyDiagramImageToClipboard('mermaid-post')">
                                    <i class="fa-solid fa-copy me-1"></i> Salin Gambar (Ctrl+V)
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="saveDiagramAsImage('mermaid-post', 'ERD_Modul_Berita_Balatkop-UK', 'svg')" title="Format Vektor SVG">
                                    <i class="fa-solid fa-file-code me-1"></i> SVG
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="copyMermaid('mermaid-post')" title="Salin Kode Mermaid">
                                    <i class="fa-regular fa-clipboard me-1"></i> Kode
                                </button>
                                <a href="{{ asset('images/relasi-tabel/02_erd_modul_berita.png') }}" target="_blank" download="ERD_Modul_Berita_Balatkop-UK.png" class="btn btn-sm btn-outline-success rounded-pill px-2" title="Unduh File Gambar HD Siap Pakai">
                                    <i class="fa-solid fa-file-image me-1"></i> File HD
                                </a>
                            </div>
                        </div>
                        <div class="mermaid" id="mermaid-post">
erDiagram
    USERS ||--o{ POST : "id_user: akun yang menulis / merilis artikel"
    KATEGORI ||--o{ POST : "id_kategori: pengelompokan topik berita"
    POST ||--o{ POST_GALERI : "id_post: lampiran dokumentasi foto kegiatan (1:N)"
    POST ||--o{ POST_HASHTAG : "id_post: asosiasi relasi kata kunci tagar (M:N)"
    HASHTAG ||--o{ POST_HASHTAG : "id_hashtag: master kata kunci pencarian"
                        </div>
                    </div>

                    <!-- Matriks Relasi -->
                    <div class="word-table-wrapper" id="relasi-post">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-link text-success"></i> Tabel 2.1: Matriks Relasi Antar Tabel - Modul Berita & Publikasi</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-rel-post', 'Tabel 2.1: Matriks Relasi Modul Berita')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-rel-post">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Tabel Asal</th>
                                        <th style="width: 18%;">Foreign Key (FK)</th>
                                        <th style="width: 14%;">Tipe Relasi</th>
                                        <th style="width: 20%;">Tabel Tujuan & Primary Key</th>
                                        <th style="width: 23%;">Deskripsi Keterkaitan & Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><strong>post</strong></td>
                                        <td><code>id_kategori</code></td>
                                        <td>N : 1</td>
                                        <td><strong>kategori</strong> (<code>id_kategori</code>)</td>
                                        <td>Setiap artikel berita wajib memiliki satu induk kategori (contoh: Pelatihan, Berita Daerah).</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><strong>post</strong></td>
                                        <td><code>id_user</code></td>
                                        <td>N : 1</td>
                                        <td><strong>users</strong> (<code>id</code>)</td>
                                        <td>Menghubungkan artikel berita dengan akun staf/editor yang membuat tulisan.</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><strong>post_galeri</strong></td>
                                        <td><code>id_post</code></td>
                                        <td>N : 1</td>
                                        <td><strong>post</strong> (<code>id_post</code>)</td>
                                        <td>Menyimpan multi-foto galeri dokumentasi pendukung untuk satu artikel berita tertentu.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><strong>post_hashtag</strong></td>
                                        <td><code>id_post</code></td>
                                        <td>N : 1</td>
                                        <td><strong>post</strong> (<code>id_post</code>)</td>
                                        <td>Tabel junction yang menghubungkan berita dengan kata kunci (Many-to-Many). On Delete: Cascade.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><strong>post_hashtag</strong></td>
                                        <td><code>id_hashtag</code></td>
                                        <td>N : 1</td>
                                        <td><strong>hashtag</strong> (<code>id_hashtag</code>)</td>
                                        <td>Tabel junction yang menghubungkan tagar dengan berita terkait. On Delete: Cascade.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: post -->
                    <div class="word-table-wrapper" id="dict-post">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table text-success"></i> Tabel 2.2: Kamus Data Tabel <code>post</code></h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-post', 'Tabel 2.2: Kamus Data post')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-post">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Kolom (Field)</th>
                                        <th style="width: 18%;">Tipe Data & Ukuran</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key / Indeks</th>
                                        <th style="width: 35%;">Deskripsi & Contoh Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="code-col">id_post</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY KEY</span></td>
                                        <td>ID unik artikel berita (Auto Increment).</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="code-col">judul</span></td>
                                        <td><span class="code-type">varchar(250)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Judul artikel berita resmi (contoh: 'Pelatihan Kewirausahaan Mandiri Angkatan I').</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="code-col">slug</span></td>
                                        <td><span class="code-type">text</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>URL ramah SEO untuk akses publik portal berita.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><span class="code-col">isi</span></td>
                                        <td><span class="code-type">longtext</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Konten lengkap naskah berita dalam format HTML rich-text.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><span class="code-col">ringkasan</span></td>
                                        <td><span class="code-type">text</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Ikhtisar singkat artikel untuk meta description dan cuplikan kartu beranda.</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><span class="code-col">thumbnail</span></td>
                                        <td><span class="code-type">text</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Path berkas gambar utama sampul berita.</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><span class="code-col">id_kategori</span></td>
                                        <td><span class="code-type">bigint(20)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-fk">FOREIGN KEY</span></td>
                                        <td>Kategori berita yang merujuk pada <code>kategori.id_kategori</code>.</td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><span class="code-col">id_user</span></td>
                                        <td><span class="code-type">bigint(20)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-fk">FOREIGN KEY</span></td>
                                        <td>ID akun pengguna pembuat berita yang merujuk ke <code>users.id</code>.</td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><span class="code-col">view_count</span></td>
                                        <td><span class="code-type">int(11)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Akumulasi jumlah pembaca/pengunjung yang melihat artikel tersebut (Default: 0).</td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td><span class="code-col">status</span></td>
                                        <td><span class="code-type">tinyint(4)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Status publikasi (1 = Terbit/Published, 0 = Draf).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: kategori & hashtag -->
                    <div class="word-table-wrapper" id="dict-kategori-tag">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table text-success"></i> Tabel 2.3: Kamus Data Tabel <code>kategori</code> & <code>post_hashtag</code></h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-kat', 'Tabel 2.3: Kamus Data kategori & hashtag')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-kat">
                                <thead>
                                    <tr>
                                        <th style="width: 18%;">Tabel</th>
                                        <th style="width: 20%;">Nama Kolom</th>
                                        <th style="width: 18%;">Tipe Data</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key</th>
                                        <th style="width: 22%;">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>kategori</strong></td>
                                        <td><span class="code-col">id_kategori</span></td>
                                        <td>int(11)</td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY</span></td>
                                        <td>Primary key kategori berita.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>kategori</strong></td>
                                        <td><span class="code-col">kategori</span></td>
                                        <td>varchar(150)</td>
                                        <td>No</td>
                                        <td>-</td>
                                        <td>Nama kategori berita / video.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>kategori</strong></td>
                                        <td><span class="code-col">slug</span></td>
                                        <td>varchar(255)</td>
                                        <td>Yes</td>
                                        <td>-</td>
                                        <td>Slug URL kategori untuk filter.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>post_hashtag</strong></td>
                                        <td><span class="code-col">id_post_hashtag</span></td>
                                        <td>bigint(20) unsigned</td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY</span></td>
                                        <td>Primary key tabel junction relasi M:N.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>post_hashtag</strong></td>
                                        <td><span class="code-col">id_post</span></td>
                                        <td>bigint(20) unsigned</td>
                                        <td>No</td>
                                        <td><span class="badge-fk">FK -> post</span></td>
                                        <td>Menghubungkan ke artikel berita.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>post_hashtag</strong></td>
                                        <td><span class="code-col">id_hashtag</span></td>
                                        <td>bigint(20) unsigned</td>
                                        <td>No</td>
                                        <td><span class="badge-fk">FK -> hashtag</span></td>
                                        <td>Menghubungkan ke kata kunci tagar.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- 3. MODUL PUBLIKASI VIDEO & MULTIMEDIA -->
            <!-- ========================================== -->
            <section class="card-module module-section" id="modul-video">
                <div class="module-header" style="background: linear-gradient(to right, #fef2f2, #ffffff);">
                    <div class="module-header-title">
                        <div class="module-icon-box" style="background: #ef4444;">
                            <i class="fa-solid fa-video"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem;">3. Modul Galeri Video & Multimedia</h3>
                            <small class="text-muted">Tabel: <code>video</code>, <code>kategori</code>, <code>users</code></small>
                        </div>
                    </div>
                    <button class="btn btn-copy-word" onclick="copySectionContent('modul-video', 'Modul 3: Galeri Video dan Multimedia')">
                        <i class="fa-solid fa-file-word"></i> Salin Seluruh Modul Ini ke Word
                    </button>
                </div>
                <div class="module-body">
                    <div class="module-desc-box">
                        <strong>Deskripsi Proses Bisnis:</strong> Modul galeri multimedia mengelola publikasi konten video resmi Balatkop-UK yang bersumber dari kanal YouTube maupun Instagram Reels. Mendukung penarikan thumbnail otomatis, embedding responsif player di portal publik, kategorisasi konten, penghitung penayangan video, serta relasi ke staf kurator/pengunggah video.
                    </div>

                    <!-- Diagram ERD -->
                    <div class="erd-visual-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold text-danger mb-0"><i class="fa-solid fa-diagram-project me-2"></i>Diagram Relasi Entitas (ERD) - Modul Galeri Video</h6>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" onclick="saveDiagramAsImage('mermaid-video', 'ERD_Modul_Video_Balatkop-UK', 'png')">
                                    <i class="fa-solid fa-image me-1"></i> Simpan Gambar (PNG)
                                </button>
                                <button class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm text-white" onclick="copyDiagramImageToClipboard('mermaid-video')">
                                    <i class="fa-solid fa-copy me-1"></i> Salin Gambar (Ctrl+V)
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="saveDiagramAsImage('mermaid-video', 'ERD_Modul_Video_Balatkop-UK', 'svg')" title="Format Vektor SVG">
                                    <i class="fa-solid fa-file-code me-1"></i> SVG
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="copyMermaid('mermaid-video')" title="Salin Kode Mermaid">
                                    <i class="fa-regular fa-clipboard me-1"></i> Kode
                                </button>
                                <a href="{{ asset('images/relasi-tabel/03_erd_modul_galeri_video.png') }}" target="_blank" download="ERD_Modul_Video_Balatkop-UK.png" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Unduh File Gambar HD Siap Pakai">
                                    <i class="fa-solid fa-file-image me-1"></i> File HD
                                </a>
                            </div>
                        </div>
                        <div class="mermaid" id="mermaid-video">
erDiagram
    KATEGORI ||--o{ VIDEO : "id_kategori: mengelompokkan video berdasarkan tema"
    USERS ||--o{ VIDEO : "id_user: akun admin yang mengunggah / mengelola data video"
                        </div>
                    </div>

                    <!-- Matriks Relasi -->
                    <div class="word-table-wrapper" id="relasi-video">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-link text-danger"></i> Tabel 3.1: Matriks Relasi Antar Tabel - Modul Video</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-rel-video', 'Tabel 3.1: Matriks Relasi Modul Video')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-rel-video">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Tabel Asal</th>
                                        <th style="width: 18%;">Foreign Key (FK)</th>
                                        <th style="width: 14%;">Tipe Relasi</th>
                                        <th style="width: 20%;">Tabel Tujuan & Primary Key</th>
                                        <th style="width: 23%;">Deskripsi Keterkaitan & Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><strong>video</strong></td>
                                        <td><code>id_kategori</code></td>
                                        <td>N : 1</td>
                                        <td><strong>kategori</strong> (<code>id_kategori</code>)</td>
                                        <td>Mengelompokkan video ke dalam kategori arsip liputan/edukasi Balatkop-UK.</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><strong>video</strong></td>
                                        <td><code>id_user</code></td>
                                        <td>N : 1</td>
                                        <td><strong>users</strong> (<code>id</code>)</td>
                                        <td>Menautkan konten video dengan akun admin yang menerbitkan metadata.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: video -->
                    <div class="word-table-wrapper" id="dict-video">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table text-danger"></i> Tabel 3.2: Kamus Data Tabel <code>video</code></h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-video', 'Tabel 3.2: Kamus Data video')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-video">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Kolom (Field)</th>
                                        <th style="width: 18%;">Tipe Data & Ukuran</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key / Indeks</th>
                                        <th style="width: 35%;">Deskripsi & Contoh Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="code-col">id_video</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY KEY</span></td>
                                        <td>ID unik data video (Auto Increment).</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="code-col">judul</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Judul tayangan video (contoh: 'Dokumentasi Pelatihan Digital Marketing UMKM').</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="code-col">slug</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Slug URL unik untuk halaman detail pemutaran video.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><span class="code-col">sumber</span></td>
                                        <td><span class="code-type">varchar(20)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Platform penyedia video: 'youtube' atau 'instagram'.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><span class="code-col">youtube_id</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>ID video YouTube (contoh: 'dQw4w9WgXcQ') atau Shortcode Instagram Post.</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><span class="code-col">ringkasan</span></td>
                                        <td><span class="code-type">text</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Ulasan singkat atau deskripsi mengenai isi video yang ditayangkan.</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><span class="code-col">id_kategori</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-fk">FOREIGN KEY</span></td>
                                        <td>Referensi ke <code>kategori.id_kategori</code>.</td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><span class="code-col">id_user</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-fk">FOREIGN KEY</span></td>
                                        <td>Referensi ke <code>users.id</code> pemilik unggahan.</td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><span class="code-col">view_count</span></td>
                                        <td><span class="code-type">int(11)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Jumlah akumulasi penayangan video di portal website.</td>
                                    </tr>
                                    <tr>
                                        <td>10</td>
                                        <td><span class="code-col">status</span></td>
                                        <td><span class="code-type">tinyint(4)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Status tampil (1 = Aktif/Publikasi, 0 = Nonaktif).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- 4. MODUL KONTAK & PENGADUAN PUBLIK -->
            <!-- ========================================== -->
            <section class="card-module module-section" id="modul-kontak">
                <div class="module-header" style="background: linear-gradient(to right, #fffbeb, #ffffff);">
                    <div class="module-header-title">
                        <div class="module-icon-box" style="background: #f59e0b;">
                            <i class="fa-solid fa-envelope-open-text"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem;">4. Modul Layanan Kontak & Pengaduan Publik</h3>
                            <small class="text-muted">Tabel: <code>kontak</code>, <code>kontak_balasan</code>, <code>users</code></small>
                        </div>
                    </div>
                    <button class="btn btn-copy-word" onclick="copySectionContent('modul-kontak', 'Modul 4: Layanan Kontak dan Pengaduan')">
                        <i class="fa-solid fa-file-word"></i> Salin Seluruh Modul Ini ke Word
                    </button>
                </div>
                <div class="module-body">
                    <div class="module-desc-box">
                        <strong>Deskripsi Proses Bisnis:</strong> Modul ini berfungsi sebagai saluran resmi penerimaan aspirasi, permohonan informasi layanan, pelatihan, dan konsultasi dari masyarakat/pelaku UMKM kepada Balatkop-UK. Setiap pesan publik yang masuk dipantau melalui status permohonan (`unread`, `read`, `replied`). Petugas admin dapat mengirimkan balasan langsung melalui email tersinkronisasi, dan riwayat tanggapan tersimpan dalam tabel `kontak_balasan` lengkap dengan rekaman waktu kirim (WITA).
                    </div>

                    <!-- Diagram ERD -->
                    <div class="erd-visual-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold text-warning mb-0"><i class="fa-solid fa-diagram-project me-2"></i>Diagram Relasi Entitas (ERD) - Modul Layanan Kontak</h6>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" onclick="saveDiagramAsImage('mermaid-kontak', 'ERD_Modul_Kontak_Balatkop-UK', 'png')">
                                    <i class="fa-solid fa-image me-1"></i> Simpan Gambar (PNG)
                                </button>
                                <button class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm text-white" onclick="copyDiagramImageToClipboard('mermaid-kontak')">
                                    <i class="fa-solid fa-copy me-1"></i> Salin Gambar (Ctrl+V)
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="saveDiagramAsImage('mermaid-kontak', 'ERD_Modul_Kontak_Balatkop-UK', 'svg')" title="Format Vektor SVG">
                                    <i class="fa-solid fa-file-code me-1"></i> SVG
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="copyMermaid('mermaid-kontak')" title="Salin Kode Mermaid">
                                    <i class="fa-regular fa-clipboard me-1"></i> Kode
                                </button>
                                <a href="{{ asset('images/relasi-tabel/04_erd_modul_kontak.png') }}" target="_blank" download="ERD_Modul_Kontak_Balatkop-UK.png" class="btn btn-sm btn-outline-warning rounded-pill px-2" title="Unduh File Gambar HD Siap Pakai">
                                    <i class="fa-solid fa-file-image me-1"></i> File HD
                                </a>
                            </div>
                        </div>
                        <div class="mermaid" id="mermaid-kontak">
erDiagram
    KONTAK ||--o{ KONTAK_BALASAN : "kontak_id: setiap pesan masuk dapat memiliki riwayat balasan resmi"
    USERS ||--o{ KONTAK_BALASAN : "user_id: akun admin yang menyusun dan mengirimkan balasan"
                        </div>
                    </div>

                    <!-- Matriks Relasi -->
                    <div class="word-table-wrapper" id="relasi-kontak">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-link text-warning"></i> Tabel 4.1: Matriks Relasi Antar Tabel - Modul Kontak & Pengaduan</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-rel-kontak', 'Tabel 4.1: Matriks Relasi Modul Kontak')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-rel-kontak">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Tabel Asal</th>
                                        <th style="width: 18%;">Foreign Key (FK)</th>
                                        <th style="width: 14%;">Tipe Relasi</th>
                                        <th style="width: 20%;">Tabel Tujuan & Primary Key</th>
                                        <th style="width: 23%;">Deskripsi Keterkaitan & Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><strong>kontak_balasan</strong></td>
                                        <td><code>kontak_id</code></td>
                                        <td>N : 1</td>
                                        <td><strong>kontak</strong> (<code>id</code>)</td>
                                        <td>Menghubungkan catatan surat balasan dengan pesan permohonan kontak asli. On Delete: Cascade.</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><strong>kontak_balasan</strong></td>
                                        <td><code>user_id</code></td>
                                        <td>N : 1</td>
                                        <td><strong>users</strong> (<code>id</code>)</td>
                                        <td>Menandai identitas staf/admin Balatkop-UK yang merespons pertanyaan warga.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: kontak -->
                    <div class="word-table-wrapper" id="dict-kontak">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table text-warning"></i> Tabel 4.2: Kamus Data Tabel <code>kontak</code></h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-kontak', 'Tabel 4.2: Kamus Data kontak')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-kontak">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Kolom (Field)</th>
                                        <th style="width: 18%;">Tipe Data & Ukuran</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key / Indeks</th>
                                        <th style="width: 35%;">Deskripsi & Contoh Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="code-col">id</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY KEY</span></td>
                                        <td>ID unik tiket pesan kontak (Auto Increment).</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="code-col">nama</span></td>
                                        <td><span class="code-type">varchar(150)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Nama lengkap pengirim pesan atau perwakilan badan usaha koperasi/UMKM.</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="code-col">email</span></td>
                                        <td><span class="code-type">varchar(150)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Alamat email pengirim untuk pengiriman balasan notifikasi.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><span class="code-col">telepon</span></td>
                                        <td><span class="code-type">varchar(30)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Nomor kontak WhatsApp / HP pengirim yang dapat dihubungi.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><span class="code-col">subjek</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Topik atau perihal pesan permohonan/pengaduan.</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><span class="code-col">pesan</span></td>
                                        <td><span class="code-type">text</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Isi lengkap pertanyaan atau pesan dari warga masyarakat.</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><span class="code-col">status</span></td>
                                        <td><span class="code-type">enum('unread','read','replied')</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Status alur tiket: Belum Dibaca, Telah Dibaca, atau Sudah Dibalas.</td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><span class="code-col">ip_address</span></td>
                                        <td><span class="code-type">varchar(45)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>IP Address publik pengirim saat mengisi form website.</td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><span class="code-col">created_at</span></td>
                                        <td><span class="code-type">timestamp</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Waktu pesan masuk dikirimkan (Standar Waktu WITA).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: kontak_balasan -->
                    <div class="word-table-wrapper" id="dict-kontak-balasan">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table text-warning"></i> Tabel 4.3: Kamus Data Tabel <code>kontak_balasan</code></h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-balasan', 'Tabel 4.3: Kamus Data kontak_balasan')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-balasan">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Kolom (Field)</th>
                                        <th style="width: 18%;">Tipe Data & Ukuran</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key / Indeks</th>
                                        <th style="width: 35%;">Deskripsi & Contoh Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="code-col">id</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY KEY</span></td>
                                        <td>ID unik rekaman balasan (Auto Increment).</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="code-col">kontak_id</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-fk">FOREIGN KEY</span></td>
                                        <td>Referensi ke <code>kontak.id</code> yang ditanggapi.</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="code-col">user_id</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-fk">FOREIGN KEY</span></td>
                                        <td>Referensi ke <code>users.id</code> staf penjawab pesan.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><span class="code-col">subjek_balasan</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Subjek email balasan resmi yang dikirimkan kepada pemohon.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><span class="code-col">pesan_balasan</span></td>
                                        <td><span class="code-type">text</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Konten isi surat tanggapan / jawaban resmi instansi.</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><span class="code-col">sent_at</span></td>
                                        <td><span class="code-type">timestamp</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Waktu email terkirim sukses melalui mail server (WITA).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- 5. MODUL PEMANFAATAN FASILITAS & SEWA -->
            <!-- ========================================== -->
            <section class="card-module module-section" id="modul-fasilitas">
                <div class="module-header" style="background: linear-gradient(to right, #f3e8ff, #ffffff);">
                    <div class="module-header-title">
                        <div class="module-icon-box" style="background: #8b5cf6;">
                            <i class="fa-solid fa-building-user"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem;">5. Modul Pemanfaatan Fasilitas & Sewa Sarana</h3>
                            <small class="text-muted">Tabel: <code>fasilitas</code>, <code>fasilitas_foto</code>, <code>fasilitas_tarif</code>, <code>fasilitas_pemesan</code>, <code>fasilitas_pemesanan_detail</code>, <code>fasilitas_riwayat</code></small>
                        </div>
                    </div>
                    <button class="btn btn-copy-word" onclick="copySectionContent('modul-fasilitas', 'Modul 5: Pemanfaatan Fasilitas dan Sewa')">
                        <i class="fa-solid fa-file-word"></i> Salin Seluruh Modul Ini ke Word
                    </button>
                </div>
                <div class="module-body">
                    <div class="module-desc-box">
                        <strong>Deskripsi Proses Bisnis:</strong> Modul ini mengatur siklus layanan publik pemanfaatan fasilitas Balatkop-UK (seperti Asrama Penginapan, Aula Pertemuan, Ruang Kelas, dan Lab Komputer). Menyediakan katalog sarana dengan multi-foto, struktur tarif dinamis sesuai regulasi daerah, formulir permohonan sewa mandiri oleh masyarakat (menghasilkan Nomor Booking unik berformat `BK-YYYYMMDD-XXXX`), kalkulasi biaya sewa multi-item, verifikasi berkas KTP pemohon, serta audit log lengkap seluruh proses persetujuan dan pembayaran sewa.
                    </div>

                    <!-- Diagram ERD -->
                    <div class="erd-visual-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold text-purple mb-0" style="color: #8b5cf6;"><i class="fa-solid fa-diagram-project me-2"></i>Diagram Relasi Entitas (ERD) - Modul Fasilitas & Sewa</h6>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" onclick="saveDiagramAsImage('mermaid-fasilitas', 'ERD_Modul_Fasilitas_Balatkop-UK', 'png')">
                                    <i class="fa-solid fa-image me-1"></i> Simpan Gambar (PNG)
                                </button>
                                <button class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm text-white" onclick="copyDiagramImageToClipboard('mermaid-fasilitas')">
                                    <i class="fa-solid fa-copy me-1"></i> Salin Gambar (Ctrl+V)
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="saveDiagramAsImage('mermaid-fasilitas', 'ERD_Modul_Fasilitas_Balatkop-UK', 'svg')" title="Format Vektor SVG">
                                    <i class="fa-solid fa-file-code me-1"></i> SVG
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="copyMermaid('mermaid-fasilitas')" title="Salin Kode Mermaid">
                                    <i class="fa-regular fa-clipboard me-1"></i> Kode
                                </button>
                                <a href="{{ asset('images/relasi-tabel/05_erd_modul_fasilitas.png') }}" target="_blank" download="ERD_Modul_Fasilitas_Balatkop-UK.png" class="btn btn-sm btn-outline-primary rounded-pill px-2" style="color: #8b5cf6; border-color: #8b5cf6;" title="Unduh File Gambar HD Siap Pakai">
                                    <i class="fa-solid fa-file-image me-1"></i> File HD
                                </a>
                            </div>
                        </div>
                        <div class="mermaid" id="mermaid-fasilitas">
erDiagram
    FASILITAS ||--o{ FASILITAS_FOTO : "id_fasilitas: dokumentasi foto sudut ruangan (1:N)"
    FASILITAS ||--o{ FASILITAS_TARIF : "id_fasilitas: skema tarif retribusi per hari / orang (1:N)"
    FASILITAS ||--o{ FASILITAS_PEMESANAN_DETAIL : "id_fasilitas: item gedung / ruang yang dipesan"
    FASILITAS_PEMESAN ||--|{ FASILITAS_PEMESANAN_DETAIL : "id_pemesanan: rincian transaksi sewa fasilitas (1:N)"
    FASILITAS_PEMESAN ||--o{ FASILITAS_RIWAYAT : "id_pemesanan: riwayat jejak audit status sewa"
    FASILITAS ||--o{ FASILITAS_RIWAYAT : "id_fasilitas: keterkaitan riwayat unit fasilitas"
    USERS ||--o{ FASILITAS_RIWAYAT : "user_id: petugas verifikator yang menyetujui / menolak"
                        </div>
                    </div>

                    <!-- Matriks Relasi -->
                    <div class="word-table-wrapper" id="relasi-fasilitas">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-link" style="color: #8b5cf6;"></i> Tabel 5.1: Matriks Relasi Antar Tabel - Modul Fasilitas & Sewa</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-rel-fasilitas', 'Tabel 5.1: Matriks Relasi Modul Fasilitas')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-rel-fasilitas">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Tabel Asal</th>
                                        <th style="width: 18%;">Foreign Key (FK)</th>
                                        <th style="width: 14%;">Tipe Relasi</th>
                                        <th style="width: 20%;">Tabel Tujuan & Primary Key</th>
                                        <th style="width: 23%;">Deskripsi Keterkaitan & Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><strong>fasilitas_foto</strong></td>
                                        <td><code>id_fasilitas</code></td>
                                        <td>N : 1</td>
                                        <td><strong>fasilitas</strong> (<code>id_fasilitas</code>)</td>
                                        <td>Menampung multi-foto galeri tiap ruang/gedung fasilitas. On Delete: Cascade.</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><strong>fasilitas_tarif</strong></td>
                                        <td><code>id_fasilitas</code></td>
                                        <td>N : 1</td>
                                        <td><strong>fasilitas</strong> (<code>id_fasilitas</code>)</td>
                                        <td>Menyimpan histori & skema tarif retribusi fasilitas (per hari/malam/orang).</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><strong>fasilitas_pemesanan_detail</strong></td>
                                        <td><code>id_pemesanan</code></td>
                                        <td>N : 1</td>
                                        <td><strong>fasilitas_pemesan</strong> (<code>id_pemesanan</code>)</td>
                                        <td>Menghubungkan invoice transaksi booking dengan rincian unit fasilitas yang dipesan.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><strong>fasilitas_pemesanan_detail</strong></td>
                                        <td><code>id_fasilitas</code></td>
                                        <td>N : 1</td>
                                        <td><strong>fasilitas</strong> (<code>id_fasilitas</code>)</td>
                                        <td>Mengidentifikasi unit gedung/ruangan yang tercantum dalam item pesanan.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><strong>fasilitas_riwayat</strong></td>
                                        <td><code>id_pemesanan</code></td>
                                        <td>N : 1 (Opsional)</td>
                                        <td><strong>fasilitas_pemesan</strong> (<code>id_pemesanan</code>)</td>
                                        <td>Audit log seluruh tindakan operator (verifikasi, persetujuan, penolakan, pelunasan).</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><strong>fasilitas_riwayat</strong></td>
                                        <td><code>user_id</code></td>
                                        <td>N : 1 (Opsional)</td>
                                        <td><strong>users</strong> (<code>id</code>)</td>
                                        <td>Identitas admin/operator yang memproses permohonan sewa masyarakat.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: fasilitas -->
                    <div class="word-table-wrapper" id="dict-fasilitas">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table" style="color: #8b5cf6;"></i> Tabel 5.2: Kamus Data Tabel <code>fasilitas</code></h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-fasilitas', 'Tabel 5.2: Kamus Data fasilitas')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-fasilitas">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Kolom (Field)</th>
                                        <th style="width: 18%;">Tipe Data & Ukuran</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key / Indeks</th>
                                        <th style="width: 35%;">Deskripsi & Contoh Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="code-col">id_fasilitas</span></td>
                                        <td><span class="code-type">bigint(20)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY KEY</span></td>
                                        <td>ID unik unit fasilitas (Auto Increment).</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="code-col">nama</span></td>
                                        <td><span class="code-type">varchar(80)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Nama fasilitas (contoh: 'Aula Utama Pangeran Antasari', 'Asrama Melati').</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="code-col">slug</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Slug permalink untuk laman profil informasi spesifikasi fasilitas.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><span class="code-col">kode</span></td>
                                        <td><span class="code-type">varchar(50)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Kode inventaris aset barang/gedung pemerintah.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><span class="code-col">kapasitas</span></td>
                                        <td><span class="code-type">int(11)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Daya tampung maksimal peserta (contoh: 150 Orang).</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><span class="code-col">jumlah</span></td>
                                        <td><span class="code-type">int(11)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Total unit ruangan/kamar yang tersedia untuk disewakan.</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><span class="code-col">lokasi</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Posisi blok/lantai pada kompleks kantor Balatkop-UK Kalsel.</td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><span class="code-col">thumbnail</span></td>
                                        <td><span class="code-type">text</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Foto utama representasi gedung/ruangan.</td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><span class="code-col">status</span></td>
                                        <td><span class="code-type">tinyint(4)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Ketersediaan fasilitas (1 = Siap Digunakan, 0 = Pemeliharaan/Tutup).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: fasilitas_pemesan -->
                    <div class="word-table-wrapper" id="dict-fasilitas-pemesan">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table" style="color: #8b5cf6;"></i> Tabel 5.3: Kamus Data Tabel <code>fasilitas_pemesan</code> (Booking Header)</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-booking', 'Tabel 5.3: Kamus Data fasilitas_pemesan')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-booking">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Kolom (Field)</th>
                                        <th style="width: 18%;">Tipe Data & Ukuran</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key / Indeks</th>
                                        <th style="width: 35%;">Deskripsi & Contoh Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="code-col">id_pemesanan</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY KEY</span></td>
                                        <td>ID unik transaksi permohonan pemesanan sewa.</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="code-col">nomor_booking</span></td>
                                        <td><span class="code-type">varchar(30)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">UNIQUE</span></td>
                                        <td>Kode unik reservasi publik (contoh: 'BK-20261019-0001') untuk lacak status sewa.</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="code-col">nama_pemohon</span></td>
                                        <td><span class="code-type">varchar(150)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Nama lengkap pemohon atau penanggung jawab peminjam.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><span class="code-col">nik</span></td>
                                        <td><span class="code-type">varchar(20)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Nomor Induk Kependudukan (16 digit) sesuai KTP pemohon.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><span class="code-col">instansi</span></td>
                                        <td><span class="code-type">varchar(200)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Nama organisasi, lembaga koperasi, dinas, atau badan usaha penyewa.</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><span class="code-col">tanggal_mulai, selesai</span></td>
                                        <td><span class="code-type">date</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Rentang tanggal jadwal pemakaian fasilitas.</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><span class="code-col">jam_mulai, selesai</span></td>
                                        <td><span class="code-type">time</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Waktu pemakaian dalam format zona waktu WITA (UTC+8).</td>
                                    </tr>
                                    <tr>
                                        <td>8</td>
                                        <td><span class="code-col">foto_ktp</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Berkas pindai/foto identitas KTP pemohon untuk verifikasi legalitas.</td>
                                    </tr>
                                    <tr>
                                        <td>9</td>
                                        <td><span class="code-col">status</span></td>
                                        <td><span class="code-type">varchar(30)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Status alur: 'pending', 'menunggu_pembayaran', 'disetujui', 'selesai', 'ditolak'.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- 6. MODUL PRODUK UMKM & MASTER WILAYAH -->
            <!-- ========================================== -->
            <section class="card-module module-section" id="modul-produk">
                <div class="module-header" style="background: linear-gradient(to right, #ecfeff, #ffffff);">
                    <div class="module-header-title">
                        <div class="module-icon-box" style="background: #8b5cf6;">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem;">6. Modul Produk UMKM & Master Wilayah</h3>
                            <small class="text-muted">Tabel: <code>wilayah</code>, <code>produk_umkm</code></small>
                        </div>
                    </div>
                    <button class="btn btn-copy-word" onclick="copySectionContent('modul-produk', 'Modul 6: Produk UMKM dan Master Wilayah')">
                        <i class="fa-solid fa-file-word"></i> Salin Seluruh Modul Ini ke Word
                    </button>
                </div>
                <div class="module-body">
                    <div class="module-desc-box">
                        <strong>Deskripsi Proses Bisnis:</strong> Modul ini mengelola data katalog produk UMKM binaan Balatkop-UK yang terhubung dengan wilayah administratif kabupaten/kota asal di Kalimantan Selatan sebagai etalase promosi dan layanan kemasan.
                    </div>

                    <!-- Diagram ERD -->
                    <div class="erd-visual-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold text-info mb-0"><i class="fa-solid fa-diagram-project me-2"></i>Diagram Relasi Entitas (ERD) - Modul Produk UMKM</h6>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" onclick="saveDiagramAsImage('mermaid-produk', 'ERD_Modul_Produk_UMKM_Balatkop-UK', 'png')">
                                    <i class="fa-solid fa-image me-1"></i> Simpan Gambar (PNG)
                                </button>
                                <button class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm text-white" onclick="copyDiagramImageToClipboard('mermaid-produk')">
                                    <i class="fa-solid fa-copy me-1"></i> Salin Gambar (Ctrl+V)
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="saveDiagramAsImage('mermaid-produk', 'ERD_Modul_Produk_UMKM_Balatkop-UK', 'svg')" title="Format Vektor SVG">
                                    <i class="fa-solid fa-file-code me-1"></i> SVG
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="copyMermaid('mermaid-produk')" title="Salin Kode Mermaid">
                                    <i class="fa-regular fa-clipboard me-1"></i> Kode
                                </button>
                                <a href="{{ asset('images/relasi-tabel/06_erd_modul_produk_umkm.png') }}" target="_blank" download="ERD_Modul_Produk_UMKM_Balatkop-UK.png" class="btn btn-sm btn-outline-info rounded-pill px-2" title="Unduh File Gambar HD Siap Pakai">
                                    <i class="fa-solid fa-file-image me-1"></i> File HD
                                </a>
                            </div>
                        </div>
                        <div class="mermaid" id="mermaid-produk">
erDiagram
    WILAYAH ||--o{ PRODUK_UMKM : "id_wilayah: asal daerah kabupaten/kota produk binaan"
                        </div>
                    </div>

                    <!-- Matriks Relasi -->
                    <div class="word-table-wrapper" id="relasi-produk">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-link text-info"></i> Tabel 6.1: Matriks Relasi Antar Tabel - Modul Produk UMKM</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-rel-produk', 'Tabel 6.1: Matriks Relasi Modul Produk UMKM')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-rel-produk">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Tabel Asal</th>
                                        <th style="width: 18%;">Foreign Key (FK)</th>
                                        <th style="width: 14%;">Tipe Relasi</th>
                                        <th style="width: 20%;">Tabel Tujuan & Primary Key</th>
                                        <th style="width: 23%;">Deskripsi Keterkaitan & Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><strong>produk_umkm</strong></td>
                                        <td><code>id_wilayah</code></td>
                                        <td>N : 1</td>
                                        <td><strong>wilayah</strong> (<code>id_wilayah</code>)</td>
                                        <td>Menghubungkan data produk lokal unggulan dengan wilayah administratif asal.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: wilayah -->
                    <div class="word-table-wrapper" id="dict-wilayah-master">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table text-info"></i> Tabel 6.2: Kamus Data Tabel <code>wilayah</code></h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-wilayah-m', 'Tabel 6.2: Kamus Data Master Wilayah')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-wilayah-m">
                                <thead>
                                    <tr>
                                        <th style="width: 18%;">Tabel</th>
                                        <th style="width: 20%;">Nama Kolom</th>
                                        <th style="width: 18%;">Tipe Data</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key</th>
                                        <th style="width: 22%;">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>wilayah</strong></td>
                                        <td><span class="code-col">id_wilayah</span></td>
                                        <td>bigint(20) unsigned</td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY</span></td>
                                        <td>ID unik 13 kabupaten/kota Kalsel.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>wilayah</strong></td>
                                        <td><span class="code-col">kode_bps</span></td>
                                        <td>varchar(20)</td>
                                        <td>Yes</td>
                                        <td>-</td>
                                        <td>Kode wilayah standar BPS (contoh: '6371').</td>
                                    </tr>
                                    <tr>
                                        <td><strong>wilayah</strong></td>
                                        <td><span class="code-col">nama</span></td>
                                        <td>varchar(100)</td>
                                        <td>No</td>
                                        <td>-</td>
                                        <td>Nama daerah (contoh: 'Kota Banjarbaru').</td>
                                    </tr>
                                    <tr>
                                        <td><strong>wilayah</strong></td>
                                        <td><span class="code-col">jenis</span></td>
                                        <td>enum('kabupaten','kota')</td>
                                        <td>No</td>
                                        <td>-</td>
                                        <td>Status administrasi daerah.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- 7. MODUL KEPEGAWAIAN & STRUKTUR ORGANISASI -->
            <!-- ========================================== -->
            <section class="card-module module-section" id="modul-pegawai">
                <div class="module-header" style="background: linear-gradient(to right, #f1f5f9, #ffffff);">
                    <div class="module-header-title">
                        <div class="module-icon-box" style="background: #475569;">
                            <i class="fa-solid fa-users-gear"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem;">7. Modul Kepegawaian & Struktur Lembaga</h3>
                            <small class="text-muted">Tabel: <code>pegawai</code>, <code>jabatan</code>, <code>seksi</code>, <code>storganisasi</code>, <code>users</code></small>
                        </div>
                    </div>
                    <button class="btn btn-copy-word" onclick="copySectionContent('modul-pegawai', 'Modul 7: Kepegawaian dan Struktur Lembaga')">
                        <i class="fa-solid fa-file-word"></i> Salin Seluruh Modul Ini ke Word
                    </button>
                </div>
                <div class="module-body">
                    <div class="module-desc-box">
                        <strong>Deskripsi Proses Bisnis:</strong> Modul kepegawaian mengorganisasi data profil aparatur sipil negara (ASN) dan staf di lingkungan Balatkop-UK Provinsi Kalimantan Selatan. Setiap pegawai ditempatkan pada jabatan spesifik (struktural maupun fungsional widyaiswara/instruktur) dan seksi organisasi (misal: Seksi Pelatihan, Subbagian Tata Usaha), ditampilkan dalam bagan struktur organisasi publik, serta dapat ditautkan ke akun pengguna sistem.
                    </div>

                    <!-- Diagram ERD -->
                    <div class="erd-visual-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold text-secondary mb-0"><i class="fa-solid fa-diagram-project me-2"></i>Diagram Relasi Entitas (ERD) - Modul Kepegawaian</h6>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" onclick="saveDiagramAsImage('mermaid-pegawai', 'ERD_Modul_Kepegawaian_Balatkop-UK', 'png')">
                                    <i class="fa-solid fa-image me-1"></i> Simpan Gambar (PNG)
                                </button>
                                <button class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm text-white" onclick="copyDiagramImageToClipboard('mermaid-pegawai')">
                                    <i class="fa-solid fa-copy me-1"></i> Salin Gambar (Ctrl+V)
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="saveDiagramAsImage('mermaid-pegawai', 'ERD_Modul_Kepegawaian_Balatkop-UK', 'svg')" title="Format Vektor SVG">
                                    <i class="fa-solid fa-file-code me-1"></i> SVG
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="copyMermaid('mermaid-pegawai')" title="Salin Kode Mermaid">
                                    <i class="fa-regular fa-clipboard me-1"></i> Kode
                                </button>
                                <a href="{{ asset('images/relasi-tabel/07_erd_modul_kepegawaian.png') }}" target="_blank" download="ERD_Modul_Kepegawaian_Balatkop-UK.png" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Unduh File Gambar HD Siap Pakai">
                                    <i class="fa-solid fa-file-image me-1"></i> File HD
                                </a>
                            </div>
                        </div>
                        <div class="mermaid" id="mermaid-pegawai">
erDiagram
    JABATAN ||--o{ PEGAWAI : "id_jabatan: klasifikasi jabatan pegawai"
    SEKSI ||--o{ PEGAWAI : "id_seksi: penempatan divisi / subbagian"
    PEGAWAI ||--o| USERS : "id_pegawai: relasi pegawai ke akun login aplikasi"
    STORGANISASI ||--o{ PEGAWAI : "bagan hierarki struktur lembaga"
                        </div>
                    </div>

                    <!-- Matriks Relasi -->
                    <div class="word-table-wrapper" id="relasi-pegawai">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-link text-secondary"></i> Tabel 7.1: Matriks Relasi Antar Tabel - Modul Kepegawaian</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-rel-pegawai', 'Tabel 7.1: Matriks Relasi Modul Kepegawaian')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-rel-pegawai">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Tabel Asal</th>
                                        <th style="width: 18%;">Foreign Key (FK)</th>
                                        <th style="width: 14%;">Tipe Relasi</th>
                                        <th style="width: 20%;">Tabel Tujuan & Primary Key</th>
                                        <th style="width: 23%;">Deskripsi Keterkaitan & Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><strong>pegawai</strong></td>
                                        <td><code>id_jabatan</code></td>
                                        <td>N : 1</td>
                                        <td><strong>jabatan</strong> (<code>id_jabatan</code>)</td>
                                        <td>Menghubungkan pegawai dengan nama jabatan resmi. On Delete: Set Null.</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><strong>pegawai</strong></td>
                                        <td><code>id_seksi</code></td>
                                        <td>N : 1</td>
                                        <td><strong>seksi</strong> (<code>id_seksi</code>)</td>
                                        <td>Menempatkan pegawai pada unit seksi/bidang kerja. On Delete: Set Null.</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><strong>users</strong></td>
                                        <td><code>id_pegawai</code></td>
                                        <td>1 : 1</td>
                                        <td><strong>pegawai</strong> (<code>id_pegawai</code>)</td>
                                        <td>Memberikan identitas pegawai resmi kepada akun operator website.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: pegawai -->
                    <div class="word-table-wrapper" id="dict-pegawai">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table text-secondary"></i> Tabel 7.2: Kamus Data Tabel <code>pegawai</code></h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-pegawai', 'Tabel 7.2: Kamus Data pegawai')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-pegawai">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Kolom (Field)</th>
                                        <th style="width: 18%;">Tipe Data & Ukuran</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key / Indeks</th>
                                        <th style="width: 35%;">Deskripsi & Contoh Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="code-col">id_pegawai</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY KEY</span></td>
                                        <td>ID unik data pegawai (Auto Increment).</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="code-col">nama</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Nama lengkap pegawai beserta gelar akademik resmi.</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="code-col">nip</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Nomor Induk Pegawai (NIP 18 digit) bagi ASN.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><span class="code-col">id_jabatan</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-fk">FOREIGN KEY</span></td>
                                        <td>Referensi ke <code>jabatan.id_jabatan</code>.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><span class="code-col">id_seksi</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-fk">FOREIGN KEY</span></td>
                                        <td>Referensi ke <code>seksi.id_seksi</code>.</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><span class="code-col">foto</span></td>
                                        <td><span class="code-type">varchar(255)</span></td>
                                        <td>Yes</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Path berkas pasfoto formal pegawai Balatkop-UK.</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><span class="code-col">status</span></td>
                                        <td><span class="code-type">tinyint(4)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Status kedinasan (1 = Aktif, 0 = Nonaktif/Pensiun).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ========================================== -->
            <!-- 8. MODUL INFORMASI PUBLIK & KONFIGURASI -->
            <!-- ========================================== -->
            <section class="card-module module-section" id="modul-info">
                <div class="module-header" style="background: linear-gradient(to right, #fdf4ff, #ffffff);">
                    <div class="module-header-title">
                        <div class="module-icon-box" style="background: #c026d3;">
                            <i class="fa-solid fa-sliders"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem;">8. Modul Informasi Publik & Pengaturan Lembaga</h3>
                            <small class="text-muted">Tabel: <code>sambutan</code>, <code>agenda</code>, <code>hero_banner</code>, <code>infografis</code>, <code>link_terkait</code>, <code>identitas</code>, <code>footer</code></small>
                        </div>
                    </div>
                    <button class="btn btn-copy-word" onclick="copySectionContent('modul-info', 'Modul 8: Informasi Publik dan Konfigurasi')">
                        <i class="fa-solid fa-file-word"></i> Salin Seluruh Modul Ini ke Word
                    </button>
                </div>
                <div class="module-body">
                    <div class="module-desc-box">
                        <strong>Deskripsi Proses Bisnis:</strong> Modul ini menangani komponen informasi dinamis beranda, sambutan pimpinan, dan identitas institusi Balatkop-UK. Mencakup sambutan resmi Kepala Dinas & Kepala Balatkop-UK, jadwal agenda kegiatan balai dan sosialisasi (menggunakan waktu standar WITA), spanduk carousel beranda (`hero_banner`), infografis berkas visual, direktori portal tautan eksternal Pemprov Kalsel, serta teks statis profil lembaga (seperti Visi Misi, Tugas Pokok & Fungsi, Kontak, dan Footer).
                    </div>

                    <!-- Diagram ERD -->
                    <div class="erd-visual-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-diagram-project me-2"></i>Diagram Relasi Entitas (ERD) - Modul Informasi Publik & Web</h6>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" onclick="saveDiagramAsImage('mermaid-info', 'ERD_Modul_Info_Publik_Balatkop-UK', 'png')">
                                    <i class="fa-solid fa-image me-1"></i> Simpan Gambar (PNG)
                                </button>
                                <button class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm text-white" onclick="copyDiagramImageToClipboard('mermaid-info')">
                                    <i class="fa-solid fa-copy me-1"></i> Salin Gambar (Ctrl+V)
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="saveDiagramAsImage('mermaid-info', 'ERD_Modul_Info_Publik_Balatkop-UK', 'svg')" title="Format Vektor SVG">
                                    <i class="fa-solid fa-file-code me-1"></i> SVG
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-2" onclick="copyMermaid('mermaid-info')" title="Salin Kode Mermaid">
                                    <i class="fa-regular fa-clipboard me-1"></i> Kode
                                </button>
                                <a href="{{ asset('images/relasi-tabel/08_erd_modul_informasi_publik.png') }}" target="_blank" download="ERD_Modul_Info_Publik_Balatkop-UK.png" class="btn btn-sm btn-outline-dark rounded-pill px-2" title="Unduh File Gambar HD Siap Pakai">
                                    <i class="fa-solid fa-file-image me-1"></i> File HD
                                </a>
                            </div>
                        </div>
                        <div class="mermaid" id="mermaid-info">
erDiagram
    SAMBUTAN ||--|| BERANDA : "sambutan pimpinan dinas dan balai"
    AGENDA ||--|| BERANDA : "tampil di kalender kegiatan WITA"
    HERO_BANNER ||--|| BERANDA : "slider visual utama portal"
    INFOGRAFIS ||--|| BERANDA : "publikasi berkas edukasi grafis"
    LINK_TERKAIT ||--|| FOOTER : "direktori link mitra pemprov"
    IDENTITAS ||--|| FOOTER : "kontak dan legalitas instansi Balatkop-UK"
                        </div>
                    </div>

                    <!-- Kamus Data: agenda -->
                    <div class="word-table-wrapper" id="dict-agenda">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-calendar-days text-primary"></i> Tabel 8.1: Kamus Data Tabel <code>agenda</code> (Jadwal Pelatihan)</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-agenda', 'Tabel 8.1: Kamus Data agenda')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-agenda">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 20%;">Nama Kolom (Field)</th>
                                        <th style="width: 18%;">Tipe Data & Ukuran</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key / Indeks</th>
                                        <th style="width: 35%;">Deskripsi & Contoh Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><span class="code-col">id_agenda</span></td>
                                        <td><span class="code-type">bigint(20) unsigned</span></td>
                                        <td>No</td>
                                        <td><span class="badge-pk">PRIMARY KEY</span></td>
                                        <td>ID unik jadwal agenda kegiatan (Auto Increment).</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td><span class="code-col">nama</span></td>
                                        <td><span class="code-type">varchar(90)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Nama kegiatan (contoh: 'Bimtek Peningkatan Mutu Produk Olahan UMKM').</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td><span class="code-col">slug</span></td>
                                        <td><span class="code-type">text</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Slug permalink untuk laman detail agenda publik.</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td><span class="code-col">tgl_awal, tgl_akhir</span></td>
                                        <td><span class="code-type">date</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Tanggal pelaksanaan kegiatan agenda balai.</td>
                                    </tr>
                                    <tr>
                                        <td>5</td>
                                        <td><span class="code-col">jam_mulai, jam_akhir</span></td>
                                        <td><span class="code-type">time</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Jam pelaksanaan dalam format zona waktu WITA (contoh: '08:30:00' - '16:00:00').</td>
                                    </tr>
                                    <tr>
                                        <td>6</td>
                                        <td><span class="code-col">tempat</span></td>
                                        <td><span class="code-type">text</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Lokasi fisik pelaksanaan (contoh: 'Aula Balatkop-UK Prov. Kalsel, Banjarbaru').</td>
                                    </tr>
                                    <tr>
                                        <td>7</td>
                                        <td><span class="code-col">status</span></td>
                                        <td><span class="code-type">tinyint(4)</span></td>
                                        <td>No</td>
                                        <td><span class="badge-normal">-</span></td>
                                        <td>Status agenda (1 = Dipublikasikan, 0 = Draf).</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kamus Data: hero_banner, infografis, link_terkait, identitas -->
                    <div class="word-table-wrapper" id="dict-web-setting">
                        <div class="table-title-bar">
                            <h5><i class="fa-solid fa-table text-primary"></i> Tabel 8.2: Kamus Data Tabel Pengaturan Media Portal</h5>
                            <button class="btn btn-copy-word" onclick="copySingleTable('table-dict-media', 'Tabel 8.2: Kamus Data Pengaturan Media Portal')">
                                <i class="fa-solid fa-copy"></i> Salin Tabel untuk Word
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table-custom" id="table-dict-media">
                                <thead>
                                    <tr>
                                        <th style="width: 18%;">Tabel</th>
                                        <th style="width: 20%;">Nama Kolom</th>
                                        <th style="width: 18%;">Tipe Data</th>
                                        <th style="width: 10%;">Null</th>
                                        <th style="width: 12%;">Key</th>
                                        <th style="width: 22%;">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>hero_banner</strong></td>
                                        <td><span class="code-col">judul, gambar, urutan</span></td>
                                        <td>varchar, tinyint</td>
                                        <td>No/Yes</td>
                                        <td>-</td>
                                        <td>Slider banner visual gambar beranda.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>infografis</strong></td>
                                        <td><span class="code-col">judul, gambar, link</span></td>
                                        <td>varchar, text</td>
                                        <td>No/Yes</td>
                                        <td>-</td>
                                        <td>Berkas grafis edukasi dan data publik.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>link_terkait</strong></td>
                                        <td><span class="code-col">nama, gambar, url</span></td>
                                        <td>varchar(255)</td>
                                        <td>No/Yes</td>
                                        <td>-</td>
                                        <td>Tautan eksternal mitra & kementerian.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>sambutan</strong></td>
                                        <td><span class="code-col">kategori, nama, jabatan, foto, sambutan</span></td>
                                        <td>enum, varchar, text</td>
                                        <td>No/Yes</td>
                                        <td>-</td>
                                        <td>Sambutan resmi Kepala Dinas dan Kepala Balatkop-UK.</td>
                                    </tr>
                                    <tr>
                                        <td><strong>identitas</strong></td>
                                        <td><span class="code-col">nama, keterangan, jenis</span></td>
                                        <td>varchar, text</td>
                                        <td>No</td>
                                        <td>-</td>
                                        <td>Konfigurasi nama lembaga, telepon, email.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- FLOATING ACTIONS -->
    <div class="floating-actions">
        <button onclick="downloadAllWordDoc()" class="btn btn-export-doc">
            <i class="fa-solid fa-download me-1"></i> Download Word (.doc)
        </button>
        <button onclick="window.print()" class="btn btn-primary btn-action-float text-white">
            <i class="fa-solid fa-print me-1"></i> Cetak / PDF
        </button>
        <a href="{{ url('/laporan-pengembangan') }}" class="btn btn-dark btn-action-float text-white">
            <i class="fa-solid fa-arrow-left me-1"></i> Laporan Pengembangan
        </a>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Mermaid ERD rendering
            mermaid.initialize({
                startOnLoad: true,
                theme: 'neutral',
                securityLevel: 'loose',
                themeVariables: {
                    primaryColor: '#eff6ff',
                    edgeLabelBackground: '#ffffff',
                    tertiaryColor: '#f8fafc'
                }
            });
        });

        // Filter module cards
        function filterModule(targetId, btnElement) {
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            btnElement.classList.add('active');

            const sections = document.querySelectorAll('.module-section');
            if (targetId === 'all') {
                sections.forEach(sec => sec.style.display = 'block');
            } else {
                sections.forEach(sec => {
                    if (sec.id === targetId) {
                        sec.style.display = 'block';
                        sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    } else {
                        sec.style.display = 'none';
                    }
                });
            }
        }

        // Show Toast Notification
        function showToast(message) {
            const toast = document.getElementById('toast-notification');
            const msgEl = document.getElementById('toast-message');
            msgEl.textContent = message;
            toast.style.display = 'flex';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3500);
        }

        // Copy Mermaid Definition
        function copyMermaid(elementId) {
            const el = document.getElementById(elementId);
            const text = el.textContent.trim();
            navigator.clipboard.writeText(text).then(() => {
                showToast('Kode diagram Mermaid berhasil disalin ke clipboard!');
            });
        }

        // Extract clean SVG string and dimensions
        function getDiagramSvgData(containerId) {
            const container = document.getElementById(containerId);
            if (!container) {
                showToast('Diagram tidak ditemukan.');
                return null;
            }
            const svg = container.querySelector('svg');
            if (!svg) {
                showToast('Diagram sedang dimuat, mohon tunggu beberapa saat.');
                return null;
            }

            const clonedSvg = svg.cloneNode(true);
            const bbox = svg.getBoundingClientRect();
            const viewBox = svg.viewBox?.baseVal;
            let width = (viewBox && viewBox.width > 0) ? viewBox.width : (bbox.width || 800);
            let height = (viewBox && viewBox.height > 0) ? viewBox.height : (bbox.height || 450);

            if (width < 600) width = 600;
            if (height < 300) height = 300;

            clonedSvg.setAttribute('width', width);
            clonedSvg.setAttribute('height', height);

            // Add solid white background rect
            const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
            rect.setAttribute('width', '100%');
            rect.setAttribute('height', '100%');
            rect.setAttribute('fill', '#ffffff');
            clonedSvg.insertBefore(rect, clonedSvg.firstChild);

            const serializer = new XMLSerializer();
            let svgString = serializer.serializeToString(clonedSvg);

            if (!svgString.includes('xmlns="http://www.w3.org/2000/svg"')) {
                svgString = svgString.replace('<svg', '<svg xmlns="http://www.w3.org/2000/svg"');
            }

            // Convert to untainted Base64 Data URL to prevent canvas tainting SecurityError
            const base64 = btoa(unescape(encodeURIComponent(svgString)));
            const dataUrl = 'data:image/svg+xml;base64,' + base64;

            return {
                svgString,
                dataUrl,
                width,
                height
            };
        }

        // Render to Canvas without tainting
        function renderDiagramToCanvas(containerId, callback) {
            const data = getDiagramSvgData(containerId);
            if (!data) return;

            const scale = 2; // high-resolution Retina quality
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(data.width * scale);
            canvas.height = Math.round(data.height * scale);
            const ctx = canvas.getContext('2d');

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            const img = new Image();
            img.onload = function() {
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                callback(canvas);
            };
            img.onerror = function(err) {
                console.error('Image load error:', err);
                showToast('Gagal memproses gambar diagram.');
            };
            img.src = data.dataUrl;
        }

        // Helper to force file download in browser
        function triggerDownload(url, filename) {
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            setTimeout(() => {
                document.body.removeChild(a);
                if (url.startsWith('blob:')) {
                    URL.revokeObjectURL(url);
                }
            }, 1000);
        }

        // Save Diagram as PNG or SVG
        function saveDiagramAsImage(containerId, filename, format = 'png') {
            showToast('Sedang memproses unduhan gambar...');
            if (format === 'svg') {
                const data = getDiagramSvgData(containerId);
                if (!data) return;
                const svgBlob = new Blob([data.svgString], { type: 'image/svg+xml;charset=utf-8' });
                const blobUrl = URL.createObjectURL(svgBlob);
                triggerDownload(blobUrl, filename + '.svg');
                showToast('✅ Berkas vektor ' + filename + '.svg berhasil diunduh!');
                return;
            }

            renderDiagramToCanvas(containerId, function(canvas) {
                try {
                    canvas.toBlob(function(pngBlob) {
                        if (pngBlob) {
                            const blobUrl = URL.createObjectURL(pngBlob);
                            triggerDownload(blobUrl, filename + '.png');
                        } else {
                            const pngDataUrl = canvas.toDataURL('image/png');
                            triggerDownload(pngDataUrl, filename + '.png');
                        }
                        showToast('✅ Gambar ' + filename + '.png berhasil disimpan!');
                    }, 'image/png');
                } catch (e) {
                    console.warn('toBlob fallback to toDataURL:', e);
                    const pngDataUrl = canvas.toDataURL('image/png');
                    triggerDownload(pngDataUrl, filename + '.png');
                    showToast('✅ Gambar ' + filename + '.png berhasil disimpan!');
                }
            });
        }

        // Copy Diagram Image directly to Clipboard for pasting into Word
        function copyDiagramImageToClipboard(containerId) {
            showToast('Menyiapkan gambar diagram untuk disalin...');
            renderDiagramToCanvas(containerId, function(canvas) {
                canvas.toBlob(function(pngBlob) {
                    if (!pngBlob) {
                        showToast('Gagal memproses gambar diagram.');
                        return;
                    }

                    if (navigator.clipboard && window.ClipboardItem) {
                        navigator.clipboard.write([
                            new ClipboardItem({ 'image/png': pngBlob })
                        ]).then(() => {
                            showToast('✅ Gambar diagram berhasil disalin! Silakan langsung Paste (Ctrl + V) di dokumen Word Anda.');
                        }).catch(err => {
                            console.warn('Clipboard write permission denied, downloading PNG instead:', err);
                            const blobUrl = URL.createObjectURL(pngBlob);
                            triggerDownload(blobUrl, 'diagram_' + containerId + '.png');
                            showToast('✅ Gambar otomatis diunduh (izin clipboard terbatas).');
                        });
                    } else {
                        const blobUrl = URL.createObjectURL(pngBlob);
                        triggerDownload(blobUrl, 'diagram_' + containerId + '.png');
                        showToast('✅ Gambar berhasil diunduh (browser tidak mendukung salin langsung).');
                    }
                }, 'image/png');
            });
        }

        // Format HTML table specifically for Microsoft Word
        function formatTableForWord(tableElement, titleText) {
            const clonedTable = tableElement.cloneNode(true);
            
            // Clean classes and apply Microsoft Word inline styles
            clonedTable.removeAttribute('class');
            clonedTable.removeAttribute('id');
            clonedTable.setAttribute('border', '1');
            clonedTable.setAttribute('cellspacing', '0');
            clonedTable.setAttribute('cellpadding', '6');
            clonedTable.style.borderCollapse = 'collapse';
            clonedTable.style.width = '100%';
            clonedTable.style.fontFamily = 'Calibri, "Segoe UI", Arial, sans-serif';
            clonedTable.style.fontSize = '10.5pt';
            clonedTable.style.color = '#1f2937';
            clonedTable.style.border = '1px solid #94a3b8';

            // Style headers
            clonedTable.querySelectorAll('th').forEach(th => {
                th.style.backgroundColor = '#e2e8f0';
                th.style.color = '#0f172a';
                th.style.fontWeight = 'bold';
                th.style.border = '1px solid #94a3b8';
                th.style.padding = '8px 10px';
                th.style.textAlign = 'left';
            });

            // Style cells
            let rowIndex = 0;
            clonedTable.querySelectorAll('tbody tr').forEach(tr => {
                const bg = (rowIndex % 2 === 1) ? '#f8fafc' : '#ffffff';
                tr.style.backgroundColor = bg;
                tr.querySelectorAll('td').forEach(td => {
                    td.style.border = '1px solid #cbd5e1';
                    td.style.padding = '6px 10px';
                    td.style.verticalAlign = 'top';
                });
                rowIndex++;
            });

            const wrapper = document.createElement('div');
            if (titleText) {
                const p = document.createElement('p');
                p.style.fontFamily = 'Calibri, "Segoe UI", Arial, sans-serif';
                p.style.fontSize = '11pt';
                p.style.fontWeight = 'bold';
                p.style.color = '#0f172a';
                p.style.marginBottom = '6px';
                p.textContent = titleText;
                wrapper.appendChild(p);
            }
            wrapper.appendChild(clonedTable);
            wrapper.appendChild(document.createElement('br'));

            return wrapper.innerHTML;
        }

        // Copy single table to Clipboard (Word Ready)
        function copySingleTable(tableId, titleText) {
            const table = document.getElementById(tableId);
            if (!table) return;

            const htmlContent = formatTableForWord(table, titleText);
            const plainText = titleText + "\n" + table.innerText;

            copyHtmlToClipboard(htmlContent, plainText, titleText + ' berhasil disalin! Silakan Paste (Ctrl+V) di Microsoft Word.');
        }

        // Copy section content (Module) to Clipboard
        function copySectionContent(sectionId, sectionTitle) {
            const sec = document.getElementById(sectionId);
            if (!sec) return;

            let combinedHtml = `<h2 style="font-family: Calibri, Arial; font-size: 14pt; color: #1e3a8a; border-bottom: 2px solid #2563eb; padding-bottom: 4px;">${sectionTitle}</h2>`;
            
            // Add description
            const desc = sec.querySelector('.module-desc-box');
            if (desc) {
                combinedHtml += `<p style="font-family: Calibri, Arial; font-size: 11pt; color: #334155; font-style: italic; background-color: #f1f5f9; padding: 10px; border-left: 4px solid #2563eb;">${desc.innerText}</p>`;
            }

            // Add all tables
            const tables = sec.querySelectorAll('.word-table-wrapper');
            tables.forEach(wrapper => {
                const titleEl = wrapper.querySelector('.table-title-bar h5');
                const title = titleEl ? titleEl.innerText.trim() : '';
                const table = wrapper.querySelector('table');
                if (table) {
                    combinedHtml += formatTableForWord(table, title);
                }
            });

            copyHtmlToClipboard(combinedHtml, sec.innerText, sectionTitle + ' berhasil disalin! Siap dipaste ke Microsoft Word.');
        }

        // Copy all modules to Clipboard
        function copyAllModulesToWord() {
            let combinedHtml = `<h1 style="font-family: Calibri, Arial; font-size: 18pt; color: #0f172a; text-align: center;">LAPORAN STRUKTUR RELASI TABEL BASIS DATA</h1>`;
            combinedHtml += `<p style="font-family: Calibri, Arial; font-size: 11pt; color: #475569; text-align: center;">Balai Pelatihan Koperasi dan Usaha Kecil (BALATKOP-UK) Provinsi Kalimantan Selatan<br>Standar Zona Waktu: WITA (UTC+8)</p><hr style="border: 1px solid #cbd5e1; margin: 20px 0;">`;

            document.querySelectorAll('.module-section').forEach(sec => {
                const titleEl = sec.querySelector('.module-header-title h3');
                const title = titleEl ? titleEl.innerText.trim() : '';
                combinedHtml += `<h2 style="font-family: Calibri, Arial; font-size: 14pt; color: #1e3a8a; margin-top: 30px; border-bottom: 2px solid #2563eb; padding-bottom: 4px;">${title}</h2>`;
                
                const desc = sec.querySelector('.module-desc-box');
                if (desc) {
                    combinedHtml += `<p style="font-family: Calibri, Arial; font-size: 10.5pt; color: #334155; background-color: #f8fafc; padding: 8px 12px; border-left: 3px solid #2563eb;">${desc.innerText}</p>`;
                }

                sec.querySelectorAll('.word-table-wrapper').forEach(wrapper => {
                    const tableTitleEl = wrapper.querySelector('.table-title-bar h5');
                    const tableTitle = tableTitleEl ? tableTitleEl.innerText.trim() : '';
                    const table = wrapper.querySelector('table');
                    if (table) {
                        combinedHtml += formatTableForWord(table, tableTitle);
                    }
                });
            });

            copyHtmlToClipboard(combinedHtml, 'Laporan Relasi Database Balatkop-UK', 'Seluruh data skema & relasi berhasil disalin! Silakan langsung Paste (Ctrl+V) di Microsoft Word.');
        }

        // Generic Helper to write formatted HTML to clipboard
        function copyHtmlToClipboard(html, plainText, successMsg) {
            if (navigator.clipboard && window.ClipboardItem) {
                const htmlBlob = new Blob([html], { type: 'text/html' });
                const textBlob = new Blob([plainText], { type: 'text/plain' });
                const data = [new ClipboardItem({ 'text/html': htmlBlob, 'text/plain': textBlob })];

                navigator.clipboard.write(data).then(() => {
                    showToast(successMsg);
                }).catch(err => {
                    console.error('Clipboard write error:', err);
                    fallbackCopyText(plainText);
                });
            } else {
                fallbackCopyText(plainText);
            }
        }

        function fallbackCopyText(text) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            showToast('Teks berhasil disalin ke clipboard.');
        }

        // Download Word (.doc) File
        function downloadAllWordDoc() {
            let docHtml = `
            <html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
            <head>
                <meta charset="utf-8">
                <title>Laporan Relasi Tabel Database - BALATKOP-UK</title>
                <style>
                    body { font-family: Calibri, 'Segoe UI', Arial, sans-serif; font-size: 11pt; line-height: 1.5; color: #1e293b; }
                    h1 { font-size: 18pt; color: #0f172a; text-align: center; margin-bottom: 4pt; }
                    h2 { font-size: 14pt; color: #1e3a8a; border-bottom: 2pt solid #2563eb; padding-bottom: 4pt; margin-top: 24pt; margin-bottom: 10pt; }
                    h3 { font-size: 12pt; color: #0f172a; margin-top: 16pt; margin-bottom: 6pt; }
                    p.meta { font-size: 10.5pt; text-align: center; color: #475569; margin-top: 0; margin-bottom: 20pt; }
                    p.desc { background-color: #f8fafc; border-left: 3pt solid #2563eb; padding: 8pt 12pt; margin: 12pt 0; font-size: 10.5pt; }
                    table { width: 100%; border-collapse: collapse; margin-bottom: 16pt; font-size: 10pt; }
                    th { background-color: #e2e8f0; color: #0f172a; font-weight: bold; border: 1pt solid #94a3b8; padding: 6pt 8pt; text-align: left; }
                    td { border: 1pt solid #cbd5e1; padding: 5pt 8pt; vertical-align: top; }
                    .code { font-family: Consolas, 'Courier New', monospace; font-size: 9.5pt; font-weight: bold; color: #0f172a; }
                    .badge-pk { color: #991b1b; font-weight: bold; }
                    .badge-fk { color: #0369a1; font-weight: bold; }
                </style>
            </head>
            <body>
                <h1>DOKUMEN SPESIFIKASI BASIS DATA & RELASI TABEL</h1>
                <p class="meta"><strong>Balai Pelatihan Koperasi dan Usaha Kecil (BALATKOP-UK) Provinsi Kalimantan Selatan</strong><br>
                Standar Zona Waktu: <strong>WITA (Waktu Indonesia Tengah / UTC+8)</strong> | Sistem Informasi Manajemen Berbasis Web</p>
                <hr style="border: 1pt solid #cbd5e1; margin-bottom: 20pt;">
            `;

            document.querySelectorAll('.module-section').forEach(sec => {
                const titleEl = sec.querySelector('.module-header-title h3');
                const title = titleEl ? titleEl.innerText.trim() : '';
                docHtml += `<h2>${title}</h2>`;

                const desc = sec.querySelector('.module-desc-box');
                if (desc) {
                    docHtml += `<p class="desc">${desc.innerText}</p>`;
                }

                sec.querySelectorAll('.word-table-wrapper').forEach(wrapper => {
                    const tableTitleEl = wrapper.querySelector('.table-title-bar h5');
                    const tableTitle = tableTitleEl ? tableTitleEl.innerText.trim() : '';
                    const table = wrapper.querySelector('table');
                    if (table) {
                        docHtml += formatTableForWord(table, tableTitle);
                    }
                });
            });

            docHtml += `
                <br><br>
                <p style="font-size: 9pt; color: #64748b; text-align: center; border-top: 1pt solid #cbd5e1; padding-top: 10pt;">
                    Dokumen ini digenerate secara otomatis oleh Sistem Portal BALATKOP-UK Prov. Kalsel. Standar Waktu: WITA (UTC+8).
                </p>
            </body>
            </html>
            `;

            const blob = new Blob(['\ufeff', docHtml], {
                type: 'application/msword'
            });

            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'Laporan_Relasi_Tabel_Database_BALATKOP-UK.doc';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            showToast('Dokumen Word (.doc) berhasil diunduh!');
        }
    </script>
</body>
</html>
