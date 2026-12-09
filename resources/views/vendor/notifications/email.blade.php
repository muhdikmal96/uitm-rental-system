<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'UiTM NR Accommodation Portal') }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #edf4f5; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; -webkit-font-smoothing: antialiased;">
@php
    $accentColor = match ($level ?? 'info') {
        'success' => '#059669',
        'error' => '#e11d48',
        default => '#0f766e',
    };
    $ctaBg = match ($level ?? 'info') {
        'success' => '#059669',
        'error' => '#e11d48',
        default => '#0d9488',
    };
@endphp

    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #edf4f5; padding: 36px 14px;">
        <tr>
            <td align="center">
                <!-- Main Branded Card -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 560px; background-color: #ffffff; border-radius: 20px; overflow: hidden; border: 1px solid #d1e3e5; box-shadow: 0 14px 34px rgba(6, 44, 48, 0.08);">

                    <!-- Teal Ocean Header Banner -->
                    <tr>
                        <td align="center" style="background-color: #062c30; background: linear-gradient(135deg, #062c30 0%, #0b4f56 100%); padding: 28px 24px 24px 24px; border-bottom: 3px solid #0fa3a8;">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin: 0 auto;">
                                <tr>
                                    <td align="center" style="background-color: #ffffff; padding: 8px 18px; border-radius: 12px;">
                                        <img src="{{ asset('images/uitm-logo.png') }}" alt="Universiti Teknologi MARA" style="height: 40px; max-width: 185px; object-fit: contain; display: block;">
                                    </td>
                                </tr>
                            </table>

                            <div style="font-size: 13px; font-weight: 800; letter-spacing: 0.8px; text-transform: uppercase; color: #ffffff; margin-top: 14px;">
                                Unit Residensi &amp; Hospitaliti Pelajar (URHP)
                            </div>
                            <div style="font-size: 12px; color: #99f6e4; margin-top: 3px; font-weight: 500;">
                                UiTM Melaka Branch &bull; Jasin Campus Accommodation Portal
                            </div>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 34px 32px 28px 32px;">
                            @if (!empty($greeting))
                                <h1 style="margin: 0 0 16px 0; font-size: 20px; font-weight: 800; color: #062c30; letter-spacing: -0.2px; line-height: 1.3;">
                                    {{ $greeting }}
                                </h1>
                            @endif

                            {{-- Intro Lines --}}
                            @foreach ($introLines as $line)
                                <p style="margin: 0 0 14px 0; font-size: 15px; line-height: 1.65; color: #334155;">
                                    {!! \Illuminate\Support\Str::inlineMarkdown($line) !!}
                                </p>
                            @endforeach

                            {{-- Action Button --}}
                            @isset($actionText)
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 26px 0 24px 0;">
                                    <tr>
                                        <td align="center">
                                            <a href="{{ $actionUrl }}" target="_blank" rel="noopener noreferrer"
                                                style="display: inline-block; background-color: {{ $ctaBg }}; color: #ffffff; font-size: 14px; font-weight: 700; text-decoration: none; padding: 13px 28px; border-radius: 12px; letter-spacing: 0.2px; box-shadow: 0 6px 16px rgba(13, 148, 136, 0.24);">
                                                {{ $actionText }}
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            @endisset

                            {{-- Outro Lines --}}
                            @foreach ($outroLines as $line)
                                <p style="margin: 0 0 12px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                                    {!! \Illuminate\Support\Str::inlineMarkdown($line) !!}
                                </p>
                            @endforeach

                            {{-- Sign-off --}}
                            <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid #e2eff0;">
                                <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #64748b;">
                                    @if (!empty($salutation))
                                        {!! nl2br(e($salutation)) !!}
                                    @else
                                        Warm regards,<br>
                                        <strong style="color: #062c30;">URHP Administration &bull; UiTM Jasin</strong>
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Quiet Footer -->
                    <tr>
                        <td align="center" style="background-color: #f6fafb; padding: 18px 24px; border-top: 1px solid #e2eff0;">
                            <div style="font-size: 12px; font-weight: 700; color: #0b4f56; margin-bottom: 4px;">
                                UiTM Non-Resident Housing Portal (URHP)
                            </div>
                            <div style="font-size: 11px; color: #64748b; line-height: 1.5;">
                                Universiti Teknologi MARA Cawangan Melaka Kampus Jasin, 77300 Merlimau, Melaka
                            </div>
                            <div style="font-size: 11px; color: #94a3b8; margin-top: 6px;">
                                &copy; {{ date('Y') }} UiTM URHP. Automated notification &mdash; please do not reply directly unless instructed.
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
