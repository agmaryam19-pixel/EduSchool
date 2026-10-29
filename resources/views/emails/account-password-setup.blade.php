<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue à EduSchool !</title>
</head>
<body style="margin:0; padding:0; background-color:#f6f1e7; font-family:Arial, Helvetica, sans-serif; color:#17324a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f6f1e7; padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%; max-width:600px; background-color:#ffffff; border:1px solid #e8e0d2; border-radius:12px;">
                    <tr>
                        <td style="padding:28px 32px; background-color:#122f47; border-radius:12px 12px 0 0; text-align:center;">
                            <p style="margin:0; color:#ffffff; font-size:22px; font-weight:bold;">EduSchool</p>
                            <p style="margin:8px 0 0; color:#d9b36c; font-size:12px; letter-spacing:1px;">GESTION SCOLAIRE</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 32px 28px;">
                            <h1 style="margin:0 0 18px; color:#122f47; font-size:26px; line-height:1.3;">Bienvenue à EduSchool !</h1>
                            <p style="margin:0 0 14px; font-size:16px; line-height:1.6;">Bonjour {{ $name }},</p>
                            <p style="margin:0 0 14px; font-size:15px; line-height:1.7;">Votre compte EduSchool a été créé. Pour commencer, choisissez votre mot de passe personnel en cliquant sur le bouton ci-dessous.</p>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:26px auto;">
                                <tr>
                                    <td align="center" style="border-radius:6px; background-color:#d9b36c;">
                                        <a href="{{ $url }}" style="display:inline-block; padding:14px 24px; border:1px solid #d9b36c; border-radius:6px; color:#122f47; font-size:15px; font-weight:bold; text-decoration:none;">Définir mon mot de passe</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:0 0 14px; color:#526577; font-size:14px; line-height:1.6;">Ce lien expire après {{ $expiration }} minutes. Si vous ne vous attendiez pas à recevoir cet e-mail, vous pouvez l’ignorer.</p>
                            <p style="margin:20px 0 0; color:#526577; font-size:13px; line-height:1.6;">Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :<br>
                                <a href="{{ $url }}" style="color:#2e8c84; word-break:break-all;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 32px; border-top:1px solid #eee7dc; text-align:center;">
                            <p style="margin:0; color:#7b8791; font-size:12px; line-height:1.5;">EduSchool — Plateforme de gestion scolaire</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
