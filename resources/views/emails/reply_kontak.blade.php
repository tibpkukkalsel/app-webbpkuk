<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $balasan->subjek_balasan ?? 'Balasan Pesan' }}</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f1f5f9;">
    @php
        $identitas = \App\Models\Identitas::all();
        $logoPrimary = $identitas->firstWhere('nama', 'Logo Website Primary') ?? $identitas->firstWhere('nama', 'Logo Pemprov') ?? $identitas->firstWhere('nama', 'Logo Website');
        $logoPrimaryPath = ($logoPrimary && file_exists(public_path('storage/header/' . $logoPrimary->keterangan)))
            ? public_path('storage/header/' . $logoPrimary->keterangan) : null;
        $logoSrc = (isset($message) && $logoPrimaryPath) ? $message->embed($logoPrimaryPath) : null;
    @endphp

    @include('emails.partials.reply_kontak_card', [
        'kontak' => $kontak,
        'balasan' => $balasan,
        'logoSrc' => $logoSrc,
    ])
</body>

</html>
