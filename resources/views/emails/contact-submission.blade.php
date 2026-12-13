<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $submission->subject }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f1ec;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#2a2420;">

    <!-- Preheader (hidden preview text) -->
    <div style="display:none;max-height:0;overflow:hidden;mso-hide:all;">
        {{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $submission->name.' : '.$submission->message)), 100) }}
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
                                    <td style="padding:32px 40px 10px 40px;">
                                        <p style="margin:0 0 4px 0;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#b08d47;">
                                            New contact form submission
                                        </p>
                                        <h1 style="margin:0;font-family:Georgia,'Times New Roman',serif;font-size:22px;font-weight:600;color:#141210;">
                                            {{ $submission->subject }}
                                        </h1>
                                    </td>
                                </tr>

                                <!-- Sender card -->
                                <tr>
                                    <td style="padding:18px 40px 4px 40px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#faf8f4;border:1px solid #eee7db;border-left:3px solid #c9a15c;border-radius:10px;">
                                            <tr>
                                                <td style="padding:18px 22px;">
                                                    <p style="margin:0 0 6px 0;font-size:15px;font-weight:700;color:#141210;">{{ $submission->name }}</p>
                                                    <p style="margin:0;font-size:13px;">
                                                        <a href="mailto:{{ $submission->email }}" style="color:#b08d47;text-decoration:none;">{{ $submission->email }}</a>
                                                    </p>
                                                    <p style="margin:8px 0 0 0;font-size:11px;color:#9a9188;">
                                                        {{ $submission->created_at->format('F d, Y \a\t H:i') }}
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- Message body -->
                                <tr>
                                    <td style="padding:14px 40px 8px 40px;">
                                        <p style="margin:0 0 10px 0;font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#9a9188;">Message</p>
                                        <div style="background:#faf8f4;border:1px solid #eee7db;border-radius:10px;padding:22px 24px;font-size:15px;line-height:1.75;color:#3a332c;white-space:pre-wrap;">
{{ $submission->message }}
                                        </div>
                                    </td>
                                </tr>

                                <!-- Actions -->
                                <tr>
                                    <td style="padding:16px 40px 36px 40px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding-right:12px;">
                                                    <a href="mailto:{{ $submission->email }}?subject=Re%3A%20{{ rawurlencode($submission->subject) }}" style="display:inline-block;background:#141210;color:#c9a15c;text-decoration:none;font-size:13px;font-weight:700;letter-spacing:1px;padding:13px 28px;border-radius:8px;">
                                                        REPLY TO {{ strtoupper($submission->name) }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <a href="{{ url('/admin/contacts/'.$submission->id) }}" style="display:inline-block;background:transparent;color:#57504a;text-decoration:none;font-size:13px;font-weight:700;letter-spacing:1px;padding:13px 20px;border-radius:8px;border:1px solid #e6e0d6;">
                                                        OPEN IN ADMIN
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="padding:24px 16px 8px 16px;">
                            <p style="margin:0;font-size:11px;color:#b3aca2;line-height:1.6;">
                                You are receiving this because you are the site administrator of nasdigital.uk.<br>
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
