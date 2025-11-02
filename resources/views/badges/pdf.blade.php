<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Badge - {{ $visitor->full_name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            width: 70mm;
            height: 40mm;
            padding: 5mm;
            background: white;
        }

        .badge {
            width: 100%;
            height: 100%;
            border: 2px solid #000;
            padding: 3mm;
            position: relative;
        }

        .header {
            text-align: center;
            margin-bottom: 2mm;
            border-bottom: 1px solid #333;
            padding-bottom: 2mm;
        }

        .header h1 {
            font-size: 14pt;
            font-weight: bold;
            margin: 0;
            color: #0c8854;
        }

        .header p {
            font-size: 7pt;
            color: #666;
            margin: 1mm 0 0 0;
        }

        .visitor-info {
            margin-bottom: 2mm;
        }

        .visitor-name {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 1mm;
            color: #000;
        }

        .visitor-details {
            font-size: 8pt;
            line-height: 1.3;
            color: #333;
        }

        .visitor-details p {
            margin: 0.5mm 0;
        }

        .visitor-details strong {
            font-weight: bold;
            color: #000;
        }

        .qr-section {
            text-align: center;
            border-top: 1px solid #333;
            border-bottom: 1px solid #333;
            padding: 2mm 0;
            margin: 2mm 0;
        }

        .qr-section img {
            width: 25mm;
            height: 25mm;
            margin: 0 auto;
        }

        .footer {
            text-align: center;
            font-size: 7pt;
            color: #666;
        }

        .footer .badge-number {
            font-weight: bold;
            font-size: 8pt;
            color: #000;
            margin-bottom: 0.5mm;
        }

        .footer .website {
            color: #0c8854;
        }
    </style>
</head>
<body>
    <div class="badge">
        <!-- Header -->
        <div class="header">
            <h1>REFRIGAIR EXPO 2027</h1>
            <p>16-18 Février 2027 - OFEC</p>
        </div>

        <!-- Visitor Information -->
        <div class="visitor-info">
            <div class="visitor-name">
                {{ strtoupper($visitor->first_name) }} {{ strtoupper($visitor->last_name) }}
            </div>
            <div class="visitor-details">
                <p><strong>Entreprise:</strong> {{ $visitor->company_name }}</p>
                <p><strong>Fonction:</strong> {{ $visitor->position }}</p>
                <p><strong>Type:</strong> {{ $visitor->visitor_type }}</p>
            </div>
        </div>

        <!-- QR Code -->
        <div class="qr-section">
            <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code">
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="badge-number">Badge N° {{ $badgeNumber }}</div>
            <div class="website">www.refrigairexpo.com</div>
        </div>
    </div>
</body>
</html>
