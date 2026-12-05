@php
    $alamatText = $alamatText
        ?? \App\Models\Identitas::where('nama', 'Alamat')->first()?->keterangan
        ?? 'Jl. Ahmad Yani KM. 18.200 Kec. Liang Anggang Kota Banjarbaru, Kalimantan Selatan';
@endphp

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f1f5f9; padding: 24px 12px; font-family: 'Segoe UI', Helvetica, Arial, sans-serif; color: #1e293b;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 620px; width: 100%; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden;">
                {{-- Header --}}
                <tr>
                    <td style="background-color: #0f172a; padding: 32px 24px; text-align: center; color: #ffffff;">
                        @if(!empty($logoSrc))
                            <div style="text-align: center; margin-bottom: 14px;">
                                <img src="{{ $logoSrc }}" alt="Logo Balatkop-UK" style="max-height: 52px; width: auto; margin: 0 auto; display: inline-block; vertical-align: middle;">
                            </div>
                        @endif

                        <div style="margin-bottom: 10px;">
                            <span style="display: inline-block; background-color: #1e293b; border: 1px solid #334155; color: #ffffff; font-size: 12px; font-weight: 700; letter-spacing: 0.5px; text-transform: lowercase; padding: 5px 18px; border-radius: 20px;">balatkopuk.kalselprov.go.id</span>
                        </div>

                        <h1 style="margin: 0 0 6px 0; font-size: 20px; font-weight: 800; color: #ffffff; letter-spacing: 0.5px; text-transform: uppercase;">BALASAN PESAN HELPDESK</h1>
                        <p style="margin: 0; font-size: 13px; color: #cbd5e1; font-weight: 500;">Balai Pelatihan Koperasi dan Usaha Kecil Prov. Kalsel</p>
                    </td>
                </tr>

                {{-- Body --}}
                <tr>
                    <td style="padding: 32px 28px; background-color: #ffffff;">
                        <div style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 16px;">Yth. {{ $kontak->nama }},</div>

                        <p style="font-size: 14px; color: #334155; margin: 0 0 24px 0; line-height: 1.6;">
                            Terima kasih telah menghubungi Helpdesk Resmi Balatkop-UK Provinsi Kalimantan Selatan. Berikut adalah
                            tanggapan resmi dari pesan/pertanyaan yang Anda sampaikan:
                        </p>

                        {{-- Reply Box --}}
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #0d9488; border-radius: 8px; margin-bottom: 24px;">
                            <tr>
                                <td style="padding: 20px;">
                                    <div style="font-size: 12px; font-weight: 800; color: #0d9488; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 10px;">Tanggapan Admin Helpdesk</div>
                                    <div style="font-size: 15px; color: #0f172a; line-height: 1.65;">{!! nl2br(e($balasan->pesan_balasan)) !!}</div>
                                </td>
                            </tr>
                        </table>

                        {{-- Original Message Box --}}
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border: 1px dashed #cbd5e1; border-radius: 10px;">
                            <tr>
                                <td style="padding: 16px 20px; font-size: 13px; color: #64748b;">
                                    <div style="font-weight: 700; color: #475569; margin-bottom: 6px;">Pesan Anda Sebelumnya:</div>
                                    <div style="font-style: italic; color: #334155; margin-bottom: 8px;">"{{ $kontak->pesan }}"</div>
                                    <div style="font-size: 11px; color: #94a3b8;">
                                        Subjek: {{ $kontak->subjek }} &bull; Waktu Kirim:
                                        {{ $kontak->created_at ? $kontak->created_at->timezone('Asia/Makassar')->format('d M Y H:i') : '-' }} WITA
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td style="background-color: #f8fafc; padding: 20px 28px; text-align: center; border-top: 1px solid #e2e8f0; font-size: 12px; color: #64748b;">
                        <div style="font-weight: 700; color: #1e293b; margin-bottom: 4px;">UPTD Balai Pelatihan Koperasi dan Usaha Kecil Prov. Kalsel</div>
                        <div style="margin-bottom: 8px; line-height: 1.4;">{{ $alamatText }}</div>
                        <div style="font-size: 11px; color: #94a3b8;">Email ini dikirimkan melalui Layanan Helpdesk Resmi Balatkop-UK Kalsel.</div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
