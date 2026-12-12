<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New portfolio message</title>
</head>

<body style="margin:0;padding:0;background:#f3efe8;font-family:Arial,Helvetica,sans-serif;color:#171717;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background:#f3efe8;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e6dcc3;">

                    {{-- Header --}}
                    <tr>
                        <td style="background:#0b0b0b;padding:20px 28px;">
                            <span
                                style="font-family:Georgia,'Times New Roman',serif;font-size:22px;font-weight:bold;color:#e6cf9a;">
                                {{ config('portfolio.initials') }}<span style="color:#c9a55c;">.</span>
                            </span>
                            <span style="color:#a8a39a;font-size:13px;margin-left:10px;">New message from your
                                portfolio</span>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:28px;">
                            <h1
                                style="margin:0 0 20px;font-family:Georgia,'Times New Roman',serif;font-size:22px;color:#171717;">
                                {{ $data['subject'] }}
                            </h1>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="font-size:14px;margin-bottom:20px;">
                                <tr>
                                    <td style="padding:6px 0;color:#6b6b6b;width:80px;">From</td>
                                    <td style="padding:6px 0;font-weight:bold;">{{ $data['name'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;color:#6b6b6b;">Email</td>
                                    <td style="padding:6px 0;">
                                        <a href="mailto:{{ $data['email'] }}"
                                            style="color:#8a6f3f;">{{ $data['email'] }}</a>
                                    </td>
                                </tr>
                            </table>

                            <p
                                style="margin:0 0 8px;font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#8a6f3f;">
                                Message</p>
                            <div
                                style="border-left:3px solid #c9a55c;background:#faf7f0;padding:14px 16px;font-size:15px;line-height:1.6;">
                                {!! nl2br(e($data['message'])) !!}
                            </div>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:16px 28px;background:#faf7f0;font-size:12px;color:#6b6b6b;">
                            Sent from the contact form on your portfolio website. Reply to this email to answer
                            {{ $data['name'] }} directly.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>