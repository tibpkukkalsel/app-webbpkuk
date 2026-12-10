@php
    $docType = $docType ?? 'post';
    $docItem = match ($docType) {
        'foto' => $foto,
        'video' => $video,
        default => $post,
    };
    $jenisLabel = match ($docType) {
        'foto' => 'GALERI FOTO',
        'video' => 'VIDEO',
        default => strtoupper($post->jenis ?? 'BERITA'),
    };
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lembar Persetujuan Publikasi - {{ $docItem->judul }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('admins/images/logos/favicon.png') }}" />

    <!-- Font & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Times+New+Roman&display=swap" rel="stylesheet">

    <style>
        /* BASE & A4 PRINT STYLES */
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            color: #000000;
            background-color: #f1f5f9;
            margin: 0;
            padding: 16px 0;
        }

        .paper-container {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 8mm 15mm 16mm 15mm;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        /* OFFICIAL KOP SURAT HEADER */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }

        .kop-table td {
            vertical-align: middle;
        }

        .kop-logo-cell {
            width: 78px;
            text-align: left;
        }

        .kop-dummy-cell {
            width: 78px;
        }

        .kop-logo {
            height: 23mm;
            width: auto;
            max-width: 76px;
            object-fit: contain;
            display: block;
        }

        .kop-text {
            text-align: center;
            padding: 0 4px;
        }

        .kop-prov {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8pt;
            font-weight: 700;
            text-transform: uppercase;
            margin: 0;
            line-height: 1.15;
            letter-spacing: 0.2px;
            color: #000000;
            white-space: nowrap;
        }

        .kop-dinas {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            font-weight: 700;
            text-transform: uppercase;
            margin: 1px 0 0 0;
            line-height: 1.15;
            color: #000000;
            white-space: nowrap;
        }

        .kop-tim {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11.5pt;
            font-weight: 900;
            text-transform: uppercase;
            margin: 1px 0 0 0;
            line-height: 1.15;
            letter-spacing: 0.3px;
            color: #000000;
            white-space: nowrap;
        }

        .kop-balai {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12.5pt;
            font-weight: 900;
            text-transform: uppercase;
            margin: 1px 0 0 0;
            line-height: 1.15;
            letter-spacing: 0.2px;
            color: #000000;
            white-space: nowrap;
        }

        .kop-alamat {
            font-family: 'Times New Roman', Times, serif;
            font-size: 7.5pt;
            font-weight: normal;
            margin-top: 2px;
            line-height: 1.2;
            color: #000000;
            white-space: nowrap;
        }

        .kop-web-email {
            font-family: 'Times New Roman', Times, serif;
            font-size: 7.5pt;
            font-weight: normal;
            margin-top: 1px;
            line-height: 1.2;
            color: #000000;
            white-space: nowrap;
        }

        .kop-line {
            border-top: 2.5px solid #000000;
            border-bottom: 1px solid #000000;
            height: 2px;
            margin-top: 4px;
            margin-bottom: 12px;
            width: 100%;
        }

        /* DOCUMENT TITLE & NUMBER */
        .doc-title-wrap {
            text-align: center;
            margin-bottom: 16px;
        }

        .doc-title {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin: 0 0 4px 0;
            letter-spacing: 0.5px;
        }

        .doc-num {
            font-size: 10.5pt;
            margin: 0;
        }

        /* METADATA TABLE */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .meta-table td {
            padding: 6px 8px;
            vertical-align: top;
            font-size: 11pt;
            line-height: 1.4;
        }

        .meta-table td.label-col {
            width: 25%;
            font-weight: bold;
        }

        .meta-table td.sep-col {
            width: 2%;
            text-align: center;
        }

        .meta-table td.val-col {
            width: 73%;
        }

        /* CONTENT SUMMARY & THUMBNAIL BOX */
        .section-box {
            border: 1px solid #000000;
            padding: 12px 16px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .section-box-title {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 8px 0;
            border-bottom: 1px solid #ccc;
            padding-bottom: 4px;
        }

        .summary-text {
            font-size: 11pt;
            line-height: 1.5;
            text-align: justify;
            margin: 0;
        }

        .thumb-preview-wrap {
            text-align: center;
            margin-top: 6px;
        }

        .thumb-preview-img {
            max-width: 260px;
            max-height: 160px;
            object-fit: cover;
            border: 1px solid #000;
            border-radius: 4px;
        }

        .gallery-print-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 8px;
        }

        .gallery-print-img {
            width: 125px;
            height: 95px;
            object-fit: cover;
            border: 1px solid #000;
            border-radius: 4px;
        }

        .hashtag-print-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 6px;
        }

        .hashtag-badge {
            display: inline-block;
            padding: 3px 8px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 9.5pt;
            font-weight: 600;
            color: #0f172a;
        }

        /* SIGNATURE & HASHTAG WRAPPER (KEEP TOGETHER IN PRINT) */
        .sig-group-wrap {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .sig-container {
            width: 100%;
            margin-top: 25px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .sig-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sig-col {
            width: 50%;
            vertical-align: top;
            text-align: center;
            font-size: 11pt;
            padding: 0 10px;
        }

        .sig-name-row .sig-col {
            vertical-align: bottom;
        }

        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
        }

        .sig-nip {
            margin-top: 2px;
            font-size: 10.5pt;
        }

        /* PRINT MEDIA QUERIES */
        @media print {
            @page {
                size: A4 portrait;
                margin-top: 20mm; /* Margin atas untuk halaman 2 dan seterusnya (agak diturunkan) */
                margin-bottom: 22mm; /* Margin bawah aman agar tidak mepet batas kertas */
                margin-left: 15mm;
                margin-right: 15mm;
            }

            @page :first {
                margin-top: 10mm; /* Margin atas halaman 1 (Kop Surat tetap tinggi di atas) */
            }

            body {
                background: #ffffff;
                padding: 0;
            }

            .paper-container {
                box-shadow: none;
                padding: 0;
                margin: 0;
                width: 100%;
                min-height: auto;
            }

            .section-box {
                page-break-inside: avoid;
            }

            .sig-container {
                page-break-inside: avoid;
                margin-bottom: 10mm;
            }
        }
    </style>
</head>

<body>

    <!-- MAIN A4 PAPER CONTENT -->
    <div class="paper-container">

        <!-- KOP SURAT RESMI -->
        @php
            $logoPemprov = $identitas->firstWhere('nama', 'Logo Provinsi') ?? $identitas->firstWhere('nama', 'Logo Pemprov') ?? $identitas->firstWhere('nama', 'Logo Website Primary') ?? $identitas->firstWhere('nama', 'Logo Website');
            $alamatItem = $identitas->firstWhere('nama', 'Alamat');
            $teleponItem = $identitas->firstWhere('nama', 'Telepon') ?? $identitas->firstWhere('nama', 'No Telepon') ?? $identitas->firstWhere('nama', 'Telepon Kantor');
            $emailItem = $identitas->firstWhere('nama', 'Email');
            $websiteItem = $identitas->firstWhere('nama', 'Website') ?? $identitas->firstWhere('nama', 'URL Website');

            $rawAlamat = trim($alamatItem?->keterangan ?? 'Jl. Ahmad Yani KM. 18.200 Kec. Liang Anggang Kota Banjarbaru');
            $cleanAlamat = preg_replace('/ Telp.*/i', '', $rawAlamat);
            $telpVal = trim($teleponItem?->keterangan ?? '(0511) 4707559');
        @endphp

        <table class="kop-table">
            <tr>
                <td class="kop-logo-cell">
                    @if ($logoPemprov && file_exists(public_path('storage/header/' . $logoPemprov->keterangan)))
                        <img src="{{ asset('storage/header/' . $logoPemprov->keterangan) }}" alt="Logo Pemprov" class="kop-logo">
                    @else
                        <img src="{{ asset('admins/images/logos/pre.png') }}" alt="Logo Pemprov" class="kop-logo">
                    @endif
                </td>
                <td class="kop-text">
                    <div class="kop-prov">PEMERINTAH PROVINSI KALIMANTAN SELATAN</div>
                    <div class="kop-dinas">DINAS KOPERASI DAN USAHA KECIL DAN MENENGAH</div>
                    <div class="kop-tim">TIM PENGELOLA WEBSITE</div>
                    <div class="kop-balai">BALAI PELATIHAN KOPERASI, DAN USAHA KECIL</div>
                    <div class="kop-alamat">
                        Alamat : {{ $cleanAlamat }} Telp. {{ $telpVal }} Fax. {{ $telpVal }}
                    </div>
                    <div class="kop-web-email">
                        @php
                            $webVal = trim($websiteItem?->keterangan ?? '');
                            $webDisplay = (!empty($webVal) && !str_contains($webVal, '..')) ? $webVal : request()->getSchemeAndHttpHost();
                            $emailVal = trim($emailItem?->keterangan ?? '');
                            $emailDisplay = (!empty($emailVal) && !str_contains($emailVal, '__')) ? $emailVal : 'balatkopuk.kalselprov@gmail.com';
                        @endphp
                        Website : {{ $webDisplay }} &nbsp; Email : {{ $emailDisplay }}
                    </div>
                </td>
                <td class="kop-dummy-cell"></td>
            </tr>
        </table>
        <div class="kop-line"></div>

        <!-- DOCUMENT TITLE & NUMBER -->
        <div class="doc-title-wrap">
            <h1 class="doc-title">LEMBAR VERIFIKASI & PERSETUJUAN PUBLIKASI KONTEN</h1>
            <p class="doc-num">Nomor: 400.14.9/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/BPKUK/{{ date('Y') }}</p>
        </div>

        <!-- METADATA TABLE -->
        <table class="meta-table">
            <tr>
                <td class="label-col">Judul Konten</td>
                <td class="sep-col">:</td>
                <td class="val-col"><strong>{{ $docItem->judul }}</strong></td>
            </tr>
            <tr>
                <td class="label-col">Jenis Konten</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $jenisLabel }}</td>
            </tr>
            <tr>
                <td class="label-col">Kategori Sub-Bidang</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $docItem->kategori?->nama_kategori ?? $docItem->kategori?->kategori ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label-col">Tanggal Pengajuan</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $docItem->created_at ? $docItem->created_at->timezone('Asia/Makassar')->locale('id')->translatedFormat('l, d F Y - H:i') . ' WITA' : '-' }}</td>
            </tr>
            <tr>
                <td class="label-col">Pembuat Konten</td>
                <td class="sep-col">:</td>
                <td class="val-col">{{ $docItem->user?->name ?? 'Admin Website' }} ({{ $docItem->user?->email ?? '-' }})</td>
            </tr>
            <tr>
                <td class="label-col">Status Pengajuan</td>
                <td class="sep-col">:</td>
                <td class="val-col">
                    @if ($docItem->status == 2)
                        <strong>DISERTAI PERSETUJUAN / PUBLISHED (TAYANG SEMENTARA)</strong>
                    @elseif($docItem->status == 1)
                        <strong>DIAJUKAN (MENUNGGU PERSETUJUAN KEPALA BALAI)</strong>
                    @else
                        <strong>DRAFT (KONSEP BARU)</strong>
                    @endif
                </td>
            </tr>
        </table>

        @if ($docType === 'foto')
            <!-- I. THUMBNAIL -->
            <div class="section-box">
                <h3 class="section-box-title">I. Thumbnail Galeri:</h3>
                @if ($foto->thumbnail)
                    <div class="thumb-preview-wrap">
                        <img src="{{ asset('storage/galeri-foto/' . $foto->thumbnail) }}" alt="Thumbnail Preview" class="thumb-preview-img">
                    </div>
                @else
                    <p style="margin: 0; font-style: italic; font-size: 10pt; color: #64748b;">(Tidak ada gambar thumbnail khusus)</p>
                @endif
            </div>

            <!-- II. ITEM FOTO GALERI & SIGNATURE BLOCK -->
            <div class="sig-group-wrap">
                <div class="section-box">
                    <h3 class="section-box-title">II. Item Foto Galeri ({{ $foto->items->count() }} Foto):</h3>
                    @if ($foto->items && $foto->items->count() > 0)
                        <div class="gallery-print-grid" style="align-items: flex-start;">
                            @foreach ($foto->items as $idx => $item)
                                <div style="width: 145px; text-align: center;">
                                    <img src="{{ asset('storage/galeri-foto/' . $item->gambar) }}" alt="Foto {{ $idx + 1 }}" class="gallery-print-img" style="width: 145px;">
                                    <div style="font-size: 8.5pt; color: #334155; margin-top: 3px; line-height: 1.25;">
                                        {{ $item->keterangan ?: '-' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p style="margin: 0; font-style: italic; font-size: 10pt; color: #64748b;">(Belum ada item foto)</p>
                    @endif
                </div>
        @elseif ($docType === 'video')
            <!-- I. THUMBNAIL & SUMBER VIDEO -->
            <div class="section-box">
                <h3 class="section-box-title">I. Sumber &amp; Pratinjau Video:</h3>
                <p style="margin: 0 0 8px 0; font-size: 10.5pt;">
                    <strong>Platform:</strong> {{ $video->is_instagram ? 'Instagram Reel/Post' : 'YouTube' }}<br>
                    <strong>Tautan:</strong> {{ $video->is_instagram ? 'https://www.instagram.com/p/' . $video->youtube_id . '/' : 'https://www.youtube.com/watch?v=' . $video->youtube_id }}
                </p>
                @if ($video->thumbnail_url)
                    <div class="thumb-preview-wrap">
                        <img src="{{ $video->thumbnail_url }}" alt="Thumbnail Video" class="thumb-preview-img">
                    </div>
                @endif
            </div>

            <!-- II. RINGKASAN & SIGNATURE BLOCK -->
            <div class="sig-group-wrap">
                <div class="section-box">
                    <h3 class="section-box-title">II. Ringkasan / Catatan Video:</h3>
                    <p class="summary-text">
                        {{ filled(trim($video->ringkasan ?? '')) ? trim($video->ringkasan) : '(Tidak ada catatan ringkasan)' }}
                    </p>
                </div>
        @else
            <!-- I. THUMBNAIL -->
            <div class="section-box">
                <h3 class="section-box-title">I. Thumbnail (Gambar Utama):</h3>
                @if ($post->thumbnail)
                    <div class="thumb-preview-wrap">
                        <img src="{{ asset('storage/post/thumbnail/' . $post->thumbnail) }}" alt="Thumbnail Preview" class="thumb-preview-img">
                    </div>
                @else
                    <p style="margin: 0; font-style: italic; font-size: 10pt; color: #64748b;">(Tidak ada gambar thumbnail)</p>
                @endif
            </div>

            <!-- II. RINGKASAN -->
            <div class="section-box">
                <h3 class="section-box-title">II. Ringkasan Konten:</h3>
                @php
                    $rawRingkasan = !empty(trim($post->ringkasan ?? '')) ? $post->ringkasan : $post->isi;
                    $cleanRingkasan = trim(html_entity_decode(strip_tags($rawRingkasan ?? '')));
                @endphp
                <p class="summary-text">
                    {{ $cleanRingkasan ?: 'Belum ada ringkasan teks untuk publikasi ini.' }}
                </p>
            </div>

            <!-- III. DESKRIPSI -->
            <div class="section-box">
                <h3 class="section-box-title">III. Deskripsi Konten (Isi Lengkap):</h3>
                <div class="summary-text">
                    {!! $post->isi ?: '<em style="color: #64748b;">(Tidak ada isi deskripsi)</em>' !!}
                </div>
            </div>

            <!-- IV. GALERI -->
            <div class="section-box">
                <h3 class="section-box-title">IV. Galeri Foto Lampiran:</h3>
                @if ($post->galeri && $post->galeri->count() > 0)
                    <div class="gallery-print-grid">
                        @foreach ($post->galeri as $gal)
                            <img src="{{ asset('storage/post/galeri/' . $gal->gambar) }}" alt="Foto Galeri" class="gallery-print-img">
                        @endforeach
                    </div>
                @else
                    <p style="margin: 0; font-style: italic; font-size: 10pt; color: #64748b;">(Tidak ada foto galeri lampiran)</p>
                @endif
            </div>

            <!-- V. HASHTAG & SIGNATURE BLOCK (KEEP TOGETHER FOR PRINT) -->
            <div class="sig-group-wrap">
                <!-- V. HASHTAG -->
                <div class="section-box">
                    <h3 class="section-box-title">V. Hashtag (Tag Konten):</h3>
                    @if ($post->hashtags && $post->hashtags->count() > 0)
                        <div class="hashtag-print-list">
                            @foreach ($post->hashtags as $hTag)
                                <span class="hashtag-badge">#{{ $hTag->hashtag }}</span>
                            @endforeach
                        </div>
                    @else
                        <p style="margin: 0; font-style: italic; font-size: 10pt; color: #64748b;">(Tidak ada hashtag / tagar)</p>
                    @endif
                </div>
        @endif

            <!-- SIGNATURE BLOCK FOR KEPALA BALAI & ADMIN -->
            <div class="sig-container">
                <table class="sig-table">
                    <tr class="sig-header-row">
                        <td class="sig-col">
                            Menyetujui,<br>
                            <strong>Kepala Balai Pelatihan Koperasi dan Usaha Kecil<br>Provinsi Kalimantan Selatan,</strong>
                        </td>
                        <td class="sig-col">
                            Banjarbaru, {{ date('d F Y') }}<br>
                            <strong>Pembuat / Pengusul Konten,</strong>
                        </td>
                    </tr>
                    <tr class="sig-space-row">
                        <td colspan="2" style="height: 60px;"></td>
                    </tr>
                    <tr class="sig-name-row">
                        <td class="sig-col">
                            <p class="sig-name">{{ $kepalaBalai->nama ?? 'H. Ahmad Syarif, S.E., M.Si' }}</p>
                            <p class="sig-nip">NIP. {{ $kepalaBalai->nip ?? '19750812 200212 1 003' }}</p>
                        </td>
                        <td class="sig-col">
                            <p class="sig-name">{{ $docItem->user?->pegawai?->nama ?? ($docItem->user?->name ?? 'Admin Website') }}</p>
                            <p class="sig-nip">
                                @if ($docItem->user?->pegawai?->nip)
                                    NIP. {{ $docItem->user->pegawai->nip }}
                                @else
                                    Admin Control Panel Website
                                @endif
                            </p>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const kopText = document.querySelector('.kop-text');
            const kopLogo = document.querySelector('.kop-logo');
            if (kopText && kopLogo) {
                const syncLogoHeight = () => {
                    const targetHeight = kopText.offsetHeight;
                    if (targetHeight > 0) {
                        kopLogo.style.height = targetHeight + 'px';
                    }
                };
                syncLogoHeight();
                window.addEventListener('beforeprint', syncLogoHeight);
            }
        });
    </script>

</body>

</html>
