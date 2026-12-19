@php
    /** @var \App\Models\ContactMessage $contactMessage */
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message</title>
</head>
<body style="margin:0;padding:24px;background:#FAFAF8;font-family:Arial,sans-serif;color:#141414;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:720px;margin:0 auto;background:#ffffff;border-radius:18px;overflow:hidden;border:1px solid rgba(20,20,20,0.08);">
        <tr>
            <td style="padding:28px 32px;background:linear-gradient(135deg,#141414,#2C2C2C);color:#ffffff;">
                <div style="font-size:12px;font-weight:700;letter-spacing:0.16em;text-transform:uppercase;opacity:0.8;">KM Explore</div>
                <h1 style="margin:12px 0 0;font-size:28px;line-height:1.25;">New Contact Inquiry</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:32px;">
                <p style="margin:0 0 24px;font-size:15px;line-height:1.8;color:#52636c;">
                    A new message was submitted through the public contact form.
                </p>

                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:separate;border-spacing:0 12px;">
                    <tr>
                        <td style="width:140px;font-weight:700;color:#141414;">Message ID</td>
                        <td style="color:#52636c;">#{{ $contactMessage->id }}</td>
                    </tr>
                    <tr>
                        <td style="width:140px;font-weight:700;color:#141414;">Name</td>
                        <td style="color:#52636c;">{{ $contactMessage->name }}</td>
                    </tr>
                    <tr>
                        <td style="width:140px;font-weight:700;color:#141414;">Email</td>
                        <td style="color:#52636c;">{{ $contactMessage->email }}</td>
                    </tr>
                    <tr>
                        <td style="width:140px;font-weight:700;color:#141414;">Subject</td>
                        <td style="color:#52636c;">{{ $contactMessage->subject }}</td>
                    </tr>
                    <tr>
                        <td style="width:140px;font-weight:700;color:#141414;vertical-align:top;">Message</td>
                        <td style="color:#52636c;line-height:1.8;white-space:pre-line;">{{ $contactMessage->message }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
