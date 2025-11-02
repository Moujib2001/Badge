@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="max-w-4xl w-full">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Animation de succès -->
            <div class="bg-gradient-to-r from-green-400 to-blue-500 p-8 text-center">
                <div class="w-24 h-24 bg-white rounded-full mx-auto mb-4 flex items-center justify-center animate-bounce">
                    <svg class="w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">Inscription réussie !</h1>
                <p class="text-white text-lg">Bienvenue à RefrigAir Expo 2027</p>
            </div>

            <!-- Contenu principal -->
            <div class="p-8">
                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
                        <div class="flex items-start">
                            <svg class="w-6 h-6 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <!-- QR Code Section -->
                @if(session('visitor') && session('qr_code'))
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 text-center mb-4">
                        🎫 Votre QR Code d'Accès
                    </h2>

                    <div class="flex flex-col md:flex-row gap-6 items-center">
                        <!-- QR Code -->
                        <div class="flex-shrink-0">
                            <div class="bg-white p-6 rounded-lg shadow-lg">
                                <img src="data:image/png;base64,{{ session('qr_code') }}"
                                     alt="QR Code"
                                     class="w-64 h-64"
                                     id="qrCodeImage">
                                <div class="text-center mt-3 space-y-2">
                                    <button onclick="downloadQRCode()"
                                            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                                        📥 Télécharger QR Code
                                    </button>
                                    <button onclick="window.print()"
                                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                                        🖨️ Imprimer
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div class="flex-1">
                            <div class="bg-white rounded-lg p-6 shadow-sm">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">📱 Comment utiliser votre QR Code :</h3>
                                <ol class="space-y-3 text-gray-700">
                                    <li class="flex items-start">
                                        <span class="font-bold text-blue-600 mr-2">1.</span>
                                        <span><strong>Téléchargez</strong> votre QR code sur votre smartphone</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="font-bold text-blue-600 mr-2">2.</span>
                                        <span><strong>Conservez-le</strong> dans votre galerie photo ou imprimez-le</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="font-bold text-blue-600 mr-2">3.</span>
                                        <span><strong>Présentez-le</strong> à l'entrée le jour de l'événement</span>
                                    </li>
                                    <li class="flex items-start">
                                        <span class="font-bold text-blue-600 mr-2">4.</span>
                                        <span><strong>Votre badge</strong> sera imprimé automatiquement</span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Visitor Data Summary -->
                <div class="bg-gray-50 rounded-xl p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Récapitulatif de votre inscription
                    </h3>
                    @php
                        /** @var \App\Models\Visitor $visitor */
                        $visitor = session('visitor');
                    @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white rounded-lg p-4">
                            <p class="text-sm text-gray-600">Nom complet</p>
                            <p class="font-semibold text-gray-900">{{ $visitor->first_name ?? '' }} {{ $visitor->last_name ?? '' }}</p>
                        </div>
                        <div class="bg-white rounded-lg p-4">
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="font-semibold text-gray-900">{{ $visitor->email ?? '' }}</p>
                        </div>
                        <div class="bg-white rounded-lg p-4">
                            <p class="text-sm text-gray-600">Téléphone</p>
                            <p class="font-semibold text-gray-900">{{ $visitor->phone ?? '' }}</p>
                        </div>
                        <div class="bg-white rounded-lg p-4">
                            <p class="text-sm text-gray-600">Entreprise</p>
                            <p class="font-semibold text-gray-900">{{ $visitor->company_name ?? '' }}</p>
                        </div>
                        <div class="bg-white rounded-lg p-4">
                            <p class="text-sm text-gray-600">Fonction</p>
                            <p class="font-semibold text-gray-900">{{ $visitor->position ?? '' }}</p>
                        </div>
                        <div class="bg-white rounded-lg p-4">
                            <p class="text-sm text-gray-600">Type de visiteur</p>
                            <p class="font-semibold text-gray-900">{{ $visitor->visitor_type ?? '' }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <div class="space-y-6">
                    <!-- Étapes suivantes -->
                    <div class="bg-blue-50 rounded-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Prochaines étapes
                        </h2>
                        <ol class="space-y-3">
                            <li class="flex items-start">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold mr-3">1</span>
                                <div>
                                    <p class="font-medium text-gray-900">Vérifiez votre email</p>
                                    <p class="text-gray-600 text-sm">Vous allez recevoir un email avec votre QR code dans quelques instants.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold mr-3">2</span>
                                <div>
                                    <p class="font-medium text-gray-900">Enregistrez votre QR code</p>
                                    <p class="text-gray-600 text-sm">Gardez-le sur votre téléphone ou imprimez-le.</p>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <span class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold mr-3">3</span>
                                <div>
                                    <p class="font-medium text-gray-900">Présentez-vous le jour J</p>
                                    <p class="text-gray-600 text-sm">Montrez votre QR code à l'entrée.</p>
                                </div>
                            </li>
                        </ol>
                    </div>

                    <!-- Conseils -->
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                        <div class="flex">
                            <svg class="w-6 h-6 text-yellow-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <div>
                                <h3 class="font-semibold text-yellow-800 mb-2">Important :</h3>
                                <ul class="text-yellow-700 text-sm space-y-1">
                                    <li>• Vérifiez vos spams</li>
                                    <li>• QR code unique et personnel</li>
                                    <li>• Ne partagez pas votre QR code</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <a href="{{ route('visitors.create') }}" 
                           class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center font-semibold py-3 px-6 rounded-lg transition">
                            Nouvelle inscription
                        </a>
                        <a href="/" 
                           class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 text-center font-semibold py-3 px-6 rounded-lg transition">
                            Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for QR Code Download -->
<script>
    function downloadQRCode() {
        const qrImage = document.getElementById('qrCodeImage');
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');

        // Set canvas size to match image
        canvas.width = qrImage.naturalWidth;
        canvas.height = qrImage.naturalHeight;

        // Draw image to canvas
        ctx.drawImage(qrImage, 0, 0);

        // Convert to blob and download
        canvas.toBlob(function(blob) {
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.download = 'RefrigAir_Expo_2027_QRCode.png';
            link.href = url;
            link.click();
            URL.revokeObjectURL(url);
        }, 'image/png');
    }
</script>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #qrCodeImage, #qrCodeImage * {
            visibility: visible;
        }
        #qrCodeImage {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }
    }
</style>
@endsection