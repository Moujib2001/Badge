<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aperçu Badge - {{ $visitor->full_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 0;
            }
        }

        .badge-container {
            width: 70mm;
            height: 40mm;
            border: 2px solid #000;
            padding: 10px;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header with actions -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-6 no-print">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Aperçu du Badge</h1>
                    <p class="text-gray-600">{{ $visitor->full_name }} - Badge N° {{ $badgeNumber }}</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('badges.download', $visitor) }}"
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                        Télécharger PDF
                    </a>
                    <button onclick="window.print()"
                            class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                        Imprimer
                    </button>
                    <a href="{{ route('dashboard.show', $visitor) }}"
                       class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition">
                        Retour
                    </a>
                </div>
            </div>
        </div>

        <!-- Badge Preview -->
        <div class="flex justify-center">
            <div class="badge-container">
                <!-- Header -->
                <div class="text-center mb-2">
                    <h2 class="text-lg font-bold">REFRIGAIR EXPO 2027</h2>
                    <p class="text-xs text-gray-600">16-18 Février 2027 - OFEC</p>
                    <hr class="my-2 border-gray-400">
                </div>

                <!-- Visitor Info -->
                <div class="mb-2">
                    <h3 class="text-base font-bold mb-1">{{ $visitor->first_name }} {{ $visitor->last_name }}</h3>
                    <p class="text-xs text-gray-700 mb-1">
                        <strong>Entreprise:</strong> {{ $visitor->company_name }}
                    </p>
                    <p class="text-xs text-gray-700 mb-1">
                        <strong>Fonction:</strong> {{ $visitor->position }}
                    </p>
                    <p class="text-xs text-gray-700">
                        <strong>Type:</strong> {{ $visitor->visitor_type }}
                    </p>
                </div>

                <!-- QR Code -->
                <div class="text-center mb-2">
                    <hr class="my-2 border-gray-400">
                    <img src="data:image/png;base64,{{ $qrCode }}"
                         alt="QR Code"
                         class="mx-auto"
                         style="width: 80px; height: 80px;">
                </div>

                <!-- Footer -->
                <div class="text-center">
                    <hr class="my-1 border-gray-400">
                    <p class="text-xs font-semibold">Badge N° {{ $badgeNumber }}</p>
                    <p class="text-xs text-gray-600">www.refrigairexpo.com</p>
                </div>
            </div>
        </div>

        <!-- Visitor Details -->
        <div class="bg-white rounded-lg shadow-lg p-6 mt-6 no-print">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informations Complètes</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nom Complet</p>
                    <p class="font-semibold">{{ $visitor->full_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-semibold">{{ $visitor->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Téléphone</p>
                    <p class="font-semibold">{{ $visitor->phone }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Pays / Ville</p>
                    <p class="font-semibold">{{ $visitor->country }} / {{ $visitor->city }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Entreprise</p>
                    <p class="font-semibold">{{ $visitor->company_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Secteur</p>
                    <p class="font-semibold">{{ $visitor->sector }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Type de visiteur</p>
                    <p class="font-semibold">{{ $visitor->visitor_type }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Statut Check-in</p>
                    <p class="font-semibold">
                        @if($visitor->checked_in)
                            <span class="text-green-600">✓ Validé le {{ $visitor->checked_in_at->format('d/m/Y H:i') }}</span>
                        @else
                            <span class="text-gray-500">En attente</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
