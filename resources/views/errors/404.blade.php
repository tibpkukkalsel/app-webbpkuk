<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tidak Ditemukan (404) | Balatkop-UK Prov. Kalsel</title>
    @include('errors.partials.favicon')
    <meta name="description" content="Halaman yang Anda cari tidak ditemukan. Mungkin URL salah atau halaman telah dipindahkan.">
    <meta name="robots" content="noindex, nofollow">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            overflow: hidden;
            background-color: #ffffff;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem;
        }

        .error-404-full-wrapper {
            max-width: 800px;
            width: 100%;
            text-align: center;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .error-404-img {
            max-width: 720px;
            max-height: 63vh;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
            margin: 0 auto -3.2rem auto;
        }

        .error-404-heading {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0284c7;
            letter-spacing: -0.5px;
            margin-top: 0;
            margin-bottom: 0.15rem;
            line-height: 1.2;
            position: relative;
            z-index: 2;
        }

        .error-404-desc {
            font-size: 0.9rem;
            line-height: 1.35;
            color: #64748b;
            max-width: 520px;
            margin: 0 auto 0.65rem auto;
            font-weight: 500;
            position: relative;
            z-index: 2;
        }

        .error-404-btn-group {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .btn-404-main {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff !important;
            border: none;
            padding: 9px 22px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.86rem;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.28);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .btn-404-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.4);
            background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
        }

        .btn-404-sub {
            background: #ffffff;
            color: #475569 !important;
            border: 1.5px solid #cbd5e1;
            padding: 9px 22px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.86rem;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .btn-404-sub:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            html, body {
                height: 100%;
                overflow-y: auto;
            }

            body {
                align-items: center;
                justify-content: center;
                padding: 1.25rem 1rem;
            }

            .error-404-full-wrapper {
                padding: 0;
            }

            .error-404-img {
                max-width: 100%;
                max-height: 42vh;
                margin: 0 auto -1.25rem auto;
            }

            .error-404-heading {
                font-size: 1.38rem;
                margin-bottom: 0.35rem;
                padding: 0 10px;
            }

            .error-404-desc {
                font-size: 0.86rem;
                line-height: 1.45;
                margin-bottom: 1.1rem;
                padding: 0 15px;
            }

            .error-404-btn-group {
                flex-direction: column;
                width: 100%;
                max-width: 320px;
                margin: 0 auto;
                gap: 10px;
            }

            .btn-404-main, .btn-404-sub {
                width: 100%;
                justify-content: center;
                padding: 10px 18px;
                font-size: 0.86rem;
                white-space: normal;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .error-404-img {
                max-height: 38vh;
                margin: 0 auto -0.85rem auto;
            }

            .error-404-heading {
                font-size: 1.25rem;
            }

            .error-404-desc {
                font-size: 0.82rem;
            }
        }
    </style>
</head>

<body>

    <div class="error-404-full-wrapper">
        <!-- FULL ILLUSTRATION (COMPACT HEIGHT) -->
        <img src="{{ asset('websites/images/404-illustration.jpg') }}" alt="Halaman Tidak Ditemukan - Balatkop-UK Kalsel" class="error-404-img">

        <!-- HEADING -->
        <h1 class="error-404-heading">Oops! Halaman Tidak Ditemukan...</h1>

        <!-- DESCRIPTION -->
        <p class="error-404-desc">
            Maaf, halaman yang Anda cari tidak tersedia, telah dipindahkan, atau sedang dalam pemeliharaan.
        </p>

        <!-- ACTION BUTTONS -->
        <div class="error-404-btn-group">
            <a href="{{ url('/') }}" class="btn-404-main">
                <i class="fa-solid fa-house"></i> Kembali ke Beranda
            </a>
            <button onclick="history.back()" class="btn-404-sub">
                <i class="fa-solid fa-arrow-left"></i> Halaman Sebelumnya
            </button>
        </div>
    </div>

</body>
</html>
