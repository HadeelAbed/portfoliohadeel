<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>رد من هديل عبد</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f7;font-family:'Segoe UI',Tahoma,Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f7;padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background-color:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.06);">
                    <tr>
                        <td style="background:linear-gradient(135deg, #b86a7f, #8f4d60);padding:28px 30px;color:#ffffff;">
                            <h1 style="margin:0;font-size:22px;font-weight:700;">Ré 👍</h1>
                            <p style="margin:6px 0 0;font-size:14px;opacity:0.9;">Hadeel Abed | Portfolio</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px;">
                            <p style="margin:0 0 6px;font-size:15px;color:#374151;">
                                مرحباً <strong>{{ $contactMessage->name }}</strong>،
                            </p>
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.8;color:#4b5563;">
                                شكراً لتواصلك معي بخصوص "{{ $contactMessage->subject ?: 'رسالتك' }}". إليك ردّي:
                            </p>

                            <div style="background-color:#fbf1f2;border-right:4px solid #b86a7f;padding:18px 20px;border-radius:10px;margin:0 0 24px;font-size:15px;line-height:1.9;color:#1f2937;white-space:pre-wrap;">
                                {{ $replyMessage }}
                            </div>

                            <p style="margin:0 0 24px;font-size:14px;line-height:1.8;color:#6b7280;">
                                للمتابعة يمكنك الرد على هذا البريد مباشرة، أو التواصل عبر واتساب:
                            </p>

                            <a href="https://wa.me/972594875014" style="display:inline-block;background-color:#25d366;color:#ffffff;text-decoration:none;padding:12px 28px;border-radius:8px;font-size:15px;font-weight:600;">التواصل عبر واتساب</a>

                            <hr style="border:none;border-top:1px solid #e5e7eb;margin:30px 0 18px;">

                            <p style="margin:0;font-size:13px;color:#9ca3af;">
                                مع تحياتي،<br>
                                هديل عبد
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>