<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $subject }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f1ec;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#2a2420;">

    <!-- Preheader (hidden preview text) -->
    <div style="display:none;max-height:0;overflow:hidden;mso-hide:all;">
        {{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $replyMessage)), 100) }}
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f1ec;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;">

                    <!-- Brand header -->
                    <tr>
                        <td align="center" style="padding-bottom:24px;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding-right:10px;vertical-align:middle;">
                                        <div style="width:34px;height:34px;line-height:34px;text-align:center;background:#141210;color:#c9a15c;border-radius:8px;font-size:16px;">&#9670;</div>
                                    </td>
                                    <td style="vertical-align:middle;">
                                        <span style="font-family:Georgia,'Times New Roman',serif;font-size:18px;font-weight:700;letter-spacing:3px;color:#141210;">NAS DIGITAL</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Main card -->
                    <tr>
                        <td>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border:1px solid #e6e0d6;border-radius:14px;overflow:hidden;">
                                <!-- Gold top accent -->
                                <tr>
                                    <td style="height:4px;background:linear-gradient(90deg,#b08d47,#d9bd85,#c9a15c);font-size:0;line-height:0;">&nbsp;</td>
                                </tr>

                                <tr>
                                    <td style="padding:36px 40px 12px 40px;">
                                        <h1 style="margin:0 0 6px 0;font-family:Georgia,'Times New Roman',serif;font-size:24px;font-weight:600;color:#141210;">
                                            Hi {{ $submission->name }},
                                        </h1>
                                        <p style="margin:0;font-size:14px;color:#7a7268;">
                                            Thank you for contacting Nas Digital. Here is a reply to your message:
                                        </p>
                                    </td>
                                </tr>


                                <!-- Reply body -->
                                <tr>
                                    <td style="padding:20px 40px 8px 40px;">
                                        <div style="background:#faf8f4;border:1px solid #eee7db;border-left:3px solid #c9a15c;border-radius:10px;padding:22px 24px;font-size:15px;line-height:1.75;color:#3a332c;white-space:pre-wrap;">
{{ $replyMessage }}
                                        </div>
                                    </td>
                                </tr>

                                <!-- Original message -->
                                <tr>
                                    <td style="padding:16px 40px 28px 40px;">
                                        <div style="border-top:1px dashed #e6e0d6;padding-top:18px;">
                                            <p style="margin:0 0 10px 0;font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#9a9188;">
                                                Your original message &middot; {{ $submission->created_at->format('F d, Y') }}
                                            </p>
                                            <p style="margin:0 0 4px 0;font-size:13px;color:#57504a;"><strong>Subject:</strong> {{ $submission->subject }}</p>
                                            <p style="margin:0;font-size:13px;color:#7a7268;line-height:1.65;white-space:pre-wrap;">{{ \Illuminate\Support\Str::limit($submission->message, 400) }}</p>
                                        </div>
                                    </td>
                                </tr>

                                <!-- CTA -->
                                <tr>
                                    <td style="padding:0 40px 36px 40px;" align="left">
                                        <a href="https://nasdigital.uk" style="display:inline-block;background:#141210;color:#c9a15c;text-decoration:none;font-size:13px;font-weight:700;letter-spacing:1px;padding:13px 28px;border-radius:8px;">
                                            VISIT NASDIGITAL.UK
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Signature -->
                    <tr>
                        <td align="center" style="padding:24px 16px 8px 16px;">
                            <p style="margin:0 0 4px 0;font-size:13px;font-weight:600;color:#3a332c;">
                                Mr. Nasir &middot; Nas Digital
                            </p>
                            <p style="margin:0 0 16px 0;font-size:12px;color:#9a9188;">
                                {{ config('mail.from.address') }} &middot; <a href="https://nasdigital.uk" style="color:#b08d47;text-decoration:none;">nasdigital.uk</a>
                            </p>
                            <p style="margin:0;font-size:11px;color:#b3aca2;line-height:1.6;">
                                You are receiving this email because you submitted the contact form at nasdigital.uk.<br>
                                &copy; {{ now()->format('Y') }} Nas Digital. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
