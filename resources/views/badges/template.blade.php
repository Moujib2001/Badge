<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Badge - {{ $visitor->first_name }} {{ $visitor->last_name }}</title>
    <style>
        @page {
            size: 70mm 40mm;
            margin: 0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            width: 70mm;
            height: 40mm;
            margin: 0;
            padding: 0;
        }

        .badge {
            width: 70mm;
            height: 40mm;
            padding: 3mm;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .badge-header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 2mm;
            margin-bottom: 2mm;
        }

        .event-title {
            font-size: 10pt;
            font-weight: bold;
            margin-bottom: 1mm;
        }

        .event-subtitle {
            font-size: 7pt;
            color: #333;
        }

        .badge-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex: 1;
        }

        .visitor-info {
            flex: 1;
            padding-right: 2mm;
        }

        .visitor-name {
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 1mm;
            line-height: 1.2;
        }

        .visitor-company {
            font-size: 8pt;
            color: #333;
            margin-bottom: 1mm;
        }

        .visitor-type {
            font-size: 7pt;
            padding: 1mm 2mm;
            background: #000;
            color: white;
            display: inline-block;
            border-radius: 2mm;
        }

        .qr-section {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-code {
            width: 25mm;
            height: 25mm;
        }

        .qr-code img {
            width: 100%;
            height: 100%;
        }

        .badge-footer {
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 1mm;
            font-size: 6pt;
            color: #666;
        }

        @media print {
            body {
                width: 70mm;
                height: 40mm;
            }
            .badge {
                page-break-after: always;
            }
        }
    </style>
</head>
<body>
    <div class="badge">
        <div class="badge-header">
            <div class="event-title">REFRIGAIR EXPO 2026</div>
            <div class="event-subtitle">10-13 Avril 2027 • Casablanca</div>
        </div>

        <div class="badge-content">
            <div class="visitor-info">
                <div class="visitor-name">
                    {{ $visitor->first_name }} {{ $visitor->last_name }}
                </div>
                <div class="visitor-company">
                    {{ $visitor->company_name ?? 'N/A' }}
                </div>
                <div class="visitor-type">
                    {{ $visitor->visitor_type ?? 'Visiteur' }}
                </div>
            </div>

            <div class="qr-section">
                <div class="qr-code">
                    <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code">
                </div>
            </div>
        </div>

        <div class="badge-footer">
            Badge N° {{ $badgeNumber }} • www.refrigairexpo.com
        </div>
    </div>
</body>
</html>