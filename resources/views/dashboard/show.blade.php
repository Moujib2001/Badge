<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du visiteur - {{ $visitor->full_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen py-8">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg mb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('dashboard.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Retour au dashboard
                        </a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button onclick="window.print()" class="text-gray-600 hover:text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Imprimer
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- En-tête avec badge -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div class="text-white">
                                <h1 class="text-3xl font-bold">{{ $visitor->full_name }}</h1>
                                <p class="text-blue-100 text-lg">{{ $visitor->position }} - {{ $visitor->company_name }}</p>
                            </div>
                        </div>
                        
                        @if($visitor->checked_in)
                            <div class="bg-green-500 text-white px-6 py-3 rounded-lg flex items-center">
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-semibold">Enregistré</span>
                            </div>
                        @else
                            <div class="bg-yellow-500 text-white px-6 py-3 rounded-lg flex items-center">
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-semibold">En attente</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Colonne principale -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Informations personnelles -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4 pb-2 border-b flex items-center">
                            <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Informations personnelles
                        </h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Prénom</p>
                                <p class="font-medium text-gray-900">{{ $visitor->first_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Nom</p>
                                <p class="font-medium text-gray-900">{{ $visitor->last_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Email</p>
                                <p class="font-medium text-gray-900">
                                    <a href="mailto:{{ $visitor->email }}" class="text-blue-600 hover:underline">
                                        {{ $visitor->email }}
                                    </a>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Téléphone</p>
                                <p class="font-medium text-gray-900">
                                    <a href="tel:{{ $visitor->phone }}" class="text-blue-600 hover:underline">
                                        {{ $visitor->phone }}
                                    </a>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Pays</p>
                                <p class="font-medium text-gray-900">{{ $visitor->country }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Ville</p>
                                <p class="font-medium text-gray-900">{{ $visitor->city }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informations professionnelles -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4 pb-2 border-b flex items-center">
                            <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Informations professionnelles
                        </h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Type de visiteur</p>
                                <p class="font-medium text-gray-900">
                                    <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ ucfirst($visitor->visitor_type) }}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Fonction/Position</p>
                                <p class="font-medium text-gray-900">{{ $visitor->position }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Entreprise</p>
                                <p class="font-medium text-gray-900">{{ $visitor->company_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Site web</p>
                                @if($visitor->website)
                                    <p class="font-medium text-gray-900">
                                        <a href="{{ $visitor->website }}" target="_blank" class="text-blue-600 hover:underline">
                                            {{ $visitor->website }}
                                        </a>
                                    </p>
                                @else
                                    <p class="font-medium text-gray-400">Non renseigné</p>
                                @endif
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Taille de l'entreprise</p>
                                <p class="font-medium text-gray-900">{{ $visitor->company_size }} employés</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Secteur d'activité</p>
                                <p class="font-medium text-gray-900">{{ $visitor->sector }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Intérêts et préférences -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4 pb-2 border-b flex items-center">
                            <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            Intérêts et préférences
                        </h2>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-600 mb-2">Raison de la visite</p>
                                <p class="font-medium text-gray-900 bg-gray-50 p-3 rounded">{{ $visitor->visit_reason }}</p>
                            </div>
                            @if($visitor->products_services && count($visitor->products_services) > 0)
                                <div>
                                    <p class="text-sm text-gray-600 mb-2">Produits/Services d'intérêt</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($visitor->products_services as $product)
                                            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">
                                                {{ $product }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            <div>
                                <p class="text-sm text-gray-600">Comment a-t-il entendu parler de l'événement</p>
                                <p class="font-medium text-gray-900">{{ $visitor->how_heard }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Colonne latérale -->
                <div class="space-y-6">
                    <!-- QR Code -->
                    <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">QR Code Badge</h3>
                        <div class="bg-gray-50 p-4 rounded-lg inline-block">
                            {!! $qrCode !!}
                        </div>
                        <p class="text-xs text-gray-500 mt-3">Code: {{ $visitor->qr_code }}</p>
                    </div>

                    <!-- Informations d'enregistrement -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations d'enregistrement</h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                                <span class="text-sm text-gray-600">Inscrit le</span>
                                <span class="font-medium text-gray-900">{{ $visitor->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            
                            @if($visitor->checked_in)
                                <div class="flex items-center justify-between p-3 bg-green-50 rounded">
                                    <span class="text-sm text-gray-600">Enregistré le</span>
                                    <span class="font-medium text-green-700">{{ $visitor->checked_in_at->format('d/m/Y H:i') }}</span>
                                </div>
                            @else
                                <div class="p-3 bg-yellow-50 rounded text-center">
                                    <p class="text-yellow-700 font-medium">Non encore enregistré</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                        <div class="space-y-3">
                            <a href="mailto:{{ $visitor->email }}" 
                               class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-lg transition">
                                Envoyer un email
                            </a>
                            <a href="tel:{{ $visitor->phone }}" 
                               class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-2 rounded-lg transition">
                                Appeler
                            </a>
                            <button onclick="window.print()" 
                                    class="block w-full bg-gray-600 hover:bg-gray-700 text-white text-center py-2 rounded-lg transition">
                                Imprimer le badge
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            nav, .space-y-3 button:last-child {
                display: none;
            }
        }
    </style>
</body>
</html>