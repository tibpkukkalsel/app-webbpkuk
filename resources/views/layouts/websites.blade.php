<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $heroImages = [];
        $fallbackImages = [
            'https://images.unsplash.com/photo-1577495508048-b635879837f1?q=80&w=1920&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1920&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1920&auto=format&fit=crop',
        ];

        if (isset($heroBanners) && count($heroBanners) > 0) {
            $heroImages = $heroBanners->map(fn($b) => asset('storage/hero-banner/' . $b->gambar))->toArray();
        } else {
            $heroImages = $fallbackImages;
        }

        $siteName = 'Balatkop-UK Prov. Kalsel';
        $siteBrand = 'Balatkop-UK Prov. Kalsel';
        $siteNameFull = isset($identitas)
            ? ($identitas->firstWhere('nama', 'Title Website')?->keterangan ?? 'Balai Pelatihan Koperasi dan Usaha Kecil Prov. Kalsel')
            : 'Balai Pelatihan Koperasi dan Usaha Kecil Prov. Kalsel';
            
        $defaultDesc =
            'Website Resmi Balai Pelatihan Koperasi dan Usaha Kecil (Balatkop-UK) Provinsi Kalimantan Selatan. Informasi diklat, sewa fasilitas, dan layanan UMKM Kalsel.';

        $defaultLogo = null;
        if (isset($identitas)) {
            $logoItem = $identitas->firstWhere('nama', 'Logo Provinsi')
                ?? $identitas->firstWhere('nama', 'Logo Pemprov')
                ?? $identitas->firstWhere('nama', 'Logo Website Primary')
                ?? $identitas->firstWhere('nama', 'Logo Website Secondary')
                ?? $identitas->firstWhere('nama', 'Logo Website')
                ?? $identitas->firstWhere('nama', 'Logo Shortcut');
            if ($logoItem && !empty($logoItem->keterangan)) {
                $defaultLogo = asset('storage/header/' . $logoItem->keterangan);
            }
        }

        // Professional Frontend Page Title Generator
        $yieldTitle = trim($__env->yieldContent('title'));

        if (!empty($yieldTitle) && $yieldTitle !== 'Beranda') {
            $metaTitle = $yieldTitle . ' | ' . $siteBrand;
        } elseif (isset($post) && !empty($post->judul)) {
            $metaTitle = $post->judul . ' | ' . $siteBrand;
        } elseif (isset($agenda) && !empty($agenda->nama)) {
            $metaTitle = $agenda->nama . ' - Jadwal Pelatihan | ' . $siteBrand;
        } elseif (stripos($siteNameFull, 'Balai Pelatihan Koperasi') !== false) {
            $metaTitle = $siteNameFull;
        } else {
            $metaTitle = 'Balai Pelatihan Koperasi dan Usaha Kecil (Balatkop-UK) Prov. Kalsel';
        }

        $defaultShareImage = file_exists(public_path('images/og-beranda.jpg'))
            ? asset('images/og-beranda.jpg') . '?v=' . filemtime(public_path('images/og-beranda.jpg'))
            : $defaultLogo;

        $yieldOgImage = trim($__env->yieldContent('og_image'));
        $isDefaultShareImage = false;

        // Dynamic Meta Description & Image
        if (isset($post)) {
            $rawSummary = !empty(trim($post->ringkasan ?? ''))
                ? $post->ringkasan
                : (!empty(trim($post->isi ?? ''))
                    ? $post->isi
                    : $post->judul);
            
            $datePrefix = $post->created_at ? $post->created_at->format('d/m/Y') . ' - ' : '';
            $metaDesc = $datePrefix . Str::limit(strip_tags($rawSummary), 150);

            if (!empty($post->thumbnail)) {
                $metaImage = asset('storage/post/thumbnail/' . $post->thumbnail);
            } elseif ($post->galeri && $post->galeri->first()?->gambar) {
                $metaImage = asset('storage/post/galeri/' . $post->galeri->first()->gambar);
            } else {
                $metaImage = $defaultShareImage;
                $isDefaultShareImage = file_exists(public_path('images/og-beranda.jpg'));
            }
        } elseif (isset($agenda)) {
            $metaDesc = Str::limit(strip_tags($agenda->deskripsi ?? $agenda->nama), 150);
            $metaImage = !empty($yieldOgImage) ? $yieldOgImage : $defaultShareImage;
            $isDefaultShareImage = empty($yieldOgImage) && file_exists(public_path('images/og-beranda.jpg'));
        } else {
            $metaDesc = $defaultDesc;
            $metaImage = !empty($yieldOgImage) ? $yieldOgImage : $defaultShareImage;
            $isDefaultShareImage = empty($yieldOgImage) && file_exists(public_path('images/og-beranda.jpg'));
        }
    @endphp

    <!-- Preload Hero Image Pertama Agar Tampil Seketika / Cepat -->
    @if(!empty($heroImages))
        <link rel="preload" as="image" href="{{ $heroImages[0] }}">
    @endif

    <title>{!! $metaTitle !!}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $shortcut = isset($identitas) ? $identitas->firstWhere('nama', 'Logo Shortcut') : null;
        $shortcutUrl = $shortcut && $shortcut->keterangan
            ? asset('storage/header/' . $shortcut->keterangan) . '?v=' . ($shortcut->updated_at?->timestamp ?? '1')
            : null;
    @endphp
    @if ($shortcutUrl)
        <link rel="icon" type="image/png" href="{{ $shortcutUrl }}" />
        <link rel="shortcut icon" type="image/png" href="{{ $shortcutUrl }}" />
    @endif
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="{{ url()->current() }}">

    @php
        $telInfo = isset($identitas) ? $identitas->firstWhere('nama', 'Telepon')?->keterangan : null;
        $emailInfo = isset($identitas) ? $identitas->firstWhere('nama', 'Email')?->keterangan : null;
        $alamatInfo = isset($identitas) ? $identitas->firstWhere('nama', 'Alamat')?->keterangan : null;
        $igLink = isset($identitas) ? ($identitas->firstWhere('nama', 'Instagram')?->link ?: $identitas->firstWhere('nama', 'instagram')?->link) : null;

        $orgSchema = [
            '@type' => 'GovernmentOrganization',
            '@id' => url('/') . '#organization',
            'name' => 'Balai Pelatihan Koperasi dan Usaha Kecil Provinsi Kalimantan Selatan',
            'alternateName' => [
                'Balatkop Kalsel',
                'Balatkop-UK Kalsel',
                'Balatkop-UK Prov. Kalsel',
            ],
            'url' => url('/'),
            'description' => $defaultDesc,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $alamatInfo ?: 'Jl. Ahmad Yani KM. 18.200 Kec. Liang Anggang',
                'addressLocality' => 'Banjarbaru',
                'addressRegion' => 'Kalimantan Selatan',
                'postalCode' => '70722',
                'addressCountry' => 'ID',
            ],
            'parentOrganization' => [
                '@type' => 'GovernmentOrganization',
                'name' => 'Dinas Koperasi dan Usaha Kecil dan Menengah Provinsi Kalimantan Selatan',
            ],
        ];

        if ($defaultLogo) {
            $orgSchema['logo'] = $defaultLogo;
        }
        if ($telInfo) {
            $orgSchema['telephone'] = $telInfo;
        }
        if ($emailInfo) {
            $orgSchema['email'] = $emailInfo;
        }
        if ($igLink) {
            $orgSchema['sameAs'] = [$igLink];
        }

        $websiteSchema = [
            '@type' => 'WebSite',
            '@id' => url('/') . '#website',
            'url' => url('/'),
            'name' => 'Balatkop-UK Prov. Kalsel',
            'alternateName' => [
                'Balai Pelatihan Koperasi dan Usaha Kecil Provinsi Kalimantan Selatan',
                'Balatkop Kalsel',
                'Balatkop-UK Kalsel',
            ],
            'publisher' => ['@id' => url('/') . '#organization'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('/informasi') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];

        $jsonLdGraph = [$orgSchema, $websiteSchema];

        if (isset($post) && !empty($post->judul)) {
            $articleSchema = [
                '@type' => 'NewsArticle',
                'headline' => $post->judul,
                'description' => $metaDesc,
                'mainEntityOfPage' => url()->current(),
                'publisher' => ['@id' => url('/') . '#organization'],
            ];
            if ($metaImage) {
                $articleSchema['image'] = [$metaImage];
            }
            if ($post->created_at) {
                $articleSchema['datePublished'] = $post->created_at->timezone('Asia/Makassar')->toIso8601String();
            }
            if ($post->updated_at) {
                $articleSchema['dateModified'] = $post->updated_at->timezone('Asia/Makassar')->toIso8601String();
            }
            $jsonLdGraph[] = $articleSchema;
        } elseif (isset($agenda) && !empty($agenda->nama)) {
            $eventSchema = [
                '@type' => 'Event',
                'name' => $agenda->nama,
                'description' => $metaDesc,
                'organizer' => ['@id' => url('/') . '#organization'],
            ];
            if (!empty($agenda->tgl_awal)) {
                $eventSchema['startDate'] = $agenda->tgl_awal;
            }
            if (!empty($agenda->tgl_akhir)) {
                $eventSchema['endDate'] = $agenda->tgl_akhir;
            }
            if (!empty($agenda->tempat)) {
                $eventSchema['location'] = [
                    '@type' => 'Place',
                    'name' => $agenda->tempat,
                ];
            }
            $jsonLdGraph[] = $eventSchema;
        }

        $jsonLdOutput = json_encode([
            '@' . 'context' => 'https://schema.org',
            '@' . 'graph' => $jsonLdGraph,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    <script type="application/ld+json">{!! $jsonLdOutput !!}</script>

    <!-- OPEN GRAPH / WHATSAPP / FACEBOOK SHARE META TAGS -->
    <meta property="og:type" content="{{ isset($post) ? 'article' : 'website' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    @if ($metaImage)
        <meta property="og:image" content="{{ $metaImage }}">
        <meta property="og:image:secure_url" content="{{ $metaImage }}">
        @if ($isDefaultShareImage)
            <meta property="og:image:type" content="image/jpeg">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
        @endif
        <meta property="og:image:alt" content="{{ $metaTitle }}">
    @endif
    <meta property="og:site_name" content="{{ $siteName }}">
    @if (isset($post) && $post->created_at)
        <meta property="article:published_time" content="{{ $post->created_at->toIso8601String() }}">
    @endif

    <!-- TWITTER / X CARD META TAGS -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    @if ($metaImage)
        <meta name="twitter:image" content="{{ $metaImage }}">
    @endif

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:ital,wght@0,600;0,700;1,600&family=Montserrat:wght@800;900&display=swap"
        rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tabler Icons for icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="{{ asset('websites/css/style.css') }}?v={{ time() }}">
    @stack('styles')
</head>

<body>

    <!-- Sticky Header Navigation -->
    @include('layouts.header')

    <!-- Main Dynamic Content -->
    @yield('content')

    <!-- Site Footer -->
    @include('layouts.footer')

    <!-- Modal Portal Layanan Lainnya (Beranda & Navigasi Mobile) -->
    @include('layouts.partials.layanan-modal')

    <!-- Floating Accessibility Disability Widget & Chat Menu -->
    @include('layouts.partials.chat-widget')
    @include('layouts.partials.accessibility-widget')

    {{-- 
    <!-- Asisten AI Balatkop Floating Chatbot Widget (Aira) -->
    @include('layouts.partials.ai-chat-widget')
    --}}

    <script src="{{ asset('websites/js/script.js') }}?v={{ filemtime(public_path('websites/js/script.js')) }}"></script>
    @stack('scripts')
</body>

</html>
