const fs = require('fs');
const path = require('path');
const { execFileSync } = require('child_process');

const CHROME_PATH = "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe";
const OUTPUT_DIR = path.resolve(__dirname, 'public/images/relasi-tabel');

if (!fs.existsSync(OUTPUT_DIR)) {
    fs.mkdirSync(OUTPUT_DIR, { recursive: true });
}

const modules = [
    {
        filename: '00_erd_master_global.png',
        title: 'MASTER ARSITEKTUR RELASI BASIS DATA GLOBAL (ALL MODULES)',
        sub: 'Peta Relasi Terintegrasi Antar Seluruh Entitas Tabel Basis Data Balatkop-UK Prov. Kalsel',
        headerBg: 'linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%)',
        accentColor: '#3b82f6',
        height: 760,
        width: 1400,
        mermaid: `erDiagram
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
    SEKSI ||--o{ PEGAWAI : "id_seksi"`
    },
    {
        filename: '01_erd_modul_pengguna.png',
        title: 'MODUL 1: PENGGUNA, AUTENTIKASI & HAK AKSES (RBAC)',
        sub: 'Manajemen Akun, Spatie Role Permission, Audit Log Login & Relasi Pegawai',
        headerBg: 'linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%)',
        accentColor: '#2563eb',
        height: 680,
        width: 1100,
        mermaid: `erDiagram
    PEGAWAI ||--o| USERS : "id_pegawai"
    USERS ||--o{ USER_LOGINS : "user_id"
    ROLES ||--o{ MODEL_HAS_ROLES : "role_id"
    USERS ||--o{ MODEL_HAS_ROLES : "model_id"
    PERMISSIONS ||--o{ ROLE_HAS_PERMISSIONS : "permission_id"
    ROLES ||--o{ ROLE_HAS_PERMISSIONS : "role_id"`
    },
    {
        filename: '02_erd_modul_berita.png',
        title: 'MODUL 2: BERITA, ARTIKEL & KATEGORI PUBLIKASI',
        sub: 'Publikasi Berita, Kategori Topik, Galeri Foto & Label Tagar',
        headerBg: 'linear-gradient(135deg, #065f46 0%, #059669 100%)',
        accentColor: '#059669',
        height: 680,
        width: 1100,
        mermaid: `erDiagram
    USERS ||--o{ POST : "id_user"
    KATEGORI ||--o{ POST : "id_kategori"
    POST ||--o{ POST_GALERI : "id_post"
    POST ||--o{ POST_HASHTAG : "id_post"
    HASHTAG ||--o{ POST_HASHTAG : "id_hashtag"`
    },
    {
        filename: '03_erd_modul_galeri_video.png',
        title: 'MODUL 3: GALERI DOKUMENTASI FOTO & VIDEO PUBLIK',
        sub: 'Manajemen Video Dokumentasi Edukasi & Publikasi Media',
        headerBg: 'linear-gradient(135deg, #991b1b 0%, #dc2626 100%)',
        accentColor: '#dc2626',
        height: 520,
        width: 1000,
        mermaid: `erDiagram
    KATEGORI ||--o{ VIDEO : "id_kategori"
    USERS ||--o{ VIDEO : "id_user"`
    },
    {
        filename: '04_erd_modul_kontak.png',
        title: 'MODUL 4: LAYANAN KONTAK & ASPIRASI PUBLIK (HELPDESK)',
        sub: 'Saluran Pengaduan, Permohonan Informasi & Tanggapan Balasan Resmi',
        headerBg: 'linear-gradient(135deg, #92400e 0%, #d97706 100%)',
        accentColor: '#d97706',
        height: 520,
        width: 1000,
        mermaid: `erDiagram
    KONTAK ||--o{ KONTAK_BALASAN : "kontak_id"
    USERS ||--o{ KONTAK_BALASAN : "user_id"`
    },
    {
        filename: '05_erd_modul_fasilitas.png',
        title: 'MODUL 5: LAYANAN PEMESANAN FASILITAS BALAI (LAYANAN TAMBAHAN)',
        sub: 'Katalog Fasilitas, Tarif Retribusi, Reservasi Daring, Tiket QR Code & Riwayat Sewa',
        headerBg: 'linear-gradient(135deg, #5b21b6 0%, #7c3aed 100%)',
        accentColor: '#7c3aed',
        height: 740,
        width: 1200,
        mermaid: `erDiagram
    FASILITAS ||--o{ FASILITAS_FOTO : "id_fasilitas"
    FASILITAS ||--o{ FASILITAS_TARIF : "id_fasilitas"
    FASILITAS ||--o{ FASILITAS_PEMESANAN_DETAIL : "id_fasilitas"
    FASILITAS_PEMESAN ||--|{ FASILITAS_PEMESANAN_DETAIL : "id_pemesanan"
    FASILITAS_PEMESAN ||--o{ FASILITAS_RIWAYAT : "id_pemesanan"
    FASILITAS ||--o{ FASILITAS_RIWAYAT : "id_fasilitas"
    USERS ||--o{ FASILITAS_RIWAYAT : "user_id"`
    },
    {
        filename: '06_erd_modul_produk_umkm.png',
        title: 'MODUL 6: KATALOG PRODUK UMKM & MASTER WILAYAH',
        sub: 'Etalase Produk Unggulan Binaan Terhubung ke Master 13 Kabupaten/Kota',
        headerBg: 'linear-gradient(135deg, #0e7490 0%, #0891b2 100%)',
        accentColor: '#0891b2',
        height: 480,
        width: 1000,
        mermaid: `erDiagram
    WILAYAH ||--o{ PRODUK_UMKM : "id_wilayah"`
    },
    {
        filename: '07_erd_modul_kepegawaian.png',
        title: 'MODUL 7: STRUKTUR ORGANISASI & KEPEGAWAIAN BALAI',
        sub: 'Direktori Profil Pegawai ASN, Divisi Seksi, Jabatan & Struktur Lembaga',
        headerBg: 'linear-gradient(135deg, #334155 0%, #475569 100%)',
        accentColor: '#475569',
        height: 660,
        width: 1100,
        mermaid: `erDiagram
    JABATAN ||--o{ PEGAWAI : "id_jabatan"
    SEKSI ||--o{ PEGAWAI : "id_seksi"
    PEGAWAI ||--o| USERS : "id_pegawai"
    STORGANISASI ||--o{ PEGAWAI : "id_storganisasi"`
    },
    {
        filename: '08_erd_modul_informasi_publik.png',
        title: 'MODUL 8: INFORMASI PUBLIK & PENGATURAN LEMBAGA',
        sub: 'Sambutan Pimpinan, Agenda WITA, Hero Banner, Infografis & Identitas Balai',
        headerBg: 'linear-gradient(135deg, #86198f 0%, #c026d3 100%)',
        accentColor: '#c026d3',
        height: 680,
        width: 1120,
        mermaid: `erDiagram
    SAMBUTAN ||--|| BERANDA : "sambutan pimpinan"
    AGENDA ||--|| BERANDA : "jadwal WITA"
    HERO_BANNER ||--|| BERANDA : "slider banner"
    INFOGRAFIS ||--|| BERANDA : "grafis publik"
    LINK_TERKAIT ||--|| FOOTER : "portal mitra"
    IDENTITAS ||--|| FOOTER : "profil & kontak"`
    }
];

