<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name') }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0c8854 0%, #8cc14f 100%); color: white; padding: 30px; text-align: center;">
                            <h1 style="margin: 0; font-size: 24px;">@yield('header', 'RefrigAir Expo 2026')</h1>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td style="padding: 30px;">
                            @yield('content')
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 20px; text-align: center; color: #6b7280; font-size: 14px; border-top: 1px solid #e5e7eb;">
                            <p style="margin: 0;">Cet email a été envoyé automatiquement.</p>
                            <p style="margin: 10px 0 0 0;">
                                Contact: <a href="mailto:contact@refrigairexpo.com" style="color: #3b82f6;">contact@refrigairexpo.com</a>
                            </p>
                            <p style="margin: 10px 0 0 0; font-size: 12px;">&copy; {{ date('Y') }} RefrigAir Expo</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>