<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue au RefrigAir Expo 2027</title>
    <link rel="stylesheet" href="{{ asset('css/visitor-welcome.css') }}">
</head>
<body>
    <div class="email-wrapper">
        <!-- Header -->
        <div class="email-header">
            <h1>🎉 RefrigAir Expo 2027</h1>
            <p>Le rendez-vous incontournable des professionnels du froid et de la climatisation</p>
        </div>

        <!-- Main Content -->
        <div class="email-content">
            <!-- Welcome Badge -->
            <div class="badge-container">
                <div class="welcome-badge">✨ Inscription Confirmée ✨</div>
            </div>

            <!-- Greeting -->
            <h2 class="greeting">
                Bienvenue, <span class="visitor-name">{{ $visitor->first_name }} {{ $visitor->last_name }}</span> !
            </h2>

            <!-- Message -->
            <p class="message">
                Nous sommes ravis de vous compter parmi nos participants ! Votre inscription au <strong>RefrigAir Expo 2027</strong>
                a été confirmée avec succès. Préparez-vous à vivre une expérience exceptionnelle.
            </p>

            <!-- Countdown Timer -->
            <div class="countdown-section">
                <div class="countdown-title">⏰ L'événement commence dans :</div>
                <div class="countdown-timer" id="countdown">
                    <div class="time-unit">
                        <span class="time-number" id="days">00</span>
                        <span class="time-label">Jours</span>
                    </div>
                    <div class="time-unit">
                        <span class="time-number" id="hours">00</span>
                        <span class="time-label">Heures</span>
                    </div>
                    <div class="time-unit">
                        <span class="time-number" id="minutes">00</span>
                        <span class="time-label">Minutes</span>
                    </div>
                    <div class="time-unit">
                        <span class="time-number" id="seconds">00</span>
                        <span class="time-label">Secondes</span>
                    </div>
                </div>
            </div>

            <!-- QR Code Section -->
            <div class="qr-section">
                <div class="qr-icon">🎫</div>
                <h3 class="qr-title">Votre Badge d'Accès</h3>
                <p class="qr-subtitle">Présentez ce QR Code à l'entrée pour récupérer votre badge</p>
                
                <div class="qr-code-box">
                    <p class="qr-attached-label">
                        <strong>Code QR en pièce jointe</strong>
                    </p>
                    <p class="qr-attachment-icon">📎</p>
                    <p class="qr-filename">qrcode.png</p>
                </div>

                <div class="qr-note">
                    <strong>⚠️ Important :</strong> Téléchargez et sauvegardez votre QR Code. 
                    Vous pouvez l'imprimer ou le présenter directement depuis votre smartphone.
                </div>
            </div>

            <!-- Event Details -->
            <div class="event-details">
                <div class="detail-item">
                    <div class="detail-icon">📅</div>
                    <div class="detail-content">
                        <div class="detail-label">Date</div>
                        <div class="detail-value">Du 16 au 18 Février 2027</div>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-icon">⏰</div>
                    <div class="detail-content">
                        <div class="detail-label">Horaires</div>
                        <div class="detail-value">9h00 - 18h00 (tous les jours)</div>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-icon">📍</div>
                    <div class="detail-content">
                        <div class="detail-label">Lieu</div>
                        <div class="detail-value">
                            OFEC - Office des Foires et Expositions de Casablanca<br>
                            <span class="detail-sublabel">Casablanca, Maroc</span>
                        </div>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-icon">👤</div>
                    <div class="detail-content">
                        <div class="detail-label">Votre Profil</div>
                        <div class="detail-value">
                            {{ $visitor->company ?? 'Visiteur Individuel' }}<br>
                            <span class="detail-sublabel">{{ $visitor->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="#" class="btn btn-primary" id="downloadQR">
                    📥 Télécharger le QR Code
                </a>
                <a href="#" class="btn btn-secondary" id="addToCalendar">
                    📅 Ajouter au Calendrier
                </a>
            </div>

            <!-- Tips Section -->
            <div class="tips-section">
                <div class="tips-title">
                    💡 Conseils pour votre visite
                </div>
                
                <div class="tip-item">
                    <div class="tip-number">1</div>
                    <div class="tip-text">
                        <strong>Arrivez tôt</strong> pour éviter les files d'attente et profiter pleinement de votre journée.
                    </div>
                </div>

                <div class="tip-item">
                    <div class="tip-number">2</div>
                    <div class="tip-text">
                        <strong>Apportez votre smartphone</strong> chargé avec le QR Code pour un accès rapide.
                    </div>
                </div>

                <div class="tip-item">
                    <div class="tip-number">3</div>
                    <div class="tip-text">
                        <strong>Consultez le programme</strong> en ligne pour planifier vos visites et conférences.
                    </div>
                </div>

                <div class="tip-item">
                    <div class="tip-number">4</div>
                    <div class="tip-text">
                        <strong>Préparez vos cartes de visite</strong> pour faciliter le networking avec les exposants.
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="additional-info">
                <h4 class="additional-info-title">🎯 Ce qui vous attend :</h4>
                <ul class="additional-info-list">
                    <li>Plus de 200 exposants internationaux</li>
                    <li>Conférences et démonstrations techniques</li>
                    <li>Networking avec les professionnels du secteur</li>
                    <li>Découverte des dernières innovations</li>
                    <li>Espace restauration et détente</li>
                </ul>
            </div>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <div class="footer-logo">RefrigAir Expo 2027</div>
            <div class="footer-text">
                Le salon international du froid, de la climatisation et des technologies associées
            </div>

            <div class="social-links">
                <a href="#" class="social-link" title="Facebook">f</a>
                <a href="#" class="social-link" title="Twitter">𝕏</a>
                <a href="#" class="social-link" title="LinkedIn">in</a>
                <a href="#" class="social-link" title="Instagram">📷</a>
            </div>

            <div class="footer-contact">
                <p class="footer-contact-title">
                    <strong>Besoin d'aide ?</strong>
                </p>
                <p class="footer-contact-details">
                    📧 Email : <a href="mailto:contact@refrigairexpo.com">contact@refrigairexpo.com</a><br>
                    📞 Téléphone : +212 522 XXX XXX<br>
                    🌐 Web : <a href="https://refrigairexpo.com">www.refrigairexpo.com</a>
                </p>
                <p class="footer-copyright">
                    © {{ date('Y') }} RefrigAir Expo. Tous droits réservés.<br>
                    Cet email a été envoyé automatiquement, merci de ne pas y répondre.
                </p>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/visitor-welcome.js') }}"></script>
</body>
</html>