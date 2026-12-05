@php
    $errorFaviconUrl = file_exists(public_path('admins/images/logos/favicon.png'))
        ? asset('admins/images/logos/favicon.png')
        : asset('favicon.ico');

    try {
        if (class_exists(\App\Models\Identitas::class)) {
            $shortcut = \App\Models\Identitas::where('nama', 'Logo Shortcut')->first();
            if ($shortcut && !empty($shortcut->keterangan) && file_exists(public_path('storage/header/' . $shortcut->keterangan))) {
                $errorFaviconUrl = asset('storage/header/' . $shortcut->keterangan) . '?v=' . ($shortcut->updated_at?->timestamp ?? '1');
            }
        }
    } catch (\Throwable $e) {
        // Keep static fallback icon if database is unavailable
    }
@endphp
<link rel="icon" type="image/png" href="{{ $errorFaviconUrl }}" />
<link rel="shortcut icon" type="image/png" href="{{ $errorFaviconUrl }}" />
