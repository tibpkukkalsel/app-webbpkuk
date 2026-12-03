<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Balatkop-UK Kalsel') }} - Login Admin</title>

        <link rel="shortcut icon" type="image/png" href="{{ asset('admins/images/logos/favicon.png') }}" />

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Dedicated Custom Login CSS -->
        <link rel="stylesheet" href="{{ asset('admins/css/login-custom.css') }}?v={{ filemtime(public_path('admins/css/login-custom.css')) }}">
    </head>
    <body>
        {{ $slot }}

        <!-- Dedicated Custom Login JS -->
        <script src="{{ asset('admins/js/login-custom.js') }}?v={{ filemtime(public_path('admins/js/login-custom.js')) }}"></script>
    </body>
</html>
