<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رسالة جديدة</title>
</head>
<body style="margin:0;padding:0;background-color:#f3f4f6;font-family:'Segoe UI',Tahoma,Arial,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f3f4f6;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e5e7eb;">
                    <tr>
                        <td style="background:linear-gradient(135deg,#b86a7f,#9f5768);padding:28px 32px;color:#ffffff;text-align:center;">
                            <h1 style="margin:0;font-size:22px;">📬 رسالة جديدة من الموقع</h1>
                            <p style="margin:8px 0 0;font-size:14px;opacity:0.9;">Hadeel Abed | Portfolio</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;color:#374151;line-height:1.8;">
                                <tr>
                                    <td style="padding:8px 0;width:140px;font-weight:bold;color:#6b7280;">الاسم:</td>
                                    <td style="padding:8px 0;">{{ $contactMessage->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;font-weight:bold;color:#6b7280;">البريد الإلكتروني:</td>
                                    <td style="padding:8px 0;"><a href="mailto:{{ $contactMessage->email }}" style="color:#a85b6f;">{{ $contactMessage->email }}</a></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;font-weight:bold;color:#6b7280;">الموضوع:</td>
                                    <td style="padding:8px 0;">{{ $contactMessage->subject ?: 'بدون موضوع' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;font-weight:bold;color:#6b7280;">الرسالة:</td>
                                    <td style="padding:8px 0;">{{ $contactMessage->message }}</td>
                                </tr>
                            </table>
                            <div style="margin-top:24px;padding:16px;background-color:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;text-align:center;">
                                <a href="{{ url('/admin/messages') }}" style="display:inline-block;background-color:#16a34a;color:#ffffff;padding:12px 28px;border-radius:10px;text-decoration:none;font-size:14px;font-weight:bold;">
                                    ⬅️ عرض الرسالة في لوحة التحكم
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 32px;background-color:#f9fafb;text-align:center;font-size:12px;color:#9ca3af;">
                            أُرسلت تلقائياً من موقع portfolio — لا ترد على هذا البريد مباشرة.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>