function buildHtml(mod) {
    return `<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>${mod.title}</title>
    <script src="file:///C:/Users/sahru/Herd/web-balatkopuk/public/websites/js/mermaid.min.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body {
            overflow: hidden;
            background: #ffffff;
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            color: #1e293b;
            padding: 20px;
            width: ${mod.width}px;
        }
        .diagram-card {
            background: #ffffff;
            border: 2px solid #cbd5e1;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12);
        }
        .header {
            background: ${mod.headerBg};
            color: #ffffff;
            padding: 16px 24px;
            border-bottom: 3px solid ${mod.accentColor};
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-left h1 {
            font-size: 1.18rem;
            font-weight: 800;
            margin-bottom: 2px;
            letter-spacing: -0.3px;
        }
        .header-left p {
            font-size: 0.82rem;
            opacity: 0.9;
            margin: 0;
            color: #e2e8f0;
        }
        .badges {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .badge {
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
        }
        .body-content {
            padding: 20px 24px 18px 24px;
            background: #ffffff;
            text-align: center;
        }
        .mermaid-wrapper {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 250px;
        }
        .mermaid {
            width: 100%;
        }
        .legend-box {
            background: #f8fafc;
            border-radius: 8px;
            padding: 8px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.75rem;
            color: #475569;
            border: 1px solid #e2e8f0;
        }
        .legend-items {
            display: flex;
            gap: 14px;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .tag-pk {
            background: #fee2e2;
            color: #dc2626;
            font-weight: 700;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 0.7rem;
        }
        .tag-fk {
            background: #fef3c7;
            color: #d97706;
            font-weight: 700;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 0.7rem;
        }
    </style>
</head>
<body>
    <div class="diagram-card">
        <div class="header">
            <div class="header-left">
                <h1>${mod.title}</h1>
                <p>Balai Pelatihan Koperasi dan Usaha Kecil (Balatkop-UK) Provinsi Kalimantan Selatan</p>
            </div>
            <div class="badges">
                <span class="badge">WITA (UTC+8)</span>
                <span class="badge">Database: app_balatkopuk</span>
            </div>
        </div>
        <div class="body-content">
            <div class="mermaid-wrapper">
                <div class="mermaid">
${mod.mermaid}
                </div>
            </div>
            <div class="legend-box">
                <div class="legend-items">
                    <div class="legend-item"><span class="tag-pk">PK</span> Primary Key</div>
                    <div class="legend-item"><span class="tag-fk">FK</span> Foreign Key Relational Link</div>
                    <div class="legend-item"><span>||--o{</span> One-to-Many</div>
                    <div class="legend-item"><span>||--o|</span> One-to-One Optional</div>
                    <div class="legend-item"><span>||--||</span> One-to-One Identical</div>
                </div>
                <div>Standar Waktu Resmi: <strong>WITA (UTC+8)</strong></div>
            </div>
        </div>
    </div>
    <script>
        mermaid.initialize({
            startOnLoad: true,
            theme: 'neutral',
            themeVariables: {
                primaryColor: '#eff6ff',
                edgeLabelBackground: '#ffffff',
                tertiaryColor: '#f8fafc',
                fontSize: '13px'
            }
        });
    </script>
</body>
</html>`;
}

console.log('Rendering clean focused ERD diagram images...');

for (let i = 0; i < modules.length; i++) {
    const mod = modules[i];
    const tempHtml = path.resolve(__dirname, `public/images/relasi-tabel/temp_${i}.html`);
    const outPng = path.resolve(OUTPUT_DIR, mod.filename);

    fs.writeFileSync(tempHtml, buildHtml(mod), 'utf8');

    console.log(`Rendering [${i + 1}/${modules.length}]: ${mod.filename}...`);
    
    try {
        execFileSync(CHROME_PATH, [
            '--headless=new',
            `--screenshot=${outPng}`,
            `--window-size=${mod.width + 40},${mod.height + 40}`,
            '--device-scale-factor=2',
            '--hide-scrollbars',
            '--virtual-time-budget=2500',
            `file:///${tempHtml.replace(/\\\\/g, '/')}`
        ]);
        console.log(` -> SUCCESS: ${mod.filename}`);
    } catch (err) {
        console.error(` -> FAILED: ${mod.filename}`, err.message);
    } finally {
        if (fs.existsSync(tempHtml)) {
            fs.unlinkSync(tempHtml);
        }
    }
}

console.log('All clean ERD images generated successfully in public/images/relasi-tabel/');
