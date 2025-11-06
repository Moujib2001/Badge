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
            background: white;
        }

        .badge {
            width: 70mm;
            height: 40mm;
            padding: 4mm;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 3mm;
        }

        /* Left side - Visitor Info */
        .visitor-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
        }

        .visitor-name {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 2mm;
            line-height: 1.2;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .visitor-company {
            font-size: 9pt;
            color: #333;
            margin-bottom: 2mm;
            line-height: 1.2;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .visitor-type {
            font-size: 8pt;
            padding: 1.5mm 3mm;
            background: #000;
            color: white;
            display: inline-block;
            border-radius: 2mm;
            max-width: fit-content;
        }

        /* Right side - QR Code */
        .qr-section {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-code {
            width: 30mm;
            height: 30mm;
            border: 1px solid #ddd;
            padding: 1mm;
            background: white;
        }

        .qr-code img {
            width: 100%;
            height: 100%;
            display: block;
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
        <!-- Left: Visitor Information -->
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

        <!-- Right: QR Code -->
        <div class="qr-section">
            <div class="qr-code">
                <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code">
            </div>
        </div>
    </div>
</body>
</html>