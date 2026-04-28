<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 40px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); padding: 40px 30px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 32px;">MEGA SALE!</h1>
                            <p style="color: rgba(255,255,255,0.9); margin: 10px 0 0; font-size: 18px;">Limited time offers - Don't miss out!</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <p style="color: #333; font-size: 16px; line-height: 1.6;">
                                Hello <strong>{{ $subscriber->name }}</strong>,
                            </p>
                            <p style="color: #555; font-size: 15px; line-height: 1.8;">
                                Great news! Our biggest sale is here. Get amazing discounts on your favorite products!
                            </p>
                            <div style="background-color: #fff5f5; border-left: 4px solid #ff416c; padding: 20px; margin: 20px 0; border-radius: 4px;">
                                {!! nl2br(e($content)) !!}
                            </div>
                            <div style="text-align: center; margin: 30px 0;">
                                <div style="background-color: #fff3cd; border: 2px dashed #ffc107; border-radius: 8px; padding: 15px; display: inline-block;">
                                    <p style="margin: 0; color: #856404; font-size: 14px;">Hurry! This sale ends soon</p>
                                </div>
                            </div>
                            <table cellpadding="0" cellspacing="0" style="margin: 20px auto;">
                                <tr>
                                    <td style="background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); border-radius: 6px; padding: 14px 40px;">
                                        <a href="#" style="color: #ffffff; text-decoration: none; font-size: 16px; font-weight: bold;">Shop the Sale</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 20px 30px; text-align: center; border-top: 1px solid #eee;">
                            <p style="color: #999; font-size: 12px; margin: 0;">
                                You received this email because you are subscribed to our newsletter.
                            </p>
                            <p style="color: #999; font-size: 12px; margin: 5px 0 0;">
                                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
