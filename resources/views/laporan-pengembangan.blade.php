<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Portal Informasi Publik & Pemesanan Fasilitas BALATKOP-UK Prov. Kalsel</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <!-- FontAwesome & Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Marked.js & Mermaid.js -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/mermaid/dist/mermaid.min.js"></script>

    <style>
        :root {
            --primary-navy: #0f172a;
            --primary-blue: #2563eb;
            --accent-gold: #d97706;
            --bg-light: #f8fafc;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: #334155;
            line-height: 1.7;
            padding-bottom: 60px;
        }

        .report-header-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1e3a8a 100%);
            color: #ffffff;
            padding: 45px 0 35px 0;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.25);
            margin-bottom: 40px;
        }

        .report-header-banner h1 {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 2rem;
        }

        .report-header-banner .badge-wita {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #38bdf8;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.85rem;
        }

        .report-container {
            max-width: 1050px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 20px;
            padding: 50px 60px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border-color);
        }

        /* Typography & Markdown Styling */
        #report-content h1 {
            color: var(--primary-navy);
            font-weight: 800;
            border-bottom: 3px solid var(--primary-blue);
            padding-bottom: 12px;
            margin-top: 40px;
            margin-bottom: 24px;
            font-size: 1.8rem;
        }

        #report-content h2 {
            color: var(--primary-navy);
            font-weight: 700;
            border-bottom: 2px solid #cbd5e1;
            padding-bottom: 8px;
            margin-top: 36px;
            margin-bottom: 20px;
            font-size: 1.45rem;
        }

        #report-content h3 {
            color: #1e3a8a;
            font-weight: 600;
            margin-top: 28px;
            margin-bottom: 16px;
            font-size: 1.2rem;
        }

        #report-content table {
            width: 100%;
            margin: 24px 0;
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        #report-content th {
            background-color: #f1f5f9;
            color: var(--primary-navy);
            font-weight: 700;
            padding: 14px 16px;
            border-bottom: 2px solid #cbd5e1;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        #report-content td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.92rem;
        }

        #report-content tr:nth-child(even) {
            background-color: #f8fafc;
        }

        #report-content blockquote {
            background-color: #eff6ff;
            border-left: 5px solid var(--primary-blue);
            padding: 18px 24px;
            border-radius: 8px;
            margin: 24px 0;
            color: #1e40af;
        }

        #report-content code {
            font-family: 'JetBrains Mono', monospace;
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 0.88em;
        }

        .mermaid {
            background: #ffffff;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            margin: 28px 0;
            text-align: center;
            overflow-x: auto;
        }

        .floating-actions {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            display: flex;
            gap: 12px;
        }

        .btn-action-float {
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 700;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.35);
            transition: all 0.3s ease;
        }

        .btn-action-float:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.45);
        }

        @media print {
            .floating-actions, .report-header-banner .btn-back {
                display: none !important;
            }
            .report-container {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER BANNER -->
    <header class="report-header-banner">
        <div class="container text-center">
            <div class="d-inline-flex align-items-center gap-2 mb-3">
                <span class="badge-wita"><i class="fa-solid fa-clock me-1"></i> Standar Zona Waktu: WITA (UTC+8)</span>
                <span class="badge bg-success text-white rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.85rem;">
                    <i class="fa-solid fa-circle-check me-1"></i> Production Ready
                </span>
            </div>
            <h1 class="mb-2">Laporan Portal Informasi Publik & Layanan Pemesanan Fasilitas</h1>
            <p class="lead opacity-85 mb-0 fs-6">Balai Pelatihan Koperasi dan Usaha Kecil (BALATKOP-UK) Provinsi Kalimantan Selatan</p>
            <div class="d-flex justify-content-center gap-2 flex-wrap mt-3">
                <a href="{{ url('/laporan-relasi-tabel') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold">
                    <i class="fa-solid fa-diagram-project me-1"></i> Buka Relasi Tabel & Kamus Data (Word Ready)
                </a>
            </div>
        </div>
    </header>

    <!-- CONTENT CONTAINER -->
    <main class="container">
        <div class="report-container">
            <div id="report-content">
                <!-- Content Markdown Will Render Here -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Memuat laporan...</span>
                    </div>
                    <p class="mt-3 text-muted">Memuat dokumen laporan komprehensif...</p>
                </div>
            </div>
        </div>
    </main>

    <!-- FLOATING BUTTONS -->
    <div class="floating-actions">
        <a href="{{ url('/laporan-relasi-tabel') }}" class="btn btn-primary btn-action-float text-white" style="background-color: #2563eb;">
            <i class="fa-solid fa-diagram-project me-2"></i> Relasi Tabel (Word)
        </a>
        <button onclick="window.print()" class="btn btn-primary btn-action-float text-white">
            <i class="fa-solid fa-print me-2"></i> Cetak / Simpan PDF
        </button>
        <a href="{{ url('/') }}" class="btn btn-dark btn-action-float text-white">
            <i class="fa-solid fa-house me-2"></i> Ke Beranda
        </a>
    </div>

    <!-- Hidden Raw Markdown Data -->
    <textarea id="raw-markdown" style="display:none;">{!! e($content) !!}</textarea>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const rawMarkdown = document.getElementById('raw-markdown').value;
            const contentDiv = document.getElementById('report-content');

            // Configure Marked.js
            marked.setOptions({
                gfm: true,
                breaks: true
            });

            // Render Markdown
            contentDiv.innerHTML = marked.parse(rawMarkdown);

            // Convert ```mermaid code blocks into <div class="mermaid">
            document.querySelectorAll('pre code.language-mermaid').forEach(function(codeBlock) {
                const preNode = codeBlock.parentNode;
                const div = document.createElement('div');
                div.className = 'mermaid';
                div.textContent = codeBlock.textContent;
                preNode.parentNode.replaceChild(div, preNode);
            });

            // Initialize & Run Mermaid ERD rendering
            mermaid.initialize({
                startOnLoad: false,
                theme: 'neutral',
                securityLevel: 'loose'
            });
            mermaid.run().then(() => {
                // Attach Save/Copy Image Toolbar to each Mermaid diagram
                document.querySelectorAll('.mermaid').forEach((mermaidEl, idx) => {
                    const id = 'dev-mermaid-' + idx;
                    mermaidEl.id = id;

                    const toolbar = document.createElement('div');
                    toolbar.className = 'd-flex justify-content-end align-items-center gap-2 mb-2 p-2 bg-light rounded-3 border';
                    toolbar.innerHTML = `
                        <small class="text-muted fw-bold me-auto"><i class="fa-solid fa-diagram-project me-1"></i> Diagram Relasi / Alur #${idx + 1}</small>
                        <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" onclick="saveDevDiagramAsImage('${id}', 'Diagram_Laporan_${idx + 1}', 'png')">
                            <i class="fa-solid fa-image me-1"></i> Simpan Gambar (PNG)
                        </button>
                        <button class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm text-white" onclick="copyDevDiagramImageToClipboard('${id}')">
                            <i class="fa-solid fa-copy me-1"></i> Salin Gambar (Ctrl+V)
                        </button>
                    `;
                    mermaidEl.parentNode.insertBefore(toolbar, mermaidEl);
                });
            });
        });

        // Diagram Image Export Helpers
        function getDevDiagramSvgData(containerId) {
            const container = document.getElementById(containerId);
            if (!container) return null;
            const svg = container.querySelector('svg');
            if (!svg) return null;

            const clonedSvg = svg.cloneNode(true);
            const bbox = svg.getBoundingClientRect();
            const viewBox = svg.viewBox?.baseVal;
            let width = (viewBox && viewBox.width > 0) ? viewBox.width : (bbox.width || 800);
            let height = (viewBox && viewBox.height > 0) ? viewBox.height : (bbox.height || 450);

            if (width < 600) width = 600;
            if (height < 300) height = 300;

            clonedSvg.setAttribute('width', width);
            clonedSvg.setAttribute('height', height);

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

            const base64 = btoa(unescape(encodeURIComponent(svgString)));
            const dataUrl = 'data:image/svg+xml;base64,' + base64;

            return { svgString, dataUrl, width, height };
        }

        function renderDevDiagramToCanvas(containerId, callback) {
            const data = getDevDiagramSvgData(containerId);
            if (!data) return;

            const scale = 2;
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
                alert('Gagal memproses gambar diagram.');
            };
            img.src = data.dataUrl;
        }

        function triggerDevDownload(url, filename) {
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

        function saveDevDiagramAsImage(containerId, filename, format = 'png') {
            if (format === 'svg') {
                const data = getDevDiagramSvgData(containerId);
                if (!data) return;
                const blob = new Blob([data.svgString], { type: 'image/svg+xml;charset=utf-8' });
                const blobUrl = URL.createObjectURL(blob);
                triggerDevDownload(blobUrl, filename + '.svg');
                return;
            }

            renderDevDiagramToCanvas(containerId, function(canvas) {
                try {
                    canvas.toBlob(function(pngBlob) {
                        if (pngBlob) {
                            const blobUrl = URL.createObjectURL(pngBlob);
                            triggerDevDownload(blobUrl, filename + '.png');
                        } else {
                            const pngDataUrl = canvas.toDataURL('image/png');
                            triggerDevDownload(pngDataUrl, filename + '.png');
                        }
                    }, 'image/png');
                } catch (e) {
                    const pngDataUrl = canvas.toDataURL('image/png');
                    triggerDevDownload(pngDataUrl, filename + '.png');
                }
            });
        }

        function copyDevDiagramImageToClipboard(containerId) {
            renderDevDiagramToCanvas(containerId, function(canvas) {
                canvas.toBlob(function(pngBlob) {
                    if (navigator.clipboard && window.ClipboardItem && pngBlob) {
                        navigator.clipboard.write([new ClipboardItem({ 'image/png': pngBlob })]).then(() => {
                            alert('✅ Gambar diagram berhasil disalin! Silakan langsung Paste (Ctrl+V) di Microsoft Word.');
                        }).catch(err => {
                            const blobUrl = URL.createObjectURL(pngBlob);
                            triggerDevDownload(blobUrl, 'diagram_' + containerId + '.png');
                        });
                    } else if (pngBlob) {
                        const blobUrl = URL.createObjectURL(pngBlob);
                        triggerDevDownload(blobUrl, 'diagram_' + containerId + '.png');
                    }
                }, 'image/png');
            });
        }
    </script>
</body>
</html>
