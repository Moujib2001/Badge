<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue au RefrigAir Expo 2027</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, Helvetica, sans-serif; background-color: #f4f7fa;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f4f7fa; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 40px 30px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 32px; font-weight: bold;">🎉 RefrigAir Expo 2027</h1>
                            <p style="margin: 10px 0 0 0; color: #d1fae5; font-size: 16px;">Le rendez-vous incontournable des professionnels du froid et de la climatisation</p>
                        </td>
                    </tr>

                    <!-- Welcome Badge -->
                    <tr>
                        <td style="padding: 30px 30px 20px 30px; text-align: center;">
                            <div style="display: inline-block; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: #ffffff; padding: 12px 30px; border-radius: 25px; font-size: 18px; font-weight: bold;">✨ Inscription Confirmée ✨</div>
                        </td>
                    </tr>

                    <!-- Greeting -->
                    <tr>
                        <td style="padding: 20px 30px; text-align: center;">
                            <h2 style="margin: 0; color: #1f2937; font-size: 28px; font-weight: bold;">
                                Bienvenue, <span style="color: #10b981;">{{ $visitor->first_name }} {{ $visitor->last_name }}</span> !
                            </h2>
                        </td>
                    </tr>

                    <!-- Message -->
                    <tr>
                        <td style="padding: 0 30px 30px 30px; text-align: center; color: #4b5563; font-size: 16px; line-height: 1.6;">
                            <p style="margin: 0;">Nous sommes ravis de vous compter parmi nos participants ! Votre inscription au <strong style="color: #10b981;">RefrigAir Expo 2027</strong> a été confirmée avec succès.</p>
                        </td>
                    </tr>

                    <!-- QR Code Section -->
                    <tr>
                        <td style="padding: 0 30px 30px 30px;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); border-radius: 12px; padding: 30px; text-align: center;">
                                <tr>
                                    <td>
                                        <div style="font-size: 48px; margin-bottom: 15px;">🎫</div>
                                        <h3 style="margin: 0 0 10px 0; color: #1f2937; font-size: 22px; font-weight: bold;">Votre Badge d'Accès</h3>
                                        <p style="margin: 0 0 20px 0; color: #6b7280; font-size: 14px;">Présentez ce QR Code à l'entrée pour récupérer votre badge</p>
                                        
                                        <div style="background: #ffffff; border: 3px dashed #10b981; border-radius: 8px; padding: 20px; margin: 0 auto; max-width: 350px;">
                                            <p style="margin: 0 0 10px 0; color: #10b981; font-weight: bold; font-size: 16px;">📎 QR Code en pièce jointe</p>
                                            <p style="margin: 0; color: #6b7280; font-size: 14px;"><strong>Fichier:</strong> qrcode.png</p>
                                        </div>

                                        <div style="background: #fef3c7; border-left: 4px solid #f59e0b; border-radius: 6px; padding: 15px; margin-top: 20px; text-align: left;">
                                            <p style="margin: 0; color: #92400e; font-size: 14px;"><strong>⚠️ Important :</strong> Téléchargez et sauvegardez votre QR Code. Vous pouvez l'imprimer ou le présenter directement depuis votre smartphone.</p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Event Details -->
                    <tr>
                        <td style="padding: 0 30px 30px 30px;">
                            <h3 style="margin: 0 0 20px 0; color: #1f2937; font-size: 20px; font-weight: bold; text-align: center;">📅 Détails de l'Événement</h3>
                            
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #e5e7eb;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td width="50" style="vertical-align: top; font-size: 24px;">📆</td>
                                                <td style="vertical-align: top;">
                                                    <strong style="color: #1f2937; font-size: 14px;">Date</strong><br>
                                                    <span style="color: #6b7280; font-size: 14px;">Du 16 au 18 Février 2027</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #e5e7eb;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td width="50" style="vertical-align: top; font-size: 24px;">⏰</td>
                                                <td style="vertical-align: top;">
                                                    <strong style="color: #1f2937; font-size: 14px;">Horaires</strong><br>
                                                    <span style="color: #6b7280; font-size: 14px;">9h00 - 18h00 (tous les jours)</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 0; border-bottom: 1px solid #e5e7eb;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td width="50" style="vertical-align: top; font-size: 24px;">📍</td>
                                                <td style="vertical-align: top;">
                                                    <strong style="color: #1f2937; font-size: 14px;">Lieu</strong><br>
                                                    <span style="color: #6b7280; font-size: 14px;">OFEC - Office des Foires et Expositions de Casablanca<br>Casablanca, Maroc</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 12px 0;">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td width="50" style="vertical-align: top; font-size: 24px;">👤</td>
                                                <td style="vertical-align: top;">
                                                    <strong style="color: #1f2937; font-size: 14px;">Votre Profil</strong><br>
                                                    <span style="color: #6b7280; font-size: 14px;">{{ $visitor->company_name ?? 'Visiteur Individuel' }}<br>{{ $visitor->email }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Tips Section -->
                    <tr>
                        <td style="padding: 0 30px 30px 30px;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background: #eff6ff; border-radius: 8px; padding: 20px;">
                                <tr>
                                    <td>
                                        <h4 style="margin: 0 0 15px 0; color: #1f2937; font-size: 18px; font-weight: bold;">💡 Conseils pour votre visite</h4>
                                        <p style="margin: 8px 0; color: #1f2937; font-size: 14px;"><span style="color: #10b981; font-weight: bold;">✓</span> Arrivez tôt pour éviter les files d'attente</p>
                                        <p style="margin: 8px 0; color: #1f2937; font-size: 14px;"><span style="color: #10b981; font-weight: bold;">✓</span> Apportez votre smartphone chargé avec le QR Code</p>
                                        <p style="margin: 8px 0; color: #1f2937; font-size: 14px;"><span style="color: #10b981; font-weight: bold;">✓</span> Consultez le programme en ligne</p>
                                        <p style="margin: 8px 0; color: #1f2937; font-size: 14px;"><span style="color: #10b981; font-weight: bold;">✓</span> Préparez vos cartes de visite pour le networking</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Ce qui vous attend -->
                    <tr>
                        <td style="padding: 0 30px 30px 30px;">
                            <h4 style="margin: 0 0 15px 0; color: #1f2937; font-size: 18px; font-weight: bold; text-align: center;">🎯 Ce qui vous attend</h4>
                            <p style="margin: 6px 0; color: #4b5563; font-size: 14px;"><span style="color: #10b981;">●</span> Plus de 200 exposants internationaux</p>
                            <p style="margin: 6px 0; color: #4b5563; font-size: 14px;"><span style="color: #10b981;">●</span> Conférences et démonstrations techniques</p>
                            <p style="margin: 6px 0; color: #4b5563; font-size: 14px;"><span style="color: #10b981;">●</span> Networking avec les professionnels</p>
                            <p style="margin: 6px 0; color: #4b5563; font-size: 14px;"><span style="color: #10b981;">●</span> Découverte des dernières innovations</p>
                            <p style="margin: 6px 0; color: #4b5563; font-size: 14px;"><span style="color: #10b981;">●</span> Espace restauration et détente</p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background: #1f2937; padding: 30px; text-align: center;">
                            <h3 style="margin: 0 0 10px 0; color: #ffffff; font-size: 20px; font-weight: bold;">RefrigAir Expo 2027</h3>
                            <p style="margin: 0 0 20px 0; color: #9ca3af; font-size: 14px;">Le salon international du froid, de la climatisation et des technologies associées</p>
                            <p style="margin: 0; color: #d1d5db; font-size: 14px; line-height: 1.8;">
                                <strong style="color: #ffffff;">Besoin d'aide ?</strong><br>
                                📧 <a href="mailto:expo@smart-events.ma" style="color: #10b981; text-decoration: none;">expo@smart-events.ma</a><br>
                                📞 +212 522 XXX XXX<br>
                                🌐 <a href="https://smart-events.ma" style="color: #10b981; text-decoration: none;">www.smart-events.ma</a>
                            </p>
                            <p style="margin: 20px 0 0 0; padding-top: 20px; border-top: 1px solid #374151; color: #6b7280; font-size: 12px;">
                                © {{ date('Y') }} RefrigAir Expo. Tous droits réservés.<br>
                                Cet email a été envoyé automatiquement, merci de ne pas y répondre.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